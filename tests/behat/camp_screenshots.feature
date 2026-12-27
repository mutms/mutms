@tool @tool_muprog @MuTMS @javascript @camp_screenshots
Feature: Programs camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "categories" exist:
      | name                   | category | idnumber |
      | Health and safety      | 0        | HS       |
      | Mechanical engineering | 0        | ME       |
      | Weekend fun            | 0        | WF       |
    And the following "courses" exist:
      | fullname                              | shortname | category |
      | Track Riding Basics                   | TD1       | WF       |
      | Cornering and Braking                 | TD2       | WF       |
      | First Aid Fundamentals                | CFB1      | HS       |
      | Emergency First Aid Toolkit           | CFB2      | HS       |
      | Emergency Preparedness 101            | CFB3      | HS       |
      | Hands-On First Aid Credits            | CFB4      | HS       |
      | Critical Care Made Simple             | CFB5      | HS       |
      | Emergency Response Essentials         | CFB6      | HS       |
      | Beyond the Basics: Advanced First Aid | CFA1      | HS       |
      | Handling High-Stakes Emergencies      | CFA2      | HS       |
      | Pre-ride Checks                       | M1        | ME       |
      | Motorcycle Care 101                   | M2        | ME       |
      | Motorcycle Tyre Changing              | M3        | ME       |
      | Chain and Sprocket Maintenance        | M4        | ME       |
    And the following "tool_muprog > programs" exist:
      | fullname                             | idnumber | category | description                                    | image                                          |
      | Basic First Aid                      | FA1      | HS       | Essential first aid skills for every employee. | admin/tool/muprog/tests/fixtures/docs/bfa.jpeg |
      | Advanced First Aid                   | FA2      | HS       | First aid for designated first aiders.         | admin/tool/muprog/tests/fixtures/docs/afa.jpeg |
      | Motorcycle Maintenance for Beginners | ME       | ME       | Basics of motorcycle maintenance.              | admin/tool/muprog/tests/fixtures/docs/mm.jpeg  |
      | Motorcycle Track Days                | MTD      | WF       | Learn how to become a better track rider.      | admin/tool/muprog/tests/fixtures/docs/td.jpeg  |
    And the following "tool_muprog > program_items" exist:
      | program                              | parent            | course                                | fullname          | sequencetype | minprerequisites |
      | Basic First Aid                      |                   |                                       | Mandatory courses | All in order |                  |
      | Basic First Aid                      |                   |                                       | Optional courses  | At least X   | 2                |
      | Basic First Aid                      | Mandatory courses | First Aid Fundamentals                |                   |              |                  |
      | Basic First Aid                      | Mandatory courses | Emergency First Aid Toolkit           |                   |              |                  |
      | Basic First Aid                      | Optional courses  | Emergency Preparedness 101            |                   |              |                  |
      | Basic First Aid                      | Optional courses  | Hands-On First Aid Credits            |                   |              |                  |
      | Basic First Aid                      | Optional courses  | Critical Care Made Simple             |                   |              |                  |
      | Basic First Aid                      | Optional courses  | Emergency Response Essentials         |                   |              |                  |
      | Advanced First Aid                   |                   | Beyond the Basics: Advanced First Aid |                   |              |                  |
      | Advanced First Aid                   |                   | Handling High-Stakes Emergencies      |                   |              |                  |
      | Motorcycle Maintenance for Beginners |                   | Pre-ride Checks                       |                   |              |                  |
      | Motorcycle Maintenance for Beginners |                   | Motorcycle Care 101                   |                   |              |                  |
      | Motorcycle Maintenance for Beginners |                   | Motorcycle Tyre Changing              |                   |              |                  |
      | Motorcycle Maintenance for Beginners |                   | Chain and Sprocket Maintenance        |                   |              |                  |
      | Motorcycle Track Days                |                   | Track Riding Basics                   |                   |              |                  |
      | Motorcycle Track Days                |                   | Cornering and Braking                 |                   |              |                  |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
      | liam     | Liam      | Smith    | liam@example.com   |
      | olivia   | Olivia    | Brown    | olivia@example.com |
      | noah     | Noah      | Davis    | noah@example.com   |
      | ava      | Ava       | Wilson   | ava@example.com    |
      | lucas    | Lucas     | Taylor   | lucas@example.com  |
      | mia      | Mia       | Moore    | mia@example.com    |
    And the following "tool_muprog > program_allocations" exist:
      | program                              | user   | timeallocated   | timedue                |
      | Basic First Aid                      | emma   | ##14 days ago## | ##tomorrow + 30 days## |
      | Basic First Aid                      | liam   | ##30 days ago## | ##14 days ago##        |
      | Basic First Aid                      | olivia | ##14 days ago## | ##tomorrow + 30 days## |
      | Basic First Aid                      | noah   | ##14 days ago## | ##tomorrow + 30 days## |
      | Basic First Aid                      | ava    | ##7 days ago##  | ##tomorrow + 60 days## |
      | Advanced First Aid                   | lucas  |                 |                        |
      | Advanced First Aid                   | mia    |                 |                        |
      | Motorcycle Maintenance for Beginners | emma   | ##30 days ago## |                        |
      | Motorcycle Maintenance for Beginners | noah   |                 |                        |
      | Motorcycle Maintenance for Beginners | mia    |                 |                        |

  Scenario: Make camp screenshots of programs
    Given I log in as "admin"
    And I am on the "tool_muprog > All programs management" page
    And I change viewport size to "1280x490"
    Then I should see "Motorcycle Track Days"
    And I make camp screenshot "programs.png" for "tool_muprog" plugin

    When I follow "Basic First Aid"
    And I click on "Content" "link" in the ".secondary-navigation" "css_element"
    And I change viewport size to "1280x720"
    Then I should see "Emergency Response Essentials"
    And I make camp screenshot "content.png" for "tool_muprog" plugin

    When I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Emma Johnson"
    And I click on "Update other evidence" "link" in the "First Aid Fundamentals" "table_row"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | evidencetimecompleted | ##now##                     |
      | Details               | Classroom training attended |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    Then I should see "Open" in the "Program status" definition list item

    When I am on the "Basic First Aid" "tool_muprog > Program" page
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I change viewport size to "1280x710"
    Then I should see "Liam Smith"
    And I make camp screenshot "users.png" for "tool_muprog" plugin
    And I log out

    When I log in as "emma"
    And I am on the "tool_muprog > My programs" page
    And I change viewport size to "1280x565"
    Then I should see "Motorcycle Maintenance for Beginners"
    And I make camp screenshot "my_programs.png" for "tool_muprog" plugin

    When I follow "Basic First Aid"
    And I change viewport size to "1280x1090"
    Then I should see "Open" in the "Program status" definition list item
    And I make camp screenshot "my_program.png" for "tool_muprog" plugin
