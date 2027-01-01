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
 * authentik.
 *
 * The built-in SAML property mappings of authentik send the full name only. Unless the
 * site adds its own given name and surname mappings, the class splits the full name.
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class authentik extends base {
    /** @var string attribute with the permanent user id */
    public const UID = 'http://schemas.goauthentik.io/2021/02/saml/uid';
    /** @var string attribute with the username */
    public const USERNAME = 'http://schemas.goauthentik.io/2021/02/saml/username';
    /** @var string attribute with the email address */
    public const EMAIL = 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/emailaddress';
    /** @var string attribute with the full name */
    public const NAME = 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name';
    /** @var string attribute with the given name, from a custom mapping */
    public const GIVENNAME = 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/givenname';
    /** @var string attribute with the surname, from a custom mapping */
    public const SURNAME = 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/surname';

    #[\Override]
    public static function detect(array $metadata): bool {
        // The entity ID may be overridden, the SSO URL of an application may not.
        return (bool)preg_match('#/application/saml/[A-Za-z0-9_-]+/#', $metadata['ssourl'] ?? '');
    }

    #[\Override]
    public static function get_form_defaults(array $metadata): array {
        $defaults = parent::get_form_defaults($metadata);
        $defaults['name'] = 'authentik';
        // The NameID can be replaced by a provider setting, the uid attribute is always the user id.
        $defaults['mapattr'] = self::UID;
        $defaults['attributes'] = [
            [self::USERNAME, 'username', attribute::SYNC_ONCREATE, 1],
            [self::EMAIL, 'email', attribute::SYNC_ONLOGIN, 0],
            [self::GIVENNAME, 'firstname', attribute::SYNC_ONLOGIN, 0],
            [self::SURNAME, 'lastname', attribute::SYNC_ONLOGIN, 0],
        ];
        return $defaults;
    }

    #[\Override]
    public static function filter_attributes(array $attributes, stdClass $idp): array {
        // A site that maps the names itself knows them better than a split does.
        if (array_key_exists(self::GIVENNAME, $attributes) || array_key_exists(self::SURNAME, $attributes)) {
            return $attributes;
        }
        $name = trim((string)($attributes[self::NAME][0] ?? ''));
        if ($name === '') {
            return $attributes;
        }
        // The first word is the given name, the rest the surname, so "Jan van der Berg"
        // keeps his whole surname. A single word is a given name only.
        $parts = preg_split('/\s+/u', $name, 2);
        $attributes[self::GIVENNAME] = [$parts[0]];
        if (isset($parts[1])) {
            $attributes[self::SURNAME] = [$parts[1]];
        }
        return $attributes;
    }
}
