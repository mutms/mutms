@tool @tool_mureport @MuTMS @javascript @accessibility
Feature: Test users report
  In order to manage user accounts
  As a site administrator
  I need to search, filter, sort and suspend users without page reloads

  Background:
    Given the following "users" exist:
      | username | firstname | lastname  | email             | city   |
      | pnovak   | Petr      | Novak     | petr@example.com  | Prague |
      | jsvoboda | Jana      | Svobodova | jana@example.com  | Brno   |
      | kdvorak  | Karel     | Dvorak    | karel@example.com | Prague |

  Scenario: Search, filter and sort users
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then I should see "4 rows"
    And I should see "1–4 of 4" in the ".tool_mureport-pager" "css_element"
    And I should see "Suspended: No" in the ".tool_mureport-filters" "css_element"
    And I should not see "Authentication" in the ".tool_mureport-filters" "css_element"
    And I should not see "Reset" in the ".tool_mureport-filters" "css_element"
    And I should see "Petr Novak"
    And I should see "Jana Svobodova"
    And the page should meet accessibility standards
    When I set the field "Search users" to "novak"
    Then I should see "1 rows"
    And I should see "Petr Novak"
    And I should not see "Jana Svobodova"
    When I click on "Reset" "button"
    Then I should see "4 rows"
    When I click on "+ Filter" "button"
    And I set the field "Find filter" to "city"
    And I click on "City/town" "button" in the ".tool_mureport-menu" "css_element"
    Then the focused element is "City/town" "field"
    And I press the escape key
    Then I should see "City/town: Any" in the ".tool_mureport-filters" "css_element"
    And I should see "4 rows"
    When I click on "City/town: Any" "button"
    And I set the field "City/town" to "prague"
    Then I should see "2 rows"
    And I should see "City/town: \"prague\"" in the ".tool_mureport-filters" "css_element"
    And I press the escape key
    When I click on "Remove filter" "button" in the "[data-filter='auser:suspended']" "css_element"
    Then I should not see "Suspended" in the ".tool_mureport-filters" "css_element"
    And I should see "Karel Dvorak"
    And I should not see "Jana Svobodova"
    And "Karel Dvorak" "table_row" should appear before "Petr Novak" "table_row"
    When I click on "Full name" "button" in the "thead" "css_element"
    Then "Petr Novak" "table_row" should appear before "Karel Dvorak" "table_row"
    When I reload the page
    Then I should see "2 rows"
    And I should not see "Suspended" in the ".tool_mureport-filters" "css_element"
    And "Petr Novak" "table_row" should appear before "Karel Dvorak" "table_row"
    When I click on "Reset" "button"
    Then I should see "4 rows"
    And I should see "Suspended: No" in the ".tool_mureport-filters" "css_element"
    And I should not see "City/town" in the ".tool_mureport-filters" "css_element"

  Scenario: Page through users
    Given the following "users" exist:
      | username | firstname | lastname |
      | user01   | User      | Page01   |
      | user02   | User      | Page02   |
      | user03   | User      | Page03   |
      | user04   | User      | Page04   |
      | user05   | User      | Page05   |
      | user06   | User      | Page06   |
      | user07   | User      | Page07   |
      | user08   | User      | Page08   |
      | user09   | User      | Page09   |
      | user10   | User      | Page10   |
      | user11   | User      | Page11   |
      | user12   | User      | Page12   |
      | user13   | User      | Page13   |
      | user14   | User      | Page14   |
      | user15   | User      | Page15   |
      | user16   | User      | Page16   |
      | user17   | User      | Page17   |
    And I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then I should see "1–20 of 21" in the ".tool_mureport-pager" "css_element"
    And the page should meet accessibility standards
    When I click on "Page 2" "button"
    Then I should see "21–21 of 21" in the ".tool_mureport-pager" "css_element"
    When I click on "Previous page" "button"
    Then I should see "1–20 of 21" in the ".tool_mureport-pager" "css_element"
    When I click on "Bulk actions" "button"
    And I click on "Suspend user accounts" "button" in the ".tool_mureport-menu" "css_element"
    And I click on "Select all on this page" "checkbox"
    Then I should see "Bulk action selection: 20" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Select row" "checkbox" in the "User Page05" "table_row"
    Then I should see "Bulk action selection: 19" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Select row" "checkbox" in the "User Page05" "table_row"
    Then I should see "Bulk action selection: 20" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Select row" "checkbox" in the "User Page06" "table_row"
    And I click on "Select row" "checkbox" in the "User Page07" "table_row"
    Then I should see "Bulk action selection: 18" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Select all on this page" "checkbox"
    Then I should see "Bulk action selection: 20" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Page 2" "button"
    Then I should see "Bulk action selection: 20 (20 not visible)" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Previous page" "button"
    And I click on "Select all on this page" "checkbox"
    Then I should see "Bulk action selection: 0" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Cancel selection" "button" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "1–20 of 21" "button"
    Then I should see "Report preferences" in the ".tool_mureport-panel" "css_element"
    When I click on "Report settings" "button" in the ".tool_mureport-panel" "css_element"
    And I press the escape key
    Then I should see "Rows per page" in the ".tool_mureport-panel" "css_element"
    And I set the field "Rows per page" to "10"
    Then I should see "1–10 of 21" in the ".tool_mureport-pager" "css_element"
    And the page should meet accessibility standards
    When I reload the page
    Then I should see "1–10 of 21" in the ".tool_mureport-pager" "css_element"

  Scenario: Suspend and unsuspend user from the report
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I set the field "Search users" to "novak"
    Then I should see "1 rows"
    When I click on "Actions" "button" in the "Petr Novak" "table_row"
    And I click on "Suspend user account" "link" in the ".tool_mureport-menu" "css_element"
    And I click on "Suspend user account" "button" in the "dialog[open]" "css_element"
    Then I should see "0 rows"
    And I should not see "Petr Novak"
    When I click on "Remove filter" "button" in the "[data-filter='auser:suspended']" "css_element"
    Then I should see "1 rows"
    And I should see "Suspended" in the "Petr Novak" "table_row"
    And I should see "Petr Novak" in the "tr.tool_mureport-row-muted" "css_element"
    When I click on "Actions" "button" in the "Petr Novak" "table_row"
    And I click on "Activate user account" "link" in the ".tool_mureport-menu" "css_element"
    And I click on "Activate user account" "button" in the "dialog[open]" "css_element"
    Then I should not see "Suspended" in the "Petr Novak" "table_row"
    And "tr.tool_mureport-row-muted" "css_element" should not exist

  Scenario: Suspend users in bulk with selection kept across searches
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    Then "Select row" "checkbox" should not exist
    When I click on "Bulk actions" "button"
    And I click on "Suspend user accounts" "button" in the ".tool_mureport-menu" "css_element"
    Then "Select row" "checkbox" should exist in the "Petr Novak" "table_row"
    And "Select row" "checkbox" should not exist in the "Admin User" "table_row"
    And I should see "Bulk action selection: 0" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Select row" "checkbox" in the "Petr Novak" "table_row"
    And I set the field "Search users" to "svobodova"
    Then I should see "Bulk action selection: 1 (1 not visible)" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Select row" "checkbox" in the "Jana Svobodova" "table_row"
    And I click on "Reset" "button" in the ".tool_mureport-filters" "css_element"
    Then I should see "Bulk action selection: 2" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Suspend user accounts" "button" in the ".tool_mureport-bulkbar" "css_element"
    Then I should see "Petr Novak" in the "dialog[open]" "css_element"
    And I should see "Jana Svobodova" in the "dialog[open]" "css_element"
    When I click on "Cancel" "button" in the "dialog[open]" "css_element"
    Then I should see "Bulk action selection: 2" in the ".tool_mureport-bulkbar" "css_element"
    When I click on "Suspend user accounts" "button" in the ".tool_mureport-bulkbar" "css_element"
    And I click on "Suspend user accounts" "button" in the "dialog[open]" "css_element"
    Then I should see "2 user accounts suspended"
    And I should see "Bulk action selection: 0" in the ".tool_mureport-bulkbar" "css_element"
    And I should not see "Petr Novak" in the ".tool_mureport-table" "css_element"
    And I should not see "Jana Svobodova" in the ".tool_mureport-table" "css_element"
    And I should see "Karel Dvorak" in the ".tool_mureport-table" "css_element"
    When I click on "Cancel selection" "button" in the ".tool_mureport-bulkbar" "css_element"
    Then "Select row" "checkbox" should not exist
    And I should see "2 rows"

  Scenario: Save and select saved filters
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I click on "Saved filters ▾" "button"
    Then I should see "No saved filters yet" in the ".tool_mureport-panel" "css_element"
    When I click on "Save current filters…" "button"
    And I set the field "Name of saved filters" to "Active users"
    And I click on "Save" "button" in the ".tool_mureport-panel form" "css_element"
    Then I should see "Active users ▾" in the ".tool_mureport-count" "css_element"
    And ".tool_mureport-savedfilter-item.tool_mureport-current" "css_element" should exist
    When I click on "+ Filter" "button"
    And I set the field "Find filter" to "city"
    And I click on "City/town" "button" in the ".tool_mureport-menu" "css_element"
    And I set the field "City/town" to "prague"
    And I press the escape key
    Then I should see "2 rows"
    And I should see "Saved filters ▾" in the ".tool_mureport-count" "css_element"
    And ".tool_mureport-savedfilter-item.tool_mureport-matching" "css_element" should not exist
    When I click on "Save current filters…" "button"
    And I set the field "Name of saved filters" to "Prague"
    And I click on "Save" "button" in the ".tool_mureport-panel form" "css_element"
    Then I should see "Prague ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Close" "button" in the ".tool_mureport-panel" "css_element"
    And I set the field "Search users" to "novak"
    Then I should see "1 rows"
    And I should see "Prague ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Remove filter" "button" in the "[data-filter='auser:city']" "css_element"
    Then I should see "Saved filters ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Saved filters ▾" "button"
    Then ".tool_mureport-savedfilter-default.tool_mureport-current" "css_element" should exist
    And ".tool_mureport-savedfilter-item.tool_mureport-matching:nth-child(2)" "css_element" should exist
    And I click on "Prague" "button" in the ".tool_mureport-panel" "css_element"
    Then I should see "City/town: \"prague\"" in the ".tool_mureport-filters" "css_element"
    And I should see "1 rows"
    And I should see "Prague ▾" in the ".tool_mureport-count" "css_element"
    When I reload the page
    Then I should see "Prague ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Prague ▾" "button"
    Then ".tool_mureport-savedfilter-item.tool_mureport-current:nth-child(3)" "css_element" should exist
    When I click on "Actions: Prague" "button"
    And I click on "Rename" "button" in the ".tool_mureport-menu" "css_element"
    And I set the field "Name of saved filters" to "Prague staff"
    And I click on "Save" "button" in the ".tool_mureport-panel form" "css_element"
    Then I should see "Prague staff" in the ".tool_mureport-panel" "css_element"
    And I should see "Prague staff ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Active users" "button" in the ".tool_mureport-panel" "css_element"
    Then I should see "Active users ▾" in the ".tool_mureport-count" "css_element"
    And I should not see "City/town" in the ".tool_mureport-filters" "css_element"
    When I click on "Actions: Prague staff" "button"
    And I click on "Update with current filters" "button" in the ".tool_mureport-menu" "css_element"
    And I click on "Update" "button" in the ".modal-dialog" "css_element"
    Then I should see "Prague staff ▾" in the ".tool_mureport-count" "css_element"
    And ".tool_mureport-savedfilter-item.tool_mureport-current:nth-child(2)" "css_element" should not exist
    And ".tool_mureport-savedfilter-item.tool_mureport-matching:nth-child(2)" "css_element" should exist
    And ".tool_mureport-savedfilter-item.tool_mureport-current:nth-child(3)" "css_element" should exist
    When I click on "Active users" "button" in the ".tool_mureport-panel" "css_element"
    Then I should see "Active users ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Prague staff" "button" in the ".tool_mureport-panel" "css_element"
    Then I should see "Prague staff ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Actions: Active users" "button"
    And I click on "Delete" "button" in the ".tool_mureport-menu" "css_element"
    And I click on "Delete" "button" in the ".modal-dialog" "css_element"
    Then I should not see "Active users" in the ".tool_mureport-panel" "css_element"
    And I should see "Prague staff ▾" in the ".tool_mureport-count" "css_element"
    When I click on "Actions: Prague staff" "button"
    And I press the escape key
    Then I should see "Prague staff" in the ".tool_mureport-panel" "css_element"
    When I click on "Preset filters" "button" in the ".tool_mureport-panel" "css_element"
    Then I should see "Saved filters ▾" in the ".tool_mureport-count" "css_element"
    When I double-click on "Prague staff" "button" in the ".tool_mureport-panel" "css_element"
    Then I should see "Prague staff ▾" in the ".tool_mureport-count" "css_element"
    And I should not see "Preset filters"
    When I click on "Prague staff ▾" "button"
    And I click on "Report settings" "button" in the ".tool_mureport-panel" "css_element"
    And I click on "Report preferences" "button" in the ".tool_mureport-menu" "css_element"
    Then I should see "Rows per page" in the ".tool_mureport-panel" "css_element"
    When I click on "Close" "button" in the ".tool_mureport-panel" "css_element"
    Then I should not see "Rows per page"

  Scenario: Edit filters in the quarter panel
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I click on "+ Filter" "button"
    And I click on "All filters…" "button" in the ".tool_mureport-menu" "css_element"
    Then I should see "Current filters" in the ".tool_mureport-panel" "css_element"
    And I should see "Suspended" in the ".tool_mureport-panel [data-filter='auser:suspended']" "css_element"
    And "[title='Used in multi-search']" "css_element" should exist in the ".tool_mureport-panel" "css_element"
    And the page should meet accessibility standards
    When I set the field "Find filter" to "city"
    And I click on "City/town" "button" in the ".tool_mureport-panel" "css_element"
    Then the focused element is "City/town" "field"
    When I set the field "City/town" to "prague"
    Then I should see "2 rows"
    And I should see "City/town: \"prague\"" in the ".tool_mureport-filters" "css_element"
    When I click on "City/town: \"prague\"" "button"
    And I set the field "City/town" in the ".tool_mureport-popover" "css_element" to "brno"
    And I press the escape key
    Then I should see "1 rows"
    And the field "City/town" matches value "brno"
    When I click on "Remove filter: City/town" "button"
    Then I should see "4 rows"
    And I should not see "City/town" in the ".tool_mureport-filters" "css_element"

  Scenario: Export users report
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I set the field "Search users" to "novak"
    Then I should see "1 rows"
    When I click on "Export ▾" "button"
    Then I should see "Excel spreadsheet (.xlsx)" in the ".tool_mureport-menu" "css_element"
    And I should see "OpenDocument spreadsheet (.ods)" in the ".tool_mureport-menu" "css_element"
    And the page should meet accessibility standards
    When I click on "CSV" "button" in the ".tool_mureport-menu" "css_element"
    Then I should not see "Export failed"
    And ".tool_mureport-menu" "css_element" should not exist
    And the "Export ▾" "button" should be enabled
    When I click on "Export ▾" "button"
    And I click on "Excel spreadsheet (.xlsx)" "button" in the ".tool_mureport-menu" "css_element"
    Then I should not see "Export failed"

  Scenario: Use report menus with keyboard only
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I set the field "Search users" to "novak"
    Then I should see "1 rows"
    When I click on "Export ▾" "button"
    Then the focused element is "Excel spreadsheet (.xlsx)" "button" in the ".tool_mureport-menu" "css_element"
    When I press the down key
    Then the focused element is "OpenDocument spreadsheet (.ods)" "button" in the ".tool_mureport-menu" "css_element"
    When I press the up key
    And I press the up key
    Then the focused element is not "Excel spreadsheet (.xlsx)" "button" in the ".tool_mureport-menu" "css_element"
    When I press the home key
    Then the focused element is "Excel spreadsheet (.xlsx)" "button" in the ".tool_mureport-menu" "css_element"
    When I press the escape key
    Then ".tool_mureport-menu" "css_element" should not exist
    And the focused element is "Export ▾" "button"
    When I press the enter key
    And I press the down key
    And I press the enter key
    Then ".tool_mureport-menu" "css_element" should not exist
    And I should not see "Export failed"
    When I click on "Report tools" "button" in the ".tool_mureport-pager" "css_element"
    And I press the tab key
    Then ".tool_mureport-menu" "css_element" should not exist

  Scenario: Add filter from the end of a long menu on a short screen
    Given I log in as "admin"
    And I change viewport size to "1280x600"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users"
    And I click on "+ Filter" "button"
    And I click on "Last access" "button" in the ".tool_mureport-menu" "css_element"
    Then I should see "Last access: Any" in the ".tool_mureport-filters" "css_element"
    And I should see "After" in the ".tool_mureport-popover" "css_element"
