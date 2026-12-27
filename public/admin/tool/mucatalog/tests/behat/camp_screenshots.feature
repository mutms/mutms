@tool @tool_mucatalog @MuTMS @javascript @camp_screenshots
Feature: Universal catalogue camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given I skip tests if "tool_muprog" is not installed
    And I skip tests if "tool_mucertify" is not installed
    And site is prepared for documentation screenshots
    And the following "categories" exist:
      | name                   | category | idnumber |
      | Health and safety      | 0        | HS       |
      | Mechanical engineering | 0        | ME       |
      | Leadership             | 0        | LD       |
    And the following "cohorts" exist:
      | name         | idnumber |
      | Team leaders | TL       |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
      | liam     | Liam      | Smith    | liam@example.com   |
    And the following "cohort members" exist:
      | user | cohort |
      | emma | TL     |
    And the following "courses" exist:
      | fullname                       | shortname | category | summary                                                   |
      | Fire Safety Awareness          | FSA       | HS       | How to prevent fires and what to do when the alarm rings. |
      | Manual Handling                | MH        | HS       | Safe lifting and carrying techniques for everyday work.   |
      | Working at Height              | WAH       | HS       | Ladders, scaffolding and fall protection explained.       |
      | Pre-ride Checks                | M1        | ME       | A quick routine to check your motorcycle before riding.   |
      | Motorcycle Care 101            | M2        | ME       | Cleaning, lubrication and storage of motorcycles.         |
      | Leading Effective Meetings     | LEM       | LD       | Plan, run and follow up meetings that get things done.    |
      | Giving Feedback                | GF        | LD       | Constructive feedback conversations with your team.       |
    And the following "tool_muprog > programs" exist:
      | fullname                             | idnumber | category | sources        | description                                    | image                                          |
      | Basic First Aid                      | FA1      | HS       | selfallocation | Essential first aid skills for every employee. | admin/tool/muprog/tests/fixtures/docs/bfa.jpeg |
      | Advanced First Aid                   | FA2      | HS       | mucertify      | First aid for designated first aiders.         | admin/tool/muprog/tests/fixtures/docs/afa.jpeg |
      | Motorcycle Maintenance for Beginners | ME       | ME       | selfallocation | Basics of motorcycle maintenance.              | admin/tool/muprog/tests/fixtures/docs/mm.jpeg  |
    And the following "tool_muprog > program_items" exist:
      | program                              | course                |
      | Basic First Aid                      | Fire Safety Awareness |
      | Basic First Aid                      | Manual Handling       |
      | Advanced First Aid                   | Working at Height     |
      | Motorcycle Maintenance for Beginners | Pre-ride Checks       |
      | Motorcycle Maintenance for Beginners | Motorcycle Care 101   |
    And the following "tool_mucertify > certifications" exist:
      | fullname                     | idnumber | program1 | sources        |
      | Certified First Aider        | CFA      | FA2      | selfassignment |
    And the following "tool_mucatalog > sections" exist:
      | name                   | status | guestvisible | uservisible | cohortvisible | frontpagepriority | shortdescription                                         |
      | Health and safety      | active | 0            | 1           |               | 30                | Mandatory and recommended health and safety training.    |
      | Mechanical engineering | active | 0            | 1           |               | 20                | Hands-on technical courses for workshop staff.           |
      | Leadership             | active | 0            | 0           | TL            | 10                | Courses for team leaders and managers.                   |
      | Customer service       | draft  | 0            | 1           |               |                   | Courses for the customer support team.                   |
    And the following "tool_mucatalog > collections" exist:
      | name             | guestvisible | uservisible | frontpagepriority | shortdescription                         |
      | New this month   | 0            | 1           | 40                | Recently added training for everyone.    |
    And the following "tool_mucatalog > items" exist:
      | section                | type          | reference                            |
      | Health and safety      | program       | Basic First Aid                      |
      | Health and safety      | certification | Certified First Aider                |
      | Health and safety      | course        | Fire Safety Awareness                |
      | Health and safety      | course        | Manual Handling                      |
      | Health and safety      | course        | Working at Height                    |
      | Mechanical engineering | program       | Motorcycle Maintenance for Beginners |
      | Mechanical engineering | course        | Pre-ride Checks                      |
      | Mechanical engineering | course        | Motorcycle Care 101                  |
      | Leadership             | course        | Leading Effective Meetings           |
      | Leadership             | course        | Giving Feedback                      |
    And the following "tool_mucatalog > collection_items" exist:
      | collection     | item                       |
      | New this month | Basic First Aid            |
      | New this month | Leading Effective Meetings |
      | New this month | Pre-ride Checks            |

  Scenario: Make camp screenshots of Universal catalogue
    Given I log in as "emma"
    And I am on the "tool_mucatalog > Catalogue frontpage" page
    And I change viewport size to "1280x790"
    Then I should see "New this month"
    And I should see "Leadership"
    And I make camp screenshot "frontpage.png" for "tool_mucatalog" plugin

    When I am on the "tool_mucatalog > Catalogue all items" page
    And I change viewport size to "1280x800"
    Then I should see "Certified First Aider"
    And I should see "Giving Feedback"
    And I make camp screenshot "browse.png" for "tool_mucatalog" plugin

    When I follow "Basic First Aid"
    And I change viewport size to "1280x570"
    Then I should see "Basic First Aid" in the "#tool_mucatalog-item" "css_element"
    And I make camp screenshot "item.png" for "tool_mucatalog" plugin
    And I log out

    When I log in as "admin"
    And I am on the "tool_mucatalog > All sections management" page
    And I change viewport size to "1280x560"
    Then I should see "Mechanical engineering"
    And I make camp screenshot "sections.png" for "tool_mucatalog" plugin

    When I am on the "Health and safety" "tool_mucatalog > Section" page
    And I click on "Items" "link" in the ".secondary-navigation" "css_element"
    And I change viewport size to "1280x720"
    Then I should see "Fire Safety Awareness"
    And I make camp screenshot "section.png" for "tool_mucatalog" plugin
