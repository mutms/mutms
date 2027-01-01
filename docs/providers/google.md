# Google Workspace

Log in to Moodle with Google Workspace accounts. Tested with a real Workspace domain.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In the Google Admin console

### 1. Add the app

1. Go to **Apps > Web and mobile apps**, press **Add app** and choose **Add custom SAML
   app**.
2. Give the app a name, for example `Moodle`, and press **Continue**.
3. Press **Download metadata** and keep the file, Moodle needs it at the end. Press
   **Continue**.

### 2. Service provider details

Copy the values from the Moodle **Identity providers** page:

- **ACS URL**: the **Assertion consumer service URL**,
  `https://<your site>/auth/musaml/endpoints/acs.php`
- **Entity ID**: the **Entity ID**, `https://<your site>/auth/musaml/metadata.php`
- **Start URL**: leave empty, logins must start at Moodle
- **Name ID format**: **EMAIL**
- **Name ID**: **Basic Information > Primary email**

Press **Continue**.

### 3. Attribute mapping

Add three mappings, with exactly these app attribute names:

| Google Directory attributes       | App attributes |
|-----------------------------------|----------------|
| Basic Information > Primary email | `email`        |
| Basic Information > First name    | `first_name`   |
| Basic Information > Last name     | `last_name`    |

Press **Finish**.

### 4. Turn the app on

Open the app, choose **User access** and turn it **on** for everyone, or for the
organisational units that should use Moodle.

## In Moodle

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md). Google has no metadata URL: open the file
from step 1 in a text editor and paste its content into **Metadata URL or XML**.

## Good to know

- **People are recognised by their email address.** Google has no permanent user ID.
  When a Google administrator changes someone's primary email address, Moodle no longer
  finds their account: the next login fails with "No user is mapped to identity provider
  account", or creates a second account when accounts are created automatically. Fix it
  on the **Mapped users** tab: edit the person's row and enter the new address as
  **Identity provider account ID**.
- **Usernames become email addresses** for accounts Moodle creates.
- **No single logout.** Logging out of Moodle does not log people out of Google.
- **Certificates.** Without a metadata URL Moodle cannot pick up a new Google certificate
  by itself. Google certificates last five years. Paste a new metadata file in the
  identity provider settings, or add the new certificate on the **Certificates** tab.

More in the Google documentation:
[Set up your own custom SAML app](https://support.google.com/a/answer/6087519).

## For developers

Class `auth_musaml\local\provider\google`:

- Detects Google from the entity ID `https://accounts.google.com/o/saml2...`.
- Uses the NameID as the user id and requests the email address format, Google rejects
  anything else.
- Maps the NameID to the username too, which account creation needs.
- `supports_slo()` is false, Google has no logout service.
