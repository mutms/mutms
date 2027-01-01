# Zitadel

Log in to Moodle with accounts from [Zitadel](https://zitadel.com/). Tested with
Zitadel 4.23.

Start with **Prepare Moodle** in [Setting up an identity provider](README.md), then come
back here.

## In the Zitadel console

1. Go to **Projects** and create a project, for example `Moodle`, or open an existing one.
2. Add an application of type **SAML**.
3. Give it the **Service provider metadata** URL from the Moodle **Identity providers**
   page.
4. Turn **Use new Login UI** off. The new login does not send SAML attributes yet.
5. Create the application.

The metadata URL Moodle needs is the same for every application of the instance:

```
https://<zitadel>/saml/v2/metadata
```

Continue with **Add the identity provider to Moodle** in
[Setting up an identity provider](README.md) and paste this URL.

## Good to know

- **Nothing to map.** Zitadel always sends `UserID`, `UserName`, `Email`, `FirstName`,
  `SurName` and `FullName`, and Moodle fills in the mappings by itself.
- **No single logout.** Zitadel refuses logout requests, so logging out of Moodle does not
  log people out of Zitadel.

More in the Zitadel documentation:
[SAML endpoints](https://zitadel.com/docs/apis/saml/endpoints).

## For developers

Class `auth_musaml\local\provider\zitadel`:

- Detects Zitadel from `/saml/v2/metadata` in the entity ID, or from the `UserID` and
  `SurName` attributes in the metadata.
- Uses the `UserID` attribute as the user id, it is permanent.
- Prefills `UserName`, `Email`, `FirstName` and `SurName` mappings.
- `supports_slo()` is false, Zitadel answers a logout request with `RequestDenied` and
  shows the raw XML instead of returning to Moodle.
