# Okta

Log in to Moodle with [Okta](https://www.okta.com/) accounts. Tested with an Okta
Integrator free org.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In the Okta Admin Console

### 1. Create the app integration

1. Go to **Applications > Applications** and press **Create App Integration**.
2. Choose **SAML 2.0** and press **Next**.
3. Give it a name, for example `Moodle`, and press **Next**.
4. Fill in the values from the Moodle **Identity providers** page:
   - **Single sign-on URL**: `https://<moodle>/auth/musaml/endpoints/acs.php`, and tick
     **Use this for Recipient URL and Destination URL**
   - **Audience URI (SP Entity ID)**: `https://<moodle>/auth/musaml/metadata.php`
   - **Default RelayState**: leave empty
   - **Name ID format**: EmailAddress
   - **Application username**: Okta username
5. Finish the wizard.

### 2. Add the attribute statements

On the **Sign On** tab add these attribute statements. Without them Okta sends no names
or email addresses, and nobody can log in.

| Name        | Value                     |
|-------------|---------------------------|
| `id`        | `user.id`                 |
| `login`     | `user.profile.login`      |
| `email`     | `user.profile.email`      |
| `firstName` | `user.profile.firstName`  |
| `lastName`  | `user.profile.lastName`   |

### 3. Assign people

On the **Assignments** tab assign the app to the people or groups who should use Moodle.

### 4. Turn on logout

1. On the **General** tab edit the SAML settings and press **Show Advanced Settings**.
2. **Signature Certificate**: upload the file from **Download certificate** on the Moodle
   **Identity providers** page.
3. Tick **Allow application to initiate Single Logout**.
4. **Single Logout URL**: `https://<moodle>/auth/musaml/endpoints/sls.php`
5. **SP Issuer**: `https://<moodle>/auth/musaml/metadata.php`
6. Save.

### 5. Copy the metadata URL

On the **Sign On** tab copy the **Identity Provider metadata** link. It looks like
`https://<org>.okta.com/app/<id>/sso/saml/metadata`.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **"User is not assigned to this application".** The person is missing on the
  **Assignments** tab, see step 3.
- **"Did not send exactly one value of the user ID attribute".** The `id` attribute
  statement from step 2 is missing.
- **Logout leaves people logged in to Okta.** The **SP Issuer** from step 4 is empty. It
  looks optional, but Okta refuses logout without it.
- **New Moodle certificate.** After **Generate certificate** in Moodle, upload the new
  certificate to Okta again, as in step 4.
- **Free orgs and the Okta Verify app.** To use another authenticator app, first enable
  Google Authenticator for the whole org under **Security > Authenticators**, then set it
  up on your own account.

More in the Okta documentation:
[Create SAML app integrations](https://help.okta.com/oie/en-us/content/topics/apps/apps_app_integration_wizard_saml.htm).

## For developers

Class `auth_musaml\local\provider\okta`:

- Detects Okta from the entity ID `http://www.okta.com/...` or an `okta.com` SSO URL.
- Maps users on the `id` attribute, the internal record id such as
  `00u17ugqi3hY9nqOC698`. The NameID is the application username, normally the email
  address, which people change.
- Prefills `login`, `email`, `firstName` and `lastName` mappings.
- Newer orgs keep attribute statements on the Sign On tab, not in the SAML settings of
  the General tab.
- Without the SP Issuer Okta answers every logout request with `AuthnFailed` and keeps
  its session, while Moodle still ends the local one. Okta sends the logout response with
  the HTTP-POST binding, whatever the service provider metadata asks for.
