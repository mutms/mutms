# Keycloak

Log in to Moodle with accounts from [Keycloak](https://www.keycloak.org/). Tested with
Keycloak 26.8.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In the Keycloak admin console

Choose the realm of your users first.

### 1. Import the client

1. On the Moodle **Identity providers** page, press **Download** next to **Service
   provider metadata** and keep the file.
2. Go to **Clients** and press **Import client**.
3. Choose the file from step 1 as **Resource file** and press **Save**.

### 2. Add the attribute mappers

Keycloak sends no attributes until you add mappers.

1. Open the new client, go to the **Client scopes** tab and open the scope ending in
   `-dedicated`.
2. Add four mappers with **Add mapper > By configuration > User Property**:

   | Name and SAML Attribute Name | Property    |
   |------------------------------|-------------|
   | `username`                   | `username`  |
   | `email`                      | `email`     |
   | `firstName`                  | `firstName` |
   | `lastName`                   | `lastName`  |

   Set **SAML Attribute NameFormat** to **Basic**.

### 3. Encryption

Keycloak encrypts what it sends to Moodle, but its default method is one Moodle cannot
read. On the **Settings** tab of the client, under **Signature and Encryption**, set:

- **Key transport algorithm**: **RSA-OAEP-MGF1P**
- **Digest method for RSA-OAEP**: **SHA-256**

Press **Save**. Turning **Encrypt assertions** off on the **Keys** tab works too.

### 4. Copy the metadata URL

```
https://<keycloak>/realms/<realm>/protocol/saml/descriptor
```

It is also under **Realm settings > General > Endpoints > SAML 2.0 Identity Provider
Metadata**.

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **Keep "Force name ID format" off** in the client settings. Moodle asks Keycloak for a
  permanent ID instead of the username, which people can change.
- **Roles.** Every realm sends the roles of a user as `Role` attributes. Moodle accepts
  them, you can also remove the `role_list` scope from the client.
- **Single logout** works in both directions.

More in the Keycloak documentation:
[Creating a SAML client](https://www.keycloak.org/docs/latest/server_admin/#_client-saml-configuration).

## For developers

Class `auth_musaml\local\provider\keycloak`:

- Detects a realm from the entity ID `.../realms/<name>` or an SSO URL containing
  `/protocol/saml`.
- Uses the NameID as the user id and requests the persistent format, which makes Keycloak
  send an opaque `G-...` identifier instead of the username.
- Turns on `allowRepeatAttributeName`, the built-in `role_list` client scope sends one
  `Role` attribute per role and php-saml rejects repeated names otherwise.
- Prefills `username`, `email`, `firstName` and `lastName` mappings.
- Keycloak's default RSA-OAEP declares its mask generation function in an XML Encryption
  1.1 element the php-saml schemas do not know, the response fails validation against
  `saml-schema-protocol-2.0.xsd`. `rsa-oaep-mgf1p` needs no such element. The fix is
  proposed upstream in [php-saml#690](https://github.com/SAML-Toolkits/php-saml/pull/690).
