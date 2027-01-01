# Active Directory Federation Services

Log in to Moodle with Active Directory accounts through AD FS on Windows Server.

**Not tested with a real server yet.** Please report anything that does not match.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In AD FS Management

### 1. Add the relying party trust

1. Open **AD FS Management**, go to **Relying Party Trusts** and choose **Add Relying
   Party Trust**.
2. Choose **Claims aware**.
3. Choose **Import data about the relying party published online** and enter the
   **Service provider metadata** URL from the Moodle **Identity providers** page.
4. Give it a name, for example `Moodle`, choose who may use it, and finish the wizard.

### 2. Add the claims

Edit the claim issuance policy of the new trust and add rules that send:

- **Primary SID**, the permanent user ID
- **Name**, the account name, used as the username
- **E-Mail Address**
- **Given Name**
- **Surname**

### 3. Copy the metadata URL

```
https://<adfs server>/FederationMetadata/2007-06/FederationMetadata.xml
```

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **People are recognised by their primary SID**, which survives a rename of the account.

More in the Microsoft documentation:
[Create a relying party trust](https://learn.microsoft.com/windows-server/identity/ad-fs/operations/create-a-relying-party-trust).

## For developers

Class `auth_musaml\local\provider\adfs`:

- Detects AD FS from the entity ID `.../adfs/services/trust` or an `/adfs/ls/` SSO URL.
- Uses `http://schemas.microsoft.com/ws/2008/06/identity/claims/primarysid` as the
  user id.
- Turns on short attribute names, the claims are long URIs.
- Prefills the `name`, `emailaddress`, `givenname` and `surname` claims.
- Turns on `lowercaseUrlencoding`, AD FS signs redirect binding parameters after encoding
  them in lower case.
