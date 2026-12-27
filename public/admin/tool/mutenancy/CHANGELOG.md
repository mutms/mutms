# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_mutenancy/compare/v5.0.12.03...v5.3.2.01) - 2026-12-XX

### Added

- tenant cohorts are described and cohort usage in tenants is listed in advanced cohort management
- Cohort management of tenant category in Tenant management primary menu

### Changed

- explanation of tenant separation when moving users
- tenant managers and associated users are selected in a users picker panel with identity columns and paging instead of an autocomplete
- migration to new forms library
- tenant switching searches tenants instead of listing all of them
- cohort names link to cohort management, the advanced cohort management page is used when installed
- tenants and tenant users use the Advanced report builder: general search, filter chips, saved filters,
  configurable columns and filters
- tool_mucohort plugin is required, standard cohort pages are replaced by advanced cohort management
  when multi-tenancy is activated and during upgrade of sites with active multi-tenancy

### Fixed

- _tool_mutenancy_allocate_user_ web service received user id and tenant id swapped
- wrong page and return URLs of authentication and appearance forms
- theme caches were not reset when appearance overrides were removed
- installation into existing Moodle sites failed because of the removed _moodlenetprofile_ user field (reported by Sam)

### Security

- low severity XSS via tenant brand colour, affects only sites that created new roles with _tool/mutenancy:configappearance_ capability and assigned them to untrusted users; for future use the capability is now marked with XSS risk (reported by Gabriel Schmidt)
