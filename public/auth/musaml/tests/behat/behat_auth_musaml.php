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

// NOTE: no MOODLE_INTERNAL test here, this is a Behat context file.
// The moodle_url type is required by behat_base signatures, autoloading is not available yet.

use Behat\Gherkin\Node\TableNode;
use Behat\Mink\Exception\ExpectationException;

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');
// The `tests/classes` autoloader of core only runs under PHPUnit, Behat needs the files.
require_once(__DIR__ . '/../classes/zitadel_client.php');
require_once(__DIR__ . '/../classes/keycloak_client.php');
require_once(__DIR__ . '/../classes/authgear_client.php');
require_once(__DIR__ . '/../classes/authentik_client.php');
require_once(__DIR__ . '/../classes/shibboleth_client.php');
require_once(__DIR__ . '/../classes/simplesamlphp_client.php');
require_once(__DIR__ . '/../classes/cas_client.php');
require_once(__DIR__ . '/../classes/lemonldap_client.php');
require_once(__DIR__ . '/../classes/wso2_client.php');
require_once(__DIR__ . '/../classes/casdoor_client.php');

/**
 * Behat steps for SAML auth.
 *
 * @package    auth_musaml
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class behat_auth_musaml extends behat_base {
    /**
     * Create the service provider certificate without clicking through the form.
     *
     * @Given the auth_musaml service provider certificate exists
     */
    public function sp_certificate_exists(): void {
        \auth_musaml\local\saml::regenerate_sp_certificate();
    }

    /**
     * Register this test site in the Zitadel test instance and add it as an IDP, or skip the scenario.
     *
     * @Given the auth_musaml Zitadel test identity provider :name exists
     * @param string $name
     */
    public function zitadel_idp_exists(string $name): void {
        if (!\auth_musaml\tests\zitadel_client::is_available()) {
            throw new \Moodle\BehatExtension\Exception\SkippedException('TEST_AUTH_MUSAML_ZITADEL_* constants are not defined');
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        set_config('curlsecurityblockedhosts', '');
        \auth_musaml\tests\zitadel_client::ensure_saml_app();

        $metadataurl = \auth_musaml\tests\zitadel_client::get_metadata_url();
        $metadata = \auth_musaml\local\idp::load_metadata($metadataurl);
        $providerclass = \auth_musaml\local\provider\base::detect_class($metadata);
        $defaults = $providerclass::get_form_defaults($metadata);
        \auth_musaml\local\idp::create((object)[
            'provider' => $providerclass::get_type(),
            'metadataurl' => $metadataurl,
            'name' => $name,
            'enabled' => 1,
            'mapattr' => $defaults['mapattr'],
            'attrsimple' => $defaults['attrsimple'],
            'metadata' => $metadata,
            'attributes' => $defaults['attributes'],
        ]);
    }

    /**
     * Register this test site in the Keycloak test instance and add it as an IDP, or skip the scenario.
     *
     * @Given the auth_musaml Keycloak test identity provider :name exists
     * @param string $name
     */
    public function keycloak_idp_exists(string $name): void {
        if (!\auth_musaml\tests\keycloak_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_KEYCLOAK_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        set_config('curlsecurityblockedhosts', '');
        \auth_musaml\tests\keycloak_client::ensure_saml_app();

        $metadataurl = \auth_musaml\tests\keycloak_client::get_metadata_url();
        $metadata = \auth_musaml\local\idp::load_metadata($metadataurl);
        $providerclass = \auth_musaml\local\provider\base::detect_class($metadata);
        $defaults = $providerclass::get_form_defaults($metadata);
        \auth_musaml\local\idp::create((object)[
            'provider' => $providerclass::get_type(),
            'metadataurl' => $metadataurl,
            'name' => $name,
            'enabled' => 1,
            'mapattr' => $defaults['mapattr'],
            'attrsimple' => $defaults['attrsimple'],
            'metadata' => $metadata,
            'attributes' => $defaults['attributes'],
        ]);
    }

    /**
     * Log in on the Keycloak login page as the test user.
     *
     * @When I log in to Keycloak as the auth_musaml test user
     */
    public function keycloak_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['username', \auth_musaml\tests\keycloak_client::TEST_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['password', \auth_musaml\tests\keycloak_client::TEST_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['#kc-login', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Sign out on the Keycloak logout page, Keycloak then logs out of every client of the session.
     *
     * @When I log out of Keycloak as the auth_musaml test user
     */
    public function keycloak_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\keycloak_client::get_logout_url());
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_general::i_click_on', ['#kc-logout', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Add the Authgear test instance as an IDP, or skip the scenario.
     *
     * The service provider of this site is registered in Authgear beforehand, see
     * docs/providers/authgear.md.
     *
     * @Given the auth_musaml Authgear test identity provider :name exists
     * @param string $name
     */
    public function authgear_idp_exists(string $name): void {
        if (!\auth_musaml\tests\authgear_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_AUTHGEAR_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\authgear_client::get_metadata_url());
    }

    /**
     * Add an IDP from its metadata URL with the defaults of the detected provider class,
     * the way an administrator does with the form.
     *
     * The service provider certificate must exist already, an IDP that imported the
     * service provider metadata knows that one.
     *
     * @param string $name
     * @param string $metadataurl
     */
    private function create_test_idp(string $name, string $metadataurl): void {
        set_config('curlsecurityblockedhosts', '');

        $metadata = \auth_musaml\local\idp::load_metadata($metadataurl);
        $providerclass = \auth_musaml\local\provider\base::detect_class($metadata);
        $defaults = $providerclass::get_form_defaults($metadata);
        \auth_musaml\local\idp::create((object)[
            'provider' => $providerclass::get_type(),
            'metadataurl' => $metadataurl,
            'name' => $name,
            'enabled' => 1,
            'mapattr' => $defaults['mapattr'],
            'attrsimple' => $defaults['attrsimple'],
            'metadata' => $metadata,
            'attributes' => $defaults['attributes'],
        ]);
    }

    /**
     * Create an application for this test site in the authentik test instance and add it
     * as an IDP, or skip the scenario.
     *
     * @Given the auth_musaml authentik test identity provider :name exists
     * @param string $name
     */
    public function authentik_idp_exists(string $name): void {
        if (!\auth_musaml\tests\authentik_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_AUTHENTIK_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\authentik_client::ensure_saml_app());
    }

    /**
     * Log in through the authentik flow as the test user.
     *
     * The flow renders its fields inside shadow DOM, where the Mink field steps do not look.
     *
     * @When I log in to authentik as the auth_musaml test user
     */
    public function authentik_login(): void {
        $this->authentik_fill('input[name=uidField]', \auth_musaml\tests\authentik_client::TEST_USERNAME);
        $this->authentik_fill('input[name=password]', \auth_musaml\tests\authentik_client::TEST_PASSWORD);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Fill one field of the authentik flow and submit its form.
     *
     * @param string $selector
     * @param string $value
     */
    private function authentik_fill(string $selector, string $value): void {
        $script = 'function deep(n, s) {
                const f = n.querySelector(s);
                if (f) { return f; }
                for (const e of n.querySelectorAll("*")) {
                    if (e.shadowRoot) { const r = deep(e.shadowRoot, s); if (r) { return r; } }
                }
                return null;
            }
            const field = deep(document, ' . json_encode($selector) . ');
            if (!field || !field.offsetParent) { return false; }
            field.focus();
            field.value = ' . json_encode($value) . ';
            field.dispatchEvent(new Event("input", {bubbles: true}));
            field.dispatchEvent(new Event("change", {bubbles: true}));
            deep(document, "button[type=submit]").click();
            return true;';
        $exception = new ExpectationException("authentik field $selector not found", $this->getSession());
        $this->spin(function () use ($script) {
            return $this->evaluate_script('(function () {' . $script . '})()');
        }, false, false, $exception);
    }

    /**
     * Run the authentik logout flow, it sends a logout request to this site.
     *
     * @When I log out of authentik as the auth_musaml test user
     */
    public function authentik_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\authentik_client::get_logout_url());
        // The flow hands the browser to every service provider and comes back to authentik.
        $exception = new ExpectationException('authentik logout did not finish', $this->getSession());
        $this->spin(function () {
            return !str_contains($this->getSession()->getCurrentUrl(), '/if/flow/default-invalidation-flow/');
        }, false, false, $exception);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Add the Shibboleth test IdP, or skip the scenario.
     *
     * The IdP fetches the metadata of this site from its entity ID, or has it registered
     * beforehand, see docs/providers/shibboleth.md.
     *
     * @Given the auth_musaml Shibboleth test identity provider :name exists
     * @param string $name
     */
    public function shibboleth_idp_exists(string $name): void {
        if (!\auth_musaml\tests\shibboleth_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_SHIBBOLETH_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\shibboleth_client::get_metadata_url());
    }

    /**
     * Log in on the Shibboleth login page as the test user.
     *
     * @When I log in to Shibboleth as the auth_musaml test user
     */
    public function shibboleth_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['j_username', TEST_AUTH_MUSAML_SHIBBOLETH_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['j_password', TEST_AUTH_MUSAML_SHIBBOLETH_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button[name=_eventId_proceed]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Choose "Logout Globally" on the Shibboleth logout page, the IdP then ends the
     * sessions of the service providers in iframes.
     *
     * @When I log out of Shibboleth as the auth_musaml test user
     */
    public function shibboleth_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\shibboleth_client::get_logout_url());
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_general::i_click_on', ['#logout_propagate', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
        // The iframe of each service provider marks its entry when the logout response arrives.
        $this->execute('behat_general::wait_until_exists', ['li.logout.success', 'css_element']);
    }

    /**
     * Add the SimpleSAMLphp test IdP, or skip the scenario.
     *
     * The metadata URL of this site is registered in the IdP beforehand, see
     * docs/providers/simplesamlphp.md.
     *
     * @Given the auth_musaml SimpleSAMLphp test identity provider :name exists
     * @param string $name
     */
    public function simplesamlphp_idp_exists(string $name): void {
        if (!\auth_musaml\tests\simplesamlphp_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_SIMPLESAMLPHP_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\simplesamlphp_client::get_metadata_url());
    }

    /**
     * Log in on the SimpleSAMLphp login page as the test user.
     *
     * @When I log in to SimpleSAMLphp as the auth_musaml test user
     */
    public function simplesamlphp_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['username', TEST_AUTH_MUSAML_SIMPLESAMLPHP_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['password', TEST_AUTH_MUSAML_SIMPLESAMLPHP_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Start single logout at the SimpleSAMLphp IdP, it sends a logout request to this site.
     *
     * @When I log out of SimpleSAMLphp as the auth_musaml test user
     */
    public function simplesamlphp_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\simplesamlphp_client::get_logout_url());
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Add the Apereo CAS test IdP, or skip the scenario.
     *
     * The metadata URL of this site is registered in the IdP beforehand, see
     * docs/providers/cas.md.
     *
     * @Given the auth_musaml CAS test identity provider :name exists
     * @param string $name
     */
    public function cas_idp_exists(string $name): void {
        if (!\auth_musaml\tests\cas_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_CAS_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\cas_client::get_metadata_url());
    }

    /**
     * Log in on the CAS login page as the test user.
     *
     * @When I log in to CAS as the auth_musaml test user
     */
    public function cas_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['username', TEST_AUTH_MUSAML_CAS_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['password', TEST_AUTH_MUSAML_CAS_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Add the LemonLDAP::NG test IdP, or skip the scenario.
     *
     * The metadata URL of this site is registered in the IdP beforehand, see
     * docs/providers/lemonldap.md.
     *
     * @Given the auth_musaml LemonLDAP test identity provider :name exists
     * @param string $name
     */
    public function lemonldap_idp_exists(string $name): void {
        global $DB;

        if (!\auth_musaml\tests\lemonldap_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_LEMONLDAP_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\lemonldap_client::get_metadata_url());
        // The portal keeps a copy of the metadata, wait until it has the new certificate.
        $idpid = (int)$DB->get_field('auth_musaml_idp', 'id', ['name' => $name], MUST_EXIST);
        \auth_musaml\tests\lemonldap_client::wait_for_sp_metadata(\auth_musaml\local\idp::fetch($idpid));
    }

    /**
     * Log in on the LemonLDAP::NG portal as the test user.
     *
     * @When I log in to LemonLDAP as the auth_musaml test user
     */
    public function lemonldap_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['user', TEST_AUTH_MUSAML_LEMONLDAP_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['password', TEST_AUTH_MUSAML_LEMONLDAP_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Log out at the LemonLDAP::NG portal, it sends logout requests to the service
     * providers in iframes; the page is ready once they have answered.
     *
     * @When I log out of LemonLDAP as the auth_musaml test user
     */
    public function lemonldap_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\lemonldap_client::get_logout_url());
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Create an application for this test site in the WSO2 test server and add it as an
     * identity provider, or skip the scenario.
     *
     * @Given the auth_musaml WSO2 test identity provider :name exists
     * @param string $name
     */
    public function wso2_idp_exists(string $name): void {
        if (!\auth_musaml\tests\wso2_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_WSO2_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\wso2_client::ensure_saml_app());
    }

    /**
     * Log in on the WSO2 login page as the test user.
     *
     * @When I log in to WSO2 as the auth_musaml test user
     */
    public function wso2_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['usernameUserInput', \auth_musaml\tests\wso2_client::TEST_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['password', \auth_musaml\tests\wso2_client::TEST_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Start single logout at WSO2, it redirects the browser through every service provider
     * and ends on its logout page.
     *
     * @When I log out of WSO2 as the auth_musaml test user
     */
    public function wso2_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\wso2_client::get_logout_url());
        $exception = new ExpectationException('WSO2 logout did not finish', $this->getSession());
        $this->spin(function () {
            return str_contains($this->getSession()->getCurrentUrl(), '/authenticationendpoint/samlsso_logout.do');
        }, false, false, $exception);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Create an identity provider from a new Casdoor application of this test site.
     *
     * @Given the auth_musaml Casdoor test identity provider :name exists
     * @param string $name
     */
    public function casdoor_idp_exists(string $name): void {
        if (!\auth_musaml\tests\casdoor_client::is_available()) {
            $reason = 'TEST_AUTH_MUSAML_CASDOOR_* constants are not defined';
            throw new \Moodle\BehatExtension\Exception\SkippedException($reason);
        }
        \auth_musaml\local\saml::regenerate_sp_certificate();
        $this->create_test_idp($name, \auth_musaml\tests\casdoor_client::ensure_saml_app());
    }

    /**
     * Log in on the Casdoor login page as the test user.
     *
     * @When I log in to Casdoor as the auth_musaml test user
     */
    public function casdoor_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['username', \auth_musaml\tests\casdoor_client::TEST_USERNAME]);
        $this->execute('behat_forms::i_set_the_field_to', ['password', \auth_musaml\tests\casdoor_client::TEST_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Log in on the Authgear login page as the test user.
     *
     * @When I log in to Authgear as the auth_musaml test user
     */
    public function authgear_login(): void {
        // The first page asks for the email address only, the second for the password.
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['q_login_id', TEST_AUTH_MUSAML_AUTHGEAR_USERNAME]);
        $this->execute('behat_general::i_click_on', ['button.primary-btn[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['x_password', TEST_AUTH_MUSAML_AUTHGEAR_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['button.primary-btn[type=submit]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Sign out on the Authgear logout page, Authgear then sends a logout request to every service provider.
     *
     * @When I log out of Authgear as the auth_musaml test user
     */
    public function authgear_logout(): void {
        $this->getSession()->visit(\auth_musaml\tests\authgear_client::get_logout_url());
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_general::i_click_on', ['button[value=logout]', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
    }

    /**
     * Move an identity provider to a tenant, it then belongs to that login page only.
     *
     * @Given the auth_musaml identity provider :idpname belongs to the tenant :idnumber
     * @param string $idpname
     * @param string $idnumber
     */
    public function idp_belongs_to_tenant(string $idpname, string $idnumber): void {
        global $DB;
        $idpid = $DB->get_field('auth_musaml_idp', 'id', ['name' => $idpname], MUST_EXIST);
        $tenantid = $DB->get_field('tool_mutenancy_tenant', 'id', ['idnumber' => $idnumber], MUST_EXIST);
        \auth_musaml\local\idp::update((object)['id' => $idpid, 'tenantid' => $tenantid]);
    }

    /**
     * Change one flag of an identity provider.
     *
     * @Given the auth_musaml identity provider :idpname has :field set to :value
     * @param string $idpname
     * @param string $field
     * @param string $value
     */
    public function idp_field_set(string $idpname, string $field, string $value): void {
        global $DB;
        $idpid = $DB->get_field('auth_musaml_idp', 'id', ['name' => $idpname], MUST_EXIST);
        \auth_musaml\local\idp::update((object)['id' => $idpid, $field => $value]);
    }

    /**
     * Map the Zitadel test account to a Moodle user.
     *
     * @Given the Zitadel test user is mapped to auth_musaml user :username of :idpname
     * @param string $username
     * @param string $idpname
     */
    public function zitadel_user_mapped(string $username, string $idpname): void {
        global $DB;
        $userid = $DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
        $idpid = $DB->get_field('auth_musaml_idp', 'id', ['name' => $idpname], MUST_EXIST);
        \auth_musaml\local\mapping::create((object)[
            'idpid' => $idpid,
            'userid' => $userid,
            'guid' => \auth_musaml\tests\zitadel_client::get_test_user_id(),
        ]);
    }

    /**
     * Allow the mapped user to keep its own authentication method.
     *
     * @Given the auth_musaml mapping of :username allows other authentication
     * @param string $username
     */
    public function mapping_allows_other_auth(string $username): void {
        global $DB;
        $userid = $DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
        $mapping = \auth_musaml\local\mapping::fetch_by_userid($userid);
        \auth_musaml\local\mapping::update((object)['id' => $mapping->id, 'allowotherauth' => 1]);
    }

    /**
     * Log in on the Zitadel login page as the test user.
     *
     * @When I log in to Zitadel as the auth_musaml test user
     */
    public function zitadel_login(): void {
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['loginName', TEST_AUTH_MUSAML_ZITADEL_USERNAME]);
        $this->execute('behat_general::i_click_on', ['#submit-button', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
        $this->execute('behat_forms::i_set_the_field_to', ['password', TEST_AUTH_MUSAML_ZITADEL_PASSWORD]);
        $this->execute('behat_general::i_click_on', ['#submit-button', 'css_element']);
        $this->execute('behat_general::wait_until_the_page_is_ready');
        // Zitadel may offer to set up a second factor, skip it, the footer may cover the button.
        $selector = '#skip-button, a[href*="skip"], button[name="skip"]';
        $skip = $this->getSession()->getPage()->find('css', $selector);
        if ($skip) {
            $this->getSession()->executeScript(
                'document.querySelector(' . json_encode($selector) . ').scrollIntoView({block: "center"});'
            );
            $skip->click();
            $this->execute('behat_general::wait_until_the_page_is_ready');
        }
    }

    /**
     * Skip the scenario when the test site is not on https.
     *
     * @Given the test site uses https
     */
    public function the_test_site_uses_https(): void {
        global $CFG;
        if (!str_starts_with($CFG->wwwroot, 'https://')) {
            throw new \Moodle\BehatExtension\Exception\SkippedException('The test site does not use https');
        }
    }

    /**
     * Fill a field with the URL of a metadata fixture served by the test site.
     *
     * @When I set the muform field :field to the auth_musaml fixture :fixture URL
     * @param string $field muform element name or label
     * @param string $fixture
     */
    public function set_field_to_fixture_url(string $field, string $fixture): void {
        global $CFG;
        if (!file_exists(__DIR__ . '/../fixtures/' . $fixture)) {
            throw new ExpectationException('Unknown fixture ' . $fixture, $this->getSession());
        }
        $url = $CFG->wwwroot . '/auth/musaml/tests/fixtures/' . $fixture;
        $this->execute('behat_tool_mulib::i_set_the_following_muform_fields', [new TableNode([[$field, $url]])]);
    }

    /**
     * Fill a field with the content of a metadata fixture, the way a downloaded file is pasted.
     *
     * @When I set the muform field :field to the auth_musaml fixture :fixture XML
     * @param string $field muform element name or label
     * @param string $fixture
     */
    public function set_field_to_fixture_xml(string $field, string $fixture): void {
        $path = __DIR__ . '/../fixtures/' . $fixture;
        if (!file_exists($path)) {
            throw new ExpectationException('Unknown fixture ' . $fixture, $this->getSession());
        }
        $table = new TableNode([[$field, file_get_contents($path)]]);
        $this->execute('behat_tool_mulib::i_set_the_following_muform_fields', [$table]);
    }

    #[\Override]
    protected function resolve_page_url(string $page): moodle_url {
        switch (strtolower($page)) {
            case 'identity providers':
                return new moodle_url('/auth/musaml/management/idps.php');
            default:
                throw new Exception('Unrecognised auth_musaml page type "' . $page . '."');
        }
    }

    #[\Override]
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        global $DB;
        $idpid = $DB->get_field('auth_musaml_idp', 'id', ['name' => $identifier], MUST_EXIST);
        switch (strtolower($type)) {
            case 'idp':
                return new moodle_url('/auth/musaml/management/idp.php', ['id' => $idpid]);
            case 'idp attributes':
                return new moodle_url('/auth/musaml/management/attributes.php', ['id' => $idpid]);
            case 'idp mappings':
                return new moodle_url('/auth/musaml/management/users.php', ['id' => $idpid]);
            case 'idp login':
                return new moodle_url('/auth/musaml/login.php', ['id' => $idpid]);
            default:
                throw new Exception('Unrecognised auth_musaml page type "' . $type . '."');
        }
    }
}
