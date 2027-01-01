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
 * authentik test instance client.
 *
 * Required constants in config.php:
 *   TEST_AUTH_MUSAML_AUTHENTIK_URL    base URL of the instance
 *   TEST_AUTH_MUSAML_AUTHENTIK_TOKEN  API token of an admin
 *
 * Every test site gets its own SAML provider and application named after the database
 * name and prefix, created from the service provider metadata like in the admin UI, with
 * the built-in property mappings only. The test user is shared.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class authentik_client {
    /** @var string username of the test user */
    public const TEST_USERNAME = 'musamltester';

    /** @var string password of the test user */
    public const TEST_PASSWORD = 'Test-User-Pass1!';

    /** @var string full name of the test user, authentik sends no separate names */
    public const TEST_NAME = 'Authentik Tester';

    /**
     * Are all constants defined?
     *
     * @return bool
     */
    public static function is_available(): bool {
        return defined('TEST_AUTH_MUSAML_AUTHENTIK_URL') && defined('TEST_AUTH_MUSAML_AUTHENTIK_TOKEN');
    }

    /**
     * Application slug unique to this test site.
     *
     * @return string
     */
    public static function get_slug(): string {
        global $CFG;
        return preg_replace('/[^a-z0-9_-]/', '_', strtolower($CFG->dbname . '_' . $CFG->prefix));
    }

    /**
     * Logout flow of authentik, it ends the session and sends logout requests to service providers.
     *
     * @return string
     */
    public static function get_logout_url(): string {
        return rtrim(TEST_AUTH_MUSAML_AUTHENTIK_URL, '/') . '/if/flow/default-invalidation-flow/';
    }

    /**
     * Replace the provider and application of this test site and make sure the test user exists.
     *
     * The provider is replaced on every call because test sites regenerate the SP certificate.
     *
     * @return string IDP metadata URL
     */
    public static function ensure_saml_app(): string {
        global $CFG;
        $slug = self::get_slug();
        // Every Moodle uses the same wwwroot under PHPUnit, the entity ID keeps sites apart.
        set_config('sp_entityid', $CFG->wwwroot . '/auth/musaml/metadata.php?site=' . $slug, 'auth_musaml');
        $spmetadataxml = \auth_musaml\local\saml::get_sp_metadata();

        foreach (self::call('GET', 'core/applications/?slug=' . $slug)['results'] as $app) {
            self::call('DELETE', 'core/applications/' . $app['slug'] . '/');
        }
        foreach (self::call('GET', 'providers/saml/?name=' . rawurlencode($slug))['results'] as $provider) {
            self::call('DELETE', 'providers/saml/' . $provider['pk'] . '/');
        }
        // The import stores the certificates of the metadata under names a new import needs.
        foreach (['Signing', 'Encryption'] as $kind) {
            $name = "Provider $slug - SAML $kind Certificate";
            foreach (self::call('GET', 'crypto/certificatekeypairs/?name=' . rawurlencode($name))['results'] as $pair) {
                self::call('DELETE', 'crypto/certificatekeypairs/' . $pair['pk'] . '/');
            }
        }

        self::call('POST', 'providers/saml/import_metadata/', [
            'name' => $slug,
            'authorization_flow' => self::get_flow('default-provider-authorization-implicit-consent'),
            // The full invalidation flow ends the authentik session too.
            'invalidation_flow' => self::get_flow('default-invalidation-flow'),
            'file' => new \CURLStringFile($spmetadataxml, 'metadata.xml', 'application/xml'),
        ]);
        $provider = self::call('GET', 'providers/saml/?name=' . rawurlencode($slug))['results'][0]['pk'];
        // Native logout sends the browser back, php-saml requires signed logout messages.
        self::call('PATCH', "providers/saml/$provider/", [
            'logout_method' => 'frontchannel_native',
            'sign_logout_request' => true,
            'sign_logout_response' => true,
        ]);
        self::call('POST', 'core/applications/', ['name' => $slug, 'slug' => $slug, 'provider' => $provider]);

        self::ensure_test_user();
        // The application URL redirects to this one, and the plugin refuses redirects.
        return rtrim(TEST_AUTH_MUSAML_AUTHENTIK_URL, '/') . "/api/v3/providers/saml/$provider/metadata/?download";
    }

    /**
     * Make sure the test user exists with a known password.
     */
    public static function ensure_test_user(): void {
        $users = self::call('GET', 'core/users/?username=' . self::TEST_USERNAME)['results'];
        if ($users) {
            $pk = $users[0]['pk'];
        } else {
            $pk = self::call('POST', 'core/users/', [
                'username' => self::TEST_USERNAME,
                'email' => self::TEST_USERNAME . '@example.net',
                'name' => self::TEST_NAME,
                'is_active' => true,
            ])['pk'];
        }
        self::call('POST', "core/users/$pk/set_password/", ['password' => self::TEST_PASSWORD]);
    }

    /**
     * Primary key of a flow.
     *
     * @param string $slug
     * @return string
     */
    private static function get_flow(string $slug): string {
        return self::call('GET', 'flows/instances/?slug=' . $slug)['results'][0]['pk'];
    }

    /**
     * API call.
     *
     * @param string $method
     * @param string $path after /api/v3/
     * @param array|null $data JSON body, or multipart fields when one of them is a file
     * @return array decoded response, empty for no content
     */
    private static function call(string $method, string $path, ?array $data = null): array {
        $url = rtrim(TEST_AUTH_MUSAML_AUTHENTIK_URL, '/') . '/api/v3/' . $path;
        $headers = ['Authorization: Bearer ' . TEST_AUTH_MUSAML_AUTHENTIK_TOKEN];
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_TIMEOUT => 30,
        ]);
        if ($data !== null) {
            $multipart = (bool)array_filter($data, fn($value) => $value instanceof \CURLStringFile);
            if (!$multipart) {
                $headers[] = 'Content-Type: application/json';
                $data = json_encode($data);
            }
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = (string)curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($status >= 400 || $status === 0) {
            throw new \RuntimeException("authentik $method $path failed with $status: $response");
        }
        return $response === '' ? [] : (array)json_decode($response, true);
    }
}
