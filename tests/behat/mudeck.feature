@mod @mod_mudeck @MuTMS
Feature: Markdown slide deck
  In order to present in Moodle
  As a teacher
  I need to write slides and play them, without students getting more than they should

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | One      | teacher1@example.com |
      | student1 | Student   | One      | student1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |
    And the following "activities" exist:
      | activity | course | name       | intro            |
      | mudeck   | C1     | Conference | About the topic. |

  Scenario: A teacher writes slides and presents them
    Given I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    Then I should see "This presentation has no slides yet."
    And I should not see "Start presentation"
    When I follow "Overview"
    And I follow "Add section"
    And I set the following muform fields:
      | Section name | Opening       |
      | Markdown     | # First slide |
    And I press "Save and close"
    Then I should see "Opening"
    When I am on the "Conference" "mudeck activity" page
    Then I should see "Start presentation"

  Scenario: A teacher manages the parts of a presentation
    Given I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    When I follow "Add section"
    And I set the following muform fields:
      | Section name | One   |
      | Markdown     | # One |
    And I press "Save and close"
    And I follow "Add section"
    And I set the following muform fields:
      | Section name | Two   |
      | Markdown     | # Two |
    And I press "Save and close"
    Then I should see "One"
    And I should see "Two"
    And "Import" "link" should exist
    And "Export" "link" should exist
    And "Preview" "link" should exist

  Scenario: Saving without leaving keeps working on the same new part
    Given I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    When I follow "Add section"
    And I set the following muform fields:
      | Section name | Once   |
      | Markdown     | # Once |
    And I press "Save and continue"
    Then I should see "Slides saved."
    When I set the following muform fields:
      | Section name | Renamed |
    And I press "Save and close"
    Then I should see "Renamed"
    # The second save has to land in the part the first one made, not in a new one.
    And I should not see "Once"

  Scenario: A presentation of one part can be edited from its welcome page
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content   |
      | Conference | Opening | # Opening |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Edit slides"
    And I press "Save and close"
    # Started at the welcome page, so that is where saving comes back to.
    Then I should see "Start presentation"
    And "Edit slides" "link" should exist
    # A second part makes "which one" a question, which the overview answers.
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name   | content  |
      | Conference | Second | # Second |
    When I am on the "Conference" "mudeck activity" page
    Then "Edit slides" "link" should not exist

  Scenario: A presentation of several parts is edited through the overview
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name   | content   |
      | Conference | First  | # One     |
      | Conference | Second | # Two     |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    Then "Overview" "link" should exist in the ".mudeck-poster" "css_element"
    And "Edit slides" "link" should not exist in the ".mudeck-poster" "css_element"
    When I click on "Overview" "link" in the ".mudeck-poster" "css_element"
    Then I should see "First"
    And I should see "Second"

  @javascript
  Scenario: An administrator adds a theme the whole site can use
    Given I log in as "admin"
    And I navigate to "Plugins > Activity modules > Slide themes" in site administration
    And I follow "Add a theme"
    And I set the following muform fields:
      | Name       | Acme corporate           |
      | Short name | acme                     |
      | CSS        | section { color: red; }  |
    And I press "Save changes"
    Then I should see "Acme corporate"
    And I should see "acme"
    # And from there it is a theme like any other.
    When I am on the "Conference" "mudeck activity editing" page
    Then the "Theme" select box should contain "Acme corporate"

  @javascript
  Scenario: An administrator deletes a site theme after confirming
    Given the following "mod_mudeck > themes" exist:
      | shortname | name |
      | acme      | Acme |
    When I log in as "admin"
    And I navigate to "Plugins > Activity modules > Slide themes" in site administration
    Then I should see "Acme"
    When I click on "Delete" "link" in the "Acme" "table_row"
    Then I should see "Delete the theme \"Acme\"?"
    When I click on "Cancel" "button"
    Then I should see "Acme"
    When I click on "Delete" "link" in the "Acme" "table_row"
    And I click on "Continue" "button"
    Then I should see "The theme was deleted."
    And I should not see "Acme"

  Scenario: Slide themes are not for teachers to manage
    When I log in as "teacher1"
    And I am on site homepage
    Then I should not see "Slide themes"

  Scenario: An empty presentation offers a way to write slides
    Given the following "activities" exist:
      | activity | name  | course | idnumber |
      | mudeck   | Empty | C1     | mudeck2  |
    When I am on the "Empty" "mudeck activity" page logged in as "teacher1"
    Then I should see "This presentation has no slides yet."
    And "Import" "link" should exist
    # Add part opens the editor straight away and comes back here.
    When I follow "Add section"
    And I set the following muform fields:
      | Section name | Opening       |
      | Markdown     | # First slide |
    And I press "Save and close"
    Then I should see "Slides saved."
    And I should see "Start presentation"
    And I should not see "This presentation has no slides yet."
    # And the same on the overview, where the parts would be listed.
    When I am on the "Conference" "mod_mudeck > overview" page
    Then I should see "This presentation has no slides yet."
    # A student can do nothing about it, so they are not invited to try.
    When I am on the "Empty" "mudeck activity" page logged in as "student1"
    Then "Add section" "link" should not exist
    And "Import" "link" should not exist

  Scenario: A student sees the presentation but not the management
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content  |
      | Conference | Opening | # Hello  |
    When I am on the "Conference" "mudeck activity" page logged in as "student1"
    Then I should see "Start presentation"
    And "Overview" "link" should not exist

  Scenario: Without the capability to view, nothing of the presentation is reachable
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content  |
      | Conference | Opening | # Hello  |
    And the following "permission overrides" exist:
      | capability      | permission | role | contextlevel | reference |
      | mod/mudeck:view | Prevent    | user | Course       | C1        |
    # Core treats the view capability as the door to the activity: the page redirects to the course.
    When I am on the "Conference" "mudeck activity" page logged in as "student1"
    Then I should see "Activity not available"
    And I should not see "Start presentation"
    # The teacher may still edit, but view is the gate for everything.
    When I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    Then I should see "Activity not available"
    And I should not see "Add section"

  Scenario: The present button is disabled without the capability to present
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content  |
      | Conference | Opening | # Hello  |
    And the following "permission overrides" exist:
      | capability         | permission | role | contextlevel | reference |
      | mod/mudeck:present | Prevent    | user | Course       | C1        |
    When I am on the "Conference" "mudeck activity" page logged in as "student1"
    Then I should see "About the topic."
    And ".mudeck-poster .btn-primary.disabled" "css_element" should exist
    And "Print slides" "link" should not exist

  @javascript
  Scenario: A teacher previews one part and can look at its notes
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                                    |
      | Conference | Opening | # First slide\n\n<!-- Remember the coffee break. -->\n\n---\n\n# Second |
    When I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    And I follow "Preview"
    Then I should see "First slide"
    And I should see "Slide 1 of 2" in the "[data-region=mudeck-chrome]" "css_element"
    And I should not see "Remember the coffee break."
    When I press the escape key
    And I click on "Speaker notes" "button"
    Then I should see "Remember the coffee break." in the "[data-region=mudeck-slide-notes]" "css_element"

  @javascript
  Scenario: The presentation runs for a teacher and for a student
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                            |
      | Conference | Opening | # First slide\n\n---\n\n# Second   |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then I should see "First slide"
    And I should see "Slide 1 of 2" in the "[data-region=mudeck-chrome]" "css_element"
    And I am on the "Conference" "mudeck activity" page logged in as "student1"
    And I follow "Start presentation"
    Then I should see "First slide"

  Scenario: The tabs of a presentation follow the capabilities and the settings
    Given the following "activities" exist:
      | activity | course | name        | intro          | allowdevicesync |
      | mudeck   | C1     | With sync   | Sync is on.    | 1               |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    Then "Presentation" "link" should exist
    And "Overview" "link" should exist
    But "Sessions" "link" should not exist
    When I am on the "With sync" "mudeck activity" page
    Then "Sessions" "link" should exist
    When I follow "Sessions"
    Then I should see "Nothing is running."
    And I am on the "With sync" "mudeck activity" page logged in as "student1"
    Then "Overview" "link" should not exist
    And "Sessions" "link" should not exist

  @javascript
  Scenario: Viewing completion is earned by starting the presentation, not by opening the page
    Given the following "course" exists:
      | fullname         | Completion course |
      | shortname        | C2                |
      | enablecompletion | 1                 |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C2     | student |
    And the following "activities" exist:
      | activity | course | name    | completion | completionview |
      | mudeck   | C2     | Lecture | 2          | 1              |
    And the following "mod_mudeck > parts" exist:
      | mudeck  | name    | content |
      | Lecture | Opening | # Hello |
    When I am on the "Completion course" course page logged in as "student1"
    Then the "View" completion condition of "Lecture" is displayed as "todo"
    When I am on the "Lecture" "mudeck activity" page
    And I am on the "Completion course" course page
    Then the "View" completion condition of "Lecture" is displayed as "todo"
    When I am on the "Lecture" "mudeck activity" page
    And I follow "Start presentation"
    And I am on the "Completion course" course page
    Then the "View" completion condition of "Lecture" is displayed as "done"

  @javascript
  Scenario: Completion by reaching the last slide is earned on the last slide, not the first
    Given the following "course" exists:
      | fullname         | Completion course |
      | shortname        | C2                |
      | enablecompletion | 1                 |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C2     | student |
    And the following "activities" exist:
      | activity | course | name    | completion | completionview | completionreachedend |
      | mudeck   | C2     | Lecture | 2          | 0              | 1                    |
    And the following "mod_mudeck > parts" exist:
      | mudeck  | name    | content                       |
      | Lecture | Opening | # First\n\n---\n\n# Second |
    When I am on the "Completion course" course page logged in as "student1"
    Then the "Reach the last slide" completion condition of "Lecture" is displayed as "todo"
    When I am on the "Lecture" "mudeck activity" page
    And I follow "Start presentation"
    And I should see "Slide 1 of 2" in the "[data-region=mudeck-chrome]" "css_element"
    And I am on the "Completion course" course page
    Then the "Reach the last slide" completion condition of "Lecture" is displayed as "todo"
    When I am on the "Lecture" "mudeck activity" page
    And I follow "Start presentation"
    And I press the escape key
    And I click on "Next slide" "button"
    And I should see "Slide 2 of 2" in the "[data-region=mudeck-chrome]" "css_element"
    And I wait until the page is ready
    And I am on the "Completion course" course page
    Then the "Reach the last slide" completion condition of "Lecture" is displayed as "done"

  @javascript
  Scenario: A deck with dollar signs, code and maths renders each the right way
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                                                          |
      | Conference | Opening | # Rozpocet\n\n- cena je $200\n\n```php\n$deck = new mudeck();\n```\n\n---\n\n# Vzorec\n\nPlocha je $\\pi r^2$ presne. |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then I should see "Rozpocet"
    # A lone dollar sign is money, not maths.
    And I should see "cena je $200"
    # The code block was coloured token by token.
    And ".mudeck-slides pre.shiki span[style]" "css_element" should exist
    And I should see "Slide 1 of 2" in the "[data-region=mudeck-chrome]" "css_element"
    When I press the escape key
    And I click on "Next slide" "button"
    Then I should see "Vzorec"
    # The formula was typeset into a picture, so its TeX is no longer on the page.
    # Inline SVG elements are invisible to XPath by name, so the container stands for the picture.
    And ".mudeck-slides mjx-container[jax=SVG]" "css_element" should exist
    And I should not see "\pi"

  @javascript
  Scenario: Maths cannot add attributes that page scripts or styles act on
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                                                                                                                  |
      | Conference | Opening | # Kviz\n\n$\\data{modal=alert,modal-content=Pozor}{\\boxed{\\text{Odpoved}}} \\class{fixed-top}{x} \\cssId{page}{y} \\cssId{mjx-page}{v} \\href{javascript:alert(1)}{z} \\href{https://example.org}{w}$ |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then I should see "Kviz"
    And ".mudeck-slides mjx-container[jax=SVG]" "css_element" should exist
    And ".mudeck-slides [data-mml-node]" "css_element" should exist
    And ".mudeck-slides [data-modal]" "css_element" should not exist
    And ".mudeck-slides [data-modal-content]" "css_element" should not exist
    And ".mudeck-slides .fixed-top" "css_element" should not exist
    And ".mudeck-slides #page" "css_element" should not exist
    And ".mudeck-slides [href^='javascript']" "css_element" should not exist
    # Ids could clash with the page, even those the safe extension lets through.
    And ".mudeck-slides section[id]" "css_element" should not exist
    And ".mudeck-slides section [id]" "css_element" should not exist
    # A link in maths is an SVG link, it still opens in a new tab; SVG elements are matched by attributes only.
    And ".mudeck-slides [href='https://example.org'][target='_blank']" "css_element" should exist

  @javascript
  Scenario: Diagrams and slide colours come from the Markdown alone
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                                                                  |
      | Conference | Opening | <!-- _backgroundColor: #123456 -->\n<!-- _color: white; position: fixed -->\n\n# Tmavy\n\n```mermaid\ngraph LR\n  A[Napad] --> B[Snimky]\n```\n\n<style>body { display: none; }</style> |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then I should see "Tmavy"
    # The diagram is a drawing with the labels in it.
    And ".mudeck-slides [data-marp-mermaid]" "css_element" should exist
    And I should see "Napad"
    # Node names are not ids, the arrow markers keep theirs under a prefix unique to the diagram.
    And ".mudeck-slides [data-marp-mermaid] [id]:not([id^='mudeck-diagram-'])" "css_element" should not exist
    And ".mudeck-slides [data-marp-mermaid] [id^='mudeck-diagram-']" "css_element" should exist
    And ".mudeck-slides [data-marp-mermaid] [marker-end^='url(#mudeck-diagram-']" "css_element" should exist
    # The colour directives took, and only as colours: nothing else from that value survived.
    And ".mudeck-slides section[style*='background-color']" "css_element" should exist
    And ".mudeck-slides section[style*='position']" "css_element" should not exist
    # A style element from the author never reaches the slide; the deck's own stylesheet sits outside the sections.
    And ".mudeck-slides section style" "css_element" should not exist

  @javascript
  Scenario: A deck asking for transitions still navigates
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                                 |
      | Conference | Opening | ---\ntransition: slide\n---\n\n# First\n\n---\n\n<!-- _transition: none -->\n\n# Second |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then ".mudeck-slides section[data-transition=slide]" "css_element" should exist
    And ".mudeck-slides section[data-transition=none]" "css_element" should exist
    When I press the escape key
    And I click on "Next slide" "button"
    Then I should see "Second"
    And I should see "Slide 2 of 2" in the "[data-region=mudeck-chrome]" "css_element"
    When I click on "Previous slide" "button"
    Then I should see "First"
    And I should see "Slide 1 of 2" in the "[data-region=mudeck-chrome]" "css_element"

  @javascript
  Scenario: A diagram of a kind the renderer does not draw is shown as its source
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                              |
      | Conference | Opening | # Venn\n\n```mermaid\nvenn-beta\n    set Desirable\n    set Feasible\n``` |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then I should see "Venn"
    And I should see "set Desirable"
    And ".mudeck-slides [data-marp-mermaid]" "css_element" should not exist

  @javascript
  Scenario: Escape brings the controls back during a presentation
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content          |
      | Conference | Opening | # One\n\n---\n\n# Two |
    When I am on the "Conference" "mudeck activity" page logged in as "teacher1"
    And I follow "Start presentation"
    Then I should see "One"
    # The controls hide on their own a few seconds after the deck opens.
    And I wait "4" seconds
    And ".mudeck-deck.mudeck-chrome-hidden" "css_element" should exist
    When I press the escape key
    Then ".mudeck-deck.mudeck-chrome-hidden" "css_element" should not exist

  @javascript @_file_upload
  Scenario: A teacher imports slides as a plain Markdown file
    Given I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    When I follow "Import"
    And I upload "mod/mudeck/tests/fixtures/imported-deck.md" file to "Markdown or zip" muform filemanager
    And I press the escape key
    And I press "Import slides"
    Then I should see "imported-deck"
    When I am on the "Conference" "mudeck activity" page
    Then I should see "Start presentation"

  @javascript @_file_upload
  Scenario: A teacher imports slides that use pictures which are not there
    Given I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    When I follow "Import"
    And I upload "mod/mudeck/tests/fixtures/missing-media.md" file to "Markdown or zip" muform filemanager
    And I press the escape key
    And I press "Import slides"
    Then I should see "These files are used in the slides but have not been uploaded yet: <b>bold</b>.png, cat.jpg"

  @javascript @_file_upload
  Scenario: A teacher cannot import a zip that unpacks too large
    Given the following config values are set as admin:
      | maxbytes | 10240 |
    And I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    When I follow "Import"
    And I upload "mod/mudeck/tests/fixtures/oversized-deck.zip" file to "Markdown or zip" muform filemanager
    And I press the escape key
    And I press "Import slides"
    # The size is shown with a non-breaking space.
    Then I should see "The zip archive takes more than 100.0"
    And I should see "KB once unpacked."
    And I should not see "Too big"

  @javascript
  Scenario: The overview shows each part as slides
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                          |
      | Conference | Opening | # First slide\n\n---\n\n# Second |
    When I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    Then I should see "Opening"
    # One part opens by itself, and its slides are drawn in the browser.
    And ".mudeck-thumb" "css_element" should exist
    And "Edit slides" "link" should exist
    When I click on ".mudeck-part-toggle" "css_element"
    Then ".mudeck-thumb" "css_element" should not exist

  @javascript
  Scenario: The presenter can print the slides with their notes
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                |
      | Conference | Opening | # First slide\n\n<!-- Remember the coffee break. -->  |
    When I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    And I follow "Print with notes"
    Then I should see "First slide"
    And I should see "Remember the coffee break."
    And "Print with notes" "button" should exist
    # The copy says what it is: the presentation, its course and its description.
    And I should see "About the topic."
    And "Conference" "link" should exist
    And "Course 1" "link" should exist

  @javascript
  Scenario: Anybody who may watch can print the slides without the notes
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                                                |
      | Conference | Opening | # First slide\n\n<!-- Remember the coffee break. -->  |
    When I am on the "Conference" "mudeck activity" page logged in as "student1"
    And I follow "Print slides"
    Then I should see "First slide"
    And "Print slides" "button" should exist
    But I should not see "Remember the coffee break."
    And I should not see "Speaker notes"

  @javascript
  Scenario: The editor shows the slides beside the text
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content                          |
      | Conference | Opening | # First slide\n\n---\n\n# Second |
    When I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    And I follow "Edit slides"
    Then I should see "First slide" in the "[data-region=mudeck-editor-preview]" "css_element"
    And I should see "Slide 2" in the "[data-region=mudeck-editor-preview]" "css_element"
    And "Save and continue" "button" should exist

  Scenario: A site theme short name must be valid and free
    Given the following "mod_mudeck > themes" exist:
      | name | shortname | css                     |
      | Acme | acme      | section { color: red; } |
    And I log in as "admin"
    And I navigate to "Plugins > Activity modules > Slide themes" in site administration
    And I follow "Add a theme"
    When I set the following muform fields:
      | Name       | Other |
      | Short name | gaia  |
    And I press "Save changes"
    Then I should see "A theme that comes with the plugin already uses this short name."
    When I set the following muform fields:
      | Short name | acme |
    And I press "Save changes"
    Then I should see "Another theme already uses this short name."
    When I set the following muform fields:
      | Short name | other theme |
    And I press "Save changes"
    Then I should see "Use letters, digits, dash and underscore only."
    When I set the following muform fields:
      | Short name | other |
    And I press "Save changes"
    Then I should see "Other"

  @javascript @_file_upload
  Scenario: Media uploaded in the editor stay with the part after save and continue
    Given the following "mod_mudeck > parts" exist:
      | mudeck     | name    | content       |
      | Conference | Opening | # First slide |
    When I am on the "Conference" "mod_mudeck > overview" page logged in as "teacher1"
    And I follow "Edit slides"
    Then "[data-muform-name=attachments]" "css_element" should not be visible
    When I click on "Help" "button" in the "[data-region=mudeck-editor-preview]" "css_element"
    Then I should see "three dashes" in the "[data-region=mudeck-editor-preview]" "css_element"
    When I click on "Media" "button" in the "[data-region=mudeck-editor-preview]" "css_element"
    And I upload "lib/tests/fixtures/gd-logo.png" file to "attachments" muform filemanager
    And I set the following muform fields:
      | Markdown | # First slide\n\n![Logo](gd-logo.png) |
    And I press "Save and continue"
    Then I should see "Slides saved."
    And the following muform fields match:
      | Markdown | # First slide\n\n![Logo](gd-logo.png) |
    When I click on "Media" "button" in the "[data-region=mudeck-editor-preview]" "css_element"
    Then I should see "gd-logo.png" in the "[data-muform-name=attachments]" "css_element"
