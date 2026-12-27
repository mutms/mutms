# Change log

Plugin versioning is derived from Moodle releases, it does not comply with the semantic versioning standard.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## [v5.3.2.01](https://github.com/mutms/moodle-tool_mulib/compare/v5.0.12.02...v5.3.2.01) - 2026-12-XX

### Added

- mutask framework of claimed task runs with queue and history, replacing Moodle locks and bespoke adhoc tasks in MuTMS plugins, see docs/mutask.md
- file_util::validate_zip() checking unpacked size and number of files of uploaded zip archives before extraction
- Behat step "I use :realusername to log in as :username" using Incognito log-in-as from tool_muloginas if available
- Behat step "I make camp screenshot :image for :plugin plugin" updating camp registry screenshots when MUTMS_CAMP_SCREENSHOTS environment variable is set
- sql::rename_params() for APIs that accept only their own parameter names, for example report builder base conditions
- sql::for_db() selecting MariaDB/MySQL or PostgreSQL (all other databases) variant of SQL fragment, optionally for an external database
- mulib::is_mutms_plugin() and mulib::MUTMS_PLUGINS list of all MuTMS plugin components
- Cache of custom profile field values with references of persistent usage, moved from tool_mucohort
- reportbuilder_util::is_downloading() helper for report builder reports
- import_util for parsing of uploaded or pasted CSV data with automatic delimiter detection
- mulib::is_mucohort_available() and cohort_util with links to cohort management
- mulib::uuid7() generator of time ordered UUIDs
- mulib::json_encode() for consistent encoding of stored JSON data
- course_trait with course search helpers for autocomplete sources
- mulib::TRANSLATIONS list of languages shipped by all MuTMS plugins, with a test for missing strings and docs/translations.md
- expandable_text, descriptions collapsed to one line of text that expand to the full text
- date panel: calendar with hour and minute lists over the right half of the screen for datetime and
  datetimerange elements and date inputs; date code moved
  to `local\date_util` and `tool_mulib/date/*`, endpoints `/date/datetime` and `/date/datetimerange`
- recently used dates and ranges of the browser tab in the date panel, click selects, double click applies
- tool_mulib\picker: picker panels over the right half of the screen independent of forms, families with sources in
  `<component>\picker\<family>`, used by muform elements and reports
- picker and pickermany muform elements, pills with a family panel over the right half of the screen
- muform wizards: wizardbuttons sticky bar (Back, progress, other buttons), stepper steps submit the stage
  with Back or Continue instead of asking about unsaved changes, stage descriptions, drafts saved from any stage
- radiocards and checkboxcards: up to three columns by element width (set_max_columns() 1 to 3, default 3),
  set_icons() with Font Awesome or pix icons and the check box or radio in the top right corner
- Behat diagnostic steps for AI agents and developers: screenshots, page content and element layout and style dumps
- userpicker and userpickermany muform elements, users picked in a panel with identity columns and paging
- get_current_userids() hook of users picker sources for current values that stay valid whatever the candidate and tenant rules say
- picker\filter, picker\filter_set and the picker/filters component: filters of picker panels with default values and pinned filters,
  filter pills, reusable in all picker families
- filters of the users picker panel, suspended users are hidden by the default value of the pinned "Active" filter
- cohortpicker and cohortpickermany muform elements, cohorts picked in a panel with the tree of course categories
- get_restriction_sql() hook of cohort picker sources for extra conditions of cohorts that may be picked
- are_allowed() of picker sources for checking of values in form validation
- filter::autocomplete() picker filters with values searched in autocomplete sources, "Cohort" filter of the users picker panel
- cohort_util::get_view_members_sql() and cohort_util::can_view_members() for cohorts whose members the user may list,
  member_cohorts autocomplete source
- one autocomplete source base and namespace muform\autocomplete for both autocomplete elements, label_value() and validate_value() hooks
- mudb::insert_record_if_missing() for concurrent inserts into tables with unique index, safe inside transactions
- notification type hooks add_update_form_elements(), prepare_update_form_data(), normalise_aux_data() and get_aux_details()
  for type specific settings stored in notification aux fields, aux data of types without support is discarded
- dropdown::set_align_start() opening the menu to the right of the button, for buttons near the left edge of the page
- options::set_disabled() for options shown but not selectable, rendered disabled and rejected when submitted by checkboxes
- element::set_reload_on_change() reloading the form in browser when the value changes, for definitions built from submitted values
- set_min_column_width() of radiocards and checkboxcards for two columns of short cards in small dialogs too
- user_util with account status rules (suspendable, unsuspendable) and suspend() / unsuspend() helpers
- mudb::sql_cast_char2int() casting text to 64-bit integer, use instead of $DB->sql_cast_char2int() which is 32-bit in PostgreSQL

### Changed

- external database servers and queries are plain tables instead of report builder system reports
- muform text inputs are medium width by default instead of the browser default size, URLs stay full width
- remove mulib::clean_string(), standard clean_string() is used instead
- remove duplicate mulib::upsert_record(), use mudb::upsert_record() instead
- mudb::upsert_record_pgsql() is protected, use mudb::upsert_record()
- new forms library
- new integration of vendor/ plugin dependencies
- opis/json-schema upgraded to 2.6.2, vendor/ dependencies installed with Composer 2.11.2
- cohort_util::get_use_sql() and cohort_util::can_use() decide which cohorts may be selected in MuTMS plugins: visible cohorts,
  cohorts with moodle/cohort:view capability and advanced cohorts with an access record that allows using of the cohort;
  they replace search_util::is_cohort_visible()

### Fixed

- special characters in notification subjects were escaped twice
- entity_details replaces empty values with a non-breaking space to keep the row height
- notifications table uses the same striped, hover and bordered styling as other management tables
- caching of datetime custom profile fields failed in PostgreSQL for dates after 2038
- training credits custom field element allows values up to 1000 only
