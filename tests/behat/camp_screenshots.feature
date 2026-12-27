@tool @tool_mureport @MuTMS @javascript @camp_screenshots
Feature: Advanced report builder camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "custom profile field categories" exist:
      | name       |
      | Employment |
    And the following "custom profile fields" exist:
      | datatype | shortname  | name            | category   | param1                       |
      | text     | employeeid | Employee ID     | Employment |                              |
      | menu     | emptype    | Employment type | Employment | Full time\nPart time\nIntern |
      | text     | jobtitle   | Job title       | Employment |                              |
      | text     | costcentre | Cost centre     | Employment |                              |
      | text     | office     | Office          | Employment |                              |
      | checkbox | mentor     | Mentor          | Employment |                              |
      | checkbox | remote     | Remote worker   | Employment |                              |
      | datetime | startdate  | Start date      | Employment |                              |

  Scenario: Make camp screenshots of advanced report builder
    # Caching of profile fields queues advanced tasks shown in the report.
    Given I log in as "admin"
    And I navigate to "Users > Accounts > Cached profile fields" in site administration
    And I click on "Cache field" "link" in the "Employee ID" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Employment type" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Job title" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Cost centre" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Office" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I run all ad-hoc tasks
    And I click on "Cache field" "link" in the "Mentor" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Remote worker" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Start date" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"

    When I navigate to "Server > Advanced tasks > Advanced task queue" in site administration
    Then the mureport should have 8 rows
    When I set the "Status" mureport filter to "Queued"
    Then the mureport should have 3 rows
    And I save the mureport filters as "Waiting tasks"
    And I set the "Status" mureport filter to "Failed"
    And I save the mureport filters as "Failed tasks"
    And I set the "Status" mureport filter to "Executed"
    And I save the mureport filters as "Executed tasks"
    And I reset the mureport filters
    Then the mureport should have 8 rows

    When I click on "+ Filter" "button"
    And I click on "Status" "button" in the ".tool_mureport-menu" "css_element"
    And I click on "Queued" "checkbox" in the ".tool_mureport-popover" "css_element"
    And I click on "Executed" "checkbox" in the ".tool_mureport-popover" "css_element"
    And I change viewport size to "1280x760"
    Then the mureport should have 8 rows
    And I make camp screenshot "filters.png" for "tool_mureport" plugin
    And I press the escape key

    When I reset the mureport filters
    And I click on "Saved filters ▾" "button"
    And I wait "1" seconds
    Then I should see "Waiting tasks" in the ".tool_mureport-panel" "css_element"
    And I make camp screenshot "savedfilters.png" for "tool_mureport" plugin
    And I click on "Close" "button" in the ".tool_mureport-panel" "css_element"

    When I click on "Export" "button" in the ".tool_mureport-pager" "css_element"
    Then I should see "Excel spreadsheet (.xlsx)"
    And I make camp screenshot "export.png" for "tool_mureport" plugin
    And I press the escape key

    When I click on "Report tools" "button" in the ".tool_mureport-pager" "css_element"
    And I click on "Configure report" "button" in the ".tool_mureport-menu" "css_element"
    Then I should see "Configure report for all users"
    And I click on "Add column" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Time dequeued" "button" in the ".tool_mureport-configure-add" "css_element"
    And I change viewport size to "1280x900"
    And I wait "1" seconds
    And I make camp screenshot "configure.png" for "tool_mureport" plugin
    And I click on "Close" "button" in the ".tool_mureport-configure-card" "css_element"

    When I navigate to "Reports > Advanced report builder > System reports" in site administration
    And I search the mureport for "mutask_queue"
    Then the following should exist in the mureport:
      | Report              | Configured |
      | Advanced task queue | Yes        |
    And I click on "Configure" action in the "Advanced task queue" mureport row
    Then I should see "Configure Advanced task queue"
    And I click on "Settings" "button" in the ".tool_mureport-configure-section" "css_element"
    And I click on "Columns" "button"
    And I click on "Find filter" "field"
    And I change viewport size to "1280x860"
    Then I should see "Task class" in the "[data-selector='mutask:classname'].tool_mureport-configure-filter" "css_element"
    And I make camp screenshot "configurepage.png" for "tool_mureport" plugin
