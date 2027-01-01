@auth @auth_musaml @auth_musaml_shibboleth @MuTMS @javascript
Feature: SAML login round trip with the Shibboleth test IdP
  In order to trust the SAML integration
  As a developer
  I need to log in and out through the identity provider most universities run

  Background:
    Given the auth_musaml Shibboleth test identity provider "University login" exists
    And the following config values are set as admin:
      | auth | musaml |

  Scenario: New account is created from the eduPerson attributes
    Given the auth_musaml identity provider "University login" has "autocreate" set to "1"
    When I visit "/login/index.php"
    And I follow "University login"
    And I log in to Shibboleth as the auth_musaml test user
    Then I should see "Shibboleth Tester"
    And I log in as "admin"
    And I am on the "University login" "auth_musaml > idp mappings" page
    Then I should see "Shibboleth Tester"

  Scenario: Single logout ends the session on both sides
    Given the auth_musaml identity provider "University login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "University login"
    And I log in to Shibboleth as the auth_musaml test user
    And I should see "Shibboleth Tester"
    # Shibboleth ends its session, shows its own logout page and answers in a hidden iframe.
    When I follow "Log out" in the user menu
    Then I should see "You have been logged out of the following service"
    And I visit "/user/profile.php"
    And I should see "Log in"
    And "Username" "field" should exist
    # The identity provider session is gone too, a new login asks for credentials again.
    When I visit "/login/index.php"
    And I follow "University login"
    Then "j_username" "field" should exist

  Scenario: Single logout started at the identity provider ends the Moodle session
    Given the auth_musaml identity provider "University login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "University login"
    And I log in to Shibboleth as the auth_musaml test user
    And I should see "Shibboleth Tester"
    When I log out of Shibboleth as the auth_musaml test user
    And I visit "/user/profile.php"
    Then I should see "Log in"
    And "Username" "field" should exist
