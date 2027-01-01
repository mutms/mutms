@auth @auth_musaml @auth_musaml_cas @MuTMS @javascript
Feature: SAML login round trip with the Apereo CAS test IdP
  In order to trust the SAML integration
  As a developer
  I need to log in and out through the CAS server many universities run

  Background:
    Given the auth_musaml CAS test identity provider "Campus login" exists
    And the following config values are set as admin:
      | auth | musaml |

  Scenario: New account is created from the attributes of the identity provider
    Given the auth_musaml identity provider "Campus login" has "autocreate" set to "1"
    When I visit "/login/index.php"
    And I follow "Campus login"
    And I log in to CAS as the auth_musaml test user
    Then I should see "CAS Tester"
    And I log in as "admin"
    And I am on the "Campus login" "auth_musaml > idp mappings" page
    Then I should see "CAS Tester"

  Scenario: Single logout ends the session on both sides
    Given the auth_musaml identity provider "Campus login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Campus login"
    And I log in to CAS as the auth_musaml test user
    And I should see "CAS Tester"
    # CAS accepts the signed logout request and offers a button back to Moodle.
    When I follow "Log out" in the user menu
    And I press "Logout"
    Then I should see "Log in"
    And "Username" "field" should exist
    # The identity provider session is gone too, a new login asks for credentials again.
    When I visit "/login/index.php"
    And I follow "Campus login"
    Then "password" "field" should exist
