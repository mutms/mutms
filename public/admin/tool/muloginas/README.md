# Log-in-as via Incognito window plugin for Moodle™ LMS

[![MDL Shield](https://img.shields.io/endpoint?url=https%3A%2F%2Fmdlshield.com%2Fapi%2Fbadge%2Ftool_muloginas)](https://mdlshield.com/plugins/tool_muloginas) ![Moodle Plugin CI](https://github.com/mutms/moodle-tool_muloginas/actions/workflows/moodle-ci.yml/badge.svg) [![camp](https://camp-registry.org/badge/tool_muloginas.svg)](https://camp-registry.org/plugin/tool_muloginas.html)

Enhances the standard Moodle™ LMS "Log in as" feature — fully open source under GPL 3.0, with no
restrictions on commercial use. Part of the [MuTMS suite](https://github.com/mutms).

Instead of switching users within the same browser session, this plugin adds an option to open the
"Log in as" session in a new Incognito window — keeping the admin session active in the main window
and avoiding the need to log back in afterwards.

## Features

* "Log in as" opens in a new Incognito window — no repeated logins for administrators
* Admin session remains active in the main window in parallel
* Incognito mode isolates the "Log in as" session from normal LMS use
* Unlike standard Moodle™ LMS, users can be notified when somebody logs in as them

## Permissions

* `tool/muloginas:loginas` allows log in as any user except site admins when granted at system level
* Users cannot log in as users with dangerous system level permissions that they do not have themselves,
  such as site configuration, role management or editing of user accounts
* Individual users can be protected by prohibiting the capability in their user context,
  for example for the Manager role; this does not apply to site admins

> **Tip:** Remove the standard `moodle/user:loginas` capability from all roles to improve security,
> especially when notifications are enabled — otherwise users with that capability can still use
> the standard "Log in as" without notifying the target user or respecting the protection of individual users.

## Multi-tenancy

* The capability can be added to the Tenant manager role to allow log in as members of their tenant,
  it is not granted to tenant managers by default
* Users with the capability below system level can log in as members of tenants only, never as global users
* Tenant members can log in as members of their own tenant only

## Known limitations

* In Safari, "Open in New Private Window" is only available when already in a private window
* In Chrome and Edge, Incognito windows share a single session — only one "Log in as" session can be active at a time
* Course-level "Log in as" is not supported
* The generated link expires after fifteen seconds, which may be an accessibility concern
* Mobile and tablet browsers may not be fully supported

## Requirements

> This plugin is included in the [MuTMS distribution](https://github.com/mutms/mutms) —
> no manual installation needed if you use the distribution.

Required plugins:

* [Additional tools library plugin](https://github.com/mutms/moodle-tool_mulib)

## Documentation

See [online documentation](https://docs.mutms.org/muloginas/) for more information.

## AI disclosure

Parts of this plugin were written with the help of Claude (Anthropic). A human
maintainer reviewed, corrected and accepted everything before it was committed.
The design decisions and the final code are the maintainer's own.

---

> MuTMS is an independent open-source project, not affiliated with Moodle HQ.
