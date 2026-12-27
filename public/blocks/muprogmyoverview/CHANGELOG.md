# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-block_muprogmyoverview/compare/v5.0.12.02...v5.3.2.01) - 2026-12-XX

### Added

- Block can be added to Dashboard
- New setting _Add "My programs" menu_ controlling the primary navigation item, it is disabled on new installations and during upgrade

### Changed

- Programs plugin is required, the block is not required by the Programs plugin any more

### Fixed

- Management link was not available to users with program management access only in tenant categories
- programs starting or ending exactly at the current time were not listed in any group
- default sorting did not match the default user preference
- _block_muprogmyoverview_get_active_programs_ web service failed when _showdescription_ parameter was omitted
- favourite programs created before the move to system context could not be removed
- privacy provider did not declare all user preferences
