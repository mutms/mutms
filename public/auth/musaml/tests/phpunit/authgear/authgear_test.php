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

namespace auth_musaml\phpunit\authgear;

use auth_musaml\local\idp;
use auth_musaml\local\provider\authgear;
use auth_musaml\local\saml;
use auth_musaml\tests\authgear_client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests against a real Authgear instance.
 *
 * Skipped unless the TEST_AUTH_MUSAML_AUTHGEAR_* constants are defined, see
 * docs/providers/authgear.md.
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\auth_musaml\local\provider\authgear::class)]
#[Group('MuTMS')]
final class authgear_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        if (!authgear_client::is_available()) {
            $this->markTestSkipped('TEST_AUTH_MUSAML_AUTHGEAR_* constants are not defined');
        }
        $this->resetAfterTest();
        set_config('curlsecurityblockedhosts', '');
    }

    public function test_metadata_download_detects_authgear(): void {
        $url = authgear_client::get_metadata_url();
        $metadata = idp::load_metadata($url);

        $this->assertNotEmpty($metadata['certs']);
        $this->assertStringEndsWith('/saml2/login/' . TEST_AUTH_MUSAML_AUTHGEAR_CLIENTID, $metadata['ssourl']);
        $this->assertStringEndsWith('/saml2/logout/' . TEST_AUTH_MUSAML_AUTHGEAR_CLIENTID, $metadata['slourl']);
        $this->assertSame(authgear::class, \auth_musaml\local\provider\base::detect_class($metadata));
    }

    public function test_idp_creation_and_metadata_refresh(): void {
        saml::regenerate_sp_certificate();

        $url = authgear_client::get_metadata_url();
        $metadata = idp::load_metadata($url);
        $defaults = authgear::get_form_defaults($metadata);

        $idp = idp::create((object)[
            'provider' => 'authgear',
            'metadataurl' => $url,
            'name' => 'Authgear',
            'mapattr' => $defaults['mapattr'],
            'metadata' => $metadata,
            'attributes' => $defaults['attributes'],
        ]);

        $this->assertSame('authgear', $idp->provider);
        $this->assertNull(idp::refresh_metadata($idp));
        $this->assertNull(idp::get_certinfo(idp::fetch($idp->id))['error']);

        // The sub attribute is always sent and is the permanent user id.
        $this->assertSame('sub', $idp->mapattr);
    }

    public function test_settings_are_not_loosened(): void {
        saml::regenerate_sp_certificate();

        $url = authgear_client::get_metadata_url();
        $idp = idp::create((object)[
            'provider' => 'authgear',
            'metadataurl' => $url,
            'name' => 'Authgear',
            'mapattr' => 'sub',
            'metadata' => idp::load_metadata($url),
        ]);

        $settings = saml::build_settings($idp);

        // Authgear always accepts the unspecified NameID format.
        $this->assertSame(\OneLogin\Saml2\Constants::NAMEID_UNSPECIFIED, $settings['sp']['NameIDFormat']);
        $this->assertTrue($settings['strict']);
        $this->assertTrue($settings['security']['wantAssertionsSigned']);
        $this->assertSame([], saml::get_unsafe_overrides($settings));
    }

    public function test_single_logout_is_supported(): void {
        $this->assertTrue(authgear::supports_slo(), 'Authgear accepts logout requests');
    }
}
