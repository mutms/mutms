# Shibboleth

Log in to Moodle with university accounts through a [Shibboleth IdP](https://www.shibboleth.net/),
the identity provider most universities and research institutions run. Tested with
Shibboleth IdP 5.3.

The identity provider is usually run by the IT department, not by the Moodle administrator.
Steps 1 and 2 are for them; send them this page with your Moodle address filled in.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## At the identity provider

### 1. Register Moodle

Moodle publishes its metadata at the **Service provider metadata** URL on the Moodle
**Identity providers** page:

```
https://<moodle>/auth/musaml/metadata.php
```

The IdP administrator adds it as a metadata source in `conf/metadata-providers.xml`, for
example:

```xml
<MetadataProvider id="moodle" xsi:type="FileBackedHTTPMetadataProvider"
    metadataURL="https://<moodle>/auth/musaml/metadata.php"
    backingFile="%{idp.home}/metadata/moodle.xml" />
```

A federation can register Moodle instead, see **Good to know**.

### 2. Release the attributes

Moodle needs these attributes, added to `conf/attribute-filter.xml`:

```xml
<AttributeFilterPolicy id="moodle">
    <PolicyRequirementRule xsi:type="Requester" value="https://<moodle>/auth/musaml/metadata.php" />
    <AttributeRule attributeID="samlSubjectID" permitAny="true" />
    <AttributeRule attributeID="eduPersonPrincipalName" permitAny="true" />
    <AttributeRule attributeID="mail" permitAny="true" />
    <AttributeRule attributeID="givenName" permitAny="true" />
    <AttributeRule attributeID="sn" permitAny="true" />
</AttributeFilterPolicy>
```

- **samlSubjectID** (`subject-id`) is the permanent user ID. Moodle recognises people by it.
- **eduPersonPrincipalName** becomes the username of new accounts.
- **mail**, **givenName** and **sn** fill in the email address and the names.

The IdP must also define these attributes in its attribute resolver, most installations
already do.

### 3. The metadata URL

Most installations publish their metadata at the entity ID:

```
https://<identity provider>/idp/shibboleth
```

If that address does not answer, ask the IdP administrator for the metadata URL, or the
federation for the address of the IdP metadata.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **Logout.** Logging out of Moodle ends the university session too, but people stay on a
  "You have been logged out" page of the identity provider instead of returning to Moodle.
  That is how Shibboleth works unless the IdP administrator changes the logout page.
- **No subject-id.** Some identity providers do not release it. Ask for `pairwise-id`
  (samlPairwiseID), which is just as permanent, and change **User ID attribute** in Moodle
  to `urn:oasis:names:tc:SAML:attribute:pairwise-id`. Do not use the NameID, Shibboleth
  sends a new one at every login.
- **Federations.** In a federation such as InCommon, eduGAIN or a national one, Moodle
  may be registered by the federation instead of by each IdP, and the IdP administrator
  then only releases the attributes. Moodle does not read federation metadata with all
  identity providers in one file, add each identity provider on its own.
- **Several universities.** The username comes from eduPersonPrincipalName, such as
  `jsmith@example.edu`, so people of two universities never get the same username.

More in the Shibboleth documentation:
[IdP 5 documentation](https://shibboleth.atlassian.net/wiki/spaces/IDP5/overview),
the metadata and attribute filter configuration in particular.

## For developers

Class `auth_musaml\local\provider\shibboleth`:

- Detects Shibboleth from the default entity ID `https://<host>/idp/shibboleth`, which
  most installations keep, or from the `/idp/profile/SAML2/` endpoints.
- Maps users on `urn:oasis:names:tc:SAML:attribute:subject-id`. The default NameID is
  transient and changes at every login.
- Prefills the `urn:oid` names of eduPersonPrincipalName, mail, givenName and sn. What an
  IdP releases is decided by its attribute filter, every installation may differ.
- The installer writes metadata with a POST-SimpleSign SSO endpoint first and two signing
  certificates during a key rollover, `tests/fixtures/shibboleth_metadata.xml` has both.
- SP-initiated logout: the IdP shows its logout page and sends the LogoutResponse to the
  service provider in a hidden iframe (`logout.vm`). IdP-initiated logout ("Logout
  Globally") propagates in iframes too, and ends the Moodle session.
- The mpd `shibboleth` service is a test IdP with a file based configuration, see
  [`docs/services/shibboleth.md`](https://github.com/mutms/mpd/blob/main/docs/services/shibboleth.md).

### Automated tests

The live tests need a Shibboleth IdP with a test user. [mpd](https://github.com/mutms/mpd), the
Moodle plugin development environment, has one as its `shibboleth` service, with the
`service-shibboleth-admin` command to set it up in the mpd VM; the examples below use it. Any
other Shibboleth IdP set up the same way works too.

The IdP must know the metadata of the test site, which gets a new certificate in every
scenario. The mpd `shibboleth` service fetches the metadata of every `https://….mpd.test/`
site from its entity ID at every login, so nothing needs registering; create the user:

```
service-shibboleth-admin --user testuser1 'Test-User-Pass1!' shibtester@example.org Shibboleth Tester
```

The Behat feature checks the name Shibboleth Tester. Then add to `config.php`:

```php
define('TEST_AUTH_MUSAML_SHIBBOLETH_URL', 'https://shibboleth.example.com');
define('TEST_AUTH_MUSAML_SHIBBOLETH_USERNAME', 'testuser1');
define('TEST_AUTH_MUSAML_SHIBBOLETH_PASSWORD', 'Test-User-Pass1!');
```

PHPUnit reads the metadata only. The Behat feature is tagged `@auth_musaml_shibboleth`.
