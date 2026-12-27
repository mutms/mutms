@tool @tool_mutenancy @MuTMS @javascript @camp_screenshots
Feature: Multi-tenancy camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "cohorts" exist:
      | name               | idnumber |
      | Regional auditors  | AUDIT    |
    And the following "tool_mutenancy > tenants" exist:
      | name               | idnumber | loginshow | memberlimit | assoccohort | sitefullname                 | siteshortname |
      | Riverside Hospital | RIVER    | 1         | 500         | AUDIT       | Riverside Hospital Academy   | Riverside     |
      | Northgate College  | NORTH    | 1         |             |             | Northgate College Online     | Northgate     |
      | Harbor Logistics   | HARBOR   | 0         | 100         |             | Harbor Logistics Training    | Harbor        |
    And the following "users" exist:
      | username | firstname | lastname | email              | tenant |
      | emma     | Emma      | Johnson  | emma@example.com   | RIVER  |
      | liam     | Liam      | Smith    | liam@example.com   | RIVER  |
      | olivia   | Olivia    | Brown    | olivia@example.com | RIVER  |
      | noah     | Noah      | Davis    | noah@example.com   | RIVER  |
      | ava      | Ava       | Wilson   | ava@example.com    | RIVER  |
      | lucas    | Lucas     | Taylor   | lucas@example.com  | NORTH  |
      | mia      | Mia       | Moore    | mia@example.com    | NORTH  |
      | ethan    | Ethan     | Clark    | ethan@example.com  | HARBOR |
      | sophia   | Sophia    | Lewis    | sophia@example.com |        |
    And the following "cohort members" exist:
      | user   | cohort |
      | sophia | AUDIT  |
    And the following "tool_mutenancy > tenant managers" exist:
      | tenant | user   |
      | RIVER  | emma   |
      | NORTH  | lucas  |
      | HARBOR | ethan  |

  Scenario: Make camp screenshots of multi-tenancy
    Given I log in as "admin"
    And I change viewport size to "1280x580"
    And I navigate to "Multi-tenancy > Tenants" in site administration
    Then the following should exist in the mureport:
      | Tenant name        | Tenant ID | Tenant users |
      | Riverside Hospital | RIVER     | 6            |
      | Northgate College  | NORTH     | 2            |
      | Harbor Logistics   | HARBOR    | 1            |
    And I make camp screenshot "tenants.png" for "tool_mutenancy" plugin

    When I follow "Riverside Hospital"
    And I change viewport size to "1280x790"
    Then I should see "Emma Johnson" in the "Tenant managers" definition list item
    And I should see "Regional auditors" in the "Associated users cohort" definition list item
    And I make camp screenshot "tenant.png" for "tool_mutenancy" plugin
    And I log out

    When I log in as "emma"
    And I am on the "RIVER" "tool_mutenancy > Tenant users" page
    Then the following should exist in the mureport:
      | Full name     | Tenant member |
      | Liam Smith    | Yes           |
      | Sophia Lewis  | No            |
    And I change viewport size to "1280x760"
    And I make camp screenshot "users.png" for "tool_mutenancy" plugin

    When I am on the "RIVER" "tool_mutenancy > Tenant appearance" page
    And I press "Edit Boost"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | brandcolor_override | 1 |
    And I set the following muform fields in the "dialog[open]" "css_element":
      | brandcolor | #0f6e5a |
    And I click on "Update" "button" in the "dialog[open]" "css_element"
    And I change viewport size to "1280x800"
    Then I should see "#0f6e5a" in the "Brand colour" definition list item
    And I make camp screenshot "appearance.png" for "tool_mutenancy" plugin
    And I log out

    When I am on the "RIVER" "tool_mutenancy > Tenant login" page
    And I change viewport size to "1280x700"
    Then I should see "Log in to Riverside Hospital Academy"
    And I click on "Select site" "link"
    And I should see "Northgate College Online" in the ".dropdown-menu" "css_element"
    And I should not see "Harbor Logistics Training" in the ".dropdown-menu" "css_element"
    And I make camp screenshot "login.png" for "tool_mutenancy" plugin
