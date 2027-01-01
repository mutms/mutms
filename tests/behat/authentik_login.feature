@auth @auth_musaml @auth_musaml_authentik @MuTMS @javascript
Feature: SAML login round trip with the authentik test instance
  In order to trust the SAML integration
  As a developer
  I need to log in and out through an identity provider that sends the full name only

  Background:
    Given the auth_musaml authentik test identity provider "Company login" exists
    And the following config values are set as admin:
      | auth | musaml |

  Scenario: New account is created with the full name split into first and last name
    Given the auth_musaml identity provider "Company login" has "autocreate" set to "1"
    When I visit "/login/index.php"
    And I follow "Company login"
    And I log in to authentik as the auth_musaml test user
    Then I should see "Authentik Tester"
    And I log in as "admin"
    And I navigate to "Users > Accounts > Browse list of users" in site administration
    Then the following should exist in the "reportbuilder-table" table:
      | First name / Last name | Email address            |
      | Authentik Tester       | musamltester@example.net |

  Scenario: Single logout ends the session on both sides
    Given the auth_musaml identity provider "Company login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Company login"
    And I log in to authentik as the auth_musaml test user
    And I should see "Authentik Tester"
    # The native logout method sends the browser back to Moodle.
    When I follow "Log out" in the user menu
    Then I should see "Log in"
    And "Username" "field" should exist

  Scenario: Single logout started at the identity provider ends the Moodle session
    Given the auth_musaml identity provider "Company login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Company login"
    And I log in to authentik as the auth_musaml test user
    And I should see "Authentik Tester"
    When I log out of authentik as the auth_musaml test user
    And I visit "/user/profile.php"
    Then I should see "Log in"
    And "Username" "field" should exist
