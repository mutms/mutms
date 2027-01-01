# Microsoft Entra ID

Log in to Moodle with Microsoft Entra ID accounts, formerly Azure AD.

**Not tested with a real tenant yet.** The steps follow the Microsoft documentation,
please report anything that does not match.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In the Microsoft Entra admin center

### 1. Create the application

1. On the Moodle **Identity providers** page, press **Download** next to **Service
   provider metadata** and keep the file.
2. Go to **Enterprise applications**, press **New application**, then **Create your own
   application**.
3. Name it, for example `Moodle`, choose **Integrate any other application you don't find
   in the gallery (Non-gallery)** and press **Create**.

### 2. Set up single sign-on

1. In the application open **Single sign-on** and choose **SAML**.
2. Press **Upload metadata file**, choose the file from step 1 and press **Save**.
3. Check **Attributes & Claims**. The default claims are all Moodle needs: name, email
   address, given name, surname and the object identifier.

### 3. Allow people

Open **Users and groups** and add the people or groups who should use Moodle.

### 4. Copy the metadata URL

On the **Single sign-on** page, under **SAML Certificates**, copy the **App Federation
Metadata Url**.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **People are recognised by their object identifier**, which never changes, so renamed
  accounts keep working.
- **Usernames** of accounts Moodle creates are the user principal names, usually the
  email addresses.

More in the Microsoft documentation:
[Enable SAML single sign-on for an enterprise application](https://learn.microsoft.com/entra/identity/enterprise-apps/add-application-portal-setup-sso).

## For developers

Class `auth_musaml\local\provider\entra`:

- Detects a tenant from an entity ID starting with `https://sts.windows.net/` or
  `https://login.microsoftonline.com/`, or a `login.microsoftonline.com` SSO URL.
- Uses `http://schemas.microsoft.com/identity/claims/objectidentifier` as the user id.
- Turns on short attribute names, the claims are long URIs.
- Prefills the `name`, `emailaddress`, `givenname` and `surname` claims.
