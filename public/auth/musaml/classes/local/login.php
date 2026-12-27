<?php
// This file is part of MuTMS suite of plugins for Moodle™ LMS.
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <https://www.gnu.org/licenses/>.

// phpcs:disable moodle.Files.BoilerplateComment.CommentEndedTooSoon

namespace auth_musaml\local;

use auth_musaml\local\provider\base as provider;
use core\exception\moodle_exception;
use core\url;
use stdClass;

/**
 * SAML login flow helper.
 *
 * The pending authentication request is a database row, its token is kept in the Moodle
 * session that started the login. The response arrives without a session, the ACS
 * endpoint stores the outcome and redirects with the token, so the login is finished
 * only in the browser that started it and also received the response.
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class login {
    /** @var int pending request expires after this many seconds */
    public const REQUEST_TTL = 600;

    /** @var string format of the authentication request ids php-saml generates */
    public const REQUEST_ID_PATTERN = '/^ONELOGIN_[0-9a-f]{40}$/D';

    /** @var int length of the random token of a pending login */
    public const TOKEN_LENGTH = 48;

    /** @var string parameter with the token of the pending login in the redirect from the ACS endpoint */
    public const PARAM_TOKEN = 'token';

    /** @var int largest SAML message accepted after decompression, real messages have a few KB */
    public const MESSAGE_MAXSIZE = 1024 * 1024;

    /** @var string login page parameter that turns automatic SSO redirect off */
    public const PARAM_AUTOLOGIN = 'musaml';

    /** @var string value of the parameter above */
    public const AUTOLOGIN_OFF = 'off';

    /** @var string cookie counting automatic redirects, it survives a lost session */
    public const AUTOLOGIN_COOKIE = 'musaml_auto';

    /** @var int automatic redirects allowed inside the window below */
    public const AUTOLOGIN_LIMIT = 3;

    /** @var int length of the rate limit window in seconds */
    public const AUTOLOGIN_WINDOW = 120;

    /**
     * Current tenant id if multi-tenancy is active.
     *
     * @return int|null
     */
    public static function get_current_tenantid(): ?int {
        if (!\tool_mulib\local\mulib::is_mutenancy_active()) {
            return null;
        }
        return \tool_mutenancy\local\tenancy::get_current_tenantid();
    }

    /**
     * May a response of this IDP still be accepted?
     *
     * Tenant filtering decides which identity providers a login page offers, it must not
     * be repeated here: the response arrives without a session and without the tenant
     * cookie, and the pending login already proves where the login started.
     *
     * @param stdClass $idp
     * @return bool
     */
    public static function is_idp_usable(stdClass $idp): bool {
        if (!$idp->enabled) {
            return false;
        }
        if ($idp->tenantid && idp::is_tenant_archived($idp->tenantid)) {
            // An archived tenant is being wound down, nobody signs in any more.
            return false;
        }
        return true;
    }

    /**
     * Can the IDP be used for login right now?
     *
     * @param stdClass $idp
     * @return bool
     */
    public static function is_idp_available(stdClass $idp): bool {
        if (!$idp->enabled) {
            return false;
        }
        if ($idp->tenantid) {
            if ($idp->tenantid != self::get_current_tenantid()) {
                return false;
            }
            // An archived tenant is being wound down, its login page is hidden too.
            if (idp::is_tenant_archived($idp->tenantid)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Switch an anonymous visitor to the tenant of the identity provider.
     *
     * @param stdClass $idp
     */
    public static function switch_to_idp_tenant(stdClass $idp): void {
        global $CFG;

        if (!$idp->tenantid || !\tool_mulib\local\mulib::is_mutenancy_active()) {
            return;
        }
        if (isloggedin() && !isguestuser()) {
            return;
        }
        if (isset($CFG->tool_mutenancy_forced_tenantid)) {
            return;
        }
        if (self::get_current_tenantid() == $idp->tenantid || idp::is_tenant_archived($idp->tenantid)) {
            return;
        }
        \tool_mutenancy\local\tenancy::switch((int)$idp->tenantid);
    }

    /**
     * Login page URL for the IDP.
     *
     * @param stdClass $idp
     * @param string $wantsurl
     * @return url
     */
    public static function get_login_url(stdClass $idp, string $wantsurl = ''): url {
        $params = ['id' => $idp->id];
        if ($wantsurl !== '') {
            $params['wantsurl'] = $wantsurl;
        }
        return new url('/auth/musaml/login.php', $params);
    }

    /**
     * Start the login, returns the IDP redirect URL.
     *
     * @param stdClass $idp
     * @param string $wantsurl
     * @param bool $test true for the admin test login, nobody is logged in
     * @return string
     */
    public static function start(stdClass $idp, string $wantsurl = '', bool $test = false): string {
        global $DB, $CFG, $SESSION;

        $auth = saml::create_auth($idp);
        $redirecturl = $auth->login($CFG->wwwroot, [], false, false, true);

        // The response arrives as a cross site POST without the Moodle session cookie,
        // so the pending login lives in the database, the session that finishes it holds the key.
        self::cleanup_requests();
        // Only the newest login of a session can be finished, the previous one goes now.
        $previous = $SESSION->auth_musaml_login ?? null;
        if (is_string($previous) && strlen($previous) === self::TOKEN_LENGTH) {
            $DB->delete_records('auth_musaml_login', ['token' => $previous]);
        }
        $record = new stdClass();
        $record->idpid = $idp->id;
        $record->token = random_string(self::TOKEN_LENGTH);
        $record->requestid = $auth->getLastRequestID();
        $record->wantsurl = $wantsurl;
        $record->test = (int)$test;
        $record->ready = 0;
        $record->resultjson = null;
        $record->timecreated = time();
        $record->timeexpires = $record->timecreated + self::REQUEST_TTL;
        $DB->insert_record('auth_musaml_login', $record);
        $SESSION->auth_musaml_login = $record->token;

        saml::log('login started for IDP ' . $idp->id . ' request ' . $auth->getLastRequestID());

        return $redirecturl;
    }

    /**
     * Page that finishes a login, the response arrives without a session and redirects here.
     *
     * The token is never sent anywhere else, only the browser the identity provider
     * posted the response from gets it. A login link forwarded to somebody else
     * leaves the token in one browser and the session that started the login in another.
     *
     * @param stdClass|null $request pending login, null when there is none
     * @return string
     */
    public static function get_result_url(?stdClass $request): string {
        if (!$request) {
            return self::get_retry_url();
        }
        $params = [self::PARAM_TOKEN => $request->token];
        if ($request->test) {
            return (new url('/auth/musaml/management/test_login.php', $params))->out(false);
        }
        return (new url('/auth/musaml/complete.php', $params))->out(false);
    }

    /**
     * Delete the pending logins of one IDP.
     *
     * @param int $idpid
     */
    public static function delete_for_idp(int $idpid): void {
        global $DB;
        $DB->delete_records('auth_musaml_login', ['idpid' => $idpid]);
    }

    /**
     * Pending login started in this session, null when there is none.
     *
     * @return stdClass|null
     */
    public static function fetch_request(): ?stdClass {
        global $DB, $SESSION;

        $token = $SESSION->auth_musaml_login ?? '';
        if (!is_string($token) || $token === '') {
            return null;
        }
        $record = $DB->get_record('auth_musaml_login', ['token' => $token]);
        if (!$record || $record->timeexpires < time()) {
            return null;
        }
        return $record;
    }

    /**
     * Pending login a posted SAML response answers, found by its InResponseTo.
     *
     * @param string $samlresponse SAMLResponse parameter
     * @return stdClass|null
     */
    public static function fetch_request_for_response(string $samlresponse): ?stdClass {
        global $DB;

        $dom = self::load_message($samlresponse);
        if (!$dom || !$dom->documentElement->hasAttribute('InResponseTo')) {
            return null;
        }
        $requestid = $dom->documentElement->getAttribute('InResponseTo');
        if (!preg_match(self::REQUEST_ID_PATTERN, $requestid)) {
            return null;
        }
        $records = $DB->get_records('auth_musaml_login', ['requestid' => $requestid]);
        $record = reset($records);
        if (count($records) !== 1 || $record->timeexpires < time()) {
            return null;
        }
        return $record;
    }

    /**
     * Store the outcome of a response and stop accepting further responses for it.
     *
     * The first stored outcome wins, a later response cannot replace it.
     *
     * @param stdClass $request
     * @param array $result attributes of an accepted response, or a failure reason
     * @param int|null $userid user the response resolved to, null when there is none
     * @return bool false when the login had an outcome already
     */
    public static function store_result(stdClass $request, array $result, ?int $userid): bool {
        global $DB;

        $resultjson = json_encode($result);
        $sql = "UPDATE {auth_musaml_login}
                   SET ready = 1, userid = :userid, resultjson = :resultjson
                 WHERE id = :id AND ready = 0";
        $DB->execute($sql, ['id' => $request->id, 'userid' => $userid, 'resultjson' => $resultjson]);

        $stored = $DB->get_record('auth_musaml_login', ['id' => $request->id], 'id, userid, resultjson');
        return $stored && $stored->resultjson === $resultjson && $stored->userid == $userid;
    }

    /**
     * Take the finished login, it can be used once.
     *
     * @param string $token token from the redirect of the ACS endpoint
     * @return array|null keys: request record, result array
     */
    public static function pop_result(string $token): ?array {
        global $DB;

        $request = self::claim_request($token);
        if (!$request) {
            return null;
        }
        $DB->delete_records('auth_musaml_login', ['id' => $request->id]);
        if (!$request->ready) {
            return null;
        }
        $result = json_decode((string)$request->resultjson, true);
        if (!is_array($result)) {
            return null;
        }
        return ['request' => $request, 'result' => $result];
    }

    /**
     * Pending login of the redirect from the ACS endpoint, the session forgets it.
     *
     * The token of the redirect must be the one this session got when the login started.
     * Otherwise the response was posted from another browser, for example after a login
     * link was forwarded to somebody else, and the pending login is deleted.
     *
     * @param string $token token from the redirect of the ACS endpoint
     * @return stdClass|null
     */
    private static function claim_request(string $token): ?stdClass {
        global $DB, $SESSION;

        $request = self::fetch_request();
        unset($SESSION->auth_musaml_login);

        if (strlen($token) !== self::TOKEN_LENGTH) {
            return null;
        }
        if ($request && strlen($request->token) === self::TOKEN_LENGTH && hash_equals($request->token, $token)) {
            return $request;
        }
        $todelete = $DB->get_record('auth_musaml_login', ['token' => $token], 'id');
        if ($todelete) {
            $DB->delete_records('auth_musaml_login', ['id' => $todelete->id]);
            saml::log('login ' . $todelete->id . ' was not started in this session, deleted');
        }
        return null;
    }

    /**
     * Delete expired pending logins, nothing here depends on a scheduled task.
     */
    private static function cleanup_requests(): void {
        global $DB;
        $DB->delete_records_select('auth_musaml_login', 'timeexpires < :now', ['now' => time()]);
    }

    /**
     * Take the result of a test login, the row survives so the mapping form can use it.
     *
     * @param string $token token from the redirect of the ACS endpoint
     * @return array|null keys: request record, result array
     */
    public static function take_test_result(string $token): ?array {
        $request = self::claim_request($token);
        if (!$request || !$request->ready || !$request->test) {
            return null;
        }
        $result = json_decode((string)$request->resultjson, true);
        if (!is_array($result)) {
            return null;
        }
        return ['request' => $request, 'result' => $result];
    }

    /**
     * Point this administrator session at the login row of their last test.
     *
     * Only the row id is remembered, so two administrators testing the same identity
     * provider at the same time never see each other's values.
     *
     * @param int $idpid
     * @param int $loginid
     */
    public static function remember_test_result(int $idpid, int $loginid): void {
        global $SESSION;

        $tests = $SESSION->auth_musaml_test ?? [];
        $tests[$idpid] = $loginid;
        $SESSION->auth_musaml_test = $tests;
    }

    /**
     * Attributes of the last test login of this IDP, null when there is none any more.
     *
     * @param int $idpid
     * @return array|null keys: time, bag
     */
    public static function get_test_attributes(int $idpid): ?array {
        global $DB, $SESSION;

        $loginid = $SESSION->auth_musaml_test[$idpid] ?? null;
        if (!$loginid) {
            return null;
        }
        $record = $DB->get_record('auth_musaml_login', ['id' => $loginid, 'idpid' => $idpid, 'test' => 1]);
        if (!$record || $record->timeexpires < time()) {
            unset($SESSION->auth_musaml_test[$idpid]);
            return null;
        }
        $result = json_decode((string)$record->resultjson, true);
        if (!is_array($result) || !isset($result['bag'])) {
            return null;
        }
        return ['time' => $record->timecreated, 'bag' => $result['bag']];
    }


    /**
     * Validate the SAML response posted to the ACS endpoint.
     *
     * When validation fails and the IDP metadata can be refreshed, new certificates are
     * fetched and the same response is validated once more, this handles certificate
     * rotation without any admin action. Anybody can post a response, so this happens
     * at most once in idp::REFRESH_AFTER_REJECTION seconds. The regular daily refresh runs after a
     * successful validation so users never wait for it before the SSO redirect.
     * Replayed assertions are rejected.
     *
     * @param stdClass $idp
     * @param string $requestid
     * @return \OneLogin\Saml2\Auth authenticated instance
     * @throws moodle_exception when the response is not valid
     */
    public static function process_response(stdClass $idp, string $requestid): \OneLogin\Saml2\Auth {
        $auth = saml::create_auth($idp);
        $reason = self::validate_response($auth, $requestid);

        // Anybody can post a response, the refresh after a rejection is limited by time.
        $refresh = $reason === null ? null : idp::claim_refresh($idp, idp::REFRESH_AFTER_REJECTION);
        if ($refresh) {
            saml::log('response rejected for IDP ' . $idp->id . ', trying metadata refresh: ' . $reason);
            $before = idp::get_certinfo($idp)['certs'];
            if (idp::refresh_metadata($refresh) === null) {
                $idp = idp::fetch($idp->id);
                if ($before !== idp::get_certinfo($idp)['certs']) {
                    $auth = saml::create_auth($idp);
                    $reason = self::validate_response($auth, $requestid);
                }
            }
        }
        if ($reason !== null) {
            saml::log('response rejected for IDP ' . $idp->id . ': ' . $reason);
            if (saml::is_debug()) {
                saml::log('response XML: ' . $auth->getLastResponseXML());
            }
            throw new moodle_exception('error_response', 'auth_musaml', '', $reason);
        }

        $assertionid = (string)$auth->getLastAssertionId();
        if (!assertion::register($idp->id, $assertionid, $auth->getLastAssertionNotOnOrAfter())) {
            saml::log('replayed assertion ' . $assertionid . ' for IDP ' . $idp->id);
            throw new moodle_exception('error_replay', 'auth_musaml');
        }

        if (idp::needs_refresh($idp)) {
            $refresh = idp::claim_refresh($idp, idp::REFRESH_RETRY);
            if ($refresh) {
                idp::refresh_metadata($refresh);
            }
        }

        return $auth;
    }

    /**
     * Run php-saml validation of the posted response.
     *
     * @param \OneLogin\Saml2\Auth $auth
     * @param string $requestid
     * @return string|null failure reason, null when valid
     */
    private static function validate_response(\OneLogin\Saml2\Auth $auth, string $requestid): ?string {
        try {
            $auth->processResponse($requestid);
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
        if ($auth->getErrors()) {
            return $auth->getLastErrorReason() ?? implode(', ', $auth->getErrors());
        }
        if (!$auth->isAuthenticated()) {
            return 'not authenticated';
        }
        return null;
    }

    /**
     * Where a failed login sends the user to try again.
     *
     * Automatic SSO redirect is turned off, otherwise the login page would send the
     * user straight back to the identity provider that just rejected them.
     *
     * @return string
     */
    public static function get_retry_url(): string {
        $params = [self::PARAM_AUTOLOGIN => self::AUTOLOGIN_OFF];
        return (new url('/login/index.php', $params))->out(false);
    }

    /**
     * Have too many automatic redirects happened in a short time?
     *
     * A lost session or a rejected response can bounce the visitor between this site and
     * the identity provider, and the session flag cannot stop that because each round trip
     * starts a new session. The counter therefore lives in a cookie of its own.
     *
     * @return bool
     */
    public static function is_autologin_rate_limited(): bool {
        $counter = self::read_autologin_counter();
        return $counter['count'] >= self::AUTOLOGIN_LIMIT;
    }

    /**
     * Count one automatic redirect.
     */
    public static function count_autologin_redirect(): void {
        global $CFG;

        $counter = self::read_autologin_counter();
        $value = ($counter['count'] + 1) . ':' . $counter['since'];

        if (!CLI_SCRIPT && !headers_sent()) {
            setcookie(self::AUTOLOGIN_COOKIE, $value, [
                'expires' => time() + self::AUTOLOGIN_WINDOW,
                'path' => $CFG->sessioncookiepath ?? '/',
                'secure' => is_https(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        $_COOKIE[self::AUTOLOGIN_COOKIE] = $value;
    }

    /**
     * Forget the automatic redirect counter.
     */
    public static function clear_autologin_counter(): void {
        global $CFG;

        if (!isset($_COOKIE[self::AUTOLOGIN_COOKIE])) {
            return;
        }
        if (!CLI_SCRIPT && !headers_sent()) {
            setcookie(self::AUTOLOGIN_COOKIE, '', [
                'expires' => time() - DAYSECS,
                'path' => $CFG->sessioncookiepath ?? '/',
            ]);
        }
        unset($_COOKIE[self::AUTOLOGIN_COOKIE]);
    }

    /**
     * Current redirect count and the start of its window.
     *
     * @return array keys count and since
     */
    private static function read_autologin_counter(): array {
        $raw = $_COOKIE[self::AUTOLOGIN_COOKIE] ?? '';
        if (!is_string($raw) || !preg_match('/^(\d+):(\d+)$/', $raw, $matches)) {
            return ['count' => 0, 'since' => time()];
        }
        $since = (int)$matches[2];
        if ($since < time() - self::AUTOLOGIN_WINDOW) {
            return ['count' => 0, 'since' => time()];
        }
        return ['count' => (int)$matches[1], 'since' => $since];
    }

    /**
     * Identity provider the login page should redirect to, if any.
     *
     * The redirect happens only when exactly one identity provider is available and it
     * asks for it, so nobody is ever sent to an identity provider that is not theirs.
     *
     * @return stdClass|null
     */
    public static function get_autologin_idp(): ?stdClass {
        if (!self::is_autologin_allowed()) {
            return null;
        }
        if (self::is_autologin_rate_limited()) {
            return null;
        }
        if (isloggedin() && !isguestuser()) {
            return null;
        }
        if (!saml::has_sp_certificate() || !is_enabled_auth('musaml')) {
            return null;
        }
        // Somebody is trying to log in with a password or another plugin.
        if (!empty($_POST)) {
            return null;
        }

        $idps = idp::get_enabled(self::get_current_tenantid());
        if (count($idps) !== 1) {
            return null;
        }
        $idp = reset($idps);
        if (!$idp->autologin || !self::is_idp_available($idp)) {
            return null;
        }
        return $idp;
    }

    /**
     * May the login page redirect to the identity provider on its own?
     *
     * Once turned off it stays off for the rest of the session, so the user can
     * use the login form or pick another identity provider.
     *
     * @return bool
     */
    public static function is_autologin_allowed(): bool {
        global $SESSION;

        if (optional_param(self::PARAM_AUTOLOGIN, '', PARAM_ALPHA) === self::AUTOLOGIN_OFF) {
            $SESSION->auth_musaml_noautologin = true;
        }
        return empty($SESSION->auth_musaml_noautologin);
    }

    /**
     * Decide which user a validated response belongs to.
     *
     * Runs where the response arrives, without a session, so it may create or map a user
     * but never logs anybody in. Every refusal ends in fail().
     *
     * @param stdClass $idp
     * @param array $bag attribute bag
     * @return stdClass user record
     * @throws moodle_exception when nobody may log in with this response
     */
    public static function authenticate(stdClass $idp, array $bag): stdClass {
        $guid = self::get_guid($bag, $idp);
        if ($guid === null) {
            self::fail($idp, 'error_noguid', $idp->mapattr);
        }

        $user = self::resolve_user($idp, $guid, $bag);
        if (!$user) {
            self::fail($idp, 'error_nomapping', $guid);
        }
        if ($user->deleted) {
            self::fail($idp, 'error_nomapping', $guid, $user->username);
        }
        if ($user->suspended) {
            self::fail($idp, 'error_suspended', null, $user->username);
        }
        if ($user->auth !== 'musaml') {
            // The nologin plugin is always enabled and exists to stop logins, honour that.
            $mapping = mapping::fetch_by_guid($idp->id, $guid);
            $usable = $user->auth !== 'nologin' && is_enabled_auth($user->auth);
            if (!$mapping || !$mapping->allowotherauth || !$usable) {
                self::fail($idp, 'error_otherauth', $user->auth, $user->username);
            }
        }

        return $user;
    }

    /**
     * Log the user in, this needs a session so it runs after the redirect.
     *
     * @param stdClass $idp
     * @param stdClass $user
     * @param array $bag attribute bag
     * @param array $samlsession keys nameid, nameidformat, sessionindex
     * @param string $wantsurl
     * @return url where to send the user next
     */
    public static function finish(
        stdClass $idp,
        stdClass $user,
        array $bag,
        array $samlsession,
        string $wantsurl
    ): url {
        global $SESSION, $CFG, $USER;

        if ($user->auth === 'musaml') {
            // Users kept on another authentication method are owned locally, their fields
            // are not locked either, so the identity provider does not overwrite them.
            attribute::sync_user($idp, $user, $bag, attribute::SYNC_ONLOGIN);
        }

        require_once($CFG->dirroot . '/login/lib.php');

        if (isloggedin() && $USER->id != $user->id) {
            // Somebody else is logged in here, drop their session data instead of inheriting it.
            require_logout();
        }

        $user = get_complete_user_data('id', $user->id, null, true);
        complete_user_login($user, ['auth_musaml_idpid' => $idp->id]);
        unset($SESSION->auth_musaml_noautologin);
        self::clear_autologin_counter();
        $SESSION->auth_musaml_session = [
            'idpid' => $idp->id,
            'nameid' => $samlsession['nameid'] ?? null,
            'nameidformat' => $samlsession['nameidformat'] ?? null,
            'sessionindex' => $samlsession['sessionindex'] ?? null,
        ];
        saml::log('user ' . $user->id . ' logged in via IDP ' . $idp->id);

        if ($wantsurl !== '') {
            // PARAM_LOCALURL keeps absolute URLs of this site, only relative ones need the prefix.
            $SESSION->wantsurl = preg_match('#^https?://#i', $wantsurl) ? $wantsurl : $CFG->wwwroot . $wantsurl;
        }
        return new url(core_login_get_return_url());
    }

    /**
     * User for the identity provider account, null when there is none.
     *
     * An existing mapping wins. Without one the IDP may map an existing user
     * automatically or create a new one, both are optional and deliberately strict.
     *
     * @param stdClass $idp
     * @param string $guid
     * @param array $bag
     * @return stdClass|null
     */
    public static function resolve_user(stdClass $idp, string $guid, array $bag): ?stdClass {
        global $DB;

        $mapping = mapping::fetch_by_guid($idp->id, $guid);
        if ($mapping) {
            if (!mapping::is_user_allowed_for_idp($idp, $mapping->userid)) {
                saml::log('mapping of user ' . $mapping->userid . ' ignored, not a member of the tenant of IDP ' . $idp->id);
                return null;
            }
            $user = $DB->get_record('user', ['id' => $mapping->userid]);
            return $user ?: null;
        }

        if ($idp->automap) {
            $user = self::find_automap_user($idp, $bag);
            if ($user) {
                mapping::create((object)[
                    'idpid' => $idp->id,
                    'userid' => $user->id,
                    'guid' => $guid,
                    'automapped' => 1,
                ]);
                saml::log('user ' . $user->id . ' mapped automatically to ' . $guid . ' of IDP ' . $idp->id);
                return $user;
            }
        }

        if ($idp->autocreate) {
            $user = self::create_user($idp, $guid, $bag);
            saml::log('user ' . $user->id . ' created for ' . $guid . ' of IDP ' . $idp->id);
            return $user;
        }

        return null;
    }

    /**
     * Existing user matching all attributes flagged for automatic mapping.
     *
     * Only unmapped users using this plugin are considered and the match must be
     * unambiguous, anything else is a login failure the admin has to resolve.
     * Site administrators are never mapped automatically, they are mapped by hand.
     *
     * @param stdClass $idp
     * @param array $bag
     * @return stdClass|null
     */
    public static function find_automap_user(stdClass $idp, array $bag): ?stdClass {
        global $DB, $CFG;

        $attributes = attribute::get_usermapping_for_idp($idp->id);
        if (!$attributes) {
            return null;
        }

        $wheres = [
            'u.deleted = 0',
            'u.auth = :auth',
            'NOT EXISTS (SELECT 1 FROM {auth_musaml_user} m WHERE m.userid = u.id)',
        ];
        $params = ['auth' => 'musaml'];
        $admins = array_filter(array_map('intval', explode(',', (string)$CFG->siteadmins)));
        if ($admins) {
            [$notadmin, $adminparams] = $DB->get_in_or_equal($admins, SQL_PARAMS_NAMED, 'admin', false);
            $wheres[] = "u.id $notadmin";
            $params += $adminparams;
        }
        $joins = '';
        $i = 0;

        foreach ($attributes as $attribute) {
            $value = attribute::get_value($attribute, $bag, $idp);
            if ($value === null) {
                // A missing value cannot identify anybody.
                return null;
            }
            $i++;
            if (userfield::is_profile_field($attribute->userfield)) {
                $shortname = userfield::get_profile_shortname($attribute->userfield);
                $joins .= " JOIN {user_info_data} d$i ON d$i.userid = u.id
                            JOIN {user_info_field} f$i ON f$i.id = d$i.fieldid AND f$i.shortname = :shortname$i ";
                $wheres[] = $DB->sql_equal("d$i.data", ":value$i", false);
                $params["shortname$i"] = $shortname;
                $params["value$i"] = $value;
            } else {
                $wheres[] = $DB->sql_equal("u.{$attribute->userfield}", ":value$i", false);
                $params["value$i"] = $value;
            }
        }

        if ($idp->tenantid && \tool_mulib\local\mulib::is_mutenancy_active()) {
            $wheres[] = 'u.tenantid = :tenantid';
            $params['tenantid'] = $idp->tenantid;
        }

        $sql = "SELECT u.* FROM {user} u $joins WHERE " . implode(' AND ', $wheres);
        $users = $DB->get_records_sql($sql, $params, 0, 2);
        if (count($users) !== 1) {
            if ($users) {
                saml::log('automatic mapping is ambiguous for IDP ' . $idp->id);
            }
            return null;
        }
        return reset($users);
    }

    /**
     * Create a new user account for the identity provider account.
     *
     * @param stdClass $idp
     * @param string $guid
     * @param array $bag
     * @return stdClass
     */
    public static function create_user(stdClass $idp, string $guid, array $bag): stdClass {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/user/profile/lib.php');

        $values = attribute::get_values($idp, $bag, attribute::SYNC_ONCREATE);
        foreach (userfield::get_required_fields() as $field) {
            if (empty($values[$field])) {
                self::fail($idp, 'error_createmissing', $field);
            }
        }
        if ($values['username'] !== \core\user::clean_field($values['username'], 'username')) {
            self::fail($idp, 'error_createusername', $values['username']);
        }
        if ($DB->record_exists('user', ['username' => $values['username'], 'mnethostid' => $CFG->mnet_localhost_id])) {
            self::fail($idp, 'error_createusername', $values['username']);
        }
        if (!validate_email($values['email']) || email_is_not_allowed($values['email'])) {
            self::fail($idp, 'error_createemail', $values['email']);
        }
        // Duplicate emails are refused even when the site allows them, an account created
        // here must be identifiable by its email.
        $select = 'LOWER(email) = LOWER(:email) AND mnethostid = :mnethostid AND deleted = 0';
        $params = ['email' => $values['email'], 'mnethostid' => $CFG->mnet_localhost_id];
        if ($DB->record_exists_select('user', $select, $params)) {
            self::fail($idp, 'error_createemail', $values['email']);
        }

        $new = new stdClass();
        $new->auth = 'musaml';
        $new->confirmed = 1;
        $new->mnethostid = $CFG->mnet_localhost_id;
        $new->policyagreed = 0;
        foreach ($values as $field => $value) {
            if (!userfield::is_profile_field($field)) {
                $new->$field = $value;
            }
        }
        if ($idp->tenantid && \tool_mulib\local\mulib::is_mutenancy_active()) {
            $new->tenantid = $idp->tenantid;
        }

        $trans = $DB->start_delegated_transaction();
        $new->id = \core\user::create_user($new, false, false);
        $custom = array_filter($values, fn($field) => userfield::is_profile_field($field), ARRAY_FILTER_USE_KEY);
        if ($custom) {
            $data = [];
            foreach ($custom as $field => $value) {
                $data['profile_field_' . userfield::get_profile_shortname($field)] = $value;
            }
            $data['id'] = $new->id;
            profile_save_data((object)$data);
        }
        mapping::create((object)['idpid' => $idp->id, 'userid' => $new->id, 'guid' => $guid]);
        $trans->allow_commit();

        $user = $DB->get_record('user', ['id' => $new->id], '*', MUST_EXIST);
        \core\event\user_created::create_from_userid($user->id)->trigger();
        return $user;
    }

    /**
     * Details of the identity provider session, if the user arrived through SAML.
     *
     * @return array|null keys: idpid, nameid, nameidformat, sessionindex
     */
    public static function get_session(): ?array {
        global $SESSION;

        $session = $SESSION->auth_musaml_session ?? null;
        if (!is_array($session) || empty($session['idpid'])) {
            return null;
        }
        return $session;
    }

    /**
     * Start single logout at the identity provider, returns the URL to send the user to.
     *
     * Returns null when the identity provider has no logout service or is gone, the
     * local logout always happens either way.
     *
     * @return string|null
     */
    public static function get_logout_url(): ?string {
        global $CFG;

        $session = self::get_session();
        if (!$session) {
            return null;
        }
        $idp = idp::fetch($session['idpid']);
        if (!$idp || !$idp->logouturl) {
            return null;
        }
        $providerclass = provider::get_class($idp->provider);
        if (!$providerclass::supports_slo()) {
            return null;
        }

        try {
            $auth = saml::create_auth($idp);
            // The library would build a nonsense return address from the current script.
            return $auth->logout(
                $CFG->wwwroot . '/',
                [],
                $session['nameid'] ?? null,
                $session['sessionindex'] ?? null,
                true,
                $session['nameidformat'] ?? null
            );
        } catch (\Throwable $e) {
            // Logging out locally matters more than telling the identity provider.
            saml::log('cannot build logout request for IDP ' . $idp->id . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Where to send the user after a local logout.
     *
     * Without single logout the identity provider still knows the visitor, so with
     * automatic login they would be signed straight back in. Sending them to the
     * login page with the redirect turned off leaves them logged out, as they asked.
     *
     * @return string|null null keeps the default logout target
     */
    public static function get_logout_redirect(): ?string {
        $session = self::get_session();
        if (!$session) {
            return null;
        }
        $idp = idp::fetch($session['idpid']);
        if (!$idp || !$idp->autologin) {
            return null;
        }
        return self::get_retry_url();
    }

    /**
     * Handle a logout request the identity provider started.
     *
     * The request must be signed, the library checks a signature only when there is one,
     * unless all messages including login responses must be signed. The sessions end only
     * when the request names the user of the SAML session in this browser, a signed
     * request for somebody else must not log out whoever opens it.
     *
     * @param stdClass $idp
     * @return string|null URL to redirect to, null when the library answered already
     * @throws moodle_exception when the message is not valid
     */
    public static function process_logout(stdClass $idp): ?string {
        $auth = saml::create_auth($idp);

        if (!isset($_GET['Signature'])) {
            saml::log('unsigned logout request rejected for IDP ' . $idp->id);
            throw new moodle_exception('error_logout', 'auth_musaml', '', 'unsigned logout request');
        }
        $nameid = self::get_logout_request_nameid($auth);
        $endsession = function () use ($idp, $nameid): void {
            $session = self::get_session();
            if (!$session || $session['idpid'] != $idp->id || $nameid === null || $nameid !== $session['nameid']) {
                saml::log('logout request of IDP ' . $idp->id . ' is not for the user of this session');
                return;
            }
            self::kill_idp_sessions();
        };

        try {
            // The library reports malformed XML with a PHP warning before it throws.
            $url = @$auth->processSLO(false, null, false, $endsession, true);
        } catch (\Throwable $e) {
            saml::log('logout message rejected for IDP ' . $idp->id . ': ' . $e->getMessage());
            throw new moodle_exception('error_logout', 'auth_musaml', '', $e->getMessage());
        }

        if ($auth->getErrors()) {
            $reason = $auth->getLastErrorReason() ?? implode(', ', $auth->getErrors());
            saml::log('logout message rejected for IDP ' . $idp->id . ': ' . $reason);
            throw new moodle_exception('error_logout', 'auth_musaml', '', $reason);
        }
        return $url ?: null;
    }

    /**
     * Identity provider that issued a logout response, found by its issuer.
     *
     * @param string $message SAMLResponse parameter of either binding
     * @return stdClass|null
     */
    public static function get_logout_response_idp(string $message): ?stdClass {
        $dom = self::load_message($message);
        if (!$dom) {
            return null;
        }
        $issuer = \OneLogin\Saml2\Utils::query($dom, '/samlp:LogoutResponse/saml:Issuer')->item(0);
        if (!$issuer) {
            return null;
        }
        return idp::fetch_by_entityid(trim($issuer->textContent));
    }

    /**
     * NameID of the logout request in the query string, null when there is none.
     *
     * @param \OneLogin\Saml2\Auth $auth
     * @return string|null
     */
    private static function get_logout_request_nameid(\OneLogin\Saml2\Auth $auth): ?string {
        $message = $_GET['SAMLRequest'] ?? null;
        $dom = is_string($message) ? self::load_message($message) : null;
        if (!$dom) {
            return null;
        }
        try {
            return (string)@\OneLogin\Saml2\LogoutRequest::getNameId($dom, $auth->getSettings()->getSPkey());
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Handle the identity provider answer to our logout request.
     *
     * @param stdClass $idp
     * @param string $message SAMLResponse parameter
     * @param bool $redirectbinding true when the message came in the query string
     * @throws moodle_exception when the message is not valid or the identity provider refused the logout
     */
    public static function process_logout_response(stdClass $idp, string $message, bool $redirectbinding): void {
        $auth = saml::create_auth($idp);
        $settings = $auth->getSettings();

        try {
            if ($redirectbinding && !isset($_GET['Signature'])) {
                throw new \RuntimeException('unsigned logout response');
            }
            $response = new \OneLogin\Saml2\LogoutResponse($settings, $message);
            if (!@$response->isValid(null, $redirectbinding)) {
                throw new \RuntimeException((string)$response->getError());
            }
            if (!$redirectbinding) {
                self::validate_post_signature($settings, $response->document);
            }
            $status = $response->getStatus();
        } catch (\Throwable $e) {
            saml::log('logout response rejected for IDP ' . $idp->id . ': ' . $e->getMessage());
            throw new moodle_exception('error_logout', 'auth_musaml', '', $e->getMessage());
        }

        if ($status !== \OneLogin\Saml2\Constants::STATUS_SUCCESS) {
            saml::log('logout refused by IDP ' . $idp->id . ': ' . $status);
            $short = substr((string)$status, strrpos((string)$status, ':') + 1);
            throw new moodle_exception('error_logout_idp', 'auth_musaml', '', $short);
        }

        self::kill_idp_sessions();
    }

    /**
     * Verify the XML signature of a logout response sent with the POST binding.
     *
     * @param \OneLogin\Saml2\Settings $settings
     * @param \DOMDocument $document
     */
    private static function validate_post_signature(\OneLogin\Saml2\Settings $settings, \DOMDocument $document): void {
        $xpath = '/samlp:LogoutResponse/ds:Signature';
        if (!\OneLogin\Saml2\Utils::query($document, $xpath)->length) {
            throw new \RuntimeException('The logout response is not signed');
        }
        $idpdata = $settings->getIdPData();
        $certs = $idpdata['x509certMulti']['signing'] ?? null;
        $valid = \OneLogin\Saml2\Utils::validateSign(
            $document,
            $idpdata['x509cert'] ?? null,
            $idpdata['certFingerprint'] ?? null,
            $idpdata['certFingerprintAlgorithm'] ?? 'sha1',
            $xpath,
            $certs
        );
        if (!$valid) {
            throw new \RuntimeException('Signature validation failed');
        }
    }

    /**
     * Parse a SAML message of either binding, nothing is verified here.
     *
     * @param string $message base64, deflated for the redirect binding
     * @return \DOMDocument|null
     */
    private static function load_message(string $message): ?\DOMDocument {
        saml::init();

        $decoded = base64_decode($message, true);
        if ($decoded === false || $decoded === '') {
            return null;
        }
        // Compressed data may expand a thousand times, the size is limited before any memory runs out.
        $inflated = @gzinflate($decoded, self::MESSAGE_MAXSIZE);
        $xml = $inflated === false ? $decoded : $inflated;
        try {
            $dom = @\OneLogin\Saml2\Utils::loadXML(new \DOMDocument(), $xml);
        } catch (\Throwable $e) {
            return null;
        }
        return $dom ?: null;
    }

    /**
     * End the Moodle sessions of the user the identity provider is logging out.
     *
     * Called by the library while it processes a logout request.
     */
    public static function kill_idp_sessions(): void {
        global $USER;

        if (isloggedin() && !isguestuser()) {
            $userid = $USER->id;
            \core\session\manager::terminate_current();
            \core\session\manager::destroy_user_sessions($userid);
        }
    }

    /**
     * Record the failure and stop with an error page.
     *
     * @param stdClass $idp
     * @param string $errorcode
     * @param string|null $detail
     * @param string|null $username
     * @return never
     */
    public static function fail(stdClass $idp, string $errorcode, ?string $detail = null, ?string $username = null): never {
        global $CFG;
        require_once($CFG->libdir . '/authlib.php');

        saml::log("login failed for IDP $idp->id: $errorcode " . ($detail ?? '') . ' ' . ($username ?? ''));

        // The plugin event carries the reason, the core event keeps the failed login report complete.
        \auth_musaml\event\login_failed::create_from_idp($idp, $errorcode, $detail)->trigger();

        if ($username !== null) {
            \core\event\user_login_failed::create([
                'other' => ['username' => $username, 'reason' => AUTH_LOGIN_FAILED],
            ])->trigger();
        }
        throw new moodle_exception($errorcode, 'auth_musaml', '', $detail);
    }

    /**
     * Attribute bag used for mapping: assertion attributes, NameID and optional short names.
     *
     * @param array $attributes name => list of values
     * @param string|null $nameid
     * @param stdClass $idp
     * @return array name => list of string values
     */
    public static function build_attribute_bag(array $attributes, ?string $nameid, stdClass $idp): array {
        $bag = [];
        foreach ($attributes as $name => $values) {
            $bag[$name] = array_values(array_map('strval', (array)$values));
        }
        if ($idp->attrsimple) {
            foreach ($attributes as $name => $values) {
                $short = self::get_short_name($name);
                if ($short !== $name && !array_key_exists($short, $bag)) {
                    $bag[$short] = array_values(array_map('strval', (array)$values));
                }
            }
        }
        if ($nameid !== null && $nameid !== '') {
            $bag[provider::NAMEID_ATTRIBUTE] = [$nameid];
        }

        $providerclass = provider::get_class($idp->provider);
        return $providerclass::filter_attributes($bag, $idp);
    }

    /**
     * Last segment of an URI style attribute name.
     *
     * @param string $name
     * @return string
     */
    public static function get_short_name(string $name): string {
        $short = preg_replace('#^.*[/:]#', '', $name);
        return $short === '' ? $name : $short;
    }

    /**
     * Value of the user ID attribute.
     *
     * @param array $bag
     * @param stdClass $idp
     * @return string|null
     */
    public static function get_guid(array $bag, stdClass $idp): ?string {
        $values = $bag[$idp->mapattr] ?? [];
        $values = array_values(array_filter($values, fn($v) => trim((string)$v) !== ''));
        if (count($values) !== 1) {
            return null;
        }
        return trim($values[0]);
    }
}
