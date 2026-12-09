# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.2.6.02](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.6.01...v5.2.6.02) - 2026-12-09

### Changed

- explanation of tenant separation when moving users

### Fixed

- installation into existing Moodle sites failed because of the removed _moodlenetprofile_ user field (reported by Sam)

### Security

- low severity XSS via tenant brand colour, affects only sites that created new roles with _tool/mutenancy:configappearance_ capability and assigned them to untrusted users; for future use the capability is now marked with XSS risk (reported by Gabriel Schmidt)

## [v5.2.6.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.5.01...v5.2.6.01) - 2026-12-04

- Compatible with Moodle 5.2.6

## [v5.2.5.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.4.01...v5.2.5.01) - 2026-11-12

### Added

- Compatible with Moodle 5.2.5
- Czech translation and AI-produced previews of German, French, Italian, Portuguese and Spanish translations

### Fixed

- _tool_mutenancy_allocate_user_ web service received user id and tenant id swapped

## [v5.2.4.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.3.03...v5.2.4.01) - 2026-10-04

- Compatible with Moodle 5.2.4

## [v5.2.3.03](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.3.02...v5.2.3.03) - 2026-09-19

- version pinned to 20260922xx

## [v5.2.3.02](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.3.01...v5.2.3.02) - 2026-09-18

### Added

- CAMP registry support

### Changed

- Security only fixes for Moodle 4.5 – 5.2, version pinned to 2026091852.xx

## [v5.2.3.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.2.01...v5.2.3.01) - 2026-09-13

- Compatible with Moodle 5.2.3

## [v5.2.2.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.1.01...v5.2.2.01) - 2026-06-05

- Compatible with Moodle 5.2.2

## [v5.2.1.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.0.01...v5.2.1.01) - 2026-06-05

- Compatible with Moodle 5.2.1

## [v5.2.0.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.2.0.01...MOODLE_502_STABLE)

- Initial release for Moodle 5.2.0
