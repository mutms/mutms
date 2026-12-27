@tool @tool_mureport @MuTMS @javascript
Feature: Report behat steps
  In order to test reports of other plugins
  As a developer
  I need reliable steps for filtering, searching, sorting and row actions

  Background:
    Given the following "users" exist:
      | username | firstname | lastname  | email             | city   | auth    | country |
      | pnovak   | Petr      | Novak     | petr@example.com  | Prague | manual  | CZ      |
      | jsvoboda | Jana      | Svobodova | jana@example.com  | Brno   | nologin | SK      |
      | kdvorak  | Karel     | Dvorak    | karel@example.com | Prague | manual  | AT      |
    And I log in as "admin"
    And I am on the "tool_mureport:test_fixture_users" "tool_mureport > System report" page

  Scenario: Set and remove report filters
    Then the mureport should have 4 rows
    When I set the "City/town" mureport filter to "prague"
    Then the mureport should have 2 rows
    And the following should exist in the mureport:
      | Full name    | Email address     |
      | Petr Novak   | petr@example.com  |
      | Karel Dvorak | karel@example.com |
    And the following should not exist in the mureport:
      | Full name      |
      | Jana Svobodova |
    When I set the "City/town" mureport filter to "brno"
    Then the mureport should have 1 rows
    When I set the "City/town" mureport filter to ""
    Then the mureport should have 4 rows
    When I set the following mureport filters:
      | City/town      | prague    |
      | Authentication | No login  |
    Then the mureport should have 0 rows
    When I set the "Authentication" mureport filter to "Manual accounts, No login"
    Then the mureport should have 2 rows
    When I remove the "City/town" mureport filter
    Then the mureport should have 4 rows
    When I set the "Suspended" mureport filter to "Yes"
    Then the mureport should have 0 rows
    When I set the "Suspended" mureport filter to ""
    Then the mureport should have 4 rows
    When I set the "Last access" mureport filter to "2000-01-01.."
    Then the mureport should have 1 rows
    And I should see "Last access: after 2000-01-01" in the ".tool_mureport-filters" "css_element"
    When I set the "Last access" mureport filter to "..2000-01-01"
    Then the mureport should have 0 rows
    When I set the "Last access" mureport filter to "2000-01-01 14:30..2050-01-01"
    Then the mureport should have 1 rows
    And I should see "Last access: 2000-01-01 – 2050-01-01" in the ".tool_mureport-filters" "css_element"
    When I click on "Last access: 2000-01-01 – 2050-01-01" "button"
    And I click on "This year" "button" in the ".tool_mureport-popover" "css_element"
    And I press the escape key
    Then the mureport should have 1 rows
    And I should not see "2050-01-01" in the ".tool_mureport-filters" "css_element"
    And I should see "Last access: after 20" in the ".tool_mureport-filters" "css_element"
    And I should not see "-12-31" in the ".tool_mureport-filters" "css_element"
    When I set the "Last access" mureport filter to ""
    Then the mureport should have 4 rows
    When I set the "Email address" mureport filter to "@example.com"
    Then the mureport should have 4 rows
    When I set the "Email address" mureport filter to "jana@"
    Then the mureport should have 1 rows
    And I should see "Email address: \"jana@\"" in the ".tool_mureport-filters" "css_element"
    When I remove the "Email address" mureport filter
    And I set the "Country" mureport filter to "Czechia, Slovakia"
    Then the mureport should have 2 rows
    And I should see "Country: Czechia, +1" in the ".tool_mureport-filters" "css_element"
    When I set the "Country" mureport filter to "Slovakia"
    Then the mureport should have 1 rows
    When I set the "Country" mureport filter to ""
    Then the mureport should have 4 rows
    When I reset the mureport filters
    Then the mureport should have 4 rows
    And I should see "Suspended: No" in the ".tool_mureport-filters" "css_element"
    And I should not see "Authentication" in the ".tool_mureport-filters" "css_element"

  Scenario: Search and sort report
    When I search the mureport for "novak"
    Then the mureport should have 1 rows
    And the following should exist in the mureport:
      | Full name  | Email address    |
      | Petr Novak | petr@example.com |
    When I search the mureport for ""
    Then the mureport should have 4 rows
    When I sort the mureport by "Full name" descending
    Then "Petr Novak" "table_row" should appear before "Karel Dvorak" "table_row"
    When I sort the mureport by "Full name" ascending
    Then "Karel Dvorak" "table_row" should appear before "Petr Novak" "table_row"
    When I search the mureport for "dvorak"
    And I reset the mureport filters
    Then the mureport should have 4 rows

  Scenario: Save and apply saved mureport filters
    When I set the "City/town" mureport filter to "prague"
    And I save the mureport filters as "Prague"
    And I apply the "Preset filters" saved mureport filters
    Then the mureport should have 4 rows
    When I apply the "Prague" saved mureport filters
    Then the mureport should have 2 rows
    And I should see "City/town: \"prague\"" in the ".tool_mureport-filters" "css_element"

  Scenario: Use report row actions
    When I click on "Suspend user account" action in the "Petr Novak" mureport row
    And I click on "Suspend user account" "button" in the "dialog[open]" "css_element"
    Then the mureport should have 3 rows
    When I set the "Suspended" mureport filter to "Yes"
    Then the following should exist in the mureport:
      | Full name  |
      | Petr Novak |
    When I click on "Activate user account" action in the "Petr Novak" mureport row
    And I click on "Activate user account" "button" in the "dialog[open]" "css_element"
    Then the mureport should have 0 rows
