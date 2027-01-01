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
 * Shibboleth IdP test instance client.
 *
 * A Shibboleth IdP has no API, the user exists beforehand and the IdP must know the
 * metadata of this test site, see docs/providers/shibboleth.md. Required constants in
 * config.php:
 *   TEST_AUTH_MUSAML_SHIBBOLETH_URL       base URL of the IdP, without /idp
 *   TEST_AUTH_MUSAML_SHIBBOLETH_USERNAME  username of an existing user
 *   TEST_AUTH_MUSAML_SHIBBOLETH_PASSWORD  password of that user
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class shibboleth_client {
    /**
     * Are all constants defined?
     *
     * @return bool
     */
    public static function is_available(): bool {
        return defined('TEST_AUTH_MUSAML_SHIBBOLETH_URL') && defined('TEST_AUTH_MUSAML_SHIBBOLETH_USERNAME')
            && defined('TEST_AUTH_MUSAML_SHIBBOLETH_PASSWORD');
    }

    /**
     * IDP metadata URL, the default entity ID of Shibboleth.
     *
     * @return string
     */
    public static function get_metadata_url(): string {
        return rtrim(TEST_AUTH_MUSAML_SHIBBOLETH_URL, '/') . '/idp/shibboleth';
    }

    /**
     * Logout page of the IdP, it offers to end the sessions of all service providers.
     *
     * @return string
     */
    public static function get_logout_url(): string {
        return rtrim(TEST_AUTH_MUSAML_SHIBBOLETH_URL, '/') . '/idp/profile/Logout';
    }
}
