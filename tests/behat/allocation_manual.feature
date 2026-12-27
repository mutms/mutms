@tool @tool_muprog @MuTMS
Feature: Manual program allocation tests

  Background:
    Given unnecessary Admin bookmarks block gets deleted
    And the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
      | Cat 2 | 0        | CAT2     |
      | Cat 3 | 0        | CAT3     |
      | Cat 4 | CAT3     | CAT4     |
    And the following "cohorts" exist:
      | name     | idnumber |
      | Cohort 1 | CH1      |
      | Cohort 2 | CH2      |
      | Cohort 3 | CH3      |
    And the following "courses" exist:
      | fullname | shortname | format | category |
      | Course 1 | C1        | topics | CAT1     |
      | Course 2 | C2        | topics | CAT2     |
      | Course 3 | C3        | topics | CAT3     |
      | Course 4 | C4        | topics | CAT4     |
      | Course 5 | C5        | topics | CAT4     |
      | Course 6 | C6        | topics | CAT4     |
    And the following "users" exist:
      | username | firstname | lastname | email                | idnumber |
      | manager  | Site      | Manager  | manager@example.com  | m        |
      | manager1 | Manager   | 1        | manager1@example.com | m1       |
      | manager2 | Manager   | 2        | manager2@example.com | m2       |
      | viewer1  | Viewer    | 1        | viewer1@example.com  | v1       |
      | student1 | Student   | 1        | student1@example.com | s1       |
      | student2 | Student   | 2        | student2@example.com | s2       |
      | student3 | Student   | 3        | student3@example.com | s3       |
      | student4 | Student   | 4        | student4@example.com | s4       |
      | student5 | Student   | 5        | student5@example.com | s5       |
    And the following "cohort members" exist:
      | user     | cohort |
      | student1 | CH1    |
      | student2 | CH1    |
      | student3 | CH1    |
      | student2 | CH2    |
    And the following "roles" exist:
      | name            | shortname |
      | Program viewer  | pviewer   |
      | Program manager | pmanager  |
    And the following "permission overrides" exist:
      | capability                        | permission | role     | contextlevel | reference |
      | tool/muprog:view                  | Allow      | pviewer  | System       |           |
      | tool/muprog:view                  | Allow      | pmanager | System       |           |
      | tool/muprog:edit                  | Allow      | pmanager | System       |           |
      | tool/muprog:delete                | Allow      | pmanager | System       |           |
      | tool/muprog:addcourse             | Allow      | pmanager | System       |           |
      | tool/muprog:allocate              | Allow      | pmanager | System       |           |
      | tool/muprog:deallocate            | Allow      | pmanager | System       |           |
      | tool/muprog:manageallocation      | Allow      | pmanager | System       |           |
      | moodle/cohort:view                | Allow      | pmanager | System       |           |
      | moodle/site:configview            | Allow      | pmanager | System       |           |
      | tool/muprog:configurecustomfields | Allow      | pmanager | System       |           |
    And the following "role assigns" exist:
      | user      | role          | contextlevel | reference |
      | manager   | manager       | System       |           |
      | manager1  | pmanager      | System       |           |
      | manager2  | pmanager      | Category     | CAT2      |
      | manager2  | pmanager      | Category     | CAT3      |
      | viewer1   | pviewer       | System       |           |
    And the following "tool_muprog > programs" exist:
      | fullname    | idnumber | category |
      | Program 000 | PR0      |          |
      | Program 001 | PR1      | Cat 1    |
      | Program 002 | PR2      | Cat 2    |
      | Program 003 | PR3      | Cat 3    |

  @javascript
  Scenario: Manager may allocate users manually to program
    Given I log in as "manager1"
    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I follow "Allocation settings"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual allocation" definition list item
    And I follow "Users"

    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Student 1, Student 5 |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |
      | Student 5 | Manual allocation |
    And I should not see "Student 2"
    And I should not see "Student 3"
    And I should not see "Student 4"

    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Cohort | Cohort 2 |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |
      | Student 2 | Manual allocation |
      | Student 5 | Manual allocation |
    And I should not see "Student 3"
    And I should not see "Student 4"

    When I click on "Delete program allocation" action in the "Student 2" mureport row
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 2 | Manual allocation |

    When I click on "Delete program allocation" action in the "Student 2" mureport row
    And I click on "Delete program allocation" "button" in the "dialog[open]" "css_element"
    Then I should not see "Student 2"

  @javascript @tool_mutenancy
  Scenario: Tenant manager may allocate users manually to program
    Given I skip tests if "tool_mutenancy" is not installed
    And the following "tool_mutenancy > tenants" exist:
      | name     | idnumber | category | assoccohort |
      | Tenant 1 | ten1     | CAT1     | CH1         |
      | Tenant 2 | ten2     | CAT2     | CH2         |
    And the following "users" exist:
      | username | firstname | lastname | email                | tenant   |
      | tu1      | Tenant 1  | Student  | tu1@example.com      | ten1     |
      | tu2      | Tenant 2  | Student  | tu2@example.com      | ten2     |
    And I log in as "manager"

    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I follow "Allocation settings"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual allocation" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Student 1 |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |

    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 001"
    And I follow "Allocation settings"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual allocation" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Student 1 |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    And the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |

    And I click on "Switch tenant" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Tenant      | Tenant 1         |
    And I click on "Switch tenant" "button" in the "dialog[open]" "css_element"

    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Tenant 1 Student |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name        | Source            |
      | Tenant 1 Student | Manual allocation |

    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 001"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Tenant 1 Student |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name        | Source            |
      | Tenant 1 Student | Manual allocation |

  @javascript @_file_upload
  Scenario: Manager may upload CSV file with manual allocations without dates
    Given I log in as "manager1"
    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I follow "Allocation settings"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual allocation" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload allocations" action from "Users actions" dropdown
    And I upload "admin/tool/muprog/tests/fixtures/upload2.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    And I should see "Step 2 of 3" in the ".muform-wizardbuttons" "css_element"
    And I press "Back"
    And I should see "Use Start again to read different data."
    And I press "Start again"
    And I click on "Yes" "button" in the ".modal-dialog" "css_element"
    And I should see "Step 1 of 3" in the ".muform-wizardbuttons" "css_element"
    And I upload "admin/tool/muprog/tests/fixtures/upload1.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    Then I should see "4 rows were read"
    And the following muform fields match:
      | headers  | 1        |
      | column_0 | username |
      | column_1 |          |
    And I press "Continue"
    And I should see "Ready to allocate: 3. Skipped: 0. Problems: 0."
    And I press "Upload allocations"
    Then I should see "Allocated 3 users, skipped 0."
    And the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |
      | Student 2 | Manual allocation |
      | Student 3 | Manual allocation |

    When I click on "Upload allocations" action from "Users actions" dropdown
    And I upload "admin/tool/muprog/tests/fixtures/upload2.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    Then I should see "4 rows were read"
    And the following muform fields match:
      | headers  | 0     |
      | column_0 | email |
    And I press "Continue"
    And I should see "Ready to allocate: 1. Skipped: 3. Problems: 0."
    # Problems stop the upload unless they are skipped.
    And I set the following muform fields:
      | Skip rows without a matching user | 0 |
    And I press "Refresh preview"
    And I should see "Ready to allocate: 1. Skipped: 2. Problems: 1."
    And I should see "No user matches \"student9@example.com\"."
    And "Upload allocations" "button" should not exist
    And I set the following muform fields:
      | Skip rows without a matching user | 1 |
    And I press "Refresh preview"
    And I press "Upload allocations"
    Then I should see "Allocated 1 users, skipped 3."
    And the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |
      | Student 2 | Manual allocation |
      | Student 3 | Manual allocation |
      | Student 4 | Manual allocation |

    When I click on "Upload allocations" action from "Users actions" dropdown
    And I upload "admin/tool/muprog/tests/fixtures/upload3.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    Then I should see "3 rows were read"
    And the following muform fields match:
      | headers  | 1        |
      | column_0 | idnumber |
      | column_1 |          |
    And I press "Continue"
    And I should see "Ready to allocate: 1. Skipped: 1. Problems: 0."
    And I press "Upload allocations"
    Then I should see "Allocated 1 users, skipped 1."
    And the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |
      | Student 2 | Manual allocation |
      | Student 3 | Manual allocation |
      | Student 4 | Manual allocation |
      | Student 5 | Manual allocation |

  @javascript
  Scenario: Manager may paste users to allocate
    Given I log in as "manager1"
    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I follow "Allocation settings"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload allocations" action from "Users actions" dropdown
    And I set the following muform fields:
      | csvtext | student1\nSTUDENT2 |
    And I press "Continue"
    Then I should see "2 rows were read"
    And the following muform fields match:
      | headers  | 0        |
      | column_0 | username |
    And I press "Continue"
    And I should see "Ready to allocate: 2. Skipped: 0. Problems: 0."
    # Back keeps the answers, Cancel throws everything away.
    And I press "Back"
    And the following muform fields match:
      | column_0 | username |
    And I press "Cancel"
    And I click on "Yes" "button" in the "Confirm" "dialogue"
    And I should not see "Student 1"

    When I click on "Upload allocations" action from "Users actions" dropdown
    And I set the following muform fields:
      | csvtext | student1\nSTUDENT2 |
    And I press "Continue"
    And I press "Continue"
    And I press "Upload allocations"
    Then I should see "Allocated 2 users, skipped 0."
    And the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual allocation |
      | Student 2 | Manual allocation |

  @javascript @_file_upload
  Scenario: Manager may upload CSV file with manual allocations including program dates
    Given I log in as "manager1"
    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I follow "Allocation settings"
    And I click on "Update scheduling" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Program start     | At a fixed date  |
      | programstart_date | 2022-11-05 09:00 |
      | Program due       | At a fixed date  |
      | programdue_date   | 2023-01-22 09:00 |
      | Program end       | At a fixed date  |
      | programend_date   | 2023-12-31 09:00 |
    And I click on "Update scheduling" "button" in the "dialog[open]" "css_element"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual allocation" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload allocations" action from "Users actions" dropdown
    And I upload "admin/tool/muprog/tests/fixtures/upload4.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    Then the following muform fields match:
      | headers  | 1         |
      | column_0 | username  |
      | column_1 | timestart |
      | column_2 | timedue   |
      | column_3 | timeend   |
    And I press "Continue"
    And I should see "Ready to allocate: 3. Skipped: 3. Problems: 0."
    And I should see "Program dates are not valid."
    And I press "Upload allocations"
    Then I should see "Allocated 3 users, skipped 3."
    Then the following should exist in the mureport:
      | Full name           | Program start   | Due date        | Program end     | Source            |
      | Student 1           | 5/11/22, 09:00  | 22/01/23, 09:00 | 31/12/23, 09:00 | Manual allocation |
      | Student 2           | 11/10/22, 00:00 | 31/12/22, 00:00 | 31/01/23, 23:52 | Manual allocation |
      | Student 3           | 11/10/22, 00:00 | 22/01/23, 09:00 | 31/12/23, 09:00 | Manual allocation |

  @javascript
  Scenario: Program manager cannot alter dates of archived allocation
    Given the following "tool_muprog > program_allocations" exist:
      | program     | user     |
      | Program 000 | student1 |
    And I log in as "manager1"
    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I follow "Users"
    And I follow "Student 1"
    And I should see "Update allocation"

    When I click on "Archive allocation" "link"
    And I click on "Archive allocation" "button" in the "dialog[open]" "css_element"
    Then I should not see "Update allocation"

    When I click on "Restore allocation" "link"
    And I click on "Restore allocation" "button" in the "dialog[open]" "css_element"
    Then I should see "Update allocation"

  @javascript
  Scenario: Set up, add and update custom fields for program allocations
    And the following "permission overrides" exist:
      | capability                           | permission | role     | contextlevel | reference |
      | tool/muprog:admin                    | Allow      | pmanager | System       |           |
    And I log in as "manager1"
    And I navigate to "Programs > Program allocation custom fields" in site administration
    And I press "Add a new category"
    And I click add custom field of type "Short text"
    And I set the following fields to these values:
      | Name                                     | Test field 1 |
      | Short name                               | testfield1   |
    And I click on "Save changes" "button" in the "Adding a new Short text" "dialogue"
    And I click add custom field of type "Short text"
    And I set the following fields to these values:
      | Name                                     | Test field 2 |
      | Short name                               | testfield2   |
      | Allocatee                                | 1            |
    And I click on "Save changes" "button" in the "Adding a new Short text" "dialogue"

    And I am on the "tool_muprog > All programs management" page
    And I follow "Program 000"
    And I click on "Allocation settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual allocation" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual allocation" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Allocate users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users        | Student 1 |
      | Test field 1 | Prvni     |
      | Test field 2 | ASF2      |
    And I click on "Allocate users" "button" in the "dialog[open]" "css_element"
    And I follow "Student 1"
    Then I should see "Prvni" in the "Test field 1" definition list item
    And I should see "ASF2" in the "Test field 2" definition list item

    When I press "Update allocation"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Test field 1 | Druhy |
    And I click on "Update allocation" "button" in the "dialog[open]" "css_element"
    Then I should see "Druhy" in the "Test field 1" definition list item
    And I should see "ASF2" in the "Test field 2" definition list item

    And I log out
    When I log in as "student1"
    And I am on the "tool_muprog > My programs" page
    And I follow "Program 000"
    Then I should see "ASF2" in the "Test field 2" definition list item
    And I should not see "Test field 1"

  @javascript
  Scenario: Manager may enable Manual allocation when creating program
    Given I log in as "manager1"
    And I change window size to "large"
    And I am on the "tool_muprog > All programs management" page

    When I click on "Add program" "button"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Program name      | Program 001 |
      | Program ID        | PR01        |
      | addsources        | manual      |
    And I click on "Add program" "button" in the "dialog[open]" "css_element"
    And I follow "Allocation settings"
    Then I should see "Active" in the "Manual allocation" definition list item
