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

// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace auth_musaml\phpunit\local\provider;

use auth_musaml\local\provider\adfs;
use auth_musaml\local\provider\authentik;
use auth_musaml\local\provider\authgear;
use auth_musaml\local\provider\base;
use auth_musaml\local\provider\cas;
use auth_musaml\local\provider\casdoor;
use auth_musaml\local\provider\entra;
use auth_musaml\local\provider\generic;
use auth_musaml\local\provider\google;
use auth_musaml\local\provider\keycloak;
use auth_musaml\local\provider\lemonldap;
use auth_musaml\local\provider\okta;
use auth_musaml\local\provider\shibboleth;
use auth_musaml\local\provider\simplesamlphp;
use auth_musaml\local\provider\wso2;
use auth_musaml\local\provider\zitadel;
use auth_musaml\local\saml;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Provider classes test.
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\auth_musaml\local\provider\base::class)]
#[CoversClass(\auth_musaml\local\provider\generic::class)]
#[CoversClass(\auth_musaml\local\provider\zitadel::class)]
#[Group('MuTMS')]
final class provider_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        // Loads the generator class for the static fixture helper.
        $this->getDataGenerator()->get_plugin_generator('auth_musaml');
    }

    public function test_registry(): void {
        $all = base::get_all();
        $this->assertSame('generic', array_key_first($all));
        $this->assertSame(generic::class, $all['generic']);
        $this->assertSame(zitadel::class, $all['zitadel']);
        $this->assertArrayNotHasKey('base', $all);

        $menu = base::get_menu();
        $this->assertSame(array_keys($all), array_keys($menu));
        $this->assertSame('Zitadel', $menu['zitadel']);

        $this->assertSame('generic', generic::get_type());
        $this->assertSame('zitadel', zitadel::get_type());
        $this->assertSame(zitadel::class, base::get_class('zitadel'));
        $this->assertSame(generic::class, base::get_class('unknown'));
        $this->assertSame(generic::class, base::get_class(null));
    }

    public function test_detection(): void {
        $metadata = \auth_musaml_generator::get_fixture_metadata();
        $this->assertSame(zitadel::class, base::detect_class($metadata));
        $this->assertTrue(zitadel::detect($metadata));
        $this->assertTrue(generic::detect($metadata));

        $metadata['entityid'] = 'https://idp.example.com/simplesaml/saml2/idp/metadata.php';
        $this->assertTrue(zitadel::detect($metadata), 'attribute names still identify Zitadel');
        $metadata['attributes'] = ['mail', 'uid'];
        $this->assertFalse(zitadel::detect($metadata));
        $this->assertSame(generic::class, base::detect_class($metadata));
    }

    public function test_form_defaults(): void {
        $metadata = \auth_musaml_generator::get_fixture_metadata();

        $defaults = generic::get_form_defaults($metadata);
        $this->assertSame('zitadel.example.com', $defaults['name']);
        $this->assertSame(base::NAMEID_ATTRIBUTE, $defaults['mapattr']);
        $this->assertSame(0, $defaults['attrsimple']);
        $this->assertSame([], $defaults['attributes']);

        $defaults = zitadel::get_form_defaults($metadata);
        $this->assertSame('Zitadel', $defaults['name']);
        $this->assertSame('UserID', $defaults['mapattr']);
        $this->assertSame(['UserName', 'Email', 'FirstName', 'SurName'], array_column($defaults['attributes'], 0));
        $this->assertSame(['username', 'email', 'firstname', 'lastname'], array_column($defaults['attributes'], 1));
    }

    /**
     * Metadata as the named product would publish it.
     *
     * @param string $entityid
     * @param string $ssourl
     * @return array
     */
    private function get_metadata(string $entityid, string $ssourl = ''): array {
        return [
            'entityid' => $entityid,
            'ssourl' => $ssourl ?: ($entityid . '/sso'),
            'slourl' => null,
            'certs' => ['QUJD'],
            'nameidformat' => null,
            'attributes' => [],
            'validuntil' => null,
            'displayname' => null,
        ];
    }

    /**
     * Metadata samples that must resolve to each product.
     *
     * @return array
     */
    public static function detection_provider(): array {
        return [
            'entra tenant' => [entra::class, 'https://sts.windows.net/1f3e-42/', ''],
            'entra login host' => [entra::class, 'urn:example', 'https://login.microsoftonline.com/1f3e/saml2'],
            'adfs trust' => [adfs::class, 'http://adfs.example.com/adfs/services/trust', ''],
            'adfs endpoint' => [adfs::class, 'urn:example', 'https://adfs.example.com/adfs/ls/'],
            'keycloak realm' => [keycloak::class, 'https://kc.example.com/realms/master', ''],
            'keycloak endpoint' => [keycloak::class, 'urn:example', 'https://kc.example.com/realms/x/protocol/saml'],
            'okta entity' => [okta::class, 'http://www.okta.com/exk1fa', ''],
            'okta host' => [okta::class, 'urn:example', 'https://example.okta.com/app/example/exk1fa/sso/saml'],
            'google' => [google::class, 'https://accounts.google.com/o/saml2?idpid=C01', ''],
            'authentik sso url' => [authentik::class, 'urn:example', 'https://sso.example.com/application/saml/moodle/'],
            'authgear login url' => [authgear::class, 'urn:mpd.localhost', 'https://mpd.authgear.cloud/saml2/login/moodle'],
            'shibboleth entity id' => [shibboleth::class, 'https://idp.example.edu/idp/shibboleth', ''],
            'shibboleth endpoint' => [
                shibboleth::class, 'urn:mace:example.edu', 'https://login.example.edu/idp/profile/SAML2/Redirect/SSO',
            ],
            'simplesamlphp 2' => [
                simplesamlphp::class, 'urn:example', 'https://idp.example.org/simplesaml/module.php/saml/idp/singleSignOnService',
            ],
            'simplesamlphp 1' => [
                simplesamlphp::class, 'urn:example', 'https://idp.example.org/simplesaml/saml2/idp/SSOService.php',
            ],
            'cas endpoint' => [
                cas::class, 'https://login.example.edu/cas/idp', 'https://login.example.edu/cas/idp/profile/SAML2/Redirect/SSO',
            ],
            'lemonldap endpoint' => [lemonldap::class, 'urn:example', 'https://auth.example.fr/saml/singleSignOn'],
            'casdoor redirect' => [
                casdoor::class, 'https://door.example.com', 'https://door.example.com/login/saml/authorize/admin/moodle',
            ],
            'casdoor post' => [
                casdoor::class, 'https://door.example.com', 'https://door.example.com/api/saml/redirect/admin/moodle',
            ],
            'wso2 endpoint' => [wso2::class, 'is.example.com', 'https://is.example.com/samlsso'],
            'unknown product' => [generic::class, 'https://idp.example.com/metadata', ''],
        ];
    }

    /**
     * Real metadata of each product, anonymised, so detection is tested against the
     * documents these products actually publish and not against invented values.
     *
     * @return array
     */
    public static function fixture_provider(): array {
        return [
            'zitadel' => ['zitadel_metadata.xml', zitadel::class, 'https://zitadel.example.com/saml/v2/metadata', true],
            'keycloak' => ['keycloak_metadata.xml', keycloak::class, 'https://keycloak.example.com/realms/master', true],
            'okta' => ['okta_metadata.xml', okta::class, 'http://www.okta.com/exkEXAMPLE0000000000', true],
            'google' => ['google_metadata.xml', google::class, 'https://accounts.google.com/o/saml2?idpid=C00example', false],
            'authentik' => [
                'authentik_metadata.xml', authentik::class, 'https://authentik.example.com/application/saml/moodle/metadata/', true,
            ],
            'authgear' => ['authgear_metadata.xml', authgear::class, 'https://authgear.example.com', true],
            'simplesamlphp' => [
                'simplesamlphp_metadata.xml', simplesamlphp::class,
                'https://idp.example.org/simplesaml/module.php/saml/idp/metadata', true,
            ],
            'shibboleth' => ['shibboleth_metadata.xml', shibboleth::class, 'https://idp.example.org/idp/shibboleth', true],
            'cas' => ['cas_metadata.xml', cas::class, 'https://idp.example.org/cas/idp', true],
            'casdoor' => ['casdoor_metadata.xml', casdoor::class, 'https://idp.example.org', true],
            'wso2' => ['wso2_metadata.xml', wso2::class, 'idp.example.org', true],
            'lemonldap' => ['lemonldap_metadata.xml', lemonldap::class, 'https://idp.example.org/saml/metadata', true],
        ];
    }

    /**
     * @param string $fixture
     * @param string $expected provider class
     * @param string $entityid
     * @param bool $haslogout
     */
    #[DataProvider('fixture_provider')]
    public function test_real_metadata_of_known_products(
        string $fixture,
        string $expected,
        string $entityid,
        bool $haslogout
    ): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/' . $fixture);
        $metadata = saml::parse_idp_metadata($xml);

        $this->assertSame($entityid, $metadata['entityid']);
        $this->assertNotEmpty($metadata['ssourl']);
        $this->assertNotEmpty($metadata['certs']);
        $this->assertSame($expected, base::detect_class($metadata));

        // Products without a logout service must not advertise single logout.
        $this->assertSame($haslogout, $metadata['slourl'] !== null, 'single logout service');
        if (!$haslogout) {
            $this->assertFalse($expected::supports_slo());
        }

        // The defaults a real document produces are the ones administrators see.
        $defaults = $expected::get_form_defaults($metadata);
        $this->assertNotEmpty($defaults['mapattr']);
        $this->assertNotEmpty($defaults['attributes']);
    }

    /**
     * @param string $expected
     * @param string $entityid
     * @param string $ssourl
     */
    #[DataProvider('detection_provider')]
    public function test_detection_of_known_products(string $expected, string $entityid, string $ssourl): void {
        $metadata = $this->get_metadata($entityid, $ssourl);
        $this->assertSame($expected, base::detect_class($metadata));
    }

    public function test_known_products_are_registered(): void {
        $menu = base::get_menu();
        $types = [
            'generic', 'zitadel', 'entra', 'adfs', 'keycloak', 'okta', 'google', 'authgear', 'authentik', 'shibboleth',
            'simplesamlphp', 'cas', 'casdoor', 'lemonldap', 'wso2',
        ];
        foreach ($types as $type) {
            $this->assertArrayHasKey($type, $menu);
            $this->assertNotEmpty($menu[$type]);
        }
    }

    public function test_form_defaults_of_known_products(): void {
        $required = ['username', 'email', 'firstname', 'lastname'];

        foreach (base::get_all() as $type => $class) {
            $defaults = $class::get_form_defaults($this->get_metadata('https://idp.example.com'));
            $this->assertNotEmpty($defaults['name'], $type);
            $this->assertNotEmpty($defaults['mapattr'], $type);
            foreach ($defaults['attributes'] as $row) {
                $this->assertCount(4, $row, $type);
                $this->assertNotEmpty($row[0], $type);
                $this->assertContains($row[1], \auth_musaml\local\userfield::get_core_fields(), $type);
            }
            if ($type === 'generic') {
                continue;
            }
            // Every known product fills at least the fields an account needs.
            $fields = array_column($defaults['attributes'], 1);
            $missing = array_diff($required, $fields);
            $this->assertSame([], array_values($missing), $type);
        }
    }

    public function test_product_settings_tweaks(): void {
        $idp = (object)['id' => 1, 'provider' => 'adfs'];
        $settings = ['sp' => ['NameIDFormat' => 'urn:unspecified'], 'security' => ['lowercaseUrlencoding' => false]];

        $adfs = adfs::adjust_settings($settings, $idp);
        $this->assertTrue($adfs['security']['lowercaseUrlencoding'], 'ADFS signs lower case encoded parameters');

        $google = google::adjust_settings($settings, $idp);
        $this->assertSame(\OneLogin\Saml2\Constants::NAMEID_EMAIL_ADDRESS, $google['sp']['NameIDFormat']);

        $keycloak = keycloak::adjust_settings($settings, $idp);
        $this->assertSame(
            \OneLogin\Saml2\Constants::NAMEID_PERSISTENT,
            $keycloak['sp']['NameIDFormat'],
            'Keycloak sends the username as NameID unless a format is requested'
        );
        $this->assertTrue(
            $keycloak['security']['allowRepeatAttributeName'],
            'the role_list scope of every realm repeats the Role attribute'
        );

        $this->assertSame($settings, entra::adjust_settings($settings, $idp));
        $this->assertSame($settings, okta::adjust_settings($settings, $idp));
        // Authgear always accepts the unspecified NameID format, nothing to request.
        $this->assertSame($settings, authgear::adjust_settings($settings, $idp));
    }

    public function test_authgear_maps_users_on_sub(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/authgear_metadata.xml');
        $defaults = authgear::get_form_defaults(saml::parse_idp_metadata($xml));

        // The NameID may be the email address or the phone number, sub is always the user id.
        $this->assertSame('sub', $defaults['mapattr']);
        $this->assertSame('Authgear', $defaults['name']);
        $this->assertSame(['username', 'email', 'firstName', 'lastName'], array_column($defaults['attributes'], 0));
    }

    public function test_authentik_maps_users_on_uid(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/authentik_metadata.xml');
        $defaults = authentik::get_form_defaults(saml::parse_idp_metadata($xml));

        // The NameID may be replaced by a provider setting, uid is always the user id.
        $this->assertSame(authentik::UID, $defaults['mapattr']);
        $this->assertSame(
            [authentik::USERNAME, authentik::EMAIL, authentik::GIVENNAME, authentik::SURNAME],
            array_column($defaults['attributes'], 0)
        );
    }

    public function test_authentik_splits_the_full_name(): void {
        $idp = (object)['id' => 1, 'provider' => 'authentik'];
        $bag = [authentik::UID => ['5'], authentik::NAME => ['Jan van der Berg']];

        // The built-in mappings send the full name only, the first word is the given name.
        $result = authentik::filter_attributes($bag, $idp);
        $this->assertSame(['Jan'], $result[authentik::GIVENNAME]);
        $this->assertSame(['van der Berg'], $result[authentik::SURNAME]);
        $this->assertSame($bag[authentik::NAME], $result[authentik::NAME]);

        // A single word is a given name only.
        $result = authentik::filter_attributes([authentik::NAME => ['  Cher ']], $idp);
        $this->assertSame(['Cher'], $result[authentik::GIVENNAME]);
        $this->assertArrayNotHasKey(authentik::SURNAME, $result);

        // Nothing to split.
        $this->assertSame([authentik::UID => ['5']], authentik::filter_attributes([authentik::UID => ['5']], $idp));
        $this->assertSame([authentik::NAME => ['']], authentik::filter_attributes([authentik::NAME => ['']], $idp));
    }

    public function test_authentik_keeps_configured_name_mappings(): void {
        $idp = (object)['id' => 1, 'provider' => 'authentik'];

        // A site with its own mappings knows the names better than a split.
        $bag = [authentik::NAME => ['Jan van der Berg'], authentik::GIVENNAME => ['Jan'], authentik::SURNAME => ['Berg']];
        $this->assertSame($bag, authentik::filter_attributes($bag, $idp));

        // One of the two mappings is enough, and an empty value is what the site sent.
        $bag = [authentik::NAME => ['Jan van der Berg'], authentik::SURNAME => []];
        $this->assertSame($bag, authentik::filter_attributes($bag, $idp));
    }

    public function test_shibboleth_maps_users_on_subject_id(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/shibboleth_metadata.xml');
        $metadata = saml::parse_idp_metadata($xml);

        // The POST-SimpleSign endpoint comes first, the plugin uses the redirect one.
        $this->assertSame('https://idp.example.org/idp/profile/SAML2/Redirect/SSO', $metadata['ssourl']);
        $this->assertSame('https://idp.example.org/idp/profile/SAML2/Redirect/SLO', $metadata['slourl']);

        // The transient NameID changes with every login, subject-id does not.
        $defaults = shibboleth::get_form_defaults($metadata);
        $this->assertSame(shibboleth::SUBJECTID, $defaults['mapattr']);
        $this->assertSame(0, $defaults['attrsimple']);
        $this->assertSame(
            [shibboleth::EPPN, shibboleth::MAIL, shibboleth::GIVENNAME, shibboleth::SURNAME],
            array_column($defaults['attributes'], 0)
        );
    }

    public function test_simplesamlphp_maps_users_on_subject_id(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/simplesamlphp_metadata.xml');
        $defaults = simplesamlphp::get_form_defaults(saml::parse_idp_metadata($xml));

        // The upstream example sends the same urn:oid names as Shibboleth.
        $this->assertSame(shibboleth::SUBJECTID, $defaults['mapattr']);
        $this->assertSame(
            [shibboleth::EPPN, shibboleth::MAIL, shibboleth::GIVENNAME, shibboleth::SURNAME],
            array_column($defaults['attributes'], 0)
        );
    }

    public function test_cas_maps_users_on_subject_id(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/cas_metadata.xml');
        $metadata = saml::parse_idp_metadata($xml);

        // The endpoints copy the Shibboleth paths, the /cas prefix tells them apart.
        $this->assertSame('https://idp.example.org/cas/idp/profile/SAML2/Redirect/SSO', $metadata['ssourl']);
        $this->assertSame('https://idp.example.org/cas/idp/profile/SAML2/Redirect/SLO', $metadata['slourl']);
        $this->assertFalse(shibboleth::detect($metadata));

        $defaults = cas::get_form_defaults($metadata);
        $this->assertSame(shibboleth::SUBJECTID, $defaults['mapattr']);
        $this->assertSame(
            [shibboleth::EPPN, shibboleth::MAIL, shibboleth::GIVENNAME, shibboleth::SURNAME],
            array_column($defaults['attributes'], 0)
        );
    }

    public function test_lemonldap_maps_users_on_subject_id(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/lemonldap_metadata.xml');
        $metadata = saml::parse_idp_metadata($xml);

        // The SOAP logout service comes first, the plugin uses the redirect one.
        $this->assertSame('https://idp.example.org/saml/singleSignOn', $metadata['ssourl']);
        $this->assertSame('https://idp.example.org/saml/singleLogout', $metadata['slourl']);

        $defaults = lemonldap::get_form_defaults($metadata);
        $this->assertSame(shibboleth::SUBJECTID, $defaults['mapattr']);
        $this->assertSame(
            [shibboleth::EPPN, shibboleth::MAIL, shibboleth::GIVENNAME, shibboleth::SURNAME],
            array_column($defaults['attributes'], 0)
        );
    }

    public function test_wso2_maps_users_on_nameid(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/wso2_metadata.xml');
        $metadata = saml::parse_idp_metadata($xml);

        // One endpoint for everything, the SOAP logout service comes first.
        $this->assertSame('https://idp.example.org/samlsso', $metadata['ssourl']);
        $this->assertSame('https://idp.example.org/samlsso', $metadata['slourl']);

        // The default subject is the user id claim, so the NameID is permanent.
        $defaults = wso2::get_form_defaults($metadata);
        $this->assertSame(base::NAMEID_ATTRIBUTE, $defaults['mapattr']);
        $this->assertSame(
            [wso2::USERNAME, wso2::EMAIL, wso2::GIVENNAME, wso2::LASTNAME],
            array_column($defaults['attributes'], 0)
        );
    }

    public function test_casdoor_splits_the_display_name(): void {
        $xml = file_get_contents(__DIR__ . '/../../../fixtures/casdoor_metadata.xml');
        $metadata = saml::parse_idp_metadata($xml);
        $this->assertSame('https://idp.example.org/login/saml/authorize/admin/moodle', $metadata['ssourl']);
        $this->assertSame('https://idp.example.org/api/saml/logout/admin/moodle', $metadata['slourl']);

        // The documented NameID template makes the NameID the permanent user id.
        $defaults = casdoor::get_form_defaults($metadata);
        $this->assertSame(base::NAMEID_ATTRIBUTE, $defaults['mapattr']);
        $this->assertSame(
            [casdoor::USERNAME, casdoor::EMAIL, casdoor::FIRSTNAME, casdoor::LASTNAME],
            array_column($defaults['attributes'], 0)
        );

        // Casdoor sends the display name only, the first word is the first name.
        $idp = (object)['id' => 1, 'provider' => 'casdoor'];
        $bag = [casdoor::USERNAME => ['jan'], casdoor::DISPLAYNAME => ['Jan van der Berg']];
        $result = casdoor::filter_attributes($bag, $idp);
        $this->assertSame(['Jan'], $result[casdoor::FIRSTNAME]);
        $this->assertSame(['van der Berg'], $result[casdoor::LASTNAME]);

        // A single word is a first name only, nothing to split keeps the bag.
        $result = casdoor::filter_attributes([casdoor::DISPLAYNAME => [' Cher ']], $idp);
        $this->assertSame(['Cher'], $result[casdoor::FIRSTNAME]);
        $this->assertArrayNotHasKey(casdoor::LASTNAME, $result);
        $this->assertSame([casdoor::USERNAME => ['jan']], casdoor::filter_attributes([casdoor::USERNAME => ['jan']], $idp));

        // Custom SAML attributes of the same names win over the split.
        $bag = [casdoor::DISPLAYNAME => ['Jan van der Berg'], casdoor::LASTNAME => ['Berg']];
        $this->assertSame($bag, casdoor::filter_attributes($bag, $idp));
    }

    public function test_slo_support(): void {
        $this->assertTrue(generic::supports_slo());
        $this->assertTrue(entra::supports_slo());
        $this->assertTrue(adfs::supports_slo());
        $this->assertTrue(keycloak::supports_slo());
        $this->assertTrue(okta::supports_slo());
        $this->assertTrue(authgear::supports_slo());
        $this->assertTrue(authentik::supports_slo());
        $this->assertTrue(shibboleth::supports_slo());
        $this->assertTrue(simplesamlphp::supports_slo());
        $this->assertTrue(cas::supports_slo());
        $this->assertTrue(lemonldap::supports_slo());
        $this->assertTrue(casdoor::supports_slo());
        $this->assertTrue(wso2::supports_slo());
        $this->assertFalse(zitadel::supports_slo(), 'Zitadel refuses logout requests');
        $this->assertFalse(google::supports_slo(), 'Google Workspace has no logout service');
    }

    public function test_noop_hooks(): void {
        $idp = (object)['id' => 1, 'provider' => 'generic'];
        $settings = ['strict' => true, 'security' => ['x' => 1]];
        $this->assertSame($settings, generic::adjust_settings($settings, $idp));
        $this->assertSame($settings, zitadel::adjust_settings($settings, $idp));
        $attributes = ['nameid' => ['abc'], 'Email' => ['a@example.com']];
        $this->assertSame($attributes, generic::filter_attributes($attributes, $idp));
        $this->assertSame($attributes, zitadel::filter_attributes($attributes, $idp));
    }
}
