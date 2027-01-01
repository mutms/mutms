@auth @auth_musaml @auth_musaml_wso2 @MuTMS @javascript
Feature: SAML login round trip with the WSO2 Identity Server test instance
  In order to trust the SAML integration
  As a developer
  I need to log in and out through the identity server many enterprises run

  Background:
    Given the auth_musaml WSO2 test identity provider "Company login" exists
    And the following config values are set as admin:
      | auth | musaml |

  Scenario: New account is created from the attributes of the identity provider
    Given the auth_musaml identity provider "Company login" has "autocreate" set to "1"
    When I visit "/login/index.php"
    And I follow "Company login"
    And I log in to WSO2 as the auth_musaml test user
    Then I should see "WSO2 Tester"
    And I log in as "admin"
    And I am on the "Company login" "auth_musaml > idp mappings" page
    Then I should see "WSO2 Tester"

  Scenario: Single logout ends the session on both sides
    Given the auth_musaml identity provider "Company login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Company login"
    And I log in to WSO2 as the auth_musaml test user
    And I should see "WSO2 Tester"
    # WSO2 accepts the signed logout request and sends the browser back.
    When I follow "Log out" in the user menu
    Then I should see "Log in"
    And "Username" "field" should exist
    # The identity provider session is gone too, a new login asks for credentials again.
    When I visit "/login/index.php"
    And I follow "Company login"
    Then "password" "field" should exist

  Scenario: Single logout started at the identity provider ends the Moodle session
    Given the auth_musaml identity provider "Company login" has "autocreate" set to "1"
    And I visit "/login/index.php"
    And I follow "Company login"
    And I log in to WSO2 as the auth_musaml test user
    And I should see "WSO2 Tester"
    When I log out of WSO2 as the auth_musaml test user
    And I visit "/user/profile.php"
    Then I should see "Log in"
    And "Username" "field" should exist
