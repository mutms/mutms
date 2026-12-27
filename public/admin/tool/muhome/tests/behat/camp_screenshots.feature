@tool @tool_muhome @MuTMS @javascript @camp_screenshots
Feature: Custom home pages camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following config values are set as admin:
      | enablemyhome    | 1       |             |
      | forcelogin      | 0       |             |
      | defaulthomepage | 0       |             |
      | replacehome     | 1       | tool_muhome |
      | addmenu         | Portals | tool_muhome |
    And the following "categories" exist:
      | name  | category | idnumber |
      | Sales | 0        | SALES    |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
      | liam     | Liam      | Smith    | liam@example.com   |
    And the following "cohorts" exist:
      | name         | idnumber  | contextlevel | reference |
      | Sales team   | SALESTEAM | System       |           |
      | New starters | NEW       | System       |           |
    And the following "cohort members" exist:
      | user | cohort    |
      | emma | SALESTEAM |
      | emma | NEW       |
    And the following "tool_muhome > pages" exist:
      | name              | title                      | status   | guestvisible | uservisible | priority | cohortvisible | contextlevel | reference |
      | Company home      | Welcome to Acme Learning   | active   | 1            | 1           | 1000     |               | System       |           |
      | Sales portal      | Sales portal               | active   | 0            | 0           | 900      | SALESTEAM     | Category     | SALES     |
      | Onboarding        | Your first weeks with us   | active   | 0            | 0           | 800      | NEW           | System       |           |
      | Holiday campaign  | Holiday learning challenge | draft    | 0            | 1           | 700      |               | System       |           |
      | Spring 2026 offer | Spring 2026 offer          | archived | 1            | 1           | 600      |               | System       |           |

  Scenario: Make camp screenshots of custom home pages
    Given I log in as "admin"
    And I change viewport size to "1280x700"
    And I navigate to "Appearance > Custom home pages > Home pages management" in site administration
    Then the following should exist in the mureport:
      | Page name    | Management category | Visible to cohorts | Status |
      | Company home | System              |                    | Active |
      | Sales portal | Sales               | Sales team         | Active |
      | Onboarding   | System              | New starters       | Active |
    And I make camp screenshot "pages.png" for "tool_muhome" plugin

    When I click on "Configure page" action in the "Sales portal" mureport row
    And I change viewport size to "1280x762"
    Then the following muform fields in the "dialog[open]" "css_element" match:
      | Page name | Sales portal |
    And I make camp screenshot "page.png" for "tool_muhome" plugin
    And I click on "Cancel" "button" in the "dialog[open]" "css_element"

    When I am on the "Company home" "tool_muhome > Home page" page
    And I turn editing mode on
    And I add the "Text" block to the content region with:
      | Text block title | Welcome                                                                   |
      | Content          | Find your assigned training, upcoming sessions and certifications here. |
    And I add the "Text" block to the content region with:
      | Text block title | News                                                                        |
      | Content          | New compliance training for 2027 is now available to all employees.         |
    And I am on the "Sales portal" "tool_muhome > Home page" page
    And I add the "Text" block to the content region with:
      | Text block title | Sales academy                                                             |
      | Content          | Product training, negotiation skills and quarterly sales updates.        |
    And I turn editing mode off
    And I log out

    When I log in as "emma"
    And I am on site homepage
    Then I should see "Welcome to Acme Learning" in the "h1" "css_element"
    And I should see "Find your assigned training" in the "Welcome" "block"
    And I change viewport size to "1280x480"
    And I make camp screenshot "home.png" for "tool_muhome" plugin
