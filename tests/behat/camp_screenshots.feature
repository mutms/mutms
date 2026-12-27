@tool @tool_musudo @MuTMS @javascript @camp_screenshots
Feature: Privileged sessions camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
      | liam     | Liam      | Smith    | liam@example.com   |
      | olivia   | Olivia    | Brown    | olivia@example.com |
    And the following "categories" exist:
      | name  | category | idnumber |
      | Sales | 0        | SALES    |

  Scenario: Make camp screenshots of privileged sessions
    Given I log in as "admin"
    And I set the following administration settings values:
      | MFA plugin enabled | 1 |
    And I change viewport size to "1280x720"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User         | emma          |
      | Note         | Helpdesk lead |
      | MFA required | 1             |
      | roleid_0     | Manager       |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | olivia          |
      | Note     | Course designer |
      | roleid_0 | Course creator  |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User                | liam                |
      | Note                | Sales administrator |
      | roleid_0            | Manager             |
      | level_0             | category            |
      | categorycontextid_0 | Sales               |
    And I change viewport size to "1280x800"
    And I make camp screenshot "add.png" for "tool_musudo" plugin
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name    | Note                | Privileges                 |
      | Emma Johnson | Helpdesk lead       | Manager in System          |
      | Liam Smith   | Sales administrator | Manager in Category: Sales |
      | Olivia Brown | Course designer     | Course creator in System   |
    And I change viewport size to "1280x640"
    And I make camp screenshot "users.png" for "tool_musudo" plugin
    And I log out

    When I log in as "liam"
    And I set the MFA secret field with valid code for "liam"
    And I wait "1" seconds
    And I change viewport size to "1280x560"
    And I follow "Start privileged session" in the user menu
    Then I should see "Manager in Category: Sales"
    And I should see "Privileged session ends automatically after 1 hour."
    And I make camp screenshot "start.png" for "tool_musudo" plugin
    And I press "Continue"
    Then I should see "Privileged session has started."
    And "End privileged session (ends at" "link" should exist
    And I make camp screenshot "active.png" for "tool_musudo" plugin
