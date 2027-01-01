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
 * Authgear test instance client.
 *
 * Authgear keeps its SAML service providers in the project configuration, which tests
 * cannot reach, so the service provider and the user are set up before the tests run, see
 * docs/providers/authgear.md. Required constants in config.php:
 *   TEST_AUTH_MUSAML_AUTHGEAR_URL       base URL of the instance
 *   TEST_AUTH_MUSAML_AUTHGEAR_CLIENTID  client ID of the service provider of this test site
 *   TEST_AUTH_MUSAML_AUTHGEAR_USERNAME  email address of an existing user
 *   TEST_AUTH_MUSAML_AUTHGEAR_PASSWORD  password of that user
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class authgear_client {
    /**
     * Are all constants defined?
     *
     * @return bool
     */
    public static function is_available(): bool {
        return defined('TEST_AUTH_MUSAML_AUTHGEAR_URL') && defined('TEST_AUTH_MUSAML_AUTHGEAR_CLIENTID')
            && defined('TEST_AUTH_MUSAML_AUTHGEAR_USERNAME') && defined('TEST_AUTH_MUSAML_AUTHGEAR_PASSWORD');
    }

    /**
     * IDP metadata URL of the test service provider.
     *
     * @return string
     */
    public static function get_metadata_url(): string {
        return rtrim(TEST_AUTH_MUSAML_AUTHGEAR_URL, '/') . '/saml2/metadata/' . TEST_AUTH_MUSAML_AUTHGEAR_CLIENTID;
    }

    /**
     * Logout page of Authgear, it ends the session and sends logout requests to service providers.
     *
     * @return string
     */
    public static function get_logout_url(): string {
        return rtrim(TEST_AUTH_MUSAML_AUTHGEAR_URL, '/') . '/logout';
    }
}
