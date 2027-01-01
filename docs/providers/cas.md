# Apereo CAS

Log in to Moodle with university accounts through an [Apereo CAS](https://apereo.github.io/cas/)
server acting as a SAML2 identity provider. Many universities started with CAS for the
CAS protocol and add SAML2 for services such as Moodle. Tested with CAS 8.0.

The CAS server is usually run by the IT department, not by the Moodle administrator.
Steps 1 to 3 are for them; send them this page with your Moodle address filled in.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## At the identity provider

### 1. Turn on the SAML2 identity provider

CAS needs the `cas-server-support-saml-idp` module in its build, and an entity ID in
`cas.properties`:

```properties
cas.authn.saml-idp.core.entity-id=https://<cas server>/cas/idp
```

Skip this step if CAS already serves other SAML2 services.

### 2. Register Moodle

Moodle publishes its metadata at the **Service provider metadata** URL on the Moodle
**Identity providers** page:

```
https://<moodle>/auth/musaml/metadata.php
```

Add Moodle as a SAML2 service in the service registry, for example as a JSON service
definition:

```json
{
  "@class": "org.apereo.cas.support.saml.services.SamlRegisteredService",
  "serviceId": "https://<moodle>/auth/musaml/metadata.php",
  "name": "Moodle",
  "id": 1001,
  "metadataLocation": "https://<moodle>/auth/musaml/metadata.php",
  "signAssertions": true,
  "signLogoutRequest": true,
  "signLogoutResponse": true,
  "logoutType": "FRONT_CHANNEL",
  "attributeReleasePolicy": {
    "@class": "org.apereo.cas.services.ReturnMappedAttributeReleasePolicy",
    "allowedAttributes": {
      "@class": "java.util.TreeMap",
      "<permanent id attribute>": "urn:oasis:names:tc:SAML:attribute:subject-id",
      "<login name attribute>": "urn:oid:1.3.6.1.4.1.5923.1.1.1.6",
      "mail": "urn:oid:0.9.2342.19200300.100.1.3",
      "givenName": "urn:oid:2.5.4.42",
      "sn": "urn:oid:2.5.4.4"
    }
  },
  "attributeNameFormats": {
    "@class": "java.util.HashMap",
    "urn:oasis:names:tc:SAML:attribute:subject-id": "uri",
    "urn:oid:1.3.6.1.4.1.5923.1.1.1.6": "uri",
    "urn:oid:0.9.2342.19200300.100.1.3": "uri",
    "urn:oid:2.5.4.42": "uri",
    "urn:oid:2.5.4.4": "uri"
  }
}
```

- **signAssertions**: CAS signs only the response by default, Moodle requires signed
  assertions and refuses the login without them.
- **signLogoutRequest** and **signLogoutResponse**: CAS sends logout messages unsigned
  by default, and Moodle refuses them.

### 3. Send the attributes

The `allowedAttributes` map above renames the attributes of your attribute repository
(left) to the standard names Moodle expects (right):

- **subject-id** is the permanent user ID. Moodle recognises people by it. Use an
  attribute that never changes, such as an employee number or a directory object id,
  scoped with your domain, for example `12345@example.edu`.
- **eduPersonPrincipalName** becomes the username of new accounts, usually the login name
  scoped with your domain, for example `jsmith@example.edu`.
- **mail**, **givenName** and **sn** fill in the email address and the names.

### 4. The metadata URL

```
https://<cas server>/cas/idp/metadata
```

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **"The Assertion of the Response is not signed"** in Moodle: `signAssertions` is missing.
- **"Unsigned logout response"** in Moodle: `signLogoutResponse` is missing. Logging in
  works without it, logging out does not.
- **Logout.** Logging out of Moodle ends the CAS session too. CAS then shows its logout
  page, the **Logout** button on it returns to Moodle. Logging out at CAS does not end the
  Moodle session, CAS sends that request in a form Moodle cannot verify.
- **Plain attribute names.** Without the `allowedAttributes` map CAS sends names such as
  `mail` and `givenName`. Either add the map, or change the attribute names of the
  identity provider in Moodle to the ones CAS sends.

More in the CAS documentation:
[SAML2 identity provider](https://apereo.github.io/cas/8.0.x/authentication/Configuring-SAML2-Authentication.html),
[SAML2 service definitions](https://apereo.github.io/cas/8.0.x/services/SAML2-Service-Management.html).

## For developers

Class `auth_musaml\local\provider\cas`:

- Detects CAS from the SSO endpoint under the CAS prefix,
  `https://<host>/cas/idp/profile/SAML2/`. The endpoint paths copy Shibboleth's, so the
  Shibboleth class leaves these to CAS.
- Uses the same defaults as the Shibboleth class: `subject-id` as the user ID, and the
  `urn:oid` names of eduPersonPrincipalName, mail, givenName and sn. CAS sends the names
  of its attribute repository unless the service definition maps them; a documented setup
  maps them to these. The default NameID is transient.
- `signAssertions`, `signLogoutRequest` and `signLogoutResponse` default to false. The
  class does not relax the plugin: unsigned assertions and logout messages stay refused.
- IdP-initiated logout: with the default back-channel logout CAS posts the LogoutRequest
  from the server, which cannot end a browser session. With `FRONT_CHANNEL` it sends the
  LogoutRequest as URL-encoded XML in a JSONP call, not in the SAML redirect binding, so it
  cannot be verified either. Only SP-initiated logout works.
- The mpd `cas` service is a test IdP built from the CAS overlay template, see
  [`docs/services/cas.md`](https://github.com/mutms/mpd/blob/main/docs/services/cas.md).

### Automated tests

The live tests need a CAS server with a test user. [mpd](https://github.com/mutms/mpd), the
Moodle plugin development environment, has one as its `cas` service, with the
`service-cas-admin` command to set it up in the mpd VM; the examples below use it. Any
other CAS server set up the same way works too.

The IdP must know the metadata of the test site, which gets a new certificate in every
scenario. The mpd `cas` service fetches registered metadata URLs again after a second, so
register each Behat site once, and create the user:

```
service-cas-admin --saml-sp https://<behat site>/auth/musaml/metadata.php
service-cas-admin --user castester 'Test-User-Pass1!' castester@example.org CAS Tester
```

The Behat feature checks the name CAS Tester. Then add to `config.php`:

```php
define('TEST_AUTH_MUSAML_CAS_URL', 'https://cas.example.com');
define('TEST_AUTH_MUSAML_CAS_USERNAME', 'castester');
define('TEST_AUTH_MUSAML_CAS_PASSWORD', 'Test-User-Pass1!');
```

PHPUnit reads the metadata only. The Behat feature is tagged `@auth_musaml_cas`.
