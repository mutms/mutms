@tool @tool_muloginas @MuTMS @javascript
Feature: Test Log in as via Incognito window
  Background:
    Given the following "users" exist:
      | username  | firstname | lastname  | email                 |
      | manager1  | Manager   | 1         | manager1@example.com  |
      | manager2  | Manager   | 2         | manager2@example.com  |
      | student1  | Student   | 1         | student1@example.com  |
      | student2  | Student   | 2         | student2@example.com  |
    And the following "role assigns" exist:
      | user      | role         | contextlevel | reference |
      | manager1  | manager      | System       |           |
      | manager2  | manager      | System       |           |

  Scenario: Manager can see Log in as (via new Incognito window) link
    Given I am on the "student1" "user > profile" page logged in as manager1
    Then I should see "Log in as (via new Incognito window)"

  Scenario: Manager can Log in as user via Incognito window and log out
    Given I am on the "student1" "user > profile" page logged in as manager1
    When I click on "Log in as (via new Incognito window)" "button"
    And I open the Log in as link in a new Incognito window
    Then I should see "You are now logged in as \"Student 1\" user, log out or close this window when finished."

    When I click on "#user-menu-toggle" "css_element"
    And I click on "Log out" "link" in the "#usernavigation" "css_element"
    Then I should see "\"Log in as\" session terminated, close this window to continue."
    And I am on site homepage
    And I should not see "Student 1"
    And "Log in" "button" should exist

  Scenario: Log in as popup works with special characters in user name
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | student3 | Back \    | O'Brien\ | student3@example.com |
    And I am on the "student3" "user > profile" page logged in as manager1
    When I click on "Log in as (via new Incognito window)" "button"
    Then I should see "Back \ O'Brien" in the ".modal-title" "css_element"
