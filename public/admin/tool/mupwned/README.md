# Compromised passwords blocking plugin for Moodle™ LMS

[![MDL Shield](https://img.shields.io/endpoint?url=https%3A%2F%2Fmdlshield.com%2Fapi%2Fbadge%2Ftool_mupwned)](https://mdlshield.com/plugins/tool_mupwned) ![Moodle Plugin CI](https://github.com/mutms/moodle-tool_mupwned/actions/workflows/moodle-ci.yml/badge.svg) [![camp](https://camp-registry.org/badge/tool_mupwned.svg)](https://camp-registry.org/plugin/tool_mupwned.html)

Blocks passwords that appeared in known data breaches, using the Have I Been Pwned service.
Part of the [MuTMS suite](https://github.com/mutms) of open source plugins for Moodle™ LMS.

Checks passwords against the [Have I Been Pwned](https://haveibeenpwned.com) database of known
breaches when passwords are created, updated, or optionally on every login. Uses the k-Anonymity
API — only the first 5 characters of the SHA-1 hash of the password are sent to
`api.pwnedpasswords.com`. Users with a compromised password are blocked until they reset it.

## Features

* Checks passwords on creation and update
* Optional check on every login
* k-Anonymity API — no full password ever leaves Moodle
* Blocks access until a compromised password is replaced
* Optional expiration of web service and mobile app tokens of blocked users
* Status check of Have I Been Pwned API access

## Configuration

1. Install the plugin
2. Log in as admin — ensure you can reset your administrator password via email if needed
3. Enable the Password policy setting and review password requirements
4. Go to Site administration / Plugins / Authentication / Compromised password blocking
5. Enable Detect compromised passwords
6. Use Test API access to verify the server can access the Have I Been Pwned API
7. Optionally enable the Check password on login setting to block logins with compromised passwords

If anything goes wrong, passwords can be reset from the CLI via `/admin/cli/reset_password.php`.

## Notes

* Passwords are accepted without verification if the API is not accessible, the problem is reported
  in the System status report
* Enrolment keys are checked too, compromised keys are rejected
* Require password reset: users whose login password is compromised cannot log in until they reset
  their password via email, all their sessions are terminated
* Expire web service and mobile tokens: tokens of blocked users stop working, they need to log in
  to the mobile app again

## Requirements

> This plugin is included in the [MuTMS distribution](https://github.com/mutms/mutms) —
> no manual installation needed if you use the distribution.

No other plugins are required.

## Documentation

See [online documentation](https://docs.mutms.org/mupwned/) for more information.

## AI disclosure

Parts of this plugin were written with the help of Claude (Anthropic). A human
maintainer reviewed, corrected and accepted everything before it was committed.
The design decisions and the final code are the maintainer's own.

---

> MuTMS is an independent open-source project, not affiliated with Moodle HQ.
