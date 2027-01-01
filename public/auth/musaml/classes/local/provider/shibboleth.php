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
 * Shibboleth IdP, the identity provider of most universities and research federations.
 *
 * Attributes have urn:oid names from the eduPerson and inetOrgPerson schemas, what an
 * IdP releases is decided by its attribute filter, so every site may differ.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class shibboleth extends base {
    /** @var string permanent user id, scoped, the same for every service provider */
    public const SUBJECTID = 'urn:oasis:names:tc:SAML:attribute:subject-id';
    /** @var string permanent user id, scoped, different for every service provider */
    public const PAIRWISEID = 'urn:oasis:names:tc:SAML:attribute:pairwise-id';
    /** @var string eduPersonPrincipalName, the scoped login name */
    public const EPPN = 'urn:oid:1.3.6.1.4.1.5923.1.1.1.6';
    /** @var string mail */
    public const MAIL = 'urn:oid:0.9.2342.19200300.100.1.3';
    /** @var string givenName */
    public const GIVENNAME = 'urn:oid:2.5.4.42';
    /** @var string sn, the surname */
    public const SURNAME = 'urn:oid:2.5.4.4';

    #[\Override]
    public static function detect(array $metadata): bool {
        // The default entity ID, which most installations keep, or the profile endpoints.
        if (preg_match('#^https://[^/]+/idp/shibboleth$#', $metadata['entityid'] ?? '')) {
            return true;
        }
        // Apereo CAS copies the endpoint paths.
        return str_contains($metadata['ssourl'] ?? '', '/idp/profile/SAML2/') && !cas::detect($metadata);
    }

    #[\Override]
    public static function get_form_defaults(array $metadata): array {
        $defaults = parent::get_form_defaults($metadata);
        // The transient NameID changes with every login, subject-id is the permanent id.
        $defaults['mapattr'] = self::SUBJECTID;
        $defaults['attributes'] = [
            // Scoped, so people of two institutions never get the same username.
            [self::EPPN, 'username', attribute::SYNC_ONCREATE, 1],
            [self::MAIL, 'email', attribute::SYNC_ONLOGIN, 0],
            [self::GIVENNAME, 'firstname', attribute::SYNC_ONLOGIN, 0],
            [self::SURNAME, 'lastname', attribute::SYNC_ONLOGIN, 0],
        ];
        return $defaults;
    }
}
