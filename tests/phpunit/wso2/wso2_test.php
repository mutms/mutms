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

namespace auth_musaml\phpunit\wso2;

use auth_musaml\local\idp;
use auth_musaml\local\provider\wso2;
use auth_musaml\local\saml;
use auth_musaml\tests\wso2_client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests against a real WSO2 Identity Server.
 *
 * Skipped unless the TEST_AUTH_MUSAML_WSO2_* constants are defined, see
 * docs/providers/wso2.md.
 *
 * @package    auth_musaml
 * @copyright  2027 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\auth_musaml\local\provider\wso2::class)]
#[Group('MuTMS')]
final class wso2_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        if (!wso2_client::is_available()) {
            $this->markTestSkipped('TEST_AUTH_MUSAML_WSO2_* constants are not defined');
        }
        $this->resetAfterTest();
        set_config('curlsecurityblockedhosts', '');
    }

    public function test_metadata_of_a_new_application_detects_wso2(): void {
        saml::regenerate_sp_certificate();
        $metadata = idp::load_metadata(wso2_client::ensure_saml_app());

        $this->assertNotEmpty($metadata['certs']);
        $this->assertStringEndsWith('/samlsso', $metadata['ssourl']);
        $this->assertNotNull($metadata['slourl']);
        $this->assertSame(wso2::class, \auth_musaml\local\provider\base::detect_class($metadata));
    }

    public function test_idp_creation_and_metadata_refresh(): void {
        saml::regenerate_sp_certificate();
        $url = wso2_client::ensure_saml_app();
        $metadata = idp::load_metadata($url);
        $defaults = wso2::get_form_defaults($metadata);

        $idp = idp::create((object)[
            'provider' => 'wso2',
            'metadataurl' => $url,
            'name' => 'wso2',
            'mapattr' => $defaults['mapattr'],
            'metadata' => $metadata,
            'attributes' => $defaults['attributes'],
        ]);

        $this->assertSame('wso2', $idp->provider);
        $this->assertNull(idp::refresh_metadata($idp));
        $this->assertNull(idp::get_certinfo(idp::fetch($idp->id))['error']);
        $this->assertSame(\auth_musaml\local\provider\base::NAMEID_ATTRIBUTE, $idp->mapattr);

        $settings = saml::build_settings($idp);
        $this->assertTrue($settings['strict']);
        $this->assertSame([], saml::get_unsafe_overrides($settings));
    }
}
