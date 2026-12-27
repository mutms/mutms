# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_muloginas/compare/v5.0.12.02...v5.3.2.01) - 2026-12-XX

### Added

- Optional notification of target users when somebody logs in as them, disabled by default
- `TOOL_MULOGINAS_UNSAFE_SSO_SHARING` config.php constant for developers allows using log-in-as links
  in different browsers or on different computers

### Changed

- tool_mulib plugin is required
- `tool/muloginas:loginas` capability is now defined in user context, it can be added to Tenant manager role
  to allow log in as members of their tenant (not granted by default)
- Users with the capability below system level can log in as tenant members only, never as global users
- Log in as is not allowed if the target user has dangerous system level permissions that the real user does not have

### Fixed

- log out from Incognito window did not terminate the log-in-as session, regression caused by MDL-84662 in Moodle 5.3.1
- Log in as popup did not open for users with backslash at the end of their name
- log-in-as tokens could be used twice by parallel requests
- cleanup task could delete records of very old log-in-as sessions without terminating them
- privacy provider did not mention short-lived log-in-as requests
