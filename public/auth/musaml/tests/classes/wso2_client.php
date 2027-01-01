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
 * WSO2 Identity Server test instance client.
 *
 * Required constants in config.php:
 *   TEST_AUTH_MUSAML_WSO2_URL             base URL of the server
 *   TEST_AUTH_MUSAML_WSO2_ADMIN_PASSWORD  password of the admin account
 *
 * Every test site gets its own application named after the database name and prefix,
 * created from the service provider metadata like in the console, then set up as
 * docs/providers/wso2.md says. The test user is shared.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class wso2_client {
    /** @var string username of the test user */
    public const TEST_USERNAME = 'wso2tester';

    /** @var string password of the test user */
    public const TEST_PASSWORD = 'Test-User-Pass1!';

    /** @var string first name of the test user */
    public const TEST_FIRSTNAME = 'WSO2';

    /** @var string last name of the test user */
    public const TEST_LASTNAME = 'Tester';

    /**
     * Are all constants defined?
     *
     * @return bool
     */
    public static function is_available(): bool {
        return defined('TEST_AUTH_MUSAML_WSO2_URL') && defined('TEST_AUTH_MUSAML_WSO2_ADMIN_PASSWORD');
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
     * IDP metadata URL, the same for every application.
     *
     * @return string
     */
    public static function get_metadata_url(): string {
        return rtrim(TEST_AUTH_MUSAML_WSO2_URL, '/') . '/identity/metadata/saml2';
    }

    /**
     * Logout started at the identity provider, it sends a logout request to every service
     * provider of the session.
     *
     * @return string
     */
    public static function get_logout_url(): string {
        return rtrim(TEST_AUTH_MUSAML_WSO2_URL, '/') . '/samlsso?slo=true&spEntityID='
            . rawurlencode(\auth_musaml\local\saml::get_sp_entityid());
    }

    /**
     * Replace the application of this test site and make sure the test user exists.
     *
     * The application is replaced on every call because test sites regenerate the SP
     * certificate.
     *
     * @return string IDP metadata URL
     */
    public static function ensure_saml_app(): string {
        global $CFG;
        $name = self::get_app_name();
        // Issuers must be unique, and every Moodle uses the same wwwroot under PHPUnit.
        set_config('sp_entityid', $CFG->wwwroot . '/auth/musaml/metadata.php?site=' . $name, 'auth_musaml');

        foreach (self::call('GET', 'api/server/v1/applications?filter=name+eq+' . $name)['applications'] ?? [] as $app) {
            self::call('DELETE', 'api/server/v1/applications/' . $app['id']);
        }
        self::call('POST', 'api/server/v1/applications', [
            'name' => $name,
            'inboundProtocolConfiguration' => [
                'saml' => ['metadataFile' => base64_encode(\auth_musaml\local\saml::get_sp_metadata())],
            ],
        ]);
        $id = self::call('GET', 'api/server/v1/applications?filter=name+eq+' . $name)['applications'][0]['id'];

        // The settings docs/providers/wso2.md asks for: attributes, front channel logout.
        $saml = self::call('GET', "api/server/v1/applications/$id/inbound-protocols/saml");
        $saml['attributeProfile']['enabled'] = true;
        $saml['attributeProfile']['alwaysIncludeAttributesInResponse'] = true;
        $saml['singleLogoutProfile']['logoutMethod'] = 'FRONTCHANNEL_HTTP_REDIRECT';
        $saml['singleLogoutProfile']['idpInitiatedSingleLogout']['enabled'] = true;
        unset($saml['enableAssertionQueryProfile']);
        self::call('PUT', "api/server/v1/applications/$id/inbound-protocols/saml", ['manualConfiguration' => $saml]);

        $claims = [];
        foreach (['username', 'emailaddress', 'givenname', 'lastname'] as $claim) {
            $claims[] = ['claim' => ['uri' => 'http://wso2.org/claims/' . $claim], 'mandatory' => false];
        }
        self::call('PATCH', "api/server/v1/applications/$id", [
            'claimConfiguration' => [
                'dialect' => 'LOCAL',
                'requestedClaims' => $claims,
                // The default, a PATCH without it falls back to the username.
                'subject' => ['claim' => ['uri' => 'http://wso2.org/claims/userid']],
            ],
            'advancedConfigurations' => ['skipLoginConsent' => true, 'skipLogoutConsent' => true],
        ]);

        self::ensure_test_user();
        return self::get_metadata_url();
    }

    /**
     * Make sure the test user exists with a known password.
     */
    public static function ensure_test_user(): void {
        $user = [
            'schemas' => ['urn:ietf:params:scim:schemas:core:2.0:User'],
            'userName' => self::TEST_USERNAME,
            'password' => self::TEST_PASSWORD,
            'name' => ['givenName' => self::TEST_FIRSTNAME, 'familyName' => self::TEST_LASTNAME],
            'emails' => [['value' => self::TEST_USERNAME . '@example.net', 'primary' => true]],
        ];
        $users = self::call('GET', 'scim2/Users?filter=userName+eq+' . self::TEST_USERNAME)['Resources'] ?? [];
        if ($users) {
            self::call('PUT', 'scim2/Users/' . $users[0]['id'], $user);
        } else {
            self::call('POST', 'scim2/Users', $user);
        }
    }

    /**
     * REST API call as admin.
     *
     * @param string $method
     * @param string $path after the base URL
     * @param array|null $data JSON body
     * @return array decoded response, empty for no content
     */
    private static function call(string $method, string $path, ?array $data = null): array {
        $url = rtrim(TEST_AUTH_MUSAML_WSO2_URL, '/') . '/' . $path;
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_USERPWD => 'admin:' . TEST_AUTH_MUSAML_WSO2_ADMIN_PASSWORD,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_TIMEOUT => 30,
        ]);
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        $response = (string)curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($status >= 400 || $status === 0) {
            throw new \RuntimeException("WSO2 $method $path failed with $status: $response");
        }
        return $response === '' ? [] : (array)json_decode($response, true);
    }
}
