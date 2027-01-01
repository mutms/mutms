# authentik

Log in to Moodle with accounts from [authentik](https://goauthentik.io/). Tested with
authentik 2026.11.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In authentik

Log in to the authentik **Admin interface**.

### 1. Create the provider

1. On the Moodle **Identity providers** page, press **Download** next to **Service
   provider metadata** and keep the file.
2. In authentik go to **Applications > Providers** and press **New Provider**.
3. Choose **SAML Provider from Metadata** and press **Next**.
4. Fill in:
   - **Name**: for example `Moodle`
   - **Authorization flow**: `default-provider-authorization-implicit-consent`
   - **Invalidation flow**: `default-invalidation-flow`
   - **Metadata**: the file from step 1
5. Press **Finish**.

### 2. Turn on logout

1. Open the new provider and press **Edit**.
2. Set **Logout Method** to **Front-channel native**.
3. Tick **Sign logout requests** and **Sign logout response**.
4. Press **Update**.

### 3. Create the application

1. Go to **Applications > Applications** and press **Create**.
2. Give it a name, for example `Moodle`, and choose the provider from step 1.
3. Press **Create**.

### 4. Find the metadata URL

Moodle needs this address, with the number of your provider:

```
https://<authentik>/api/v3/providers/saml/<number>/metadata/?download
```

The number is at the end of the browser address while the provider page is open, for
example `.../if/admin/#/core/providers/6`.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **Not the Copy download URL button.** It copies a link that only forwards to the address
  above, and Moodle does not follow forwarding links. If you paste it anyway, Moodle shows
  the right address in its error message.
- **Names.** authentik sends the full name only. Moodle uses the first word as the first
  name and the rest as the last name, so "Jan van der Berg" becomes Jan and van der Berg.
  To send exact names, add two property mappings as described in
  [Custom SAML property mappings](https://docs.goauthentik.io/add-secure-apps/providers/saml/#custom-saml-property-mappings)
  and add them to the provider. Moodle then uses them instead.
- **Logout.** Without step 2 and the `default-invalidation-flow`, logging out of Moodle
  leaves people logged in to authentik.
- **Recreated provider.** The number in the metadata URL changes. Update the **Metadata
  URL** of the identity provider in Moodle.

More in the authentik documentation:
[SAML provider](https://docs.goauthentik.io/add-secure-apps/providers/saml/),
[create a SAML provider](https://docs.goauthentik.io/add-secure-apps/providers/saml/create-saml-provider/),
[SAML single logout](https://docs.goauthentik.io/add-secure-apps/providers/saml/saml_single_logout/).

## For developers

Class `auth_musaml\local\provider\authentik`:

- Detects authentik from the SSO URL `.../application/saml/<slug>/`, the entity ID can be
  overridden.
- Maps users on `http://schemas.goauthentik.io/2021/02/saml/uid`. The default NameID is a
  permanent hash too, but a provider setting can replace it with anything.
- Prefills the authentik username, the email address and the WS-Federation `givenname`
  and `surname` claims.
- `filter_attributes()` splits the `name` claim when neither `givenname` nor `surname`
  arrived. A site that maps either of them gets its own values.
- Defaults that break Moodle logout: `default-provider-invalidation-flow` keeps the
  authentik session, the iframe logout method leaves the browser on authentik, and
  unsigned logout messages are rejected by the plugin.
- Assertions are encrypted with AES256-GCM when the service provider metadata offers an
  encryption certificate, the plugin accepts them.

### Automated tests

`tests/classes/authentik_client.php` creates a provider and an application for each test
site over the API, from the service provider metadata and with the built-in property
mappings only, and the test user `musamltester`. Add to `config.php` an admin API token:

```php
define('TEST_AUTH_MUSAML_AUTHENTIK_URL', 'https://authentik.example.com');
define('TEST_AUTH_MUSAML_AUTHENTIK_TOKEN', '<API token>');
```

[mpd](https://github.com/mutms/mpd), the Moodle plugin development environment, has a test
instance as its `authentik` service, its token is
`mpd-authentik-api-token`. The Behat feature is tagged `@auth_musaml_authentik`.
