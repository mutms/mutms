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

namespace auth_musaml\phpunit\simplesamlphp;

use auth_musaml\local\idp;
use auth_musaml\local\provider\simplesamlphp;
use auth_musaml\local\provider\shibboleth as eduperson;
use auth_musaml\local\saml;
use auth_musaml\tests\simplesamlphp_client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests against a real SimpleSAMLphp IdP.
 *
 * Skipped unless the TEST_AUTH_MUSAML_SIMPLESAMLPHP_* constants are defined, see
 * docs/providers/simplesamlphp.md.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\auth_musaml\local\provider\simplesamlphp::class)]
#[Group('MuTMS')]
final class simplesamlphp_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        if (!simplesamlphp_client::is_available()) {
            $this->markTestSkipped('TEST_AUTH_MUSAML_SIMPLESAMLPHP_* constants are not defined');
        }
        $this->resetAfterTest();
        set_config('curlsecurityblockedhosts', '');
    }

    public function test_metadata_download_detects_simplesamlphp(): void {
        $metadata = idp::load_metadata(simplesamlphp_client::get_metadata_url());

        $this->assertSame(simplesamlphp_client::get_metadata_url(), $metadata['entityid']);
        $this->assertNotEmpty($metadata['certs']);
        $this->assertStringEndsWith('/simplesaml/module.php/saml/idp/singleSignOnService', $metadata['ssourl']);
        $this->assertStringEndsWith('/simplesaml/module.php/saml/idp/singleLogout', $metadata['slourl']);
        $this->assertSame(simplesamlphp::class, \auth_musaml\local\provider\base::detect_class($metadata));
    }

    public function test_idp_creation_and_metadata_refresh(): void {
        saml::regenerate_sp_certificate();

        $url = simplesamlphp_client::get_metadata_url();
        $metadata = idp::load_metadata($url);
        $defaults = simplesamlphp::get_form_defaults($metadata);

        $idp = idp::create((object)[
            'provider' => 'simplesamlphp',
            'metadataurl' => $url,
            'name' => 'SimpleSAMLphp',
            'mapattr' => $defaults['mapattr'],
            'metadata' => $metadata,
            'attributes' => $defaults['attributes'],
        ]);

        $this->assertSame('simplesamlphp', $idp->provider);
        $this->assertNull(idp::refresh_metadata($idp));
        $this->assertNull(idp::get_certinfo(idp::fetch($idp->id))['error']);
        $this->assertSame(eduperson::SUBJECTID, $idp->mapattr);
    }

    public function test_settings_are_not_loosened(): void {
        saml::regenerate_sp_certificate();

        $url = simplesamlphp_client::get_metadata_url();
        $idp = idp::create((object)[
            'provider' => 'simplesamlphp',
            'metadataurl' => $url,
            'name' => 'SimpleSAMLphp',
            'mapattr' => eduperson::SUBJECTID,
            'metadata' => idp::load_metadata($url),
        ]);

        $settings = saml::build_settings($idp);
        $this->assertTrue($settings['strict']);
        $this->assertTrue($settings['security']['wantAssertionsSigned']);
        $this->assertSame([], saml::get_unsafe_overrides($settings));
    }
}
