# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_mutrain/compare/v5.0.12.02...v5.3.2.01) - 2026-12-XX

### Changed

- migration to new forms library
- credit frameworks, user credits and user completions use the Advanced report builder:
  general search, filter chips, saved filters, configurable columns and filters; only frameworks the user may view
  in their own category are listed
- credits are recalculated by advanced tasks (tool_mulib mutask) instead of inline syncs and locks, framework
  changes no longer recalculate credits in the web request

### Fixed

- credit recalculation failed for all frameworks when total credits of any user exceeded the database limit,
  obtained credits are now capped at 99999 and required credits cannot exceed 99999
- credits were out of date until the next cron after changes of credit values, deletion of training fields,
  course reset, program move or deletion of courses, programs and allocations
