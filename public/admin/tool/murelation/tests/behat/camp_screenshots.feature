@tool @tool_murelation @MuTMS @javascript @camp_screenshots
Feature: Supervisors and teams camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
      | liam     | Liam      | Smith    | liam@example.com   |
      | olivia   | Olivia    | Brown    | olivia@example.com |
      | noah     | Noah      | Davis    | noah@example.com   |
      | ava      | Ava       | Wilson   | ava@example.com    |
      | lucas    | Lucas     | Taylor   | lucas@example.com  |
      | mia      | Mia       | Moore    | mia@example.com    |
      | ethan    | Ethan     | Clark    | ethan@example.com  |
    And the following "tool_murelation > supervisor_roles" exist:
      | shortname   | name        |
      | linemanager | Line manager |
      | teamleader  | Team leader  |
    And the following "tool_murelation > frameworks" exist:
      | name             | idnumber | uimode      | visibility | supervisortitle | supervisorstitle | supervisorrole | subordinatetitle | subordinatestitle |
      | Line management  | LM       | supervisors | everybody  | Line manager    | Line managers    | linemanager    | Employee         | Employees         |
      | Project teams    | PT       | teams       | everybody  | Team leader     | Team leaders     | teamleader     | Team member      | Team members      |
      | Mentoring        | MENTOR   | supervisors | managers   | Mentor          | Mentors          |                | Mentee           | Mentees           |
    And the following "tool_murelation > supervisors" exist:
      | framework | user   | subuser |
      | LM        | emma   | liam    |
      | LM        | emma   | olivia  |
      | LM        | emma   | noah    |
      | LM        | ava    | lucas   |
      | LM        | ava    | mia     |
      | LM        | ava    | ethan   |
      | MENTOR    | olivia | ethan   |
    And the following "tool_murelation > teams" exist:
      | framework | teamname           | teamidnumber | user   |
      | PT        | Website redesign   | WEB          | olivia |
      | PT        | Customer portal    | PORTAL       | lucas  |
      | PT        | Data migration     | DATA         |        |
    And the following "tool_murelation > team_members" exist:
      | team   | user   | teamposition    |
      | WEB    | liam   | Designer        |
      | WEB    | noah   | Developer       |
      | WEB    | ethan  | Tester          |
      | PORTAL | mia    | Product owner   |
      | PORTAL | ava    | Developer       |
      | DATA   | emma   | Analyst         |

  Scenario: Make camp screenshots of supervisors and teams
    Given I log in as "admin"
    And I change viewport size to "1280x520"
    And I navigate to "Users > Supervisors and teams > User relation frameworks" in site administration
    Then I should see "Line management"
    And I make camp screenshot "frameworks.png" for "tool_murelation" plugin

    When I follow "Line management"
    And I follow "Employees"
    And I change viewport size to "1280x800"
    Then I should see "Liam Smith"
    And I make camp screenshot "subordinates.png" for "tool_murelation" plugin

    When I am on the "Project teams" "tool_murelation > Framework" page
    And I change viewport size to "1280x640"
    And I follow "Teams"
    Then I should see "Website redesign"
    And I make camp screenshot "teams.png" for "tool_murelation" plugin

    When I follow "Website redesign"
    And I change viewport size to "1280x780"
    Then I should see "Designer"
    And I make camp screenshot "team.png" for "tool_murelation" plugin

    When I am on the "ethan" "user > profile" page
    And I change viewport size to "1280x740"
    Then I should see "Ava Wilson"
    And I make camp screenshot "profile.png" for "tool_murelation" plugin
