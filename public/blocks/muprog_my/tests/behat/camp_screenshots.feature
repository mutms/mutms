@block @block_muprog_my @tool_muprog @MuTMS @javascript @camp_screenshots
Feature: My programs block camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "categories" exist:
      | name                   | category | idnumber |
      | Health and safety      | 0        | HS       |
      | Mechanical engineering | 0        | ME       |
    And the following "courses" exist:
      | fullname                       | shortname | category |
      | First Aid Fundamentals         | CFB1      | HS       |
      | Emergency First Aid Toolkit    | CFB2      | HS       |
      | Fire Safety Awareness          | FSA       | HS       |
      | Pre-ride Checks                | M1        | ME       |
      | Motorcycle Care 101            | M2        | ME       |
      | Motorcycle Tyre Changing       | M3        | ME       |
      | Chain and Sprocket Maintenance | M4        | ME       |
    And the following "tool_muprog > programs" exist:
      | fullname                             | idnumber | category | description                                    | image                                          |
      | Basic First Aid                      | FA1      | HS       | Essential first aid skills for every employee. | admin/tool/muprog/tests/fixtures/docs/bfa.jpeg |
      | Fire Safety                          | FS1      | HS       | Fire prevention and evacuation procedures.     |                                                |
      | Motorcycle Maintenance for Beginners | ME       | ME       | Basics of motorcycle maintenance.              | admin/tool/muprog/tests/fixtures/docs/mm.jpeg  |
    And the following "tool_muprog > program_items" exist:
      | program                              | course                         |
      | Basic First Aid                      | First Aid Fundamentals         |
      | Basic First Aid                      | Emergency First Aid Toolkit    |
      | Fire Safety                          | Fire Safety Awareness          |
      | Motorcycle Maintenance for Beginners | Pre-ride Checks                |
      | Motorcycle Maintenance for Beginners | Motorcycle Care 101            |
      | Motorcycle Maintenance for Beginners | Motorcycle Tyre Changing       |
      | Motorcycle Maintenance for Beginners | Chain and Sprocket Maintenance |
    And the following "users" exist:
      | username | firstname | lastname | email            |
      | emma     | Emma      | Johnson  | emma@example.com |
    And the following "tool_muprog > program_allocations" exist:
      | program                              | user | timeallocated   | timedue                |
      | Basic First Aid                      | emma | ##14 days ago## | ##tomorrow + 30 days## |
      | Fire Safety                          | emma | ##60 days ago## | ##30 days ago##        |
      | Motorcycle Maintenance for Beginners | emma | ##30 days ago## |                        |

  Scenario: Make camp screenshots of My programs block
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
    And I log out

    When I log in as "emma"
    And I follow "Dashboard"
    And I turn editing mode on
    And I open the "Calendar" blocks action menu
    And I follow "Delete Calendar block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I open the "Timeline" blocks action menu
    And I follow "Delete Timeline block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I open the "Course overview" blocks action menu
    And I follow "Delete Course overview block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I open the "Recently accessed items" blocks action menu
    And I follow "Delete Recently accessed items block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I add the "My programs" block to the "content" region
    And I turn editing mode off
    And I change viewport size to "1280x560"
    Then I should see "Motorcycle Maintenance for Beginners" in the "My programs" "block"
    And I should see "Overdue" in the "My programs" "block"
    And I make camp screenshot "dashboard.png" for "block_muprog_my" plugin

    When I click on "Motorcycle Maintenance for Beginners" "link" in the "My programs" "block"
    And I change viewport size to "1280x940"
    Then I should see "50 %" in the "Progress" definition list item
    And I make camp screenshot "program.png" for "block_muprog_my" plugin
