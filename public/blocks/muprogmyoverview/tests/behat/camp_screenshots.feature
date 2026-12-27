@block @block_muprogmyoverview @tool_muprog @MuTMS @javascript @camp_screenshots
Feature: My programs overview block camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following config values are set as admin:
      | config         | value | plugin                 |
      | addprimarymenu | 1     | block_muprogmyoverview |
    And the following "categories" exist:
      | name                   | category | idnumber |
      | Health and safety      | 0        | HS       |
      | Mechanical engineering | 0        | ME       |
      | Weekend fun            | 0        | WF       |
    And the following "courses" exist:
      | fullname                       | shortname | category |
      | First Aid Fundamentals         | CFB1      | HS       |
      | Emergency First Aid Toolkit    | CFB2      | HS       |
      | Life-Saving Techniques         | CFA1      | HS       |
      | Pre-ride Checks                | M1        | ME       |
      | Motorcycle Care 101            | M2        | ME       |
      | Motorcycle Tyre Changing       | M3        | ME       |
      | Chain and Sprocket Maintenance | M4        | ME       |
      | Track Riding Basics            | TD1       | WF       |
    And the following "tool_muprog > programs" exist:
      | fullname                             | idnumber | category | description                                    | image                                          |
      | Basic First Aid                      | FA1      | HS       | Essential first aid skills for every employee. | admin/tool/muprog/tests/fixtures/docs/bfa.jpeg |
      | Advanced First Aid                   | FA2      | HS       | First aid for designated first aiders.         | admin/tool/muprog/tests/fixtures/docs/afa.jpeg |
      | Motorcycle Maintenance for Beginners | ME       | ME       | Basics of motorcycle maintenance.              | admin/tool/muprog/tests/fixtures/docs/mm.jpeg  |
      | Motorcycle Track Days                | MTD      | WF       | Learn how to become a better track rider.      | admin/tool/muprog/tests/fixtures/docs/td.jpeg  |
    And the following "tool_muprog > program_items" exist:
      | program                              | course                         |
      | Basic First Aid                      | First Aid Fundamentals         |
      | Basic First Aid                      | Emergency First Aid Toolkit    |
      | Advanced First Aid                   | Life-Saving Techniques         |
      | Motorcycle Maintenance for Beginners | Pre-ride Checks                |
      | Motorcycle Maintenance for Beginners | Motorcycle Care 101            |
      | Motorcycle Maintenance for Beginners | Motorcycle Tyre Changing       |
      | Motorcycle Maintenance for Beginners | Chain and Sprocket Maintenance |
      | Motorcycle Track Days                | Track Riding Basics            |
    And the following "users" exist:
      | username | firstname | lastname | email            |
      | emma     | Emma      | Johnson  | emma@example.com |
    And the following "tool_muprog > program_allocations" exist:
      | program                              | user | timeallocated   | timedue                |
      | Basic First Aid                      | emma | ##14 days ago## | ##tomorrow + 30 days## |
      | Advanced First Aid                   | emma | ##7 days ago##  | ##tomorrow + 90 days## |
      | Motorcycle Maintenance for Beginners | emma | ##30 days ago## | ##tomorrow + 14 days## |
      | Motorcycle Track Days                | emma | ##30 days ago## |                        |

  Scenario: Make camp screenshots of My programs overview
    Given I log in as "admin"
    And I am on the "Motorcycle Maintenance for Beginners" "tool_muprog > Program" page
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Emma Johnson"
    And I click on "Update other evidence" "link" in the "Pre-ride Checks" "table_row"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | evidencetimecompleted | ##now##           |
      | Details               | Workshop training |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I click on "Update other evidence" "link" in the "Motorcycle Care 101" "table_row"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | evidencetimecompleted | ##now##           |
      | Details               | Workshop training |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "50 %" in the "Progress" definition list item
    And I am on the "Basic First Aid" "tool_muprog > Program" page
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Emma Johnson"
    And I click on "Update other evidence" "link" in the "First Aid Fundamentals" "table_row"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | evidencetimecompleted | ##now##                     |
      | Details               | Classroom training attended |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "50 %" in the "Progress" definition list item
    And I log out

    When I log in as "emma"
    And I click on "My programs" "link" in the ".primary-navigation" "css_element"
    And I click on "Display drop-down menu" "button" in the "My programs overview" "block"
    And I click on "Card" "link" in the "My programs overview" "block"
    And I change viewport size to "1280x910"
    Then I should see "Motorcycle Track Days" in the "My programs overview" "block"
    And I make camp screenshot "cards.png" for "block_muprogmyoverview" plugin

    When I click on "Display drop-down menu" "button" in the "My programs overview" "block"
    And I click on "List" "link" in the "My programs overview" "block"
    And I change viewport size to "1280x780"
    Then "[data-display='list']" "css_element" in the "My programs overview" "block" should be visible
    And I make camp screenshot "list.png" for "block_muprogmyoverview" plugin

    When I click on "Display drop-down menu" "button" in the "My programs overview" "block"
    And I click on "Details" "link" in the "My programs overview" "block"
    And I change viewport size to "1280x870"
    Then "[data-display='description']" "css_element" in the "My programs overview" "block" should be visible
    And I make camp screenshot "details.png" for "block_muprogmyoverview" plugin

    When I click on "Display drop-down menu" "button" in the "My programs overview" "block"
    And I click on "List" "link" in the "My programs overview" "block"
    And I click on "All" "button" in the "My programs overview" "block"
    And I change viewport size to "1280x780"
    Then I should see "In progress" in the "My programs overview" "block"
    And I make camp screenshot "filters.png" for "block_muprogmyoverview" plugin
