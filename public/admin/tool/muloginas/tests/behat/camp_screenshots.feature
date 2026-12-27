@tool @tool_muloginas @MuTMS @javascript @camp_screenshots
Feature: Log in as via Incognito window camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "users" exist:
      | username | firstname | lastname | email                | timezone        |
      | manager  | Manager   | Smith    | manager@example.com  | Australia/Perth |
      | emma     | Emma      | Johnson  | emma@example.com     | Australia/Perth |
    And the following "role assigns" exist:
      | user    | role    | contextlevel | reference |
      | manager | manager | System       |           |

  Scenario: Make camp screenshots of log in as via Incognito window
    Given I log in as "admin"
    And I change viewport size to "1280x470"
    And I navigate to "Users > Permissions > Log in as via Incognito window" in site administration
    And I should see "Notify target users"
    And I make camp screenshot "settings.png" for "tool_muloginas" plugin
    And I log out

    When I log in as "manager"
    And I change viewport size to "1280x900"
    And I am on the "emma" "user > profile" page
    And I click on "Log in as (via new Incognito window)" "button"
    Then I should see "Log in as \"Emma Johnson\"" in the ".modal-title" "css_element"
    And I make camp screenshot "popup.png" for "tool_muloginas" plugin

    When I open the Log in as link in a new Incognito window
    And I change viewport size to "1280x520"
    Then I should see "You are now logged in as \"Emma Johnson\" user, log out or close this window when finished."
    And I make camp screenshot "logged-in.png" for "tool_muloginas" plugin
