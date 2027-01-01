# Authgear

Log in to Moodle with [Authgear](https://www.authgear.com/) accounts. Tested with the open
source Authgear server 2026-12-24.0.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In the Authgear portal

### 1. Create the application

1. Go to **Applications** and add a new application.
2. Turn on **SAML 2.0** for it. The client ID of the application is the last part of every
   SAML address, you need it in step 4.

### 2. Enter the Moodle addresses

Upload the **Service provider metadata** from the Moodle **Identity providers** page, or
fill in the values by hand:

- **Assertion consumer service URL**: `https://<moodle>/auth/musaml/endpoints/acs.php`
- **Audience**: `https://<moodle>/auth/musaml/metadata.php`
- **Single logout**: enabled, callback URL
  `https://<moodle>/auth/musaml/endpoints/sls.php`, HTTP-Redirect binding
- **NameID format**: unspecified, **NameID attribute**: user ID

### 3. Send names and email addresses

The SAML form has no place for this, it goes in the project configuration:

1. Go to **Advanced > Edit Config** and copy the whole content somewhere safe first. The
   portal warns that a broken configuration can take the project down.
2. Find the `saml.service_providers` entry with the `client_id` of your application and
   add to it:

   ```yaml
   attributes:
     definitions:
       - name: username
       - name: email
       - name: firstName
       - name: lastName
     mappings:
       - from: {user_profile: {pointer: /email}}
         to: {saml_attribute: username}
       - from: {user_profile: {pointer: /email}}
         to: {saml_attribute: email}
       - from: {user_profile: {pointer: /given_name}}
         to: {saml_attribute: firstName}
       - from: {user_profile: {pointer: /family_name}}
         to: {saml_attribute: lastName}
   ```

3. Save.

Self-hosted servers read the same YAML from `authgear.yaml`.

### 4. The metadata URL

```
https://<authgear>/saml2/metadata/<client_id>
```

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **Without step 3** people who already have a Moodle account can log in, but Moodle
  cannot create new accounts or update names.
- **Logout** works both ways, from Moodle and from Authgear.

More in the Authgear documentation:
[Single Sign-on with SAML](https://docs.authgear.com/get-started/single-sign-on-with-saml),
[User profile](https://docs.authgear.com/integration/user-profiles/user-profile), the
fields a mapping can point to, such as `/email`, `/given_name` and `/family_name`.

## For developers

Class `auth_musaml\local\provider\authgear`:

- Detects Authgear from the SSO URL `.../saml2/login/<client_id>`. The entity ID is
  configurable and defaults to `urn:<app id>.localhost`, so it says nothing.
- Maps users on the `sub` attribute, it is permanent and always sent. The NameID may be
  the email address or the phone number, both change.
- Prefills `username`, `email`, `firstName` and `lastName` mappings.
- Only the unspecified and email address NameID formats exist, no persistent one. The
  unspecified format the plugin requests is always accepted.
- The [SAML specification](https://github.com/authgear/authgear-server/blob/main/docs/specs/saml.md)
  of the Authgear server is the complete reference for NameID, attributes, templates and
  single logout.

### Automated tests

Authgear keeps service providers in its project configuration, which the tests cannot
reach, so they cannot register this site themselves. Register the test site and a user first.
[mpd](https://github.com/mutms/mpd), the Moodle plugin development environment, has a test
instance as its `authgear` service; in the mpd VM its `service-authgear-admin` command does
that:

```
service-authgear-admin --saml-sp <client_id> https://<behat site>/auth/musaml/metadata.php \
    https://<behat site>/auth/musaml/endpoints/acs.php \
    https://<behat site>/auth/musaml/endpoints/sls.php
service-authgear-admin --user testuser1@example.com 'Test-User-Pass1!' Authgear Tester
```

The user must be called Authgear Tester, the Behat feature checks the name. Then add four
constants to `config.php`:

```php
define('TEST_AUTH_MUSAML_AUTHGEAR_URL', 'https://authgear.example.com');
define('TEST_AUTH_MUSAML_AUTHGEAR_CLIENTID', '<client_id>');
define('TEST_AUTH_MUSAML_AUTHGEAR_USERNAME', 'testuser1@example.com');
define('TEST_AUTH_MUSAML_AUTHGEAR_PASSWORD', 'Test-User-Pass1!');
```

PHPUnit only reads the metadata, so any registered client ID works. The Behat feature,
tagged `@auth_musaml_authgear`, logs in through the registered site, so parallel Behat
runs each need their own service provider and cannot share these constants.
