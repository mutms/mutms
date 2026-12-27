@tool @tool_mutrain @MuTMS @javascript @camp_screenshots
Feature: Training credits camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "categories" exist:
      | name        | category | idnumber |
      | Healthcare  | 0        | HEALTH   |
      | Engineering | 0        | ENG      |
    And the following "custom field categories" exist:
      | name             | component   | area   | itemid |
      | Training credits | core_course | course | 0      |
    And the following "custom fields" exist:
      | name                         | category         | type    | shortname | configdata |
      | Continuing education credits | Training credits | mutrain | cecredits |            |
      | Health and safety credits    | Training credits | mutrain | hscredits |            |
    And the following "courses" exist:
      | fullname                   | shortname | category | enablecompletion | customfield_cecredits | customfield_hscredits |
      | Patient safety essentials  | PSE       | HEALTH   | 1                | 4                     | 2                     |
      | Infection control          | INFECT    | HEALTH   | 1                | 6                     | 3                     |
      | Clinical documentation     | CLINDOC   | HEALTH   | 1                | 3                     |                       |
      | Medication management      | MEDMAN    | HEALTH   | 1                | 5                     |                       |
      | Fire safety                | FIRE      | ENG      | 1                |                       | 4                     |
    And the following "tool_mutrain > frameworks" exist:
      | name                    | idnumber | description                                             | publicaccess | requiredcredits | restrictcontext | fields               | category    |
      | Nursing CPD             | NCPD     | Annual continuing professional development for nurses. | 1            | 20              | 0               | cecredits            |             |
      | Health and safety       | HS       | Mandatory health and safety training.                   | 1            | 10              | 0               | hscredits            |             |
      | All training            | ALL      | Credits from all training courses.                      | 0            | 30              | 0               | cecredits, hscredits |             |
      | Engineering safety      | ENGS     | Safety training of engineering staff.                   | 1            | 8               | 1               | hscredits            | Engineering |
    And the following "activities" exist:
      | activity | course  | idnumber | name             | completion | completionview |
      | page     | PSE     | page1    | Course materials | 2          | 1              |
      | page     | INFECT  | page2    | Course materials | 2          | 1              |
      | page     | CLINDOC | page3    | Course materials | 2          | 1              |
      | page     | MEDMAN  | page4    | Course materials | 2          | 1              |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
    And the following "course enrolments" exist:
      | user | course  | role    |
      | emma | PSE     | student |
      | emma | INFECT  | student |
      | emma | CLINDOC | student |
      | emma | MEDMAN  | student |
    And I log in as "admin"
    And I am on "Patient safety essentials" course homepage
    And I navigate to "Course completion" in current page administration
    And I set the field "id_overall_aggregation" to "2"
    And I click on "Condition: Activity completion" "link"
    And I set the field "Page - Course materials" to "1"
    And I press "Save changes"
    And I am on "Infection control" course homepage
    And I navigate to "Course completion" in current page administration
    And I set the field "id_overall_aggregation" to "2"
    And I click on "Condition: Activity completion" "link"
    And I set the field "Page - Course materials" to "1"
    And I press "Save changes"
    And I am on "Clinical documentation" course homepage
    And I navigate to "Course completion" in current page administration
    And I set the field "id_overall_aggregation" to "2"
    And I click on "Condition: Activity completion" "link"
    And I set the field "Page - Course materials" to "1"
    And I press "Save changes"
    And I log out
    And I log in as "emma"
    And I am on "Patient safety essentials" course homepage
    And I follow "Course materials"
    And I am on "Infection control" course homepage
    And I follow "Course materials"
    And I am on "Clinical documentation" course homepage
    And I follow "Course materials"
    And I run all ad-hoc tasks
    And I log out

  Scenario: Make camp screenshots of training credits
    Given I log in as "admin"
    And I change viewport size to "1280x500"
    And I navigate to "Training credits > Credit frameworks" in site administration
    Then the following should exist in the mureport:
      | Framework name     | Framework ID | Category    | Custom fields | Public | Required credits | Restricted to category |
      | Nursing CPD        | NCPD         | System      | 1             | Yes    | 20               | No                     |
      | All training       | ALL          | System      | 2             | No     | 30               | No                     |
      | Engineering safety | ENGS         | Engineering | 1             | Yes    | 8                | Yes                    |
    And I make camp screenshot "frameworks.png" for "tool_mutrain" plugin

    When I follow "All training"
    And I change viewport size to "1280x880"
    Then I should see "30" in the "Required credits" definition list item
    And the following should exist in the "tool_mutrain_field_table" table:
      | Name                         | Short name | Component   | Area   |
      | Continuing education credits | cecredits  | core_course | course |
      | Health and safety credits    | hscredits  | core_course | course |
    And I make camp screenshot "framework.png" for "tool_mutrain" plugin

    When I am on the "emma" "user > profile" page
    And I follow "Credits"
    And I change viewport size to "1280x570"
    Then the following should exist in the mureport:
      | Framework name    | Required credits | Current credits |
      | Nursing CPD       | 20               | 13              |
      | Health and safety | 10               | 5               |
    And I make camp screenshot "credits.png" for "tool_mutrain" plugin

    When I click on "13" "link" in the "Nursing CPD" "table_row"
    Then the following should exist in the mureport:
      | Type              | Name                      | Credits |
      | Course completion | Patient safety essentials | 4       |
      | Course completion | Infection control         | 6       |
      | Course completion | Clinical documentation    | 3       |
    And I change viewport size to "1280x610"
    And I make camp screenshot "completions.png" for "tool_mutrain" plugin
