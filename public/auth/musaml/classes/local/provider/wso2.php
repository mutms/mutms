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
 * WSO2 Identity Server, the open source identity server of many enterprises and
 * governments.
 *
 * The NameID is the permanent user id claim by default, attributes are the requested
 * claims of the application under their local http://wso2.org/claims names.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class wso2 extends base {
    /** @var string login name claim */
    public const USERNAME = 'http://wso2.org/claims/username';
    /** @var string email claim */
    public const EMAIL = 'http://wso2.org/claims/emailaddress';
    /** @var string first name claim */
    public const GIVENNAME = 'http://wso2.org/claims/givenname';
    /** @var string last name claim */
    public const LASTNAME = 'http://wso2.org/claims/lastname';

    #[\Override]
    public static function detect(array $metadata): bool {
        // One endpoint for every SAML message, the path is fixed, the host and entity ID are not.
        return (bool)preg_match('#^https://[^/]+/samlsso$#', $metadata['ssourl'] ?? '');
    }

    #[\Override]
    public static function get_form_defaults(array $metadata): array {
        $defaults = parent::get_form_defaults($metadata);
        // The default subject is the user id claim, a UUID that never changes.
        $defaults['attributes'] = [
            [self::USERNAME, 'username', attribute::SYNC_ONCREATE, 1],
            [self::EMAIL, 'email', attribute::SYNC_ONLOGIN, 0],
            [self::GIVENNAME, 'firstname', attribute::SYNC_ONLOGIN, 0],
            [self::LASTNAME, 'lastname', attribute::SYNC_ONLOGIN, 0],
        ];
        return $defaults;
    }
}
