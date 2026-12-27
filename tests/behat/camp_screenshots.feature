@auth @auth_musaml @MuTMS @javascript @camp_screenshots
Feature: SAML authentication camp registry screenshots
  Set MUTMS_CAMP_SCREENSHOTS environment variable when running behat to update screenshots in .camp/screenshots/.

  Background:
    # Metadata URLs must be https.
    Given the test site uses https
    And site is prepared for documentation screenshots
    And the auth_musaml service provider certificate exists
    # Fixtures are downloaded from the test site itself, which is usually a private address on a non-standard port.
    And the following config values are set as admin:
      | curlsecurityblockedhosts | |
      | curlsecurityallowedport  | |
      | auth                     | musaml |
    And the following "auth_musaml > idps" exist:
      | name             | provider | metadatafixture     | mapattr | entityid                                         |
      | Google Workspace | google   | google_metadata.xml | NameID  | https://accounts.google.com/o/saml2?idpid=C00abc |
      | Okta             | okta     | okta_metadata.xml   | NameID  | http://www.okta.com/exk1a2b3c4d5e6f7g8h9         |
    And the following "users" exist:
      | username | firstname | lastname | email              | auth   |
      | emma     | Emma      | Johnson  | emma@example.com   | musaml |
      | liam     | Liam      | Smith    | liam@example.com   | musaml |
      | olivia   | Olivia    | Brown    | olivia@example.com | musaml |

  Scenario: Make camp screenshots of SAML authentication
    Given I log in as "admin"
    And I change viewport size to "1280x800"
    And I am on the "auth_musaml > Identity providers" page
    When I press "Add identity provider"
    And I set the muform field "metadatasource" to the auth_musaml fixture "keycloak_metadata.xml" URL
    And I click on "Continue" "button" in the "dialog[open]" "css_element"
    And I set the following muform fields in the "dialog[open]" "css_element":
      | name | Company login |
    And I make camp screenshot "add.png" for "auth_musaml" plugin
    And I click on "Add identity provider" "button" in the "dialog[open]" "css_element"
    Then I should see "Company login"
    And I change viewport size to "1280x845"
    And I make camp screenshot "idp.png" for "auth_musaml" plugin
    When I follow "Attributes"
    And I change viewport size to "1280x560"
    And I make camp screenshot "attributes.png" for "auth_musaml" plugin
    And the following "auth_musaml > user mappings" exist:
      | idp           | user   | guid    |
      | Company login | emma   | E-10482 |
      | Company login | liam   | E-10517 |
      | Company login | olivia | E-10533 |
    When I follow "Mapped users"
    And I change viewport size to "1280x640"
    And I make camp screenshot "mappings.png" for "auth_musaml" plugin
    And I am on the "auth_musaml > Identity providers" page
    And I change viewport size to "1280x720"
    And I make camp screenshot "idps.png" for "auth_musaml" plugin
    And I log out
    When I visit "/login/index.php"
    And I change viewport size to "1280x800"
    Then I should see "Company login"
    And I make camp screenshot "login.png" for "auth_musaml" plugin
