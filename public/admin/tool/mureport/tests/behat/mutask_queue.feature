@tool @tool_mureport @MuTMS @javascript
Feature: Advanced task queue report
  In order to see whether the site keeps up with sync requests and jobs
  As a site administrator or manager
  I need to view the advanced task queue

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | manager  | Marie     | Manager  | manager@example.com  |
    And the following "role assigns" exist:
      | user    | role    | contextlevel | reference |
      | manager | manager | System       |           |

  Scenario: Administrator opens the advanced task queue
    Given I log in as "admin"
    When I navigate to "Server > Advanced tasks > Advanced task queue" in site administration
    Then I should see "Advanced task queue" in the "page-header" "region"
    And I should see "Time queued" in the ".tool_mureport-table thead" "css_element"
    And I should see "Task class" in the ".tool_mureport-table thead" "css_element"
    And I should see "Status" in the ".tool_mureport-table thead" "css_element"

  Scenario: Manager views the advanced task queue without changing settings
    Given I log in as "manager"
    When I navigate to "Server > Advanced tasks > Advanced task queue" in site administration
    Then I should see "Advanced task queue" in the "page-header" "region"
    And I should see "Task class" in the ".tool_mureport-table thead" "css_element"
    And I navigate to "Server > Advanced tasks" in site administration
    And I should not see "Maximum dequeue time"
