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
// phpcs:disable moodle.Files.LineLength.TooLong

namespace tool_muloginas\local;

use stdClass;

/**
 * Incognito Log-in-as utility class.
 *
 * @package    tool_muloginas
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class loginas {
    /** @var int max token lifetime in seconds - short so that it cannot be shared with other people */
    public const LIFETIME = 15;
    /** @var string cookies name - helps keeping track of Incognito sessions */
    public const COOKIE_NAME = 'TOOL_MULOGINAS_INCOGNITO';

    /**
     * Capabilities that must not be gained at system level via log-in-as.
     *
     * Capabilities that are not defined (for example from missing plugins) are ignored.
     */
    public const DANGEROUS_CAPABILITIES = [
        'moodle/site:config',
        'moodle/role:manage',
        'moodle/role:assign',
        'moodle/role:override',
        'moodle/user:create',
        'moodle/user:update',
        'moodle/user:delete',
        'tool/mutenancy:admin',
    ];

    /**
     * Can current user Log-in-as given user?
     *
     * @param stdClass $targetuser
     * @return bool
     */
    public static function can_loginas(stdClass $targetuser): bool {
        global $USER;

        if (!isloggedin() || isguestuser()) {
            return false;
        }

        if (\core\session\manager::is_loggedinas()) {
            return false;
        }

        return self::is_target_allowed($USER, $targetuser);
    }

    /**
     * Is user allowed to log in as target user?
     *
     * Users with the capability only below system level may log in as members
     * of tenants only, tenant members only as members of their own tenant.
     * Nobody except site admins may gain dangerous capabilities at system level.
     *
     * @param stdClass $user real user
     * @param stdClass $targetuser
     * @return bool
     */
    public static function is_target_allowed(stdClass $user, stdClass $targetuser): bool {
        if (!$targetuser->id || isguestuser($targetuser)) {
            return false;
        }
        if ($targetuser->deleted || !$targetuser->confirmed) {
            return false;
        }
        if ($user->deleted || $user->suspended) {
            return false;
        }
        if ($targetuser->id == $user->id || is_siteadmin($targetuser->id)) {
            return false;
        }

        if (!has_capability('tool/muloginas:loginas', \context_user::instance($targetuser->id), $user)) {
            return false;
        }

        if (is_siteadmin($user->id)) {
            return true;
        }

        $syscontext = \context_system::instance();

        if (!has_capability('tool/muloginas:loginas', $syscontext, $user)) {
            if (!\tool_mulib\local\mulib::is_mutenancy_active()) {
                return false;
            }
            $targettenantid = \tool_mutenancy\local\tenancy::get_user_tenantid($targetuser->id);
            if (!$targettenantid) {
                return false;
            }
            $usertenantid = \tool_mutenancy\local\tenancy::get_user_tenantid($user->id);
            if ($usertenantid && $usertenantid != $targettenantid) {
                return false;
            }
        }

        foreach (self::DANGEROUS_CAPABILITIES as $capability) {
            if (!get_capability_info($capability)) {
                continue;
            }
            if (has_capability($capability, $syscontext, $targetuser) && !has_capability($capability, $syscontext, $user)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Create new log-in-as token for new incognito/private window.
     *
     * @param int $targetuserid
     * @return stdClass request record with token
     */
    public static function create_request(int $targetuserid): stdClass {
        global $USER, $DB;

        if (!isloggedin() || isguestuser()) {
            throw new \core\exception\coding_exception('login required');
        }

        if (PHPUNIT_TEST) {
            $sid = 'testsessionid_' . random_string(10);
        } else {
            $sid = session_id();
        }
        if ($sid === false || $sid === '') {
            throw new \core\exception\coding_exception('invalid session');
        }

        $record = new stdClass();
        $record->token = random_string(40);
        $record->userid = $USER->id;
        $record->timecreated = time();
        $record->sid = $sid;
        $record->useragent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $record->targetuserid = $targetuserid;
        $record->id = $DB->insert_record('tool_muloginas_request', $record);

        return $DB->get_record('tool_muloginas_request', ['id' => $record->id], '*', MUST_EXIST);
    }

    /**
     * Is this a valid Log-in-as request token?
     *
     * NOTE: the request is marked as used later in log_in_as().
     *
     * @param string $token
     * @return array|null [target user, request, real user] or null if not valid
     */
    public static function validate_request(string $token): ?array {
        global $DB;

        $now = time();

        if ($token === '') {
            return null;
        }

        $request = $DB->get_record('tool_muloginas_request', ['token' => $token]);
        if (!$request || $request->timeused) {
            return null;
        }

        if ($now - $request->timecreated > self::LIFETIME) {
            return null;
        }

        if (!self::is_unsafe_sso_sharing_enabled()) {
            $useragent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            if ($useragent === '' || $request->useragent !== $useragent) {
                return null;
            }
        }

        $user = $DB->get_record('user', ['id' => $request->userid, 'deleted' => 0]);
        if (!$user) {
            return null;
        }

        $targetuser = $DB->get_record('user', ['id' => $request->targetuserid, 'deleted' => 0]);
        if (!$targetuser) {
            return null;
        }

        if (is_siteadmin($targetuser->id)) {
            // Make sure this is not used to gain admin access no matter what.
            return null;
        }

        // Permissions might have changed since the token was created.
        if (!self::is_target_allowed($user, $targetuser)) {
            return null;
        }

        return [$targetuser, $request, $user];
    }

    /**
     * Is browser fingerprint check disabled?
     *
     * This is intended for developers only, it allows them to open log-in-as links
     * in different browsers or on different computers. It is enabled only when
     * config.php contains: define('TOOL_MULOGINAS_UNSAFE_SSO_SHARING', true);
     *
     * @return bool
     */
    public static function is_unsafe_sso_sharing_enabled(): bool {
        return defined('TOOL_MULOGINAS_UNSAFE_SSO_SHARING') && constant('TOOL_MULOGINAS_UNSAFE_SSO_SHARING') === true;
    }

    /**
     * Log in as real user and then log in as target user in current (Incognito) session.
     *
     * @param stdClass $targetuser
     * @param stdClass $request
     * @param stdClass $user
     * @return void
     */
    public static function log_in_as(stdClass $targetuser, stdClass $request, stdClass $user): void {
        global $USER, $DB, $CFG;
        $targetuserid = $targetuser->id;
        $realuserid = $user->id;

        // Make sure the token cannot be used twice by parallel requests,
        // the update of one row is atomic, the marker tells us which request won.
        $marker = 'claim_' . random_string(20);
        $sql = "UPDATE {tool_muloginas_request}
                   SET timeused = :now, targetsid = :marker
                 WHERE id = :id AND timeused IS NULL";
        $DB->execute($sql, ['now' => time(), 'marker' => $marker, 'id' => $request->id]);
        if ($DB->get_field('tool_muloginas_request', 'targetsid', ['id' => $request->id]) !== $marker) {
            throw new \core\exception\coding_exception('Log-in-as request was already used');
        }

        ignore_user_abort(true);

        try {
            \core\session\manager::set_user($user);
            \core\session\manager::loginas($targetuser->id, \context_system::instance());
        } finally {
            if ($realuserid != $_SESSION['REALUSER']->id || $targetuserid != $USER->id || !$USER->realuser) {
                \core\session\manager::terminate_current();
                throw new \core\exception\coding_exception('Invalid log-in-as state detected');
            }
        }

        if (PHPUNIT_TEST) {
            $sid = 'testsessionid_' . random_string(10);
        } else {
            $sid = session_id();
        }

        $DB->set_field('tool_muloginas_request', 'targetsid', $sid, ['id' => $request->id]);

        if (get_config('tool_muloginas', 'notifytarget')) {
            self::notify_target($targetuser, $user);
        }

        $fullname = fullname($targetuser);
        $message = get_string('loggedinas', 'tool_muloginas', $fullname);

        if (PHPUNIT_TEST) {
            return;
        }

        $cookiesecure = is_moodle_cookie_secure();
        setcookie(self::COOKIE_NAME, '1', time() + DAYSECS, $CFG->sessioncookiepath, $CFG->sessioncookiedomain, $cookiesecure, $CFG->cookiehttponly);

        \core\notification::add($message, \core\output\notification::NOTIFY_SUCCESS);
    }

    /**
     * Do not give log-in-as capability to tenant managers by default.
     *
     * @param \tool_mutenancy\hook\tenant_manager_capabilities $hook
     * @return void
     */
    public static function callback_tenant_manager_capabilities(\tool_mutenancy\hook\tenant_manager_capabilities $hook): void {
        $hook->remove_capability('tool/muloginas:loginas');
    }

    /**
     * Notify target user that somebody logged in as them.
     *
     * @param stdClass $targetuser
     * @param stdClass $realuser
     * @return void
     */
    public static function notify_target(stdClass $targetuser, stdClass $realuser): void {
        global $SITE;

        $oldlang = force_current_language($targetuser->lang);
        try {
            $a = (object)[
                'realuser' => fullname($realuser),
                'site' => format_string($SITE->fullname, true, ['context' => \context_system::instance(), 'escape' => false]),
                'time' => userdate(time(), get_string('strftimedatetime', 'langconfig'), \core_date::get_user_timezone($targetuser)),
            ];
            $subject = get_string('notification_subject', 'tool_muloginas', $a);
            $body = get_string('notification_body', 'tool_muloginas', $a);
        } finally {
            force_current_language($oldlang);
        }

        $message = new \core\message\message();
        $message->component = 'tool_muloginas';
        $message->name = 'loginas_notification';
        $message->userfrom = \core_user::get_noreply_user();
        $message->userto = $targetuser;
        $message->subject = $subject;
        $message->fullmessage = $body;
        $message->fullmessageformat = FORMAT_PLAIN;
        $message->fullmessagehtml = '<p>' . s($body) . '</p>';
        $message->smallmessage = $body;
        $message->notification = 1;

        message_send($message);
    }

    /**
     * Log out observer.
     *
     * @param \core\event\user_loggedout $event
     * @return void
     */
    public static function user_loggedout(\core\event\user_loggedout $event): void {
        global $DB;

        if (empty($event->other['sessionid'])) {
            return;
        }

        $sid = $event->other['sessionid'];
        $userid = $event->objectid;

        // End all log-in-as sessions of logged-out user.

        if ($DB->record_exists('tool_muloginas_request', ['userid' => $userid, 'sid' => $sid])) {
            $select = "userid = :userid AND sid = :sid AND targetsid IS NOT NULL";
            $sessions = $DB->get_records_select('tool_muloginas_request', $select, ['sid' => $sid, 'userid' => $userid]);
            foreach ($sessions as $session) {
                \core\session\manager::destroy($session->targetsid);
            }
            $DB->delete_records('tool_muloginas_request', ['sid' => $sid, 'userid' => $userid]);
        }

        if (empty($_COOKIE[self::COOKIE_NAME])) {
            return;
        }

        // Terminate log-in-as session.

        if (!$DB->record_exists('tool_muloginas_request', ['targetsid' => $sid, 'targetuserid' => $userid])) {
            return;
        }

        // The event is triggered before the session is terminated in require_logout(),
        // the finally block there is not executed after redirect, so terminate the session here.
        \core\session\manager::terminate_current();

        // Keep track of session id so that we can reuse the Incognito session if they do not close all windows.
        $DB->set_field('tool_muloginas_request', 'targetsid', session_id(), ['targetsid' => $sid, 'targetuserid' => $userid]);

        // The session is closed now, so show the info on a separate page.
        redirect(new \moodle_url('/admin/tool/muloginas/loggedout.php'));
    }

    /**
     * User deletion observer.
     *
     * @param \core\event\user_deleted $event
     * @return void
     */
    public static function user_deleted(\core\event\user_deleted $event): void {
        global $DB;

        $userid = $event->objectid;

        if ($DB->record_exists('tool_muloginas_request', ['userid' => $userid])) {
            $select = "userid = :userid AND targetsid IS NOT NULL AND timeused > :cutoff";
            $params = ['userid' => $userid, 'cutoff' => time() - DAYSECS];
            $sessions = $DB->get_records_select('tool_muloginas_request', $select, $params);
            foreach ($sessions as $session) {
                \core\session\manager::destroy($session->targetsid);
            }
            $DB->delete_records('tool_muloginas_request', ['userid' => $userid]);
        }

        if ($DB->record_exists('tool_muloginas_request', ['targetuserid' => $userid])) {
            $select = "targetuserid = :targetuserid AND targetsid IS NOT NULL AND timeused > :cutoff";
            $params = ['targetuserid' => $userid, 'cutoff' => time() - DAYSECS];
            $sessions = $DB->get_records_select('tool_muloginas_request', $select, $params);
            foreach ($sessions as $session) {
                \core\session\manager::destroy($session->targetsid);
            }
            $DB->delete_records('tool_muloginas_request', ['targetuserid' => $userid]);
        }
    }

    /**
     * Old data purging.
     */
    public static function cron_cleanup(): void {
        global $DB;

        // Delete expired unused tokens.
        $select = "timecreated < :cutoff AND timeused IS NULL";
        $params = ['cutoff' => time() - HOURSECS];
        $DB->delete_records_select('tool_muloginas_request', $select, $params);

        // Terminate sessions that are more than a day old.
        $select = "targetsid IS NOT NULL AND timeused < :cutoff ";
        $params = ['cutoff' => time() - DAYSECS];
        $rs = $DB->get_recordset_select('tool_muloginas_request', $select, $params);
        foreach ($rs as $session) {
            \core\session\manager::destroy($session->targetsid);
            $DB->delete_records('tool_muloginas_request', ['id' => $session->id]);
        }
        $rs->close();

        // Delete records of very old used tokens without sessions.
        $select = "timeused < :cutoff";
        $params = ['cutoff' => time() - DAYSECS * 3];
        $DB->delete_records_select('tool_muloginas_request', $select, $params);
    }
}
