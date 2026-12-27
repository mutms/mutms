@tool @tool_mupwned @MuTMS @javascript @camp_screenshots
Feature: Compromised password blocking camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "users" exist:
      | username | firstname | lastname | email              | password         |
      | emma     | Emma      | Johnson  | emma@example.com   | oJHGjgfd15abcd-_ |
      | liam     | Liam      | Smith    | liam@example.com   | Password1!       |

  Scenario: Make camp screenshots of compromised password blocking
    # Administrator logs in before the policy is enabled, the default behat password would not pass it.
    Given I log in as "admin"
    And the following config values are set as admin:
      | passwordpolicy             | 1 |              |
      | passwordpolicycheckonlogin | 1 |              |
      | enabled                    | 1 | tool_mupwned |
      | resetpassword              | 1 | tool_mupwned |
      | expiretokens               | 1 | tool_mupwned |
    And I change viewport size to "1280x750"
    And I visit "/admin/settings.php?section=tool_mupwned_settings"
    Then I should see "Detect compromised passwords"
    And I make camp screenshot "settings.png" for "tool_mupwned" plugin
    And I log out

    When I visit "/login"
    And I set the field "Username" to "liam"
    And I set the field "Password" to "Password1!"
    And I press "Log in"
    And I change viewport size to "1280x700"
    Then I should see "Your password has previously appeared in a data breach"
    And I make camp screenshot "login.png" for "tool_mupwned" plugin

    When I visit "/login"
    And I set the field "Username" to "emma"
    And I set the field "Password" to "oJHGjgfd15abcd-_"
    And I press "Log in"
    And I follow "Preferences" in the user menu
    And I follow "Change password"
    And I set the following fields to these values:
      | Current password     | oJHGjgfd15abcd-_ |
      | New password         | Summer2024!      |
      | New password (again) | Summer2024!      |
    And I press "Save changes"
    And I change viewport size to "1280x730"
    Then I should see "This password was compromised during a data breach."
    And I make camp screenshot "password.png" for "tool_mupwned" plugin
