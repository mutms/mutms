@tool @tool_mulib @MuTMS @javascript @camp_screenshots
Feature: Additional tools library camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "users" exist:
      | username | firstname | lastname | email              | department |
      | emma     | Emma      | Johnson  | emma@example.com   | Sales      |
      | liam     | Liam      | Smith    | liam@example.com   | Sales      |
      | olivia   | Olivia    | Brown    | olivia@example.com | HR         |
      | noah     | Noah      | Davis    | noah@example.com   | HR         |
      | ava      | Ava       | Wilson   | ava@example.com    | Finance    |
      | lucas    | Lucas     | Taylor   | lucas@example.com  | Finance    |
      | mia      | Mia       | Moore    | mia@example.com    | IT         |
      | ethan    | Ethan     | Clark    | ethan@example.com  | IT         |
    And the following "custom profile field categories" exist:
      | name       |
      | Employment |
    And the following "custom profile fields" exist:
      | datatype | shortname  | name            | category     | param1                       |
      | text     | employeeid | Employee ID     | Employment   |                              |
      | menu     | emptype    | Employment type | Employment   | Full time\nPart time\nIntern |
      | checkbox | mentor     | Mentor          | Employment   |                              |
      | datetime | startdate  | Start date      | Employment   |                              |
      | textarea | bio        | Biography       | Employment   |                              |

  Scenario: Make camp screenshots of additional tools library
    Given the following "tool_mulib > extdb_servers" exist:
      | name             | dsn                                        | dbuser      | dboptions | note                               |
      | HR system        | pgsql:host=hr-db.example.com;dbname=hr     | moodle_sync | {"2":10}  | Employee records, read only access |
      | Student registry | mysql:host=sis.example.com;dbname=registry | moodle      |           | Nightly enrolment exports          |
    And I log in as "admin"
    And I change viewport size to "1280x360"
    And I navigate to "Server > External databases > External database servers" in site administration
    Then the following should exist in the "tool_mulib-extdb-servers" table:
      | Name             | Database user |
      | HR system        | moodle_sync   |
      | Student registry | moodle        |
    And I make camp screenshot "extdb.png" for "tool_mulib" plugin

    When I press "Add server"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | name      | Finance warehouse                            |
      | dsn       | pgsql:host=finance.example.com;dbname=ledger |
      | dbuser    | moodle_reader                                |
      | dbpass    | secret                                       |
      | note      | Cost centres of departments                  |
    And I change viewport size to "1280x660"
    And I make camp screenshot "extdb_server.png" for "tool_mulib" plugin
    And I click on "Add server" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the "tool_mulib-extdb-servers" table:
      | Name              | Database user |
      | Finance warehouse | moodle_reader |

    When I navigate to "Users > Accounts > Cached profile fields" in site administration
    And I click on "Cache field" "link" in the "Employee ID" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I click on "Cache field" "link" in the "Employment type" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I run all ad-hoc tasks
    And I click on "Cache field" "link" in the "Mentor" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I reload the page
    Then I should see "Ready, refreshed" in the "Employee ID" "table_row"
    And I should see "Being prepared" in the "Mentor" "table_row"
    And I should see "Unsupported type" in the "Biography" "table_row"
    And I change viewport size to "1280x900"
    And I make camp screenshot "profilefields.png" for "tool_mulib" plugin

  Scenario: Make camp screenshot of advanced task queue
    Given I skip tests if "tool_mureport" is not installed
    And I log in as "admin"
    And I navigate to "Users > Accounts > Cached profile fields" in site administration
    And I click on "Cache field" "link" in the "Employee ID" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    And I run all ad-hoc tasks
    And I click on "Cache field" "link" in the "Mentor" "table_row"
    And I click on "Cache field" "button" in the "dialog[open]" "css_element"
    When I navigate to "Server > Advanced tasks > Advanced task queue" in site administration
    And I change viewport size to "1280x600"
    Then I should see "tool_mulib\mutask\profilefield_populate" in the ".tool_mureport-table" "css_element"
    And I make camp screenshot "mutasks.png" for "tool_mulib" plugin

  Scenario: Make camp screenshot of user picker
    Given I skip tests if "tool_mucohort" is not installed
    And the following "cohorts" exist:
      | name    | idnumber | contextlevel | reference |
      | Sales   | SALES    | System       |           |
    And the following "cohort members" exist:
      | user | cohort |
      | emma | SALES  |
      | liam | SALES  |
    And the following "tool_mucohort > cohorts" exist:
      | type    | name         | idnumber |
      | curated | Mentors 2027 | MENTORS  |
    And I log in as "admin"
    And I am on the "MENTORS" "tool_mucohort > cohort" page
    And I click on "Members" "link" in the ".secondary-navigation" "css_element"
    And I press "Add members"
    And I click on "+ Select" "button" in the "dialog[open]" "css_element"
    And I change viewport size to "1280x720"
    Then I should see "olivia@example.com" in the "dialog.tool_mulib-picker-panel" "css_element"
    And I click on "[data-userpicker-name='Emma Johnson'] input[type='checkbox']" "css_element"
    And I click on "[data-userpicker-name='Noah Davis'] input[type='checkbox']" "css_element"
    And I should see "Add selected (2)" in the "dialog.tool_mulib-picker-panel" "css_element"
    And I make camp screenshot "userpicker.png" for "tool_mulib" plugin
