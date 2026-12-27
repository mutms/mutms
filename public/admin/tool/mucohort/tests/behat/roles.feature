@tool @tool_mucohort @javascript @MuTMS
Feature: Roles of advanced cohort members
  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email             |
      | user1    | User      | 1        | user1@example.com |
    And the following "roles" exist:
      | shortname | name     | archetype |
      | reviewer  | Reviewer | manager   |
    And I change window size to "large"
    And I log in as "admin"
    And I navigate to "Users > Accounts > Cohort management" in site administration
    And I press "Create cohort"
    And I click on "Continue" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Name | Curated 1 |
    And I click on "Create cohort" "button" in the "dialog[open]" "css_element"

  Scenario: Admin assigns role to cohort members and removes it
    When I click on "Roles" "link" in the ".secondary-navigation" "css_element"
    Then I should see "No roles are assigned to cohort members."
    And I press "Add role"
    And I should see "Anybody who can change membership of this cohort can therefore give this role to other users" in the "dialog[open] .alert-danger" "css_element"
    And I should see "Cohort context: System" in the "dialog[open]" "css_element"
    And I should not see "Selected context" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Context | fixed    |
      | Role    | Reviewer |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    And I should see "Required" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Selected context | System |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    And the following should exist in the "tool_mucohort-roles" table:
      | Role     | Context               | Members with role |
      | Reviewer | Fixed context: System | 0                 |

    When I press "Add role"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Context          | fixed    |
      | Selected context | System   |
      | Role             | Reviewer |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    Then I should see "This role is already assigned to cohort members in this context." in the "dialog[open]" "css_element"
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"

    When I click on "Members" "link" in the ".secondary-navigation" "css_element"
    And I press "Add members"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | User 1 |
    And I click on "Add members" "button" in the "dialog[open]" "css_element"
    And I click on "Roles" "link" in the ".secondary-navigation" "css_element"
    Then the following should exist in the "tool_mucohort-roles" table:
      | Role     | Members with role |
      | Reviewer | 1                 |

    When I click on "Remove role" "link" in the "Reviewer" "table_row"
    And I should see "role assignments to be removed: 1" in the "dialog[open]" "css_element"
    And I click on "Remove role" "button" in the "dialog[open]" "css_element"
    Then I should see "No roles are assigned to cohort members."
    And I press "Add role"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Role | Reviewer |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    And the following should exist in the "tool_mucohort-roles" table:
      | Role     | Context                |
      | Reviewer | Cohort context: System |

  Scenario: Moving of cohort requires permission to assign roles of cohort members in the new category
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "roles" exist:
      | shortname | name  | archetype |
      | mover     | Mover |           |
    And the following "role capabilities" exist:
      | role  | moodle/cohort:view | tool/mucohort:manage |
      | mover | allow              | allow                |
    And the following "role assigns" exist:
      | user  | role  | contextlevel | reference |
      | user1 | mover | System       |           |
    When I click on "Roles" "link" in the ".secondary-navigation" "css_element"
    And I press "Add role"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Role | Reviewer |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    And I click on "Overview" "link" in the ".secondary-navigation" "css_element"
    And I click on "Move cohort" "link"
    Then I should see "These roles are moved together with the cohort" in the "dialog[open]" "css_element"
    And I should see "Reviewer" in the "dialog[open] .alert-warning" "css_element"
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "user1"
    And I visit "/admin/tool/mucohort/index.php"
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And I click on "Move cohort" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Category | Cat 1 |
    And I click on "Move cohort" "button" in the "dialog[open]" "css_element"
    Then I should see "You cannot assign these roles of cohort members in the selected category: Reviewer" in the "dialog[open]" "css_element"
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"
    And I should not see "Cat 1"
    And I log out

    When I log in as "admin"
    And I visit "/admin/tool/mucohort/index.php"
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And I click on "Move cohort" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Category | Cat 1 |
    And I click on "Move cohort" "button" in the "dialog[open]" "css_element"
    Then I should see "Cat 1"

  Scenario: Roles table shows fixed category context and missing contexts or roles
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "roles" exist:
      | shortname | name   | archetype |
      | helper    | Helper | manager   |
    When I click on "Roles" "link" in the ".secondary-navigation" "css_element"
    And I press "Add role"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Context          | fixed    |
      | Selected context | Cat 1    |
      | Role             | Reviewer |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    And I press "Add role"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Role | Helper |
    And I click on "Add role" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the "tool_mucohort-roles" table:
      | Role     | Context                |
      | Reviewer | Fixed context: Cat 1   |
      | Helper   | Cohort context: System |

    When I go to the courses management page
    And I click on "delete" action for "Cat 1" in management category listing
    And I press "Delete"
    And I navigate to "Users > Permissions > Define roles" in site administration
    And I click on "Delete" "link" in the "Helper" "table_row"
    And I press "Yes"
    And I navigate to "Users > Accounts > Cohort management" in site administration
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And I click on "Roles" "link" in the ".secondary-navigation" "css_element"
    Then the following should exist in the "tool_mucohort-roles" table:
      | Role         | Context                |
      | Reviewer     | Missing context        |
      | Missing role | Cohort context: System |
