@auth @auth_musaml @auth_musaml_casdoor @MuTMS @javascript
Feature: SAML login round trip with the Casdoor test IdP
  In order to trust the SAML integration
  As a developer
  I need to log in and out through a Casdoor application

  Background:
    Given the auth_musaml Casdoor test identity provider "Team login" exists
    And the following config values are set as admin:
      | auth | musaml |

  Scenario: New account is created from the attributes of the identity provider
    Given the auth_musaml identity provider "Team login" has "autocreate" set to "1"
    When I visit "/login/index.php"
    And I follow "Team login"
    And I log in to Casdoor as the auth_musaml test user
    # Casdoor sends the display name only, the provider splits it.
    Then I should see "Casdoor Tester"
    And I log in as "admin"
    And I am on the "Team login" "auth_musaml > idp mappings" page
    Then I should see "Casdoor Tester"

  Scenario: Single logout ends the session on both sides
    Given the auth_musaml identity provider "Team login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Team login"
    And I log in to Casdoor as the auth_musaml test user
    And I should see "Casdoor Tester"
    When I follow "Log out" in the user menu
    Then I should see "Log in"
    And "Username" "field" should exist
    # The identity provider session is gone too, a new login asks for credentials again.
    When I visit "/login/index.php"
    And I follow "Team login"
    Then "password" "field" should exist
