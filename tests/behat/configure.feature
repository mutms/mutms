@tool @tool_mureport @MuTMS @javascript
Feature: Configure system reports
  In order to show the right columns and filters
  As a site administrator
  I need to change the column and filter lists of system reports

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email            |
      | pnovak   | Petr      | Novak    | petr@example.com |

  Scenario: Configure columns, filters and settings on the configuration page
    Given I log in as "admin"
    When I navigate to "Reports > Advanced report builder > System reports" in site administration
    And I search the mureport for "Users test report"
    Then I should see "Users test report" in the ".tool_mureport-table" "css_element"
    When I click on "Configure" action in the "Users test report" mureport row
    Then I should see "Configure Users test report"
    And I should see "Defaults from code are used" in the ".tool_mureport-configure-card" "css_element"
    When I click on "Suspended" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Remove" "button" in the ".tool_mureport-configure-details" "css_element"
    Then I should not see "Suspended" in the ".tool_mureport-configure-tabs" "css_element"
    When I click on "Actions" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Remove" "button" in the ".tool_mureport-configure-details" "css_element"
    And I click on "Add column" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "City/town" "button" in the ".tool_mureport-configure-add" "css_element"
    Then I should see "City/town" in the ".tool_mureport-configure-tabs" "css_element"
    When I click on "Move left" "button" in the ".tool_mureport-configure-details" "css_element"
    And I set the field "Custom title" to "Home {$a->title}"
    And I click on "Check column access" "checkbox" in the ".tool_mureport-configure-details" "css_element"
    Then I should see "Home City/town" in the ".tool_mureport-configure-tabs" "css_element"
    And "[title='Privacy check is switched off']" "css_element" should exist in the ".tool_mureport-configure-tabs" "css_element"
    When I click on "Settings: Department" "button" in the "[data-selector='auser:department'].tool_mureport-configure-filter" "css_element"
    And I click on "Use in multi-search" "checkbox" in the "[data-selector='auser:department'].tool_mureport-configure-filter" "css_element"
    Then "[title='Used in multi-search']" "css_element" should exist in the "[data-selector='auser:department'].tool_mureport-configure-filter" "css_element"
    And I click on "Settings: Suspended" "button" in the "[data-selector='auser:suspended'].tool_mureport-configure-filter" "css_element"
    And "Use in multi-search" "checkbox" should not exist in the "[data-selector='auser:suspended'].tool_mureport-configure-filter" "css_element"
    When I click on "City/town" "checkbox" in the "[data-selector='auser:city'].tool_mureport-configure-filter" "css_element"
    And I click on "Show only offered" "checkbox"
    And I click on "Language" "checkbox" in the "[data-selector='auser:lang'].tool_mureport-configure-filter" "css_element"
    And I click on "Preset" "checkbox" in the "[data-selector='auser:lang'].tool_mureport-configure-filter" "css_element"
    And I set the field "Allow export" to "No"
    And I set the field "Multi-search" to "No"
    And I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then I should see "Home City/town" in the ".tool_mureport-table thead" "css_element"
    And I should not see "Suspended" in the ".tool_mureport-table thead" "css_element"
    And "Actions" "button" should not exist in the "Petr Novak" "table_row"
    And I should see "Language" in the ".tool_mureport-filters" "css_element"
    And I should not see "Export" in the ".tool_mureport-pager" "css_element"
    And ".tool_mureport-search" "css_element" should not exist
    When I navigate to "Reports > Advanced report builder > System reports" in site administration
    Then the following should exist in the mureport:
      | Report | Configured |
      | Users test report | Yes        |
    When I click on "Reset to defaults" action in the "Users test report" mureport row
    And I click on "Reset to defaults" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Report | Configured |
      | Users test report | No         |
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then I should see "Suspended" in the ".tool_mureport-table thead" "css_element"
    And I should not see "City/town" in the ".tool_mureport-table thead" "css_element"
    And "Actions" "button" should exist in the "Petr Novak" "table_row"

  Scenario: Choose how a column is displayed
    Given the following "users" exist:
      | username | firstname | lastname | suspended |
      | user1    | Adam      | Abel     | 1         |
    And I log in as "admin"
    When I am on the "tool_mureport:test_fixture_users" "tool_mureport > System report" page
    And I remove the "Suspended" mureport filter
    Then I should see "Suspended" in the "Adam Abel" "table_row"
    When I navigate to "Reports > Advanced report builder > System reports" in site administration
    And I search the mureport for "Users test report"
    And I click on "Configure" action in the "Users test report" mureport row
    And I click on "Full name" "button" in the ".tool_mureport-configure-tabs" "css_element"
    Then the field "Display" matches value "Default (Picture, name and status)"
    When I set the field "Display" to "Name"
    And I click on "Suspended" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Full name" "button" in the ".tool_mureport-configure-tabs" "css_element"
    Then the field "Display" matches value "Name"
    When I click on "Add column" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Time created" "button" in the ".tool_mureport-configure-add" "css_element"
    Then I should see "Date format" in the ".tool_mureport-configure-details" "css_element"
    When I set the field "Date format" to "strftimedaydatetime"
    And I click on "Suspended" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Time created" "button" in the ".tool_mureport-configure-tabs" "css_element"
    Then the field "Date format" matches value "strftimedaydatetime"
    When I set the field "Display" to "Date"
    Then the field "Date format" matches value ""
    When I am on the "tool_mureport:test_fixture_users" "tool_mureport > System report" page
    Then I should see "Adam Abel" in the ".tool_mureport-table" "css_element"
    And I should not see "Suspended" in the "Adam Abel" "table_row"
    And "Adam Abel" "link" should not exist in the ".tool_mureport-table" "css_element"

  Scenario: Configure report from the report page
    Given the following "users" exist:
      | username | firstname | lastname | email            | city   |
      | jnovak   | Jana      | Novak    | jana@example.com | Prague |
    And I log in as "admin"
    And I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I search the mureport for "Novak"
    Then the mureport should have 2 rows
    When I click on "Report tools" "button" in the ".tool_mureport-pager" "css_element"
    And I click on "Configure report" "button" in the ".tool_mureport-menu" "css_element"
    Then I should see "Configure report for all users"
    When I click on "Reload report after each change" "checkbox"
    And I click on "Add column" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "City/town" "button" in the ".tool_mureport-configure-add" "css_element"
    Then I should see "City/town" in the ".tool_mureport-configure-tabs" "css_element"
    And I should not see "City/town" in the ".tool_mureport-table thead" "css_element"
    When I click on "Reload report after each change" "checkbox"
    Then I should see "City/town" in the ".tool_mureport-table thead" "css_element"
    And the following should exist in the mureport:
      | Full name  | City/town |
      | Jana Novak | Prague    |
    And the mureport should have 2 rows
    When I click on "Suspended" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Remove" "button" in the ".tool_mureport-configure-details" "css_element"
    Then I should not see "Suspended" in the ".tool_mureport-table thead" "css_element"
    When I reload the page
    Then I should see "Configure report for all users"
    And the mureport should have 2 rows
    When I click on "Reset columns" "button" in the ".tool_mureport-configure-card" "css_element"
    And I click on "Reset columns" "button" in the "dialog[open]" "css_element"
    Then I should see "Suspended" in the ".tool_mureport-table thead" "css_element"
    And I should not see "City/town" in the ".tool_mureport-table thead" "css_element"
    When I click on "Reload report after each change" "checkbox"
    And I click on "Suspended" "button" in the ".tool_mureport-configure-tabs" "css_element"
    And I click on "Remove" "button" in the ".tool_mureport-configure-details" "css_element"
    Then I should see "Suspended" in the ".tool_mureport-table thead" "css_element"
    When I click on "Close" "button" in the ".tool_mureport-configure-card" "css_element"
    Then I should not see "Configure report for all users"
    And I should not see "Suspended" in the ".tool_mureport-table thead" "css_element"
    And I log out
    And the following "role capability" exists:
      | role                         | user   |
      | moodle/user:update           | allow  |
    When I log in as "jnovak"
    And I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then the mureport should have 3 rows
    And "Report tools" "button" should not exist

  Scenario: Configured report columns and settings from generators
    Given the following "custom profile fields" exist:
      | datatype | shortname | name     |
      | text     | division  | Division |
      | checkbox | mentor    | Mentor   |
    And the following "users" exist:
      | username | firstname | lastname | profile_field_division | profile_field_mentor |
      | jsmith   | John      | Smith    | Engineering            | 1                    |
    And all custom profile fields are cached
    And the following "tool_mureport > report_columns" exist:
      | report | selector                  | title            | showtitle |
      | Users test report | auser:fullname            |                  |           |
      | Users test report | auser:profilefield:mentor | Is {$a->title}   |           |
      | Users test report | auser:allprofilefields    | HR {$a->title}   |           |
      | Users test report | auser:actions             | User {$a->title} | 1         |
    And the following "tool_mureport > report_filters" exist:
      | report | selector               | multisearch |
      | Users test report | auser:allprofilefields | 1           |
    And the following "tool_mureport > report_settings" exist:
      | report | name             | value       |
      | Users test report | export           | 0           |
      | Users test report | multisearchlabel | Find people |
    When I log in as "admin"
    And I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then I should see "Is Mentor" in the ".tool_mureport-table thead" "css_element"
    And I should see "HR Division" in the ".tool_mureport-table thead" "css_element"
    And I should not see "HR Mentor" in the ".tool_mureport-table thead" "css_element"
    And I should not see "Email address" in the ".tool_mureport-table thead" "css_element"
    And I should see "User Actions" in the ".tool_mureport-table thead" "css_element"
    And the following should exist in the mureport:
      | Full name  | Is Mentor | HR Division |
      | John Smith | Yes       | Engineering |
    And I should not see "Export" in the ".tool_mureport-pager" "css_element"
    When I set the field "Find people" to "engineer"
    Then the mureport should have 1 rows
    And I set the field "Find people" to ""
    When I set the "Division" mureport filter to "Engineering"
    Then the mureport should have 1 rows

  Scenario: Report tools show SQL and open the configuration page
    Given I log in as "admin"
    And I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I search the mureport for "Novak"
    Then I should see "DB reads" in the ".tool_mureport-pager" "css_element"
    When I click on "Report tools" "button" in the ".tool_mureport-pager" "css_element"
    And I click on "Show report SQL" "button" in the ".tool_mureport-menu" "css_element"
    Then I should see "SELECT COUNT(1)" in the "dialog.tool_mureport-debugsql" "css_element"
    And I should see "Novak" in the "dialog.tool_mureport-debugsql" "css_element"
    And I click on "Copy to clipboard" "button" in the "[data-query='rows']" "css_element"
    Then I should see "Text copied to clipboard" in the "dialog.tool_mureport-debugsql" "css_element"
    When I click on "Close" "button" in the "dialog.tool_mureport-debugsql" "css_element"
    Then "dialog.tool_mureport-debugsql" "css_element" should not exist
    When I click on "Report tools" "button" in the ".tool_mureport-pager" "css_element"
    And I click on "Open configuration page" "link" in the ".tool_mureport-menu" "css_element"
    Then I should see "Configure Users test report"

  Scenario: Any system report is shown by the Behat fixture page
    Given I log in as "admin"
    When I am on the "tool_mureport:reports" "tool_mureport > System report" page
    And I search the mureport for "Users test report"
    Then the following should exist in the mureport:
      | Report            |
      | Users test report |
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then the following should exist in the mureport:
      | Full name  |
      | Petr Novak |
