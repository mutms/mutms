@tool @tool_mucohort @javascript @MuTMS
Feature: Delegated access to advanced cohorts via access records
  Background:
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | delegate | Del       | Egate    | delegate@example.com |
      | user1    | User      | 1        | user1@example.com    |
    And I change window size to "large"
    And I log in as "admin"
    And I am on course index
    And I follow "Cat 1"
    And I navigate to "Cohort management" in current page administration
    And I press "Create cohort"
    And I click on "Continue" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Name | Curated 1 |
    And I click on "Create cohort" "button" in the "dialog[open]" "css_element"
    And I should see "Curated 1" in the "page-header" "region"

  Scenario: Admin grants access and the delegate sees only what the access record allows
    When I click on "Access" "link" in the ".secondary-navigation" "css_element"
    And I should see "Nothing to display"
    And I press "Grant access"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User        | Del Egate |
      | iscurator   | 1         |
    And I click on "Grant access" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name  | Curator | Use cohort | View members |
      | Del Egate  | Yes     | No         | No           |
    And I click on "Overview" "link" in the ".secondary-navigation" "css_element"
    And I should see "Del Egate"
    And I log out

    When I log in as "delegate"
    And I am on course index
    And I follow "Cat 1"
    And I navigate to "Cohort management" in current page administration
    Then I should see "Curated 1" in the ".tool_mureport-table" "css_element"
    And "Create cohort" "button" should not exist
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And "Members" "link" should not exist in the ".secondary-navigation" "css_element"
    And "Edit" "button" should not exist
    And I click on "Access" "link" in the ".secondary-navigation" "css_element"
    And "Grant access" "button" should not exist
    And I log out

    When I log in as "admin"
    And I am on course index
    And I follow "Cat 1"
    And I navigate to "Cohort management" in current page administration
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And I click on "Access" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update access" action in the "Del Egate" mureport row
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Permissions | managemembers |
    And I click on "Update access" "button" in the "dialog[open]" "css_element"
    And I should see "View members is required for managing members or exceptions" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Permissions | usecohort, viewmembers |
    And I click on "Update access" "button" in the "dialog[open]" "css_element"
    Then the following should exist in the mureport:
      | Full name  | Curator | Use cohort | View members |
      | Del Egate  | Yes     | Yes        | Yes          |
    And I set the "Manage members" mureport filter to "Yes"
    And I should see "Nothing to display"
    And I set the "Manage members" mureport filter to "No"
    And I should see "Del Egate" in the ".tool_mureport-table" "css_element"
    And I remove the "Manage members" mureport filter
    And I log out

    When I log in as "delegate"
    And I am on course index
    And I follow "Cat 1"
    And I navigate to "Cohort management" in current page administration
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    Then "Members" "link" should exist in the ".secondary-navigation" "css_element"
    And I log out

    When I log in as "admin"
    And I am on course index
    And I follow "Cat 1"
    And I navigate to "Cohort management" in current page administration
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    And I click on "Access" "link" in the ".secondary-navigation" "css_element"
    And I click on "Revoke access" action in the "Del Egate" mureport row
    And I click on "Revoke access" "button" in the "dialog[open]" "css_element"
    Then I should see "Nothing to display"

  Scenario: Delegate who is not curator cannot see access records
    When I click on "Access" "link" in the ".secondary-navigation" "css_element"
    And I press "Grant access"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | User        | Del Egate               |
      | Permissions | usecohort, viewmembers |
    And I click on "Grant access" "button" in the "dialog[open]" "css_element"
    And the following should exist in the mureport:
      | Full name  | Curator | Use cohort | View members |
      | Del Egate  | No      | Yes        | Yes          |
    And I log out

    When I log in as "delegate"
    And I am on course index
    And I follow "Cat 1"
    And I navigate to "Cohort management" in current page administration
    And I click on "Curated 1" "link" in the ".tool_mureport-table" "css_element"
    Then "Members" "link" should exist in the ".secondary-navigation" "css_element"
    And "Access" "link" should not exist in the ".secondary-navigation" "css_element"
