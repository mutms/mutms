@mod @mod_mudeck @MuTMS @javascript @camp_screenshots
Feature: Markdown slide deck camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "courses" exist:
      | fullname | shortname | numsections |
      | Biology  | BIO       | 0           |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | emma     | Emma      | Johnson  | emma@example.com   |
    And the following "course enrolments" exist:
      | user | course | role           |
      | emma | BIO    | editingteacher |
    And the following "activities" exist:
      | activity | course | name           | intro                                  | theme |
      | mudeck   | BIO    | Photosynthesis | How plants turn light into sugar.      | gaia  |
    And the following "mod_mudeck > parts" exist:
      | mudeck         | name         | content |
      | Photosynthesis | Introduction | <!-- _class: lead -->\n<!-- paginate: true -->\n\n# Photosynthesis\n\nHow plants turn light into sugar\n\n<!-- Ask who has a plant at home. -->\n\n---\n\n## The inputs\n\n- Sunlight\n- Water\n- Carbon dioxide\n\n<!-- Ask them to guess the third one. -->\n\n---\n\n## The equation\n\n$$\n6\\,\\mathrm{CO_2} + 6\\,\\mathrm{H_2O} \\xrightarrow{\\text{light}} \\mathrm{C_6H_{12}O_6} + 6\\,\\mathrm{O_2}\n$$\n\nSugar for the plant, **oxygen** for us.\n\n---\n\n## Where it happens\n\n```mermaid\ngraph LR\n  L[Light] --> C[Chloroplast]\n  W[Water] --> C\n  A[Carbon dioxide] --> C\n  C --> S[Sugar]\n  C --> O[Oxygen]\n```\n\n---\n\n## Why it matters\n\nEvery breath you take started as a **leaf**. |

  Scenario: Make camp screenshots of slide decks
    Given I log in as "emma"
    And I change viewport size to "1280x800"
    When I am on the "Photosynthesis" "mod_mudeck > overview" page
    Then ".mudeck-thumb" "css_element" should exist
    And I make camp screenshot "overview.png" for "mod_mudeck" plugin

    When I follow "Edit slides"
    Then I should see "Photosynthesis" in the "[data-region=mudeck-editor-preview]" "css_element"
    And I should see "Slide 5" in the "[data-region=mudeck-editor-preview]" "css_element"
    And I make camp screenshot "editor.png" for "mod_mudeck" plugin

    When I am on the "Photosynthesis" "mod_mudeck > overview" page
    And I follow "Preview"
    And I press the right key
    Then I should see "The inputs"
    And I press the escape key
    And I click on "Speaker notes" "button"
    Then I should see "Ask them to guess the third one." in the "[data-region=mudeck-slide-notes]" "css_element"
    And I make camp screenshot "notes.png" for "mod_mudeck" plugin

    When I change viewport size to "1280x720"
    And I am on the "Photosynthesis" "mudeck activity" page
    And I follow "Start presentation"
    And I press the right key
    And I press the right key
    Then I should see "The equation"
    And ".mudeck-slides mjx-container[jax=SVG]" "css_element" should exist
    # Let the change of slide finish.
    And I wait "2" seconds
    And I make camp screenshot "presentation.png" for "mod_mudeck" plugin
    And I press the right key
    Then I should see "Where it happens"
    And ".mudeck-slides [data-marp-mermaid]" "css_element" should exist
    And I wait "2" seconds
    And I make camp screenshot "diagram.png" for "mod_mudeck" plugin
