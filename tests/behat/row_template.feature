@tool @tool_mureport @MuTMS @javascript
Feature: Reports with row templates
  In order to show rows that do not fit one cell per column
  As a report author
  I need row templates and refreshes requested by row content

  Background:
    Given the following "users" exist:
      | username | firstname | lastname  | email            | city   |
      | pnovak   | Petr      | Novak     | petr@example.com | Prague |
      | jsvoboda | Jana      | Svobodova | jana@example.com | Brno   |

  Scenario: Row content requests refresh of its row or of the page
    Given I log in as "admin"
    When I visit "/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_row_template"
    Then I should see "Prague" in the "Petr Novak" "table_row"
    And I should see "Brno" in the "Jana Svobodova" "table_row"
    When the city of the "pnovak" user is changed to "Ostrava"
    And the city of the "jsvoboda" user is changed to "Plzen"
    And the "Petr Novak" mureport row reports "rows" changes
    Then I should see "Ostrava" in the "Petr Novak" "table_row"
    And I should see "Brno" in the "Jana Svobodova" "table_row"
    When the "Petr Novak" mureport row reports "page" changes
    Then I should see "Plzen" in the "Jana Svobodova" "table_row"
