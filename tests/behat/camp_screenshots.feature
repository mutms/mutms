@block @block_mucertify_my @tool_mucertify @MuTMS @javascript @camp_screenshots
Feature: My certifications block camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    Given site is prepared for documentation screenshots
    And the following "categories" exist:
      | name                    | category | idnumber |
      | Health and safety       | 0        | HS       |
      | IT                      | 0        | IT       |
      | Employee certifications | 0        | EC       |
    And the following "tool_muprog > programs" exist:
      | fullname                            | idnumber | category | sources   |
      | Health and safety - new employees   | HS1      | HS       | mucertify |
      | Health and safety - recertification | HS2      | HS       | mucertify |
      | First aid at work                   | FA1      | HS       | mucertify |
      | GDPR basics                         | GDPR1    | IT       | mucertify |
      | Cybersecurity awareness             | CS1      | IT       | mucertify |
    And the following "tool_mucertify > certifications" exist:
      | fullname          | idnumber | category | program1 | program2 | recertify | sources | image                                            | description                                                  |
      | Health and safety | CFHS     | EC       | HS1      | HS2      | 2592000   | manual  | admin/tool/mucertify/tests/fixtures/docs/hs.jpeg | Mandatory Health and Safety certification for all employees. |
      | First aid         | CFFA     | EC       | FA1      | FA1      | 2592000   | manual  |                                                  | Workplace first aid certification.                           |
      | Customer privacy  | CFCP     | EC       | GDPR1    | GDPR1    | 2592000   | manual  |                                                  | Handling of personal data of customers.                      |
      | Cybersecurity     | CFCS     | EC       | CS1      | CS1      | 2592000   | manual  | admin/tool/mucertify/tests/fixtures/docs/cs.jpeg | IT security certification.                                   |
    And the following "users" exist:
      | username | firstname | lastname | email            |
      | emma     | Emma      | Johnson  | emma@example.com |
    And the following "tool_mucertify > certification_assignments" exist:
      | user | certification     | timecreated            | timecertifiedtemp     |
      | emma | Health and safety | ## -5 months 09:00 ##  |                       |
      | emma | First aid         | ## -8 months 09:00 ##  | ## +4 months 09:00 ## |
      | emma | Customer privacy  | ## -20 months 09:00 ## | ## -2 months 09:00 ## |
      | emma | Cybersecurity     |                        |                       |

  Scenario: Make camp screenshots of My certifications block
    Given I log in as "admin"
    And I am on the "Health and safety" "tool_mucertify > Certification" page
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Emma Johnson"
    And I follow "## now ##%d/%m/%y##"
    And I press "Override period dates"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | timewindowstart | ## -5 months ##%Y-%m-%d 09:00## |
      | timewindowdue   | ## -4 months ##%Y-%m-%d 09:00## |
      | timefrom        | ## -4 months ##%Y-%m-%d 09:00## |
      | timeuntil       | ## +8 months ##%Y-%m-%d 09:00## |
      | timecertified   | ## -4 months ##%Y-%m-%d 09:00## |
    And I click on "Override period dates" "button" in the "dialog[open]" "css_element"
    And I log out

    When I log in as "emma"
    And I turn editing mode on
    And I open the "Calendar" blocks action menu
    And I follow "Delete Calendar block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I open the "Recently accessed items" blocks action menu
    And I follow "Delete Recently accessed items block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I open the "Timeline" blocks action menu
    And I follow "Delete Timeline block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I open the "Course overview" blocks action menu
    And I follow "Delete Course overview block"
    And I click on "Delete" "button" in the "Delete block?" "dialogue"
    And I add the "My certifications" block to the "content" region
    And I turn editing mode off
    And I change viewport size to "1280x520"
    Then I should see "Valid" in the "My certifications" "block"
    And I should see "Temporarily valid" in the "My certifications" "block"
    And I should see "Expired" in the "My certifications" "block"
    And I should see "Not certified" in the "My certifications" "block"
    And I make camp screenshot "dashboard.png" for "block_mucertify_my" plugin

    When I click on "Health and safety" "link" in the "My certifications" "block"
    And I change viewport size to "1280x760"
    Then I should see "Mandatory Health and Safety certification for all employees."
    And I make camp screenshot "certification.png" for "block_mucertify_my" plugin
