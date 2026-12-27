# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_muprog/compare/v5.0.12.03...v5.3.2.01) - 2026-12-XX

### Added

- cohort usage in programs is listed in advanced cohort management
- programs may be created as drafts, users cannot be allocated until the program is released
- CLI script for duplication of programs with courses
- weekly reminder notification for programs
- configurable time before due date in "Program due date soon" notification, the default is 3 days
- configurable time before end date in "Program end date soon" notification, the default is 3 days
- "Last warning before program end" notification with configurable time before end date, the default is 1 day
- program start, due and end events are listed in the timeline block (requires Moodle with MDL-90631 fix)

### Changed

- _tool_muprog_update_program_allocation_ web service requires _tool/muprog:manageallocation_ capability instead of _tool/muprog:admin_, the same as the allocation update page
- My programs and My programs overview blocks are not required any more,
  the blocks depend on this plugin instead
- users are allocated manually in a users picker panel with identity columns and paging instead of an autocomplete
- program catalogue was replaced by Universal catalogue plugin, public programs are migrated
  to active catalogue sections, programs visible to cohorts are migrated to draft sections
- catalogue access is controlled by _tool/mucatalog:browse_ capability,
  _tool/muprog:viewcatalogue_ capability was removed
- program completion certificates are issued shortly after completion instead of waiting for the hourly cron
- _publicaccess_ and _cohortids_ were removed from _tool_muprog_get_programs_ web service
- _publicaccess_ was removed from program export, it is ignored in program upload
- program management list, program users, approval requests and user programs use the Advanced report builder:
  general search, filter chips, saved filters, configurable columns and filters; only programs the user may view
  in their own category are listed
- migration to new forms library
- program scheduling delays are entered as intervals with a single time unit
- cohort names link to cohort management, the advanced cohort management page is used when installed
- allocation and completion evidence uploads are wizards that accept pasted data and show a dry run,
  rows with problems block the upload unless they are skipped

### Security

- low severity missing capability checks in program content management
- low severity missing access checks in program upload
- low severity privacy export of program data contained information about other users
- medium severity XSS in program approval notifications
- low severity XSS in program import confirmations
- low severity information disclosure in user program page
- low severity tenant isolation issue in program cohort allocation

### Fixed

- program course groups were not deleted when program content was fixed for a single program
- external database sync requests were dropped while another sync was running
- updating of orphaned program items and adding of items to orphaned sets failed with a fatal error
- cohort allocation sync failed when cohorts contained unconfirmed or deleted users
- allocation window was ignored when allocating users after completion of another program and in external database sync, the window end time was inclusive in manual, self and approval allocations
- self allocation status counted only self-allocated users, the user limit applies to all program allocations
- manual reset kept the program certificate, a new certificate was not issued after the next completion
- custom field names were not formatted in program and allocation details
- supervisor copies of notifications linked to the supervisor's own program page, deallocation links used the capabilities of the acting user
- program certificate page redirected to a missing page when certificates were not available
- fractional credits were truncated in program progress
- allocations count in program management linked to allocation settings instead of program users
- use of _tool/muprog:deallocate_ capability when deleting program allocations
- program notifications and Catalogue visibility tables use the same styling as other management tables
- custom field data context not updated when moving programs
- editing of self allocation settings always enabled sign-ups
- pending external database synchronisation check was inverted
- external database allocation failed in tenant programs and when the query returned an invalid user id
- minimum prerequisites and minimum points of sets were not validated
- editing of set and attendance names could damage multilang names
- evidence upload accepted a missing completion date column
- manual allocation and evidence upload did not detect user column used also as another column
- allocation import date errors were not displayed
- program certificate expiry allowed a zero relative expiry
- program upload failed when $CFG->CSV_DELIMITER was set
- allocation custom field data was not deleted together with allocations, attendance was not deleted together with users
- relative program due and end dates were calculated from allocation date instead of program start date
- privacy provider did not process approval requests, allocation custom fields and favourite programs, deletion sent deallocation notifications
- program content move page could show item names from other programs
- approval of allocation requests did not check request and program status
- program notification import accepted programs from other tenants
- dates of self-allocations could be updated in archived programs and archived allocations
- manual allocation web service allocated users outside of the allocation window and accepted invalid users
