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

namespace auth_musaml\tests;

/**
 * Casdoor test instance client.
 *
 * Required constants in config.php:
 *   TEST_AUTH_MUSAML_CASDOOR_URL             base URL of the server
 *   TEST_AUTH_MUSAML_CASDOOR_ADMIN_PASSWORD  password of built-in/admin
 *
 * Every test site gets its own application named after the database name and prefix,
 * set up as docs/providers/casdoor.md says. The test user is shared, it lives in its own
 * organization: users of the built-in organization are administrators.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class casdoor_client {
    /** @var string organization of the test user and the applications */
    public const ORGANIZATION = 'musaml';

    /** @var string username of the test user */
    public const TEST_USERNAME = 'cdtester';

    /** @var string password of the test user */
    public const TEST_PASSWORD = 'Test-User-Pass1!';

    /** @var string display name of the test user, Moodle splits it */
    public const TEST_DISPLAYNAME = 'Casdoor Tester';

    /** @var string|null session cookie of built-in/admin */
    private static ?string $cookie = null;

    /**
     * Are all constants defined?
     *
     * @return bool
     */
    public static function is_available(): bool {
        return defined('TEST_AUTH_MUSAML_CASDOOR_URL') && defined('TEST_AUTH_MUSAML_CASDOOR_ADMIN_PASSWORD');
    }

    /**
     * Application name unique to this test site.
     *
     * @return string
     */
    public static function get_app_name(): string {
        global $CFG;
        return 'musaml_' . preg_replace('/[^a-z0-9_]/', '_', strtolower($CFG->dbname . '_' . $CFG->prefix));
    }

    /**
     * IDP metadata URL of the application of this test site.
     *
     * @return string
     */
    public static function get_metadata_url(): string {
        return rtrim(TEST_AUTH_MUSAML_CASDOOR_URL, '/') . '/api/saml/metadata?application=admin/' . self::get_app_name();
    }

    /**
     * Replace the application of this test site and make sure the test user exists.
     *
     * @return string IDP metadata URL
     */
    public static function ensure_saml_app(): string {
        self::ensure_organization();
        $name = self::get_app_name();
        // New test sites regenerate the SP certificate, so the application is replaced.
        if ($old = self::call('get-application?id=admin/' . $name)) {
            self::call('delete-application', $old);
        }
        // A copy of the built-in application, as the web UI makes them, with the settings
        // docs/providers/casdoor.md asks for.
        $app = self::call('get-application?id=admin/app-built-in');
        unset($app['createdTime'], $app['clientId'], $app['clientSecret'], $app['providers'], $app['organizationObj']);
        self::call('add-application', array_merge($app, [
            'name' => $name,
            'displayName' => $name,
            'organization' => self::ORGANIZATION,
            'enableSignUp' => false,
            'signinMethods' => [['name' => 'Password', 'displayName' => 'Password', 'rule' => 'All']],
            'redirectUris' => [\auth_musaml\local\saml::get_sp_entityid()],
            'samlReplyUrl' => \auth_musaml\local\saml::get_endpoint_url('acs')->out(false),
            'samlSingleLogoutUrl' => \auth_musaml\local\saml::get_endpoint_url('sls')->out(false),
            'samlNameIdTemplate' => '$user.id',
            'samlHashAlgorithm' => 'SHA256',
            'enableSamlC14n10' => true,
            'enableSamlAssertionSignature' => true,
        ]));
        self::ensure_test_user();
        return self::get_metadata_url();
    }

    /**
     * Make sure the organization of the test user exists.
     */
    private static function ensure_organization(): void {
        if (self::call('get-organization?id=admin/' . self::ORGANIZATION)) {
            return;
        }
        $organization = self::call('get-organization?id=admin/built-in');
        $organization['name'] = self::ORGANIZATION;
        $organization['displayName'] = 'auth_musaml tests';
        $organization['defaultApplication'] = '';
        self::call('add-organization', $organization);
    }

    /**
     * Make sure the test user exists, a new one gets the test password.
     */
    public static function ensure_test_user(): void {
        $user = [
            'owner' => self::ORGANIZATION,
            'name' => self::TEST_USERNAME,
            'displayName' => self::TEST_DISPLAYNAME,
            'email' => self::TEST_USERNAME . '@example.com',
            'type' => 'normal-user',
        ];
        $id = self::ORGANIZATION . '/' . self::TEST_USERNAME;
        if (self::call('get-user?id=' . $id)) {
            // Only these columns, Casdoor refuses to set the same password again.
            self::call('update-user?columns=display_name,email&id=' . $id, $user);
        } else {
            self::call('add-user', $user + ['password' => self::TEST_PASSWORD]);
        }
    }

    /**
     * API call as built-in/admin.
     *
     * @param string $path after /api/
     * @param array|null $data JSON body, the call is a POST with one
     * @return mixed the data of the answer
     */
    private static function call(string $path, ?array $data = null): mixed {
        if (self::$cookie === null) {
            self::$cookie = '';
            self::request('login', [
                'application' => 'app-built-in',
                'organization' => 'built-in',
                'username' => 'admin',
                'password' => TEST_AUTH_MUSAML_CASDOOR_ADMIN_PASSWORD,
                'type' => 'login',
                'signinMethod' => 'Password',
            ]);
        }
        return self::request($path, $data);
    }

    /**
     * One API request, keeps the session cookie.
     *
     * @param string $path after /api/
     * @param array|null $data JSON body
     * @return mixed the data of the answer
     */
    private static function request(string $path, ?array $data): mixed {
        $ch = curl_init(rtrim(TEST_AUTH_MUSAML_CASDOOR_URL, '/') . '/api/' . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_COOKIE => (string)self::$cookie,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HEADERFUNCTION => function ($ch, string $header): int {
                if (preg_match('/^Set-Cookie:\s*(casdoor_session_id=[^;]+)/i', $header, $matches)) {
                    self::$cookie = $matches[1];
                }
                return strlen($header);
            },
        ]);
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        $response = (string)curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $answer = json_decode($response, true);
        if ($status !== 200 || !is_array($answer) || ($answer['status'] ?? '') !== 'ok') {
            throw new \RuntimeException("Casdoor API $path failed with $status: " . substr($response, 0, 500));
        }
        return $answer['data'] ?? null;
    }
}
