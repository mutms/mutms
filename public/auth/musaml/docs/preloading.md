# Preparing user accounts before the first login

Schools often want every student in Moodle before the term starts, in the right cohorts
and courses, so that the first login lands in a ready dashboard. SAML alone cannot do
that: Moodle hears about a person only when they log in. The accounts are therefore loaded
from the identity provider beforehand, and connected to the SAML accounts later.

It takes three steps, all with tools Moodle and this plugin already have.

## 1. Export the users from the identity provider

Get a CSV file with at least the username, first name, last name and email address of every
person. Where the identity provider can also export the permanent account ID that Moodle
maps users on, include it, see step 3.

## 2. Upload them to Moodle

Go to **Site administration > Users > Accounts > Upload users** and upload a file such as:

```
username,firstname,lastname,email,auth,cohort1,course1,role1
jnovak,Jan,Novák,jan.novak@school.example,musaml,class-7a,MATH7,student
```

- `auth` must be `musaml`, only those accounts can be connected to SAML accounts. No
  passwords are needed.
- `cohort1`, `cohort2`… add the user to cohorts by their ID number, a cohort that does not
  exist yet is created. Courses with cohort sync enrol the members.
- `course1` with `role1`, `course2` with `role2`… enrol the user directly, by the short
  name of the course.
- The username must be the one the identity provider sends, in lowercase. An identity
  provider with a **Username prefix** expects the prefix in front of it too.

The accounts exist now, and teachers can set up courses, groups and cohorts with them.

## 3. Connect the accounts

Choose one of the two ways on the page of the identity provider.

**Match on the username at the first login.** Tick **Map existing users automatically**.
When a person logs in the first time, the plugin looks for an account with SAML
authentication, no mapping yet, and the same username, and connects the two. This works
for every identity provider in the [provider guides](providers/README.md), the username is
marked for mapping by default. Site administrators are never mapped automatically.

**Import the account IDs.** When the export from step 1 has the permanent account ID, use
**Import user mappings** on the **Mapped users** tab. Upload the file or paste the data,
say which column holds the identity provider account ID and which one the username, email
or ID number of the user, check the preview and import. Nothing depends on matching names
then, the mappings are in place before anyone logs in.

The account ID is what the identity provider sends as the **User ID attribute**:

| Identity provider | Account ID | Where to get it |
|---|---|---|
| Microsoft Entra ID | object ID | **Users > Download users** in the Entra admin center |
| Google Workspace | primary email address | **Users > Download users** in the Admin console |
| Active Directory Federation Services | security identifier (SID) of the account | `Get-ADUser` in PowerShell |
| Okta, Zitadel, Authgear, WSO2 Identity Server, Casdoor | user ID | the user pages of the console, or the user API |
| authentik | `uid`, a hash of the user | the users API |
| Shibboleth, Apereo CAS, LemonLDAP::NG, SimpleSAMLphp | `subject-id`, built from a directory attribute | the directory behind the server, ask its administrator |
| Keycloak | an identifier Keycloak makes for each service provider | not exported, match on the username |

## Good to know

- **Later arrivals.** Keep **Create user accounts automatically** on as well, then people
  who were not uploaded still get an account at their first login, they only miss the
  prepared enrolments.
- **Renamed users.** Automatic mapping happens once. After that the account follows the
  permanent account ID, renaming the user at the identity provider changes nothing.
- **Tenants.** For an identity provider of a tenant the accounts must be members of that
  tenant.
- **A login that fails** says why, for example when two accounts have the same username.
