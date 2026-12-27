@mod @mod_mubook @MuTMS @javascript @camp_screenshots
Feature: Interactive book camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "courses" exist:
      | fullname | shortname | numsections |
      | Physics  | PHY       | 0           |
    And the following "users" exist:
      | username | firstname | lastname | email            |
      | emma     | Emma      | Johnson  | emma@example.com |
    And the following "course enrolments" exist:
      | user | course | role           |
      | emma | PHY    | editingteacher |
    And the following "activities" exist:
      | activity | course | name             | intro                                  | idnumber |
      | mubook   | PHY    | Motion and force | Course notes for the mechanics module. | mubook1  |
    And the following "mod_mubook > chapters" exist:
      | mubook  | title                | subchapter | positionafter        |
      | mubook1 | Describing motion    | 0          |                      |
      | mubook1 | Speed and velocity   | 1          | Describing motion    |
      | mubook1 | Acceleration         | 1          | Speed and velocity   |
      | mubook1 | Newton's laws        | 0          | Describing motion    |
      | mubook1 | Friction             | 1          | Newton's laws        |
      | mubook1 | Energy and work      | 0          | Newton's laws        |
    And the following "mod_mubook > chapter_contents" exist:
      | chapter            | type       | data1 |
      | Speed and velocity | markdown   | Speed tells how fast an object moves, **velocity** adds the direction.\n\n```math\nv = \\frac{s}{t}\n```\n\n> [!TIP]\n> Always convert kilometres per hour to metres per second first: divide by 3.6.\n\n#### Before you continue\n\n- [x] Read the introduction\n- [ ] Work through the example below |
      | Speed and velocity | markdown   | #### Example\n\nA car travels 120 km in 1.5 hours, its average speed is 80 km/h or 22.2 m/s. |
      | Acceleration       | markdown   | Acceleration tells how quickly the velocity changes, in metres per second squared.\n\n#### Exercise\n\nA cyclist rides 18 km in 45 minutes. What is the average speed in m/s? |
      | Acceleration       | disclosure |       |
      | Acceleration       | markdown   | 18 km is 18000 m and 45 minutes is 2700 s, so the speed is 18000 / 2700 = **6.7 m/s**. |
    And I log in as "emma"
    And I change viewport size to "1280x800"

  Scenario: Make camp screenshots of interactive books
    When I am on the "Motion and force" "mubook activity" page
    Then I should see "Speed and velocity"
    And I make camp screenshot "toc.png" for "mod_mubook" plugin

    When I follow "Speed and velocity"
    Then I should see "Always convert kilometres per hour"
    And ".mubook-format-markdown mjx-container" "css_element" should exist
    # Let MathJax finish typesetting.
    And I wait "2" seconds
    And I make camp screenshot "chapter.png" for "mod_mubook" plugin

    When I am on the "Motion and force" "mubook activity" page
    And I follow "Acceleration"
    And I should not see "18000 / 2700"
    And I press "Show solution"
    Then I should see "18000 / 2700"
    And I make camp screenshot "solution.png" for "mod_mubook" plugin

    When I follow "Speed and velocity"
    And I turn editing mode on
    And I click on "Content 2 actions" "link_or_button"
    And I make camp screenshot "editing.png" for "mod_mubook" plugin
