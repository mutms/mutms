@tool @tool_mucohort @MuTMS @javascript @camp_screenshots
Feature: Advanced cohort management camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "users" exist:
      | username | firstname | lastname | email              | department |
      | emma     | Emma      | Johnson  | emma@example.com   | Sales      |
      | liam     | Liam      | Smith    | liam@example.com   | Sales      |
      | olivia   | Olivia    | Brown    | olivia@example.com | HR         |
      | noah     | Noah      | Garcia   | noah@example.com   | HR         |
      | ava      | Ava       | Miller   | ava@example.com    | Finance    |
      | lucas    | Lucas     | Davis    | lucas@example.com  | Finance    |
      | mia      | Mia       | Wilson   | mia@example.com    | IT         |
      | ethan    | Ethan     | Moore    | ethan@example.com  | Sales      |
    And the following "cohorts" exist:
      | name      | idnumber | contextlevel | reference |
      | All staff | STAFF    | System       |           |
    And the following "cohort members" exist:
      | user   | cohort |
      | emma   | STAFF  |
      | liam   | STAFF  |
      | olivia | STAFF  |
      | noah   | STAFF  |
      | ava    | STAFF  |
      | lucas  | STAFF  |
      | mia    | STAFF  |
      | ethan  | STAFF  |
    And the following "tool_mucohort > cohorts" exist:
      | type    | name         | idnumber | description                                 |
      | curated | Mentors 2027 | MENTORS  | Experienced staff mentoring new colleagues. |
      | rules   | Sales and HR | SALESHR  | All staff in Sales and HR departments.      |
    And the following "cohort members" exist:
      | user | cohort  |
      | liam | MENTORS |
      | noah | MENTORS |
      | mia  | MENTORS |
    And the following "tool_mucohort > access" exist:
      | cohort  | user   | flags                                 | iscurator |
      | MENTORS | emma   | usecohort, viewmembers, managemembers | 1         |
      | MENTORS | olivia | usecohort                             | 0         |

  Scenario: Make camp screenshots of advanced cohort management
    When I log in as "admin"
    And I change viewport size to "1280x720"
    And I am on the "SALESHR" "tool_mucohort > cohort" page
    And I click on "Active rules" "link" in the ".secondary-navigation" "css_element"
    And I press "Modify rules"
    And I press "Add include rule"
    And I set the following muform fields:
      | Rule type | tool_mucohort:userfield |
    And I press "Continue"
    And I set the following muform fields:
      | Field        | department |
      | textoperator | equals     |
      | textvalues   | Sales\nHR  |
    And I press "Continue"
    And I press "Add rule"
    And I press "Add include rule"
    And I set the following muform fields:
      | Rule type | tool_mucohort:cohort |
    And I press "Continue"
    And I set the following muform fields:
      | Cohorts | All staff |
    And I press "Continue"
    And I press "Add rule"
    And I press "Add exclude rule"
    And I set the following muform fields:
      | Rule type | tool_mucohort:suspended |
    And I press "Continue"
    And I press "Add rule"
    Then I should see "Draft rules are waiting for approval"
    And I make camp screenshot "rules.png" for "tool_mucohort" plugin
    And I press "Approve rules"
    And I click on "Approve rules" "button" in the "dialog[open]" "css_element"
    And I run all ad-hoc tasks

    When I am on the "MENTORS" "tool_mucohort > cohort" page
    And I click on "Access" "link" in the ".secondary-navigation" "css_element"
    And I change viewport size to "1280x570"
    Then I should see "Emma Johnson"
    And I make camp screenshot "access.png" for "tool_mucohort" plugin

    When I navigate to "Users > Accounts > Cohort management" in site administration
    And I change viewport size to "1280x530"
    Then the following should exist in the mureport:
      | Name         | Type       | Cohort size |
      | All staff    | Standard   | 8           |
      | Mentors 2027 | Curated    | 3           |
      | Sales and HR | Rule-based | 5           |
    And I make camp screenshot "cohorts.png" for "tool_mucohort" plugin
    And I change viewport size to "1280x400"
    And I press "Create cohort"
    And I should see "Rule-based" in the "dialog[open]" "css_element"
    And I make camp screenshot "types.png" for "tool_mucohort" plugin
