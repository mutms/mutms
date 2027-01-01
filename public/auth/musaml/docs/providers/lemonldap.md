# LemonLDAP::NG

Log in to Moodle with accounts from a [LemonLDAP::NG](https://lemonldap-ng.org/) portal, the
web single sign-on common in French universities and public administration. Tested with
LemonLDAP::NG 2.24.

The portal is usually run by the IT department, not by the Moodle administrator. Steps 1
to 3 are for them; send them this page with your Moodle address filled in.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## At the identity provider

All steps are in the LemonLDAP::NG Manager.

### 1. Turn on the SAML2 service

Skip this step if the portal already serves other SAML2 services.

1. **General Parameters > Issuer modules > SAML**: set **Activation** to **On**.
2. **SAML 2 Service > Security parameters**: generate new signature keys, or paste your
   own.
3. Save.

### 2. Register Moodle

1. Open the Moodle metadata, the **Service provider metadata** URL on the Moodle
   **Identity providers** page, `https://<moodle>/auth/musaml/metadata.php`.
2. **SAML service providers**: add a new service provider, for example `moodle`.
3. **Metadata**: load it from the Moodle metadata URL, or paste the document. Also store
   the URL in **Options > Metadata URL**, so the metadata can be refreshed when the Moodle
   certificate changes.
4. Save.

Keep the default options. Signed requests and signed logout messages are what Moodle sends
and expects.

### 3. Send the attributes

In **SAML service providers > moodle > Exported attributes** add these, each with the
format `urn:oasis:names:tc:SAML:2.0:attrname-format:uri`:

| Variable name                  | Attribute name                                  |
|--------------------------------|-------------------------------------------------|
| `<a permanent, scoped user id>` | `urn:oasis:names:tc:SAML:attribute:subject-id` |
| `<the scoped login name>`      | `urn:oid:1.3.6.1.4.1.5923.1.1.1.6`              |
| `mail`                         | `urn:oid:0.9.2342.19200300.100.1.3`             |
| `givenName`                    | `urn:oid:2.5.4.42`                              |
| `sn`                           | `urn:oid:2.5.4.4`                               |

- **subject-id** is the permanent user ID. Moodle recognises people by it. Use a value that
  never changes, such as an employee number or a directory object id, scoped with your
  domain, for example `12345@example.fr`.
- **eduPersonPrincipalName** (`urn:oid:1.3.6.1.4.1.5923.1.1.1.6`) becomes the username of
  new accounts, usually the login name scoped with your domain, for example
  `jdupont@example.fr`.
- **mail**, **givenName** and **sn** fill in the email address and the names.

The variable names are session variables: the user database must export them, see
**Exported variables** of your user database in **General Parameters**. A scoped value is
usually a macro, such as `$uid . '@example.fr'`, in **Variables > Macros**.

### 4. The metadata URL

```
https://<portal>/saml/metadata
```

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **"The identity provider did not send exactly one value of the user ID attribute"** in
  Moodle: subject-id is missing from the exported attributes, or its session variable is
  empty.
- **Logout** works both ways. Logging out of Moodle ends the portal session and returns to
  Moodle; logging out at the portal ends the Moodle session too.
- **"This application is not known"** at the portal: the Moodle metadata is not registered,
  or the entity ID in it changed. Load the metadata again.
- **Plain attribute names.** Attribute names other than the ones above work too: change the
  attribute names of the identity provider in Moodle to match.

More in the LemonLDAP::NG documentation:
[SAML identity provider](https://lemonldap-ng.org/documentation/latest/idpsaml.html).

## For developers

Class `auth_musaml\local\provider\lemonldap`:

- Detects LemonLDAP::NG from the SSO endpoint, `https://<host>/saml/singleSignOn`. The
  entity ID `/saml/metadata` is too common to tell it apart.
- Uses the same defaults as the Shibboleth class: `subject-id` as the user ID, and the
  `urn:oid` names of eduPersonPrincipalName, mail, givenName and sn. The portal sends only
  the exported attributes of each service provider, a documented setup names them so.
  The default NameID is transient.
- The metadata lists the SOAP logout service first, the plugin uses the redirect one.
  IdP-initiated logout sends signed LogoutRequests to the service providers in iframes.
- The mpd `lemonldap` service is a test IdP, see
  [`docs/services/lemonldap.md`](https://github.com/mutms/mpd/blob/main/docs/services/lemonldap.md).

### Automated tests

The live tests need a LemonLDAP::NG portal with a test user. [mpd](https://github.com/mutms/mpd), the
Moodle plugin development environment, has one as its `lemonldap` service, with the
`service-lemonldap-admin` command to set it up in the mpd VM; the examples below use it. Any
other LemonLDAP::NG portal set up the same way works too.

The IdP must know the metadata of the test site, which gets a new certificate in every
scenario. The portal keeps a copy of it in its configuration, the mpd `lemonldap` service
refreshes that copy every second and the portal reloads it soon after. The step that adds
the IdP waits for that: it logs in the test user with curl until the portal sends a SAML
response, the portal checks the request signature only after the password. Register each
Behat site once, and create the user:

```
service-lemonldap-admin --saml-sp https://<behat site>/auth/musaml/metadata.php
service-lemonldap-admin --user llngtester 'Test-User-Pass1!' llngtester@example.org LemonLDAP Tester
```

The Behat feature checks the name LemonLDAP Tester. Then add to `config.php`:

```php
define('TEST_AUTH_MUSAML_LEMONLDAP_URL', 'https://lemonldap.example.com');
define('TEST_AUTH_MUSAML_LEMONLDAP_USERNAME', 'llngtester');
define('TEST_AUTH_MUSAML_LEMONLDAP_PASSWORD', 'Test-User-Pass1!');
```

PHPUnit reads the metadata only. The Behat feature is tagged `@auth_musaml_lemonldap`.
