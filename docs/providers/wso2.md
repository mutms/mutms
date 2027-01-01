# WSO2 Identity Server

Log in to Moodle with accounts from [WSO2 Identity Server](https://wso2.com/identity-server/).
Tested with WSO2 Identity Server 7.3.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In WSO2 Identity Server

Log in to the **Console**, `https://<wso2>/console`, as an administrator.

### 1. Create the application

1. On the Moodle **Identity providers** page, press **Download** next to **Service
   provider metadata** and keep the file.
2. In the Console go to **Applications**, press **New Application** and choose
   **Standard-Based Application**.
3. Fill in:
   - **Name**: for example `Moodle`
   - **Protocol**: **SAML**
   - Choose **File Based** and press **Upload Metadata File**, then pick the file from
     step 1.
4. Press **Create**.

### 2. Protocol

Open the **Protocol** tab of the new application:

1. Under **Attribute Profile** tick **Enable attribute profile**.
2. Under **Single Logout Profile** tick **Enable SLO** and set **Logout method** to
   **Front Channel HTTP Redirect**.
3. Under **IdP initiated single logout** tick **Enable**.
4. Press **Update**.

### 3. User attributes

Open the **User Attributes** tab:

1. Press the pencil button next to **User Attribute Selection**, tick **Username**,
   **Email**, **First Name** and **Last Name**, and press **Save**.
2. Set **Subject attribute** to **User ID**.
3. Press **Update**.

### 4. Skip the consent pages

Open the **Advanced** tab, tick **Skip login consent** and **Skip logout consent**, and
press **Update**.

### 5. The metadata URL

Moodle needs this address:

```
https://<wso2>/identity/metadata/saml2
```

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **No attributes arrive** without **Enable attribute profile** in step 2. The first
  login then stops with "A new user account cannot be created".
- **User ID.** Moodle tells people apart by the subject, which step 3 sets to the
  permanent User ID. Without that step WSO2 sends the username as the subject and
  leaves it out of the attributes.
- **Names and email.** They come from the WSO2 user profile, a user without them gets
  no Moodle account.
- **Logout.** WSO2 sends logout messages to Moodle in the browser only with the
  **Front Channel HTTP Redirect** method, the other methods leave people logged in to
  Moodle.
- **New Moodle certificate.** After **Regenerate certificate** in Moodle, upload the new
  service provider metadata: delete the application and repeat step 1 to 4, or replace the
  certificate on the **Protocol** tab.

More in the WSO2 documentation:
[SAML settings of an application](https://is.docs.wso2.com/en/latest/references/app-settings/saml-settings-for-app/),
[register a SAML web application](https://is.docs.wso2.com/en/latest/guides/applications/register-saml-web-app/).

## For developers

Class `auth_musaml\local\provider\wso2`:

- Detects WSO2 from the SSO URL `https://<host>/samlsso`. The entity ID is the host name
  only, and can be changed.
- Maps users on the NameID, which step 3 makes the `http://wso2.org/claims/userid` UUID.
- Prefills the `http://wso2.org/claims/` username, emailaddress, givenname and lastname
  claims.
- The console sets "Always include attributes in response" together with **Enable
  attribute profile**. The REST API has them apart, and with the first off WSO2 sends no
  attributes, because the service provider metadata names none.
- IdP-initiated logout is `https://<host>/samlsso?slo=true&spEntityID=<entity ID>`, the
  request fails without `spEntityID`.

### Automated tests

The live tests need a WSO2 Identity Server with an admin account.
[mpd](https://github.com/mutms/mpd), the Moodle plugin development environment, has one as
its `wso2` service, see
[`docs/services/wso2.md`](https://github.com/mutms/mpd/blob/main/docs/services/wso2.md);
the examples below use it. Any other WSO2 Identity Server 7 works too.

`tests/classes/wso2_client.php` creates an application for each test site over the REST
API, from the service provider metadata and configured like the steps above, and the test
user `wso2tester`. Add to `config.php`:

```php
define('TEST_AUTH_MUSAML_WSO2_URL', 'https://wso2.example.com');
define('TEST_AUTH_MUSAML_WSO2_ADMIN_PASSWORD', '<password of the admin user>');
```

The mpd `wso2` service uses the admin password `Password1!`. The Behat feature is tagged
`@auth_musaml_wso2`.
