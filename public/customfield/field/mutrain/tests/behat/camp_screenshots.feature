@customfield @customfield_mutrain @MuTMS @javascript @camp_screenshots
Feature: Training credits custom field camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "categories" exist:
      | name       | category | idnumber | description                           |
      | Healthcare | 0        | HEALTH   | Mandatory training for clinical staff. |
    And the following "custom field categories" exist:
      | name             | component   | area   | itemid |
      | Training credits | core_course | course | 0      |
    And the following "custom fields" exist:
      | name                         | category         | type    | shortname | description                                       | configdata |
      | Continuing education credits | Training credits | mutrain | cecredits | Credits for continuing professional development. |            |
      | Health and safety credits    | Training credits | mutrain | hscredits | Credits for mandatory health and safety training. |            |
    And the following "courses" exist:
      | fullname                  | shortname | category | summary                                               | customfield_cecredits | customfield_hscredits |
      | Patient safety essentials | PSE       | HEALTH   | Core principles of keeping patients safe from harm.   | 4                     | 2                     |
      | Infection control         | INFECT    | HEALTH   | Preventing and controlling infections in care settings. | 6.5                   | 3                     |
      | Clinical documentation    | CLINDOC   | HEALTH   | Accurate and timely record keeping for clinicians.    | 3                     |                       |

  Scenario: Make camp screenshots of training credits custom field
    Given I log in as "admin"
    And I change viewport size to "1280x660"
    And I navigate to "Courses > Course custom fields" in site administration
    Then I should see "Training credits" in the "cecredits" "table_row"
    And I should see "Training credits" in the "hscredits" "table_row"
    And I make camp screenshot "fields.png" for "customfield_mutrain" plugin

    When I am on "Infection control" course homepage
    And I navigate to "Settings" in current page administration
    And I change viewport size to "1280x700"
    And I click on "Training credits" "link" in the "region-main" "region"
    And I set the field "Health and safety credits" to "3"
    Then the field "Continuing education credits" matches value "6.5"
    And I make camp screenshot "course.png" for "customfield_mutrain" plugin

    When I am on course index
    And I follow "Healthcare"
    And I change viewport size to "1280x780"
    Then I should see "Continuing education credits: 6.5"
    And I make camp screenshot "courses.png" for "customfield_mutrain" plugin
