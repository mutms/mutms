# auth_musaml compared with auth_saml2

Both [auth_saml2](https://github.com/catalyst/moodle-auth_saml2) and auth_musaml log users
in through SAML 2.0. Using both on the same site is not recommended, see below.

|                                          | auth_saml2                                 | auth_musaml                                           |
|------------------------------------------|--------------------------------------------|-------------------------------------------------------|
| Library                                  | [SimpleSAMLphp](https://simplesamlphp.org) | [php-saml](https://github.com/SAML-Toolkits/php-saml) |
| Maturity                                 | years in production                        | new, live tests with 10 open source providers         |
| Site settings                            | 48, plus per field mapping and locks       | 2, plus per field locks                               |
| Identity provider settings               | global, shared by all providers            | per provider                                          |
| Attribute mapping                        | global settings, one set for all providers | per provider, with sync and matching rules            |
| User mapping                             | dynamic, worked out during each login      | fixed, stored in a database table                     |
| Bulk user mapping                        | no                                         | CSV file or pasted text, with preview                 |
| Login with another authentication method | site setting, all users or none            | per user mapping                                      |
| Multi-tenancy                            | callbacks for Moodle Workplace             | MuTMS, provider belongs to one tenant                 |
| Delegated administration                 | site admin only                            | capability for user mappings                          |
| Web services                             | no                                         | create and delete user mappings                       |
| Moodle as identity provider              | yes, not recommended, see below            | no, on purpose                                        |
| Federation metadata                      | yes                                        | no                                                    |
| Identity provider initiated login        | yes                                        | no, see the readme                                    |
| Bindings                                 | redirect, POST, artifact                   | redirect, POST                                        |
| Certificate expiry check                 | service provider certificate               | both sides, every certificate                         |
| Logging                                  | debug log to file                          | events in the site log                                |

## Pick auth_saml2 when

- You join a federation and read metadata listing many identity providers.
- You need artifact binding.
- Your identity provider has a quirk that needs a setting for it.
- You already run it and it works.

## Pick auth_musaml when

- User mappings must survive renames and email changes.
- Each identity provider needs its own mappings and rules.
- Providers belong to tenants.
- A provisioning system should manage user mappings without admin rights.
- You want failures that state a reason and changes recorded as events.

## Moodle is not suitable to be an identity provider

auth_saml2 can turn a Moodle site into an identity provider. Do not use that for real
logins to other systems. Moodle is built for sharing content, not for guarding accounts:
students upload files, teachers add HTML, scripts and activities, administrators install
plugins. One weakness in any of that, or one stolen teacher account, would then open every
system that trusts the Moodle logins too. An identity provider belongs on a dedicated
system with few administrators, such as the ones in the [provider guides](providers/README.md).

## Using one to log in to the other

auth_musaml can use a Moodle site with auth_saml2 as its identity provider, for testing
without a third party service.

On the site holding the user accounts, enable auth_saml2, switch on `moodleidpenabled` and add
the other site's `/auth/musaml/metadata.php` to `moodleidpsplist`.

On the other site add an identity provider with metadata URL `/auth/saml2/idp/metadata.php`.
That provider sends the username as `uid` plus the standard user fields, and its NameID is
the email address, so use `uid` as the user id.

## Running both on one site

Not recommended. Both bundle their own copy of the XML security library and a site loads
only one of them, auth_musaml needs the latest release of it. Where both must run, for
example during a migration, keep in mind:

- A user account uses one login method at a time.
- Turn off `attemptsignout` in auth_saml2, its logout hook signs out every user, not only
  its own.
- They use separate entity IDs, certificates, endpoints and tables, so an identity provider
  sees two unrelated services.
