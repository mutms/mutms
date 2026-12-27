@enrol @enrol_muprog @tool_muprog @MuTMS @javascript @camp_screenshots
Feature: Program enrolment camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "categories" exist:
      | name              | category | idnumber |
      | Health and safety | 0        | HS       |
    And the following "courses" exist:
      | fullname                    | shortname | category |
      | First Aid Fundamentals      | CFB1      | HS       |
      | Emergency First Aid Toolkit | CFB2      | HS       |
    And the following "tool_muprog > programs" exist:
      | fullname           | idnumber | category |
      | Basic First Aid    | FA1      | HS       |
      | Advanced First Aid | FA2      | HS       |
    And the following "tool_muprog > program_items" exist:
      | program            | course                      |
      | Basic First Aid    | First Aid Fundamentals      |
      | Basic First Aid    | Emergency First Aid Toolkit |
      | Advanced First Aid | First Aid Fundamentals      |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
      | liam     | Liam      | Smith    | liam@example.com   |
      | olivia   | Olivia    | Brown    | olivia@example.com |
      | noah     | Noah      | Davis    | noah@example.com   |
      | ava      | Ava       | Wilson   | ava@example.com    |
      | lucas    | Lucas     | Taylor   | lucas@example.com  |
    And the following "course enrolments" exist:
      | user | course | role           |
      | liam | CFB1   | editingteacher |
    And the following "tool_muprog > program_allocations" exist:
      | program            | user   |
      | Basic First Aid    | emma   |
      | Basic First Aid    | olivia |
      | Basic First Aid    | noah   |
      | Basic First Aid    | ava    |
      | Advanced First Aid | lucas  |
      | Advanced First Aid | ava    |

  Scenario: Make camp screenshots of program enrolment
    Given I log in as "admin"
    And I am on the "First Aid Fundamentals" "enrolment methods" page
    And I click on "Close course index" "button"
    And I reload the page
    And I change viewport size to "1280x730"
    Then I should see "Program (Basic First Aid)"
    And I should see "Program (Advanced First Aid)"
    And I make camp screenshot "methods.png" for "enrol_muprog" plugin

    When I am on the "First Aid Fundamentals" "enrolled users" page
    And I change viewport size to "1280x930"
    And I click on "Program (Basic First Aid)" "icon" in the "Emma Johnson" "table_row"
    Then I should see "Program (Basic First Aid)" in the "Enrolment details" "dialogue"
    And I make camp screenshot "participants.png" for "enrol_muprog" plugin
