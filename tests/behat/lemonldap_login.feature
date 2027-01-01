@auth @auth_musaml @auth_musaml_lemonldap @MuTMS @javascript
Feature: SAML login round trip with the LemonLDAP::NG test IdP
  In order to trust the SAML integration
  As a developer
  I need to log in and out through the portal many French universities run

  Background:
    Given the auth_musaml LemonLDAP test identity provider "Portal login" exists
    And the following config values are set as admin:
      | auth | musaml |

  Scenario: New account is created from the attributes of the identity provider
    Given the auth_musaml identity provider "Portal login" has "autocreate" set to "1"
    When I visit "/login/index.php"
    And I follow "Portal login"
    And I log in to LemonLDAP as the auth_musaml test user
    Then I should see "LemonLDAP Tester"
    And I log in as "admin"
    And I am on the "Portal login" "auth_musaml > idp mappings" page
    Then I should see "LemonLDAP Tester"

  Scenario: Single logout ends the session on both sides
    Given the auth_musaml identity provider "Portal login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Portal login"
    And I log in to LemonLDAP as the auth_musaml test user
    And I should see "LemonLDAP Tester"
    # LemonLDAP::NG accepts the signed logout request and sends the browser back.
    When I follow "Log out" in the user menu
    Then I should see "Log in"
    And "Username" "field" should exist
    # The identity provider session is gone too, a new login asks for credentials again.
    When I visit "/login/index.php"
    And I follow "Portal login"
    Then "password" "field" should exist

  Scenario: Single logout started at the identity provider ends the Moodle session
    Given the auth_musaml identity provider "Portal login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Portal login"
    And I log in to LemonLDAP as the auth_musaml test user
    And I should see "LemonLDAP Tester"
    When I log out of LemonLDAP as the auth_musaml test user
    And I visit "/user/profile.php"
    Then I should see "Log in"
    And "Username" "field" should exist
