@tool @tool_muloginas @tool_mutenancy @MuTMS @javascript
Feature: Test Log in as via Incognito window in tenants
  Background:
    Given the "tool_mutenancy" plugin is installed
    And the following "tool_mutenancy > tenants" exist:
      | name     | idnumber | sitefullname     | siteshortname | archived |
      | Tenant 1 | TEN1     | Tent Site full 1 | TSS1          | 0        |
      | Tenant 2 | TEN2     | Tent Site full 2 | TSS2          | 0        |
    And the following "users" exist:
      | username | firstname | lastname | email                | tenant |
      | manager0 | Global    | Manager  | manager0@example.com |        |
      | student0 | Nulty     | Student  | student0@example.com |        |
      | student1 | Prvni     | Student  | student1@example.com | TEN1   |
      | student2 | Druhy     | Student  | student2@example.com | TEN2   |
      | manager1 | Tenant 1  | Manager  | manager1@example.com | TEN1   |
      | manager2 | Tenant 2  | Manager  | manager2@example.com | TEN2   |
    And the following "tool_mutenancy > tenant managers" exist:
      | tenant | user     |
      | TEN1   | manager1 |
      | TEN2   | manager2 |
    And the following "role assigns" exist:
      | user     | role    | contextlevel | reference |
      | manager0 | manager | System       |           |

  Scenario: Tenant manager cannot Log in as by default
    Given I am on the "student1" "user > profile" page logged in as manager1
    Then I should not see "Log in as (via new Incognito window)"

  Scenario: Tenant manager can Log in as members of own tenant only
    Given the following "role capabilities" exist:
      | role          | tool/muloginas:loginas |
      | tenantmanager | allow                  |
    And I am on the "student1" "user > profile" page logged in as manager1
    Then I should see "Log in as (via new Incognito window)"
    And I am on the "student2" "user > profile" page
    And I should not see "Log in as (via new Incognito window)"
    And I am on the "student0" "user > profile" page
    And I should not see "Log in as (via new Incognito window)"
    And I am on the "manager0" "user > profile" page
    And I should not see "Log in as (via new Incognito window)"

  Scenario: Global manager can Log in as global users and tenant members
    Given I am on the "student0" "user > profile" page logged in as manager0
    Then I should see "Log in as (via new Incognito window)"
    And I am on the "student1" "user > profile" page
    And I should see "Log in as (via new Incognito window)"
    And I am on the "student2" "user > profile" page
    And I should see "Log in as (via new Incognito window)"
    And I am on the "manager1" "user > profile" page
    And I should see "Log in as (via new Incognito window)"

  Scenario: Tenant member cannot Log in as other users
    Given I am on the "manager1" "user > profile" page logged in as student1
    Then I should not see "Log in as (via new Incognito window)"

  Scenario: Tenant manager cannot Log in as tenant member with dangerous permissions
    Given the following "role capabilities" exist:
      | role          | tool/muloginas:loginas |
      | tenantmanager | allow                  |
    And the following "role assigns" exist:
      | user     | role    | contextlevel | reference |
      | student1 | manager | System       |           |
    When I am on the "student1" "user > profile" page logged in as manager1
    Then I should not see "Log in as (via new Incognito window)"

  Scenario: Tenant manager can Log in as member of own tenant
    Given the following "role capabilities" exist:
      | role          | tool/muloginas:loginas |
      | tenantmanager | allow                  |
    And I am on the "student1" "user > profile" page logged in as manager1
    When I click on "Log in as (via new Incognito window)" "button"
    And I open the Log in as link in a new Incognito window
    And I click on "#user-menu-toggle" "css_element"
    Then I should see "You are logged in as Prvni Student" in the "#usernavigation" "css_element"
