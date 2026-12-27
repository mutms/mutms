@tool @tool_mucertify @MuTMS @javascript @camp_screenshots
Feature: Certifications camp registry screenshots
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
      | Forklift operation                  | FL1      | HS       | mucertify |
      | GDPR basics                         | GDPR1    | IT       | mucertify |
      | Cybersecurity awareness             | CS1      | IT       | mucertify |
    And the following "tool_mucertify > certifications" exist:
      | fullname           | idnumber | category | program1 | program2 | recertify | periods_due1 | sources | image                                            | description                                                  |
      | Health and safety  | CFHS     | EC       | HS1      | HS2      | 2592000   | 2592000      | manual  | admin/tool/mucertify/tests/fixtures/docs/hs.jpeg | Mandatory Health and Safety certification for all employees. |
      | First aid          | CFFA     | EC       | FA1      | FA1      | 2592000   |              | manual  |                                                  | Workplace first aid certification.                           |
      | Forklift operator  | CFFL     | EC       | FL1      | FL1      | 2592000   |              | manual  |                                                  | Licence to operate forklift trucks in the warehouse.         |
      | Customer privacy   | CFCP     | EC       | GDPR1    | GDPR1    | 2592000   |              | manual  |                                                  | Handling of personal data of customers.                      |
      | Cybersecurity      | CFCS     | EC       | CS1      | CS1      | 2592000   |              | manual  | admin/tool/mucertify/tests/fixtures/docs/cs.jpeg | IT security certification.                                   |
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
    And the following "tool_mucertify > certification_assignments" exist:
      | user   | certification     | timecreated            | timecertifiedtemp     | noperiod |
      | emma   | Health and safety | ## -16 months 09:00 ## |                       | 1        |
      | liam   | Health and safety | ## -5 months 09:00 ##  |                       |          |
      | olivia | Health and safety | ## -2 months 09:00 ##  | ## +2 months 09:00 ## |          |
      | noah   | Health and safety | ## -20 months 09:00 ## | ## -3 months 09:00 ## |          |
      | ava    | Health and safety | ## -10 days 09:00 ##   |                       |          |
      | lucas  | Health and safety | ## -3 days 09:00 ##    |                       |          |
      | mia    | Health and safety |                        |                       |          |
      | ethan  | Health and safety |                        |                       |          |
      | emma   | First aid         | ## -8 months 09:00 ##  | ## +4 months 09:00 ## |          |
      | emma   | Customer privacy  |                        |                       |          |
      | emma   | Cybersecurity     |                        |                       |          |
      | liam   | Forklift operator |                        |                       |          |
      | liam   | Cybersecurity     |                        |                       |          |
      | noah   | Forklift operator |                        |                       |          |
      | ava    | First aid         |                        |                       |          |

  Scenario: Make camp screenshots of certifications
    Given I log in as "admin"
    And I change viewport size to "1280x560"
    When I am on the "tool_mucertify > All certifications management" page
    Then I should see "Forklift operator"
    And I make camp screenshot "certifications.png" for "tool_mucertify" plugin

    When I follow "Health and safety"
    And I click on "Period settings" "link" in the ".secondary-navigation" "css_element"
    And I click on "Update certification" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | expiration1_since | Certification completion date |
      | expiration1_delay | P12M                          |
    And I click on "Update certification" "button" in the "dialog[open]" "css_element"
    And I click on "Update re-certification" "link"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | expiration2_since | Certification completion date |
      | expiration2_delay | P12M                          |
      | resettype2        | Full course purge             |
    And I click on "Update re-certification" "button" in the "dialog[open]" "css_element"
    And I change viewport size to "1280x920"
    Then I should see "Health and safety - recertification"
    And I make camp screenshot "periods.png" for "tool_mucertify" plugin

    When I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Emma Johnson"
    And I press "Add period"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | timewindowstart | ## -16 months ##%Y-%m-%d 09:00## |
      | timewindowdue   | ## -15 months ##%Y-%m-%d 09:00## |
      | timefrom        | ## -15 months ##%Y-%m-%d 09:00## |
      | timeuntil       | ## -3 months ##%Y-%m-%d 09:00##  |
    And I click on "Add period" "button" in the "dialog[open]" "css_element"
    And I follow "## -16 months ##%d/%m/%y##"
    And I press "Override period dates"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | timecertified | ## -15 months ##%Y-%m-%d 09:00## |
    And I click on "Override period dates" "button" in the "dialog[open]" "css_element"
    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Emma Johnson"
    And I press "Add period"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | Program         | Health and safety - recertification |
      | timewindowstart | ## -4 months ##%Y-%m-%d 09:00##      |
      | timewindowdue   | ## -3 months ##%Y-%m-%d 09:00##      |
      | timefrom        | ## -3 months ##%Y-%m-%d 09:00##      |
      | timeuntil       | ## +9 months ##%Y-%m-%d 09:00##      |
    And I click on "Add period" "button" in the "dialog[open]" "css_element"
    And I follow "## -4 months ##%d/%m/%y##"
    And I press "Override period dates"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | timecertified | ## -3 months ##%Y-%m-%d 09:00## |
    And I click on "Override period dates" "button" in the "dialog[open]" "css_element"

    And I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I follow "Liam Smith"
    And I follow "## now ##%d/%m/%y##"
    And I press "Override period dates"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | timewindowstart | ## -5 months ##%Y-%m-%d 09:00## |
      | timewindowdue   | ## -4 months ##%Y-%m-%d 09:00## |
      | timefrom        | ## -4 months ##%Y-%m-%d 09:00## |
      | timeuntil       | ## +8 months ##%Y-%m-%d 09:00## |
      | timecertified   | ## -4 months ##%Y-%m-%d 09:00## |
    And I click on "Override period dates" "button" in the "dialog[open]" "css_element"

    When I click on "Users" "link" in the ".secondary-navigation" "css_element"
    And I change viewport size to "1280x870"
    Then the following should exist in the mureport:
      | Full name     | Certification status |
      | Emma Johnson  | Valid                |
      | Liam Smith    | Valid                |
      | Olivia Brown  | Temporarily valid    |
      | Noah Davis    | Expired              |
      | Ava Wilson    | Not certified        |
    And I make camp screenshot "users.png" for "tool_mucertify" plugin

    When I follow "Emma Johnson"
    And I change viewport size to "1280x940"
    Then I should see "Health and safety - recertification"
    And I make camp screenshot "assignment.png" for "tool_mucertify" plugin

    When I log out
    And I log in as "emma"
    And I am on the "tool_mucertify > My certifications" page
    And I change viewport size to "1280x660"
    Then I should see "Cybersecurity"
    And I make camp screenshot "my.png" for "tool_mucertify" plugin
