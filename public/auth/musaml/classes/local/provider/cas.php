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
 * Apereo CAS acting as a SAML2 identity provider, common at universities that started
 * with the CAS protocol.
 *
 * CAS releases attributes under the names of its attribute repository unless a service
 * definition renames them, a documented setup maps them to the urn:oid names used by
 * Shibboleth, so the defaults are the same.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class cas extends base {
    #[\Override]
    public static function detect(array $metadata): bool {
        // The endpoints copy the Shibboleth paths under the CAS prefix, usually /cas.
        return (bool)preg_match('#^https://[^/]+/cas/idp/profile/SAML2/#', $metadata['ssourl'] ?? '');
    }

    #[\Override]
    public static function get_form_defaults(array $metadata): array {
        $defaults = parent::get_form_defaults($metadata);
        // The NameID is transient by default, subject-id is the permanent id.
        $defaults['mapattr'] = shibboleth::SUBJECTID;
        $defaults['attributes'] = [
            [shibboleth::EPPN, 'username', attribute::SYNC_ONCREATE, 1],
            [shibboleth::MAIL, 'email', attribute::SYNC_ONLOGIN, 0],
            [shibboleth::GIVENNAME, 'firstname', attribute::SYNC_ONLOGIN, 0],
            [shibboleth::SURNAME, 'lastname', attribute::SYNC_ONLOGIN, 0],
        ];
        return $defaults;
    }
}
