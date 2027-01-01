# SimpleSAMLphp

Log in to Moodle with accounts from a [SimpleSAMLphp](https://simplesamlphp.org/) identity
provider, common at schools and in smaller federations. Tested with SimpleSAMLphp 2.5.

SimpleSAMLphp is configured in PHP files, usually by the IT department. Steps 1 to 3 are
for them; send them this page with your Moodle address filled in.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## At the identity provider

### 1. Register Moodle

1. Open the Moodle metadata, the **Service provider metadata** URL on the Moodle
   **Identity providers** page, `https://<moodle>/auth/musaml/metadata.php`, and copy it.
2. In the SimpleSAMLphp admin pages, `https://<identity provider>/simplesaml/admin/`, go
   to **Federation** and open the **XML to SimpleSAMLphp metadata converter**.
3. Paste the metadata and press **Parse**.
4. Copy the `saml20-sp-remote` result to the end of `metadata/saml20-sp-remote.php`.

### 2. Sign logout messages

SimpleSAMLphp sends logout messages unsigned, and Moodle refuses them. In
`metadata/saml20-idp-hosted.php` add to the identity provider:

```php
'redirect.sign' => true,
```

### 3. Send the attributes

Moodle expects a permanent user ID and the attributes with their standard `urn:oid`
names, as in the example configuration of SimpleSAMLphp. In
`metadata/saml20-idp-hosted.php`:

```php
'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
'authproc' => [
    50 => [
        'class' => 'saml:SubjectID',
        'identifyingAttribute' => '<an attribute that never changes>',
        'scopeAttribute' => '<an attribute with your domain>',
    ],
    100 => ['class' => 'core:AttributeMap', 'name2oid'],
],
```

- **subject-id**, made by `saml:SubjectID`, is the permanent user ID. Moodle recognises
  people by it. Base it on an attribute that never changes, such as an employee number
  or a directory object id, not on the login name.
- **eduPersonPrincipalName** becomes the username of new accounts.
- **mail**, **givenName** and **sn** fill in the email address and the names.

The authentication source must provide these attributes, with these names.

### 4. The metadata URL

```
https://<identity provider>/simplesaml/module.php/saml/idp/metadata
```

SimpleSAMLphp 1.x publishes it at `/simplesaml/saml2/idp/metadata.php` instead.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **"Unsigned logout response"** or **"unsigned logout request"** in Moodle: step 2 is
  missing. Logging in works without it, logging out does not.
- **Plain attribute names.** Without the `name2oid` map SimpleSAMLphp sends names such as
  `mail` and `givenName`. Either add the map, or change the attribute names of the
  identity provider in Moodle to the ones it sends.
- **Logout** works both ways, and people return to Moodle.
- **Encryption.** SimpleSAMLphp does not encrypt assertions unless `assertion.encryption`
  is set. Moodle accepts both, the connection is protected by HTTPS either way.

More in the SimpleSAMLphp documentation:
[SimpleSAMLphp Identity Provider QuickStart](https://simplesamlphp.org/docs/stable/simplesamlphp-idp.html),
[IdP hosted metadata reference](https://simplesamlphp.org/docs/stable/simplesamlphp-reference-idp-hosted.html).

## For developers

Class `auth_musaml\local\provider\simplesamlphp`:

- Detects SimpleSAMLphp from the SSO endpoint, `/module.php/saml/idp/singleSignOnService`
  in version 2 and `/saml2/idp/SSOService.php` in version 1. Entity IDs are often
  changed, the endpoints are fixed.
- Uses the same defaults as the Shibboleth class: `subject-id` as the user ID, and the
  `urn:oid` names of eduPersonPrincipalName, mail, givenName and sn. The upstream example
  `saml20-idp-hosted.php.dist` maps names with `name2oid`, so a documented setup sends
  them. The default NameID is transient.
- `redirect.sign` defaults to false, so logout requests and responses arrive unsigned and
  the plugin rejects them. The class does not relax that: accepting unsigned logout
  requests would let any page log people out.
- The mpd `simplesamlphp` service is a test IdP, see
  [`docs/services/simplesamlphp.md`](https://github.com/mutms/mpd/blob/main/docs/services/simplesamlphp.md).

### Automated tests

The live tests need a SimpleSAMLphp IdP with a test user. [mpd](https://github.com/mutms/mpd), the
Moodle plugin development environment, has one as its `simplesamlphp` service, with the
`service-simplesamlphp-admin` command to set it up in the mpd VM; the examples below use it. Any
other SimpleSAMLphp IdP set up the same way works too.

The IdP must know the metadata of the test site, which gets a new certificate in every
scenario. The mpd `simplesamlphp` service fetches registered metadata URLs at every
request, so register each Behat site once, and create the user:

```
service-simplesamlphp-admin --saml-sp https://<behat site>/auth/musaml/metadata.php
service-simplesamlphp-admin --user ssptester 'Test-User-Pass1!' ssptester@example.org SimpleSAMLphp Tester
```

The Behat feature checks the name SimpleSAMLphp Tester. Then add to `config.php`:

```php
define('TEST_AUTH_MUSAML_SIMPLESAMLPHP_URL', 'https://simplesamlphp.example.com');
define('TEST_AUTH_MUSAML_SIMPLESAMLPHP_USERNAME', 'ssptester');
define('TEST_AUTH_MUSAML_SIMPLESAMLPHP_PASSWORD', 'Test-User-Pass1!');
```

PHPUnit reads the metadata only. The Behat feature is tagged `@auth_musaml_simplesamlphp`.
