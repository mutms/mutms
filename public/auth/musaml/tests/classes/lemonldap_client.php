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
 * LemonLDAP::NG SAML2 IdP test instance client.
 *
 * The user exists beforehand and the IdP must know the metadata of this test site, see
 * docs/providers/lemonldap.md. The portal keeps a copy of the metadata, refreshed by the
 * mpd service every second, so a new certificate needs wait_for_sp_metadata(). Required
 * constants in config.php:
 *   TEST_AUTH_MUSAML_LEMONLDAP_URL       URL of the portal
 *   TEST_AUTH_MUSAML_LEMONLDAP_USERNAME  username of an existing user
 *   TEST_AUTH_MUSAML_LEMONLDAP_PASSWORD  password of that user
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class lemonldap_client {
    /**
     * Are all constants defined?
     *
     * @return bool
     */
    public static function is_available(): bool {
        return defined('TEST_AUTH_MUSAML_LEMONLDAP_URL') && defined('TEST_AUTH_MUSAML_LEMONLDAP_USERNAME')
            && defined('TEST_AUTH_MUSAML_LEMONLDAP_PASSWORD');
    }

    /**
     * IDP metadata URL, the default entity ID of the portal.
     *
     * @return string
     */
    public static function get_metadata_url(): string {
        return rtrim(TEST_AUTH_MUSAML_LEMONLDAP_URL, '/') . '/saml/metadata';
    }

    /**
     * Logout URL of the portal, it ends the sessions of all service providers in iframes.
     *
     * @return string
     */
    public static function get_logout_url(): string {
        return rtrim(TEST_AUTH_MUSAML_LEMONLDAP_URL, '/') . '/?logout=1';
    }

    /**
     * Wait until the portal accepts a login request signed with the current certificate
     * of this site.
     *
     * The portal checks the signature only after the password, so this logs in the test
     * user with curl and waits for the SAML response.
     *
     * @param \stdClass $idp
     */
    public static function wait_for_sp_metadata(\stdClass $idp): void {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');

        for ($i = 0; $i < 40; $i++) {
            $curl = new \curl(['ignoresecurity' => true, 'cookie' => make_request_directory() . '/cookies']);
            $options = ['CURLOPT_FOLLOWLOCATION' => true];
            $body = (string)$curl->get(\auth_musaml\local\login::start($idp), [], $options);
            $post = [
                'user' => TEST_AUTH_MUSAML_LEMONLDAP_USERNAME,
                'password' => TEST_AUTH_MUSAML_LEMONLDAP_PASSWORD,
            ];
            if (preg_match('#<form[^>]*id="lform".*?</form>#s', $body, $form)) {
                $pattern = '#<input type="hidden"[^>]*name="([^"]+)"(?:[^>]*value="([^"]*)")?#';
                preg_match_all($pattern, $form[0], $hidden, PREG_SET_ORDER);
                foreach ($hidden as $field) {
                    $post[$field[1]] = html_entity_decode($field[2] ?? '');
                }
                $body = (string)$curl->post($curl->get_info()['url'], $post, $options);
                if (str_contains($body, 'name="SAMLResponse"')) {
                    return;
                }
            }
            usleep(500000);
        }
        throw new \coding_exception('LemonLDAP::NG did not pick up the metadata of this site');
    }
}
