@tool @tool_musudo @MuTMS
Feature: Test tool_musudo sudoers management
  Background:
    Given unnecessary Admin bookmarks block gets deleted
    And the following "users" exist:
      | username  | firstname | lastname  | email                |
      | manager1  | First     | Manager   | manager1@example.com |
      | manager2  | Second    | Manager   | manager2@example.com |

  @javascript
  Scenario: Admin may add, update and remove sudoers
    Given I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I should see "Nothing to display"

    When I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager1 |
      | roleid_0 | Manager  |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name     | Email address        | Note | Privileges        |
      | First Manager | manager1@example.com |      | Manager in System |

    When I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager2         |
      | roleid_0 | Teacher          |
      | Note     | Trusted teacher  |
    And I click on "Add privilege" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | roleid_1            | Manager    |
      | level_1             | category   |
      | categorycontextid_1 | Category 1 |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name      | Email address        | Note            | Privileges                      |
      | First Manager  | manager1@example.com |                 | Manager in System               |
      | Second Manager | manager2@example.com | Trusted teacher | Teacher in System               |
      | Second Manager | manager2@example.com | Trusted teacher | Manager in Category: Category 1 |

    When I click on "Update privileged user" action in the "Second Manager" mureport row
    And the following muform fields in the "dialog[open]" "css_element" match:
      | Note                | Trusted teacher  |
      | roleid_0            | Teacher          |
      | level_0             | system           |
      | roleid_1            | Manager          |
      | level_1             | category         |
      | categorycontextid_1 | Category 1       |
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Note              | Semi-trusted         |
      | roleid_1          | Non-editing teacher  |
      | level_1           | course               |
      | coursecontextid_1 | Acceptance test site |
    And I click on "Update privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name      | Email address        | Note            | Privileges                       |
      | First Manager  | manager1@example.com |                 | Manager in System                |
      | Second Manager | manager2@example.com | Semi-trusted    | Teacher in System                |
      | Second Manager | manager2@example.com | Semi-trusted    | Non-editing teacher in Site home |

    When I click on "Update privileged user" action in the "Second Manager" mureport row
    And I click on "Delete privilege 2" "button" in the "dialog[open]" "css_element"
    And I click on "Update privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name      | Email address        | Note            | Privileges                       |
      | First Manager  | manager1@example.com |                 | Manager in System                |
      | Second Manager | manager2@example.com | Semi-trusted    | Teacher in System                |
    And I should not see "Non-editing teacher"

    When I click on "Remove privileged user" action in the "Second Manager" mureport row
    And I click on "Remove privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name      | Email address        | Note            | Privileges                       |
      | First Manager  | manager1@example.com |                 | Manager in System                |
    And I should not see "Second Manager"

  @javascript
  Scenario: Viewer may list privileged users but not manage them
    Given the following "roles" exist:
      | shortname | name    | archetype |
      | auditor   | Auditor |           |
    And the following "permission overrides" exist:
      | capability             | permission | role    | contextlevel | reference |
      | tool/musudo:view       | Allow      | auditor | System       |           |
      | moodle/site:configview | Allow      | auditor | System       |           |
    And the following "role assigns" exist:
      | user     | role    | contextlevel | reference |
      | manager2 | auditor | System       |           |
    And I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager1 |
      | roleid_0 | Manager  |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "manager2"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    Then the following should exist in the mureport:
      | Full name     | Privileges        |
      | First Manager | Manager in System |
    And "Add privileged user" "button" should not exist
    And "Update privileged user" "link" should not exist
    And "Remove privileged user" "link" should not exist

  @javascript
  Scenario: Privileges with deleted roles are ignored
    Given the following "roles" exist:
      | shortname | name   | archetype |
      | helper    | Helper | manager   |
    And I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I press "Add privileged user"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User     | manager1 |
      | roleid_0 | Manager  |
    And I click on "Add privilege" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | roleid_1            | Helper     |
      | level_1             | category   |
      | categorycontextid_1 | Category 1 |
    And I click on "Add privileged user" "button" in the "dialog[open]" "css_element"
    And the following should exist in the mureport:
      | Full name     | Privileges                     |
      | First Manager | Manager in System              |
      | First Manager | Helper in Category: Category 1 |

    When I navigate to "Users > Permissions > Define roles" in site administration
    And I click on "Delete" "link" in the "Helper" "table_row"
    And I press "Yes"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    Then the following should exist in the mureport:
      | Full name     | Privileges        |
      | First Manager | Manager in System |
      | First Manager | Error             |
    And I log out

    When I log in as "manager1"
    And I follow "Start privileged session" in the user menu
    And I should see "Manager in System"
    And I press "Continue"
    Then I should see "Privileged session has started."
    And I should see "Site administration"
    And I log out

    When I log in as "admin"
    And I navigate to "Users > Permissions > Privileged users" in site administration
    And I click on "Update privileged user" action in the "First Manager" mureport row
    And the following muform fields in the "dialog[open]" "css_element" match:
      | roleid_0 | Manager |
      | level_0  | system  |
    And "Delete privilege 2" "button" should not exist in the "dialog[open]" "css_element"
    And I click on "Update privileged user" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name     | Privileges        |
      | First Manager | Manager in System |
    And I should not see "Error"
