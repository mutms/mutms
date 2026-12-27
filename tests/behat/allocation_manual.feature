@tool @tool_mucertify @MuTMS
Feature: Manual certification assignment tests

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
    And the following "tool_muprog > programs" exist:
      | fullname    | idnumber | category | sources   |
      | Program 000 | PR0      |          | mucertify |
      | Program 001 | PR1      | Cat 1    | mucertify |
      | Program 002 | PR2      | Cat 2    | mucertify |
      | Program 003 | PR3      | Cat 3    | mucertify |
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
      | name                  | shortname |
      | certification viewer  | pviewer   |
      | certification manager | pmanager  |
    And the following "permission overrides" exist:
      | capability                           | permission | role     | contextlevel | reference |
      | tool/mucertify:view                  | Allow      | pviewer  | System       |           |
      | tool/mucertify:view                  | Allow      | pmanager | System       |           |
      | tool/mucertify:edit                  | Allow      | pmanager | System       |           |
      | tool/mucertify:delete                | Allow      | pmanager | System       |           |
      | tool/mucertify:assign                | Allow      | pmanager | System       |           |
      | tool/mucertify:unassign              | Allow      | pmanager | System       |           |
      | moodle/cohort:view                   | Allow      | pmanager | System       |           |
      | moodle/site:configview               | Allow      | pmanager | System       |           |
      | tool/mucertify:configurecustomfields | Allow      | pmanager | System       |           |
    And the following "role assigns" exist:
      | user      | role          | contextlevel | reference |
      | manager   | manager       | System       |           |
      | manager1  | pmanager      | System       |           |
      | manager2  | pmanager      | Category     | CAT2      |
      | manager2  | pmanager      | Category     | CAT3      |
      | viewer1   | pviewer       | System       |           |
    And the following "tool_mucertify > certifications" exist:
      | fullname          | idnumber | category | program1 |
      | Certification 000 | CT0      |          | PR0      |
      | Certification 001 | CT1      | Cat 1    | PR1      |
      | Certification 002 | CT2      | Cat 2    | PR2      |
    And the following "tool_mucertify > certifications" exist:
      | fullname          | idnumber | category | program1 | program2 | recertify | sources |
      | Certification 003 | CT3      | Cat 3    | PR3      | PR3      | 2592000   | manual  |

  @javascript
  Scenario: Manager may assign users manually to certification
    Given I log in as "manager1"
    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 000"
    And I click on "Assignment settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual assignment" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual assignment" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Student 1, Student 5 |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual assignment |
      | Student 5 | Manual assignment |
    And I should not see "Student 2"
    And I should not see "Student 3"
    And I should not see "Student 4"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Cohort | Cohort 2 |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual assignment |
      | Student 2 | Manual assignment |
      | Student 5 | Manual assignment |
    And I should not see "Student 3"
    And I should not see "Student 4"

    And I remove the "Archived" mureport filter
    When I click on "Archive assignment" action in the "Student 2" mureport row
    And I click on "Archive assignment" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Archived |
      | Student 2 | Yes      |

    When I click on "Restore assignment" action in the "Student 2" mureport row
    And I click on "Restore assignment" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Archived |
      | Student 2 | No       |

    And I click on "Archive assignment" action in the "Student 2" mureport row
    And I click on "Archive assignment" "button" in the "dialog[open]" "css_element"
    When I click on "Delete assignment" action in the "Student 2" mureport row
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 2 | Manual assignment |

    When I click on "Delete assignment" action in the "Student 2" mureport row
    And I click on "Delete assignment" "button" in the "dialog[open]" "css_element"
    Then I should not see "Student 2"

  @javascript
  Scenario: Manager may assign users manually with expiration to certification
    Given I log in as "manager1"
    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 003"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users     | Student 1        |
      | timeuntil | 2035-01-01 00:00 |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    And I follow "Student 1"
    Then the following should exist in the mureport:
      | Certification due | Window closing | Program     | Expiration     | Re-certify automatically | Status  |
      | Not set           | Not set        | Program 003 | 1/01/35, 00:00 | 2/12/34, 00:00           | Pending |

  @javascript @tool_mutenancy
  Scenario: Tenant manager may assign users manually to certification
    Given I skip tests if "tool_mutenancy" is not installed
    Given the following "tool_mutenancy > tenants" exist:
      | name     | idnumber | category | assoccohort |
      | Tenant 1 | ten1     | CAT1     | CH1         |
      | Tenant 2 | ten2     | CAT2     |             |
    And the following "users" exist:
      | username | firstname | lastname | email                | tenant   |
      | tu1      | Tenant 1  | Student  | tu1@example.com      | ten1     |
      | tu2      | Tenant 2  | Student  | tu2@example.com      | ten2     |
    And I log in as "manager"

    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 000"
    And I click on "Assignment settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual assignment" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual assignment" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Student 1 |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual assignment |

    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 001"
    And I click on "Assignment settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual assignment" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual assignment" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Student 1 |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    And the following should exist in the mureport:
      | Full name | Source            |
      | Student 1 | Manual assignment |
    And I click on "Switch tenant" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Tenant      | Tenant 1         |
    And I click on "Switch tenant" "button" in the "dialog[open]" "css_element"

    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 000"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Tenant 1 Student |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name        | Source            |
      | Tenant 1 Student | Manual assignment |

    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 001"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users | Tenant 1 Student |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name        | Source            |
      | Tenant 1 Student | Manual assignment |

  @javascript @_file_upload
  Scenario: Manager may assign users in bulk using csv to certification
    Given I log in as "manager1"
    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 000"
    And I click on "Assignment settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual assignment" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload assignments" action from "User actions" dropdown
    And I upload "admin/tool/mucertify/tests/fixtures/assign_expire.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    And I should see "Step 2 of 3" in the ".muform-wizardbuttons" "css_element"
    And I press "Back"
    And I should see "Use Start again to read different data."
    And I press "Start again"
    And I click on "Yes" "button" in the ".modal-dialog" "css_element"
    And I should see "Step 1 of 3" in the ".muform-wizardbuttons" "css_element"
    And I upload "admin/tool/mucertify/tests/fixtures/assign.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    Then I should see "6 rows were read"
    And the following muform fields match:
      | headers  | 1               |
      | column_0 | username        |
      | column_1 |                 |
      | column_2 | timewindowstart |
    And I set the following muform fields:
      | column_2 | Not used |
      | column_3 | Not used |
      | column_4 | Not used |
    And I press "Continue"
    And I should see "Ready to assign: 4. Skipped: 1. Problems: 0."
    And I should see "No user matches \"doesnotexists\"."
    And I press "Upload assignments"
    Then I should see "Assigned 4 users, skipped 1."

    When I click on "Upload assignments" action from "User actions" dropdown
    And I upload "admin/tool/mucertify/tests/fixtures/assign.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    And I set the following muform fields:
      | column_0 | Not used      |
      | column_1 | Email address |
    And I press "Continue"
    And I should see "Ready to assign: 0. Skipped: 5. Problems: 0."
    And "Upload assignments" "button" should not exist
    And I set the following muform fields:
      | Skip users that are already assigned or listed more than once | 0 |
    And I press "Refresh preview"
    And I should see "Ready to assign: 0. Skipped: 2. Problems: 3."
    And I should see "The user is already assigned."
    And I press "Cancel"
    And I click on "Yes" "button" in the "Confirm" "dialogue"

    Given I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 001"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I click on "Assignment settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual assignment" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload assignments" action from "User actions" dropdown
    And I upload "admin/tool/mucertify/tests/fixtures/assign.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    And the following muform fields match:
      | column_2 | timewindowstart |
      | column_3 | timewindowdue   |
      | column_4 | timewindowend   |
    And I press "Continue"
    And I should see "Ready to assign: 3. Skipped: 2. Problems: 0."
    And I should see "Invalid date \"22/22/2024\"."
    And I press "Upload assignments"
    Then I should see "Assigned 3 users, skipped 2."
    And I click on "Student 1" "link"
    And the following should exist in the mureport:
      | Program     | Window opening  | Certification due | Window closing | Expiration  |
      | Program 001 | 11/10/24, 00:00	| 2/01/25, 00:00    | 2/07/25, 00:00 | Not set     |

  @javascript @_file_upload
  Scenario: Manager may assign users with expiration in bulk using csv to certification
    Given I log in as "manager1"
    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 003"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload assignments" action from "User actions" dropdown
    And I upload "admin/tool/mucertify/tests/fixtures/assign_expire.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    And the following muform fields match:
      | headers  | 1         |
      | column_0 | username  |
      | column_2 | timeuntil |
    And I press "Continue"
    And I press "Upload assignments"
    And I should see "Assigned 2 users, skipped 0."
    And I follow "Student 1"
    Then the following should exist in the mureport:
      | Certification due | Window closing | Program     | Expiration     | Re-certify automatically | Status  |
      | Not set           | Not set        | Program 003 | 1/01/35, 00:00 | 2/12/34, 00:00           | Pending |
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Student 2"
    Then the following should exist in the mureport:
      | Certification due | Window closing | Program     | Expiration     | Re-certify automatically | Status  |
      | Not set           | Not set        | Program 003 | Not set        | If expired               | Pending |

  @javascript @_file_upload
  Scenario: Manager may assign users with temporary certification in bulk using csv to certification
    Given I log in as "manager"
    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 003"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I click on "Upload assignments" action from "User actions" dropdown
    And I upload "admin/tool/mucertify/tests/fixtures/assign_temp.csv" file to "sourcefile" muform filemanager
    And I press "Continue"
    And the following muform fields match:
      | headers  | 1                 |
      | column_0 | username          |
      | column_2 | timecertifiedtemp |
    And I press "Continue"
    And I press "Upload assignments"
    And I should see "Assigned 2 users, skipped 0."
    And I follow "Student 1"
    Then I should see "Temporarily valid" in the "Certification status" definition list item
    And I should see "Tuesday, 2 January 2035, 12:00" in the "Temporary certification until" definition list item
    And the following should exist in the mureport:
      | Certification due | Window closing | Program     | Expiration     | Re-certify automatically | Status  |
      | Not set           | Not set        | Program 003 | Not set        | If expired               | Pending |
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Student 2"
    Then I should see "Not certified" in the "Certification status" definition list item
    And the following should exist in the mureport:
      | Certification due | Window closing | Program     | Expiration     | Re-certify automatically | Status  |
      | Not set           | Not set        | Program 003 | Not set        | If expired               | Pending |

  @javascript
  Scenario: Set up, add and update custom fields for certification assignments
    And the following "permission overrides" exist:
      | capability                           | permission | role     | contextlevel | reference |
      | tool/mucertify:admin                 | Allow      | pmanager | System       |           |
    And I log in as "manager1"
    And I navigate to "Certifications > Certification assignment custom fields" in site administration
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
      | Assignee                                 | 1            |
    And I click on "Save changes" "button" in the "Adding a new Short text" "dialogue"

    And I am on the "tool_mucertify > All certifications management" page
    And I follow "Certification 000"
    And I click on "Assignment settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update Manual assignment" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Status | Active |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I should see "Active" in the "Manual assignment" definition list item
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"

    When I press "Assign users"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Users                  | Student 1 |
      | customfield_testfield1 | Prvni     |
      | customfield_testfield2 | ASF2      |
    And I click on "Assign users" "button" in the "dialog[open]" "css_element"
    And I follow "Student 1"
    Then I should see "Prvni" in the "Test field 1" definition list item
    And I should see "ASF2" in the "Test field 2" definition list item

    When I press "Update assignment"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | customfield_testfield1 | Druhy |
    And I click on "Update assignment" "button" in the "dialog[open]" "css_element"
    Then I should see "Druhy" in the "Test field 1" definition list item
    And I should see "ASF2" in the "Test field 2" definition list item

    And I log out
    When I log in as "student1"
    And I am on the "tool_mucertify > My certifications" page
    And I follow "Certification 000"
    Then I should see "ASF2" in the "Test field 2" definition list item
    And I should not see "Test field 1"

  @javascript
  Scenario: Manager may enable Manual assignment when creating certification
    Given I log in as "manager1"
    And I am on the "tool_mucertify > All certifications management" page

    When I click on "Add certification" "button"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Certification name | Certification 001 |
      | addsources         | manual            |
      | Certification ID   | CT01              |
    And I click on "Add certification" "button" in the "dialog[open]" "css_element"
    And I follow "Assignment settings"
    Then I should see "Active" in the "Manual assignment" definition list item
    And I should see "Inactive" in the "Self assignment" definition list item
    And I should see "Inactive" in the "Requests with approval" definition list item
    And I should see "Inactive" in the "Automatic cohort assignment" definition list item
