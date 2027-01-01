# Casdoor

Log in to Moodle with accounts from [Casdoor](https://casdoor.ai/). Tested with
Casdoor 4.39.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In Casdoor

Log in to the Casdoor web UI as an administrator.

### 1. An organization for the users

Moodle users must belong to an organization other than **built-in**, whose users are
Casdoor administrators. Use the organization your people are in already, or go to
**User Management > Organizations** and press **Add**.

### 2. Create the application

1. Go to **Identity > Applications** and press **Add**. The new application opens.
2. On the **Basic** tab set **Organization** to the organization from step 1, and give
   it a **Name**, for example `moodle`, and a **Display name**.
3. On the **OIDC/OAuth** tab add the **Entity ID** from the Moodle **Identity
   providers** page to **Redirect URLs**.
4. On the **SAML** tab fill in:
   - **SAML reply URL**: the **Assertion consumer service URL** from Moodle
   - **SAML single logout URL**: the **Single logout URL** from Moodle
   - **Enable SAML C14N10**: on
   - **SAML NameID template**: `$user.id`
   - **SAML hash algorithm**: **SHA256**
   - **Enable SAML assertion signature**: on
5. On the **Authentication** tab turn off **Enable signup**, unless people may create
   their own Casdoor accounts from the Moodle login.
6. Press **Save**.

### 3. The metadata URL

Moodle needs this address, with the name of the application from step 2:

```
https://<casdoor>/api/saml/metadata?application=admin/<application name>
```

The **SAML** tab shows the same document under **SAML metadata**.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **"Unsupported CanonicalizationMethod".** Casdoor signs with C14N 1.1 unless
  **Enable SAML C14N10** is on, which Moodle cannot check.
- **"The Assertion of the Response is not signed".** **Enable SAML assertion
  signature** is off.
- **User ID.** The `$user.id` template makes the NameID the permanent Casdoor user ID.
  Without it the NameID is the username, and a renamed user gets a new Moodle account.
- **Names.** Casdoor sends the display name only. Moodle uses the first word as the
  first name and the rest as the last name, so "Jan van der Berg" becomes Jan and van der
  Berg.
- **Logout.** Logging out of Moodle logs out of Casdoor too. Logging out of Casdoor does
  not end the Moodle session: Casdoor sends the logout request from its server, not
  through the browser.
- **One Casdoor, one identity provider.** Every application of a Casdoor server has the
  same entity ID, so a Moodle site can add only one of them.

More in the Casdoor documentation:
[Casdoor as a SAML IdP](https://casdoor.ai/docs/how-to-connect/saml/overview/).

## For developers

Class `auth_musaml\local\provider\casdoor`:

- Detects Casdoor from the SSO URL `https://<host>/login/saml/authorize/<owner>/<application>`,
  or `/api/saml/redirect/...` with the POST binding. The entity ID is the origin of the
  server.
- Maps users on the NameID, which the template makes the user ID.
- Prefills the `Name` (username) and `Email` attributes. `filter_attributes()` splits
  `DisplayName` into `FirstName` and `LastName`, unless custom SAML attributes of those
  names arrive. Casdoor cannot send the first and last name of its users, its attribute
  values know `$user.name`, `$user.displayName`, `$user.email`, `$user.id` and a few more.
- Defaults that break Moodle logins: C14N 1.1 signatures and an unsigned assertion. The
  default hash algorithm is SHA-1, which still works.
- Logout requests of Moodle are checked only when the application has a client
  certificate; without one Casdoor ends the session of the browser it comes with.
  IdP-initiated logout is a server to server POST to the single logout URL.

### Automated tests

The live tests need a Casdoor with its `built-in/admin` account.
[mpd](https://github.com/mutms/mpd), the Moodle plugin development environment, has one as
its `casdoor` service, see
[`docs/services/casdoor.md`](https://github.com/mutms/mpd/blob/main/docs/services/casdoor.md);
the examples below use it. Any other Casdoor works too.

`tests/classes/casdoor_client.php` creates an application for each test site over the
API, configured like the steps above, and the test user `cdtester` in the organization
`musaml`. Add to `config.php`:

```php
define('TEST_AUTH_MUSAML_CASDOOR_URL', 'https://casdoor.example.com');
define('TEST_AUTH_MUSAML_CASDOOR_ADMIN_PASSWORD', '<password of built-in/admin>');
```

The mpd `casdoor` service uses the admin password `Password1!`. The Behat feature is tagged
`@auth_musaml_casdoor`, it has no IdP-initiated logout scenario.
