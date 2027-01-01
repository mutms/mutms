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

namespace auth_musaml\local\provider;

use auth_musaml\local\attribute;
use stdClass;

/**
 * Casdoor, the open source identity server of the Casbin project.
 *
 * Casdoor sends the username, the email address and the display name only, its SAML
 * attribute values cannot name the first and last name of a user. The class splits the
 * display name into the FIRSTNAME and LASTNAME attributes.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class casdoor extends base {
    /** @var string attribute with the username */
    public const USERNAME = 'Name';
    /** @var string attribute with the email address */
    public const EMAIL = 'Email';
    /** @var string attribute with the display name */
    public const DISPLAYNAME = 'DisplayName';
    /** @var string first word of the display name, added by filter_attributes() */
    public const FIRSTNAME = 'FirstName';
    /** @var string rest of the display name, added by filter_attributes() */
    public const LASTNAME = 'LastName';

    #[\Override]
    public static function detect(array $metadata): bool {
        // The entity ID is the origin of the server only, the SSO URL names the application,
        // the redirect binding at the frontend, the POST binding at the API.
        $pattern = '#^https://[^/]+/(login/saml/authorize|api/saml/redirect)/[^/]+/[^/]+$#';
        return (bool)preg_match($pattern, $metadata['ssourl'] ?? '');
    }

    #[\Override]
    public static function get_form_defaults(array $metadata): array {
        $defaults = parent::get_form_defaults($metadata);
        // The NameID is the username by default, a documented setup makes it the user id.
        $defaults['attributes'] = [
            [self::USERNAME, 'username', attribute::SYNC_ONCREATE, 1],
            [self::EMAIL, 'email', attribute::SYNC_ONLOGIN, 0],
            [self::FIRSTNAME, 'firstname', attribute::SYNC_ONLOGIN, 0],
            [self::LASTNAME, 'lastname', attribute::SYNC_ONLOGIN, 0],
        ];
        return $defaults;
    }

    #[\Override]
    public static function filter_attributes(array $attributes, stdClass $idp): array {
        // Custom SAML attributes of the same names win over the split.
        if (array_key_exists(self::FIRSTNAME, $attributes) || array_key_exists(self::LASTNAME, $attributes)) {
            return $attributes;
        }
        $name = trim((string)($attributes[self::DISPLAYNAME][0] ?? ''));
        if ($name === '') {
            return $attributes;
        }
        // The first word is the first name, the rest the last name, so "Jan van der Berg"
        // keeps his whole last name. A single word is a first name only.
        $parts = preg_split('/\s+/u', $name, 2);
        $attributes[self::FIRSTNAME] = [$parts[0]];
        if (isset($parts[1])) {
            $attributes[self::LASTNAME] = [$parts[1]];
        }
        return $attributes;
    }
}
