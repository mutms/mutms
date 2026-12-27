# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_murelation/compare/v5.0.12.02...v5.3.2.01) - 2026-12-XX

### Added

- team cohorts are described and cohort usage in frameworks and teams is listed in advanced cohort management

### Changed

- supervisors, subordinates and team members are selected in a users picker panel with identity columns and paging instead of an autocomplete
- migration to new forms library
- cohort names link to cohort management, the advanced cohort management page is used when installed
- frameworks, teams, members and subordinates use the Advanced report builder: general search, filter chips,
  saved filters, configurable columns and filters

### Fixed

- remove action was missing or failing with an error in the list of all team members of a framework
- removing of allowed tenant from a framework removed it from all other frameworks too
- adding of team members from a cohort failed when some cohort members were in other teams of the same framework
- bulk adding of subordinates did not check all framework management settings
- framework visibility setting was not applied to the list of own subordinates
- team cohort was not deleted together with the team
- supervisor could be changed to own subordinate in supervisors mode
