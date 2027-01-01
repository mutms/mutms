# Any other SAML 2.0 identity provider

Use this when your identity provider has no guide of its own. Moodle then fills in
nothing, and you choose the attributes yourself.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## At your identity provider

1. Create a SAML 2.0 application, sometimes called a relying party, client or service
   provider.
2. Give it the **Service provider metadata** URL from the Moodle **Identity providers**
   page. If it cannot read metadata, enter the values listed there by hand: **Entity ID**,
   **Assertion consumer service URL** (HTTP-POST) and **Single logout URL**.
3. Make it send:
   - a permanent user ID that never changes and is never reused, as the NameID or as an
     attribute
   - the username, email address, first name and last name as attributes, if Moodle
     should create accounts
4. Allow the people who should use Moodle, if your identity provider asks for it.
5. Copy the **metadata URL** of the identity provider, or download its metadata file.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md). Leave **Provider** at **Detect from
metadata**, Moodle chooses Generic SAML 2.0 by itself.

## Choosing the attributes

Before mapping anything, run **Test login** from the **Attributes** tab. It lists
everything the identity provider sends, and each value can be mapped with one click.

- **User ID attribute**: choose a value that never changes. An email address or a
  username changes when people rename, and Moodle then no longer finds their account.
- Add the attributes for username, email address, first name and last name.

## For developers

Class `auth_musaml\local\provider\generic`, the fallback for any identity provider without
a class of its own. It changes nothing: no detection, no prefilled attributes, no library
settings.
