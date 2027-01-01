# Setting up an identity provider

Connecting Moodle to an identity provider takes four steps. The Moodle steps are the same
for every identity provider and are described here. The guide for your identity provider,
linked in the table, says what to set up on its side.

| Identity provider | musaml documentation |
|---|---|
| [Active Directory Federation Services](https://learn.microsoft.com/windows-server/identity/ad-fs/ad-fs-overview) | [adfs.md](adfs.md) |
| [Apereo CAS](https://apereo.github.io/cas/) | [cas.md](cas.md) |
| [authentik](https://goauthentik.io/) | [authentik.md](authentik.md) |
| [Authgear](https://www.authgear.com/) | [authgear.md](authgear.md) |
| [Casdoor](https://casdoor.ai/) | [casdoor.md](casdoor.md) |
| [Google Workspace](https://workspace.google.com/) | [google.md](google.md) |
| [Keycloak](https://www.keycloak.org/) | [keycloak.md](keycloak.md) |
| [LemonLDAP::NG](https://lemonldap-ng.org/) | [lemonldap.md](lemonldap.md) |
| [Microsoft Entra ID](https://www.microsoft.com/security/business/identity-access/microsoft-entra-id) | [entra.md](entra.md) |
| [Okta](https://www.okta.com/) | [okta.md](okta.md) |
| [Shibboleth](https://www.shibboleth.net/) | [shibboleth.md](shibboleth.md) |
| [SimpleSAMLphp](https://simplesamlphp.org/) | [simplesamlphp.md](simplesamlphp.md) |
| [WSO2 Identity Server](https://wso2.com/identity-server/) | [wso2.md](wso2.md) |
| [Zitadel](https://zitadel.com/) | [zitadel.md](zitadel.md) |
| Any other SAML 2.0 identity provider | [generic.md](generic.md) |

## 1. Prepare Moodle

You need to be a site administrator.

1. Go to **Site administration > Plugins > Authentication > Manage authentication** and
   enable **SAML authentication**.
2. Go to **Site administration > Plugins > Authentication > SAML authentication >
   Service provider** and press **Generate certificate**. Do this only once, all identity
   providers share the certificate.
3. Open the **Identity providers** page, also at `https://<your site>/auth/musaml/`. The
   top of the page lists what your identity provider will ask for:
   - **Service provider metadata**, a URL and a **Download** button
   - **Entity ID**
   - **Assertion consumer service URL**
   - **Single logout URL**
   - **Certificate**, with **Download certificate**

Keep this page open.

## 2. Set up your identity provider

Follow the guide for your identity provider in the table above, for example
[Keycloak](keycloak.md). It ends with a **metadata URL** of the identity provider,
which Moodle needs in the next step.

## 3. Add the identity provider to Moodle

1. On the **Identity providers** page press **Add identity provider**.
2. Paste the metadata URL into **Metadata URL or XML**. Leave **Provider** at
   **Detect from metadata** and press **Continue**.
3. Check the form. For an identity provider from the table it is filled in already:
   - **Name** appears on the login page button, "Log in with <Name>", so a name people
     know works best, for example "Company account".
   - **User ID attribute** is what tells people apart. Leave it as it is unless the guide
     for your identity provider says otherwise.
   - The attribute list copies values from the identity provider into the user profile.
4. Choose how people get their Moodle account:
   - **Create user accounts automatically** creates an account at the first login.
   - **Map existing users automatically** connects people to the SAML accounts they
     already have, when the attributes marked for mapping match their profile, usually
     the username.
   - With neither, an administrator maps every user on the **Mapped users** tab, or
     imports a CSV file.
5. Save.

## 4. Test it

1. Open the new identity provider, go to the **Attributes** tab and choose **Test login**
   in the actions menu. Sign in at the identity provider.
2. Moodle shows what arrived. Nobody is logged in by a test, so this is safe to repeat.
   If a value is missing, the guide for your identity provider says where to add it.
3. Log in for real in a private browser window: open the Moodle login page and press the
   button of the identity provider.
4. Log out of Moodle. If your identity provider supports single logout, the identity provider asks
   for your password again at the next login.

## If something goes wrong

- **The metadata URL is refused.** Copy the final address from the browser address bar
  after opening the URL. Moodle does not follow redirects.
- **"A new user account cannot be created"** names the missing value. Add that attribute
  at the identity provider, or map the user by hand.
- **Logins stop working after "Regenerate certificate".** Every identity provider needs
  the new service provider metadata or certificate.
