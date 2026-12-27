# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_mucertify/compare/v5.0.12.03...v5.3.2.01) - 2026-12-XX

### Added

- cohort usage in certifications is listed in advanced cohort management
- certification setting that blocks reuse of programs in periods, with notification of blocked recertification
- certification_trait with certification search helpers for autocomplete sources

### Changed

- removed unused language strings and upload helpers, fixed documentation and string typos
- My programs, My programs overview and My certifications blocks are not required any more,
  the blocks depend on this plugin instead
- users are assigned manually in a users picker panel with identity columns and paging instead of an autocomplete
- certification catalogue was replaced by Universal catalogue plugin, public certifications are migrated
  to active catalogue sections, certifications visible to cohorts are migrated to draft sections
- catalogue access is controlled by _tool/mucatalog:browse_ capability,
  _tool/mucertify:viewcatalogue_ capability was removed
- _publicaccess_ and _cohortids_ were removed from _tool_mucertify_get_certifications_ web service
- migration to new forms library
- certification settings delays are entered as intervals with a single time unit
- cohort names link to cohort management, the advanced cohort management page is used when installed
- assignment and history uploads are wizards that accept pasted data and show a dry run,
  rows with problems block the upload unless they are skipped
- reports have an always visible filter bar, the standard filters form is available as Advanced filtering
- certification certificates are issued shortly after certification instead of waiting for the next cron run
- recertification periods are created separately for each certification, problems in one certification
  do not stop recertifications in other certifications

### Security

- medium severity XSS in certification approval notifications
- low severity tenant isolation issue in certification cohort assignment

### Fixed

- viewing of user assignment could create duplicate recertification periods when running concurrently with cron,
  recertification periods are created in cron only
- cohort assignment sync did not trigger assignment archived and restored events
- program completion certified only one period when the program was used in more certification periods
- certificate cron updated all certification periods without a certificate on each run
- deleting of certification assignments did not remove program allocations until the next cron run
- adding of certification periods failed for users with _tool/mucertify:admin_ capability only
  and was possible in archived certifications and assignments
- certification history upload imported periods into archived assignments
- manual assignment of cohort members failed on unconfirmed users
- manual assignment upload accepted dates that do not make sense together or with certification settings
- approval of assignment requests did not check rejected requests, archived certifications,
  invalid users and tenant restrictions
- approval source did not override get_assigner(), the method was misnamed as get_allocator()
- self assignment, approval requests and cohort sync assigned users to certifications without a program,
  the first certification period was never created for them
- notifications were sent from inside database transactions when assigning users, approving requests
  and creating recertification periods
- privacy provider did not export or delete approval requests and assignment custom fields,
  some assignment and period fields were not exported and data deletion sent unassignment notifications
- manual assignment upload allowed temporary certification dates without the _tool/mucertify:admin_ capability
- cohort assignment sync failed when cohorts contained unconfirmed or deleted users
- self assignment status counted only self-assigned users, the user limit applies to all certification assignments
- custom field names were not formatted in certification and assignment details
- supervisor copies of notifications linked to the supervisor's own certification page, unassignment notifications did not link to certification management
- certification certificate page redirected to a missing page when certificates were not available
- assignment custom field data was not deleted together with assignments, certification data was not deleted together with users
- certification notifications and Catalogue visibility tables use the same styling as other management tables
- custom field data context not updated when moving certifications
- editing of self assignment settings always enabled sign-ups
- window due date was optional in manual assignment even if window end or expiration depended on it
- manual assignment upload did not detect user column used also as a date column
