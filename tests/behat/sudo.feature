@tool @tool_musudo @MuTMS
Feature: Test tool_musudo privileged session
  Background:
    Given unnecessary Admin bookmarks block gets deleted
    And the following "users" exist:
      | username  | firstname | lastname  | email                |
      | manager1  | First     | Manager   | manager1@example.com |
      | manager2  | Second    | Manager   | manager2@example.com |

  @javascript
  Scenario: User may sudo to manager role at system context with MFA disabled
    Given I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager1 |
      | roleid_0 | Manager  |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I log out

    And I log in as "manager 1"
    And I should not see "Site administration"

    When I follow "Start privileged session" in the user menu
    And I should see "Manager in System"
    And I press "Continue"
    Then I should see "Privileged session has started."
    And I should see "Site administration"

    When I follow "End privileged session" in the user menu
    Then I should see "Privileged session has ended."
    And I should not see "Site administration"

  @javascript
  Scenario: User may sudo to manager role at system context with MFA enabled
    And I log in as "admin"
    And I set the following administration settings values:
      | MFA plugin enabled | 1 |
    And I change viewport size to "medium"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User         | manager1 |
      | roleid_0     | Manager  |
      | MFA required | 0        |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User         | manager2 |
      | roleid_0     | Manager  |
      | MFA required | 1        |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "manager1"
    And I set the MFA secret field with valid code for "manager1"
    And I wait "1" seconds
    And I follow "Start privileged session" in the user menu
    And I press "Continue"
    Then I should see "Privileged session has started."
    And I should see "Site administration"
    And I log out

    When I log in as "manager2"
    And I set the MFA secret field with valid code for "manager2"
    And I wait "1" seconds
    And I follow "Start privileged session" in the user menu
    And I should see "Manager in System"
    And I set the MFA secret field with valid code for "manager2"
    Then I should see "Privileged session has started."
    And I should see "Site administration"
    And I log out

  @javascript
  Scenario: Sudo user gets locked out if invalid MFA code provided repeatedly
    And I log in as "admin"
    And I set the following administration settings values:
      | MFA plugin enabled | 1 |
      | Lockout threshold  | 3 |
    And I change viewport size to "medium"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User         | manager1 |
      | roleid_0     | Manager  |
      | MFA required | 1        |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "manager1"
    And I set the MFA secret field with valid code for "manager1"
    And I wait "1" seconds
    And I follow "Start privileged session" in the user menu
    And I set the following fields to these values:
      | Enter code | 123456 |
    And I should see "Wrong code. Try again."
    And I should see "You have 2 attempts left."
    And I wait "1" seconds
    And I set the following fields to these values:
      | Enter code | 654321 |
    And I should see "Wrong code. Try again."
    And I should see "You have 1 attempts left."
    And I set the following fields to these values:
      | Enter code | 123456 |
    And I should see "Locked"
    And I press "Cancel"
    And I log out

    When I log in as "manager1"
    Then I should see "Unable to authenticate"

  @javascript
  Scenario: Privileged session follows changes of privileges on server
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | CAT1     |
    And I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager1 |
      | roleid_0 | Manager  |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I log out
    And I log in as "manager1"
    And I follow "Start privileged session" in the user menu
    And I press "Continue"
    And I should see "Site administration"

    # Moodle reloads capabilities after role changes, the privileges must stay.
    When the following "course enrolments" exist:
      | user     | course | role    |
      | manager1 | C1     | student |
    And I reload the page
    Then I should see "Site administration"

    When the privileges of "manager1" are changed to "manager" role in "CAT1" category
    And I reload the page
    Then I should not see "Site administration"
    And "End privileged session" "link" should exist
    And I am on course index
    And I follow "Cat 1"
    And "Upload courses" "link" should exist in the ".secondary-navigation" "css_element"

    When the privileged user "manager1" is removed
    And I reload the page
    Then I should see "Privileged session has ended because your privileges were removed."
    And "End privileged session" "link" should not exist
    And "Upload courses" "link" should not exist

  @javascript
  Scenario: Privileged session requiring MFA cannot start when MFA plugin is disabled
    Given I log in as "admin"
    And I set the following administration settings values:
      | MFA plugin enabled | 1 |
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User         | manager1 |
      | roleid_0     | Manager  |
      | MFA required | 1        |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I should not see "Some privileged users require MFA"
    And I set the following administration settings values:
      | MFA plugin enabled | 0 |
    And I navigate to "Users > Permissions > Privileged users" in site administration
    Then I should see "Some privileged users require MFA, but the MFA plugin is disabled. They cannot start privileged sessions."
    And I log out

    When I log in as "manager1"
    And I follow "Start privileged session" in the user menu
    And I press "Continue"
    Then I should see "MFA is required but the MFA plugin is disabled, contact the administrator."
    And I should not see "Privileged session has started."
    And I should not see "Site administration"
    And I log out

    When I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I click on "Update privileged user" action in the "First Manager" mureport row
    And I set the following muform fields in the "dialog[open]" "css_element":
      | MFA required | 0 |
    And I click on "Update privileged user" "button" in the "dialog[open]" "css_element"
    Then I should not see "Some privileged users require MFA"
    And I click on "Update privileged user" action in the "First Manager" mureport row
    And I should not see "MFA required" in the "dialog[open]" "css_element"
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "manager1"
    And I follow "Start privileged session" in the user menu
    And I press "Continue"
    Then I should see "Privileged session has started."
    And I should see "Site administration"

  @javascript
  Scenario: Privileged session ends automatically after maximum duration
    Given I log in as "admin"
    And I navigate to "Users > Permissions > Privileged session settings" in site administration
    And I should see "Maximum duration of privileged session"
    And the field "s_tool_musudo_maxduration[v]" matches value "1"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager1 |
      | roleid_0 | Manager  |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "manager1"
    And I follow "Start privileged session" in the user menu
    And I should see "Privileged session ends automatically after 1 hour."
    And I press "Continue"
    Then I should see "Privileged session has started. It ends automatically at"
    And "End privileged session (ends at" "link" should exist
    And I should see "Site administration"

    When the following config values are set as admin:
      | maxduration | 1 | tool_musudo |
    And I wait "2" seconds
    And I reload the page
    Then I should see "Privileged session has ended because it reached the maximum duration"
    And I should not see "Site administration"
