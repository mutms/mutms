@tool @tool_mucohort @javascript @MuTMS
Feature: Candidate cohort is respected in curated cohort UIs
  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email             |
      | user1    | User      | 1        | user1@example.com |
      | user2    | User      | 2        | user2@example.com |
      | user3    | User      | 3        | user3@example.com |
      | user4    | User      | 4        | user4@example.com |
      | user5    | User      | 5        | user5@example.com |
    And the following "cohorts" exist:
      | name      | idnumber | contextlevel | reference |
      | Candidate | CAND     | System       |           |
      | Source    | SRC      | System       |           |
    And the following "cohort members" exist:
      | user  | cohort |
      | user1 | CAND   |
      | user2 | CAND   |
      | user3 | CAND   |
      | user4 | CAND   |
      | user1 | SRC    |
      | user2 | SRC    |
      | user5 | SRC    |
    And I change window size to "large"
    And I log in as "admin"
    And I visit "/admin/tool/mucohort/index.php"
    And I press "Create cohort"
    And I click on "Continue" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Name             | Curated 1 |
      | Candidate cohort | Candidate |
    And I click on "Create cohort" "button" in the "dialog[open]" "css_element"
    And I click on "Members" "link" in the ".secondary-navigation" "css_element"
    And I press "Add members"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | User 3 |
    And I click on "Add members" "button" in the "dialog[open]" "css_element"

  Scenario: Members tab respects candidate cohort
    When I click on "Members" "link" in the ".secondary-navigation" "css_element"
    Then I should see "User 3" in the ".tool_mureport-table" "css_element"
    When I press "Add members"
    And I type "User 5" into the "userids" muform search field
    Then I should see "No results" in the "dialog.tool_mulib-picker-panel" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | User 4 |
    And I click on "Add members" "button" in the "dialog[open]" "css_element"
    Then the "Remove member" action should exist in the "User 4" mureport row
    And the "Remove member" action should exist in the "User 3" mureport row

  Scenario: Compare page respects candidate cohort
    When I visit "/admin/tool/mucohort/index.php"
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And I click on "Members" "link" in the ".secondary-navigation" "css_element"
    And I press "Add members"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | User 4 |
    And I click on "Add members" "button" in the "dialog[open]" "css_element"
    And I click on "Cohort actions" "button"
    And I click on "Compare with cohorts" "link"
    And I set the following muform fields:
      | Other cohorts | Source |
    And I press "Compare"
    Then I should see "Missing (3)"
    And I should see "Extra (2)"
    And the "Add to cohort" action should exist in the "User 1" mureport row
    And the "Add to cohort" action should exist in the "User 2" mureport row
    And the "Add to cohort" action should not exist in the "User 5" mureport row

    When I press "Add all missing"
    Then I should see "Missing users: 3" in the "dialog[open]" "css_element"
    And I should see "Users that cannot be added because of the candidate cohort, tenant restrictions or unconfirmed accounts: 1" in the "dialog[open]" "css_element"
    And I should see "Users to be added to this cohort: 2" in the "dialog[open]" "css_element"
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"

    When I click on "Extra (2)" "link"
    Then the "Remove from cohort" action should exist in the "User 4" mureport row
    And the "Remove from cohort" action should exist in the "User 3" mureport row
    When I press "Remove all extra"
    Then I should see "Users to be removed from this cohort: 2" in the "dialog[open]" "css_element"
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"

    When I click on "Remove from cohort" action in the "User 4" mureport row
    And I click on "Remove from cohort" "button" in the "dialog[open]" "css_element"
    Then I should see "Extra (1)"
    When I click on "Missing (3)" "link"
    And I click on "Add to cohort" action in the "User 1" mureport row
    And I click on "Add to cohort" "button" in the "dialog[open]" "css_element"
    Then I should see "Missing (2)"
    And I should see "Shared (1)"
