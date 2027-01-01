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

/**
 * Authgear.
 *
 * Authgear always sends the user id as the sub attribute, other attributes exist only
 * when the project configuration defines them, the portal has no settings for them.
 * The defaults here match the names docs/providers/authgear.md asks for.
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class authgear extends base {
    #[\Override]
    public static function detect(array $metadata): bool {
        // The entity ID is configurable, the login URL of a service provider is not.
        return (bool)preg_match('#/saml2/login/[A-Za-z0-9_-]+$#', $metadata['ssourl'] ?? '');
    }

    #[\Override]
    public static function get_form_defaults(array $metadata): array {
        $defaults = parent::get_form_defaults($metadata);
        $defaults['name'] = 'Authgear';
        // The NameID may be configured as the email address or the phone number,
        // sub is always the permanent user id.
        $defaults['mapattr'] = 'sub';
        $defaults['attributes'] = [
            ['username', 'username', attribute::SYNC_ONCREATE, 1],
            ['email', 'email', attribute::SYNC_ONLOGIN, 0],
            ['firstName', 'firstname', attribute::SYNC_ONLOGIN, 0],
            ['lastName', 'lastname', attribute::SYNC_ONLOGIN, 0],
        ];
        return $defaults;
    }
}
