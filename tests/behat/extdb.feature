@tool @tool_mucohort @javascript @MuTMS
Feature: External database rules of rule-based cohorts
  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email             |
      | user1    | User      | 1        | user1@example.com |
      | user2    | User      | 2        | user2@example.com |
    And the following "tool_mulib > extdb_servers" exist:
      | name          |
      | Test server 1 |
    And the following "tool_mulib > extdb_queries" exist:
      | name         | server        | component     | type | contextlevel | reference | sqlquery                                                   |
      | Test query 1 | Test server 1 | tool_mucohort | rule | System       |           | SELECT username FROM {user} WHERE username IN ('user1') |
    And I change window size to "large"
    And I log in as "admin"
    And I navigate to "Users > Accounts > Cohort management" in site administration
    And I press "Create cohort"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Type | rules |
    And I click on "Continue" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Name | Rules 1 |
    And I click on "Create cohort" "button" in the "dialog[open]" "css_element"

  Scenario: Admin uses external database query in cohort rules
    When I click on "Active rules" "link" in the ".secondary-navigation" "css_element"
    And I press "Modify rules"
    And I press "Add include rule"
    And I set the following muform fields:
      | Rule type | tool_mucohort:extdb |
    And I press "Continue"
    And I set the following muform fields:
      | External database query | Test query 1 |
      | Maximum age of data     | 3600         |
    And I press "Continue"
    Then I should see "Returned by external database query: Test query 1"
    And I should not see "Data from external database is not fetched yet"
    And I should see "Users matching this rule"
    And I press "Add rule"
    And I press "Approve rules"
    And I click on "Approve rules" "button" in the "dialog[open]" "css_element"
    And I run all ad-hoc tasks
    And I reload the page
    And the following should exist in the mureport:
      | Status   | Added | Removed |
      | Finished | 1     | 0       |
    And I click on "Members" "link" in the ".secondary-navigation" "css_element"
    And I should see "User 1" in the ".tool_mureport-table" "css_element"
    And I should not see "User 2" in the ".tool_mureport-table" "css_element"

  Scenario: Manager without external database permission cannot add or edit external database rules
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | manager1 | Manager   | 1        | manager1@example.com |
    And the following "roles" exist:
      | name         | shortname |
      | Rule manager | rmanager  |
    And the following "permission overrides" exist:
      | capability            | permission | role     | contextlevel | reference |
      | moodle/cohort:view    | Allow      | rmanager | System       |           |
      | tool/mucohort:manage  | Allow      | rmanager | System       |           |
    And the following "role assigns" exist:
      | user     | role     | contextlevel | reference |
      | manager1 | rmanager | System       |           |
    And I click on "Active rules" "link" in the ".secondary-navigation" "css_element"
    And I press "Modify rules"
    And I press "Add include rule"
    And I set the following muform fields:
      | Rule type | tool_mucohort:extdb |
    And I press "Continue"
    And I set the following muform fields:
      | External database query | Test query 1 |
    And I press "Continue"
    And I press "Add rule"
    And I log out

    When I log in as "manager1"
    And I am on the "Rules 1" "tool_mucohort > cohort" page
    And I click on "Draft rules" "link" in the ".secondary-navigation" "css_element"
    Then I should see "Returned by external database query: Test query 1"
    And "Edit rule" "link" should not exist in the "Returned by external database query: Test query 1" "list_item"
    And "Delete rule" "link" should exist in the "Returned by external database query: Test query 1" "list_item"
    And I press "Add include rule"
    And I should see "Every user account, combine with exclude rules to remove some users."
    And I should not see "Users returned by an external database query defined by administrators."
