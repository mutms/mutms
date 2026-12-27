<?php
// This file is part of MuTMS suite of plugins for Moodle™ LMS.
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <https://www.gnu.org/licenses/>.

// phpcs:disable moodle.Files.BoilerplateComment.CommentEndedTooSoon

/**
 * Additional tools library language strings.
 *
 * @package     tool_mulib
 * @copyright   2025 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['environment_sqlsrv_incompatible'] = 'MS SQL Server is not compatible with MuTMS plugins.';
$string['environment_windows_unsupported'] = 'MS Windows is not supported as web server for use with MuTMS plugins.';
$string['extdb'] = 'External databases';
$string['extdb_exception'] = 'Error communicating with external database';
$string['extdb_queries'] = 'External database queries';
$string['extdb_query'] = 'External database query';
$string['extdb_query_check'] = 'Check query';
$string['extdb_query_create'] = 'Add query';
$string['extdb_query_delete'] = 'Delete query';
$string['extdb_query_sqlquery'] = 'SQL query';
$string['extdb_query_status'] = 'Query status';
$string['extdb_query_type'] = 'Query type';
$string['extdb_query_update'] = 'Update query';
$string['extdb_server'] = 'External database server';
$string['extdb_server_check'] = 'Check connection';
$string['extdb_server_create'] = 'Add server';
$string['extdb_server_dboptions'] = 'PDO options (JSON)';
$string['extdb_server_dboptions_help'] = 'Optionally provide additional PDO database driver connections options in JSON format, use numbers instead of PHP constants.';
$string['extdb_server_dbpass'] = 'Database password';
$string['extdb_server_dbpass_change'] = 'Use different password';
$string['extdb_server_dbuser'] = 'Database user';
$string['extdb_server_delete'] = 'Delete server';
$string['extdb_server_dsn'] = 'PDO DSN';
$string['extdb_server_dsn_help'] = 'Data Source Name (DSN) defines a connection to database server, see [PHP PDO extension documentation](https://www.php.net/manual/en/pdo.connections.php) for detailed information.';
$string['extdb_server_extensions'] = 'Available PDO extensions: {$a}';
$string['extdb_server_status'] = 'Connection status';
$string['extdb_server_update'] = 'Update server';
$string['extdb_servers'] = 'External database servers';
$string['file_zip_invalid'] = 'The file is not a valid zip archive.';
$string['file_zip_toolarge'] = 'The zip archive takes more than {$a} once unpacked.';
$string['file_zip_toomanyfiles'] = 'The zip archive contains more than {$a} files.';
$string['filterbar_add'] = 'Add filter';
$string['filterbar_any'] = 'Any';
$string['filterbar_remove'] = 'Remove filter';
$string['filterbar_resetall'] = 'Reset filters';
$string['filterbar_resetdefault'] = 'Reset to default';
$string['import_delimiter'] = 'CSV delimiter';
$string['import_delimiter_auto'] = 'Detect automatically';
$string['import_encoding'] = 'Encoding';
$string['import_error_empty'] = 'No usable rows were found.';
$string['import_error_parse'] = 'The data cannot be read: {$a}';
$string['import_error_source'] = 'Paste the data or upload a file.';
$string['import_file'] = 'Source file';
$string['import_file_or'] = 'Or upload a file';
$string['import_paste'] = 'Paste data';
$string['import_paste_or'] = 'Or paste CSV data';
$string['import_source_locked'] = '{$a} rows were read. Use Start again to read different data.';
$string['lang_settings'] = 'MuTMS translations';
$string['lang_string_a'] = '{$a}';
$string['muform_apply'] = 'Apply';
$string['muform_back'] = 'Back';
$string['muform_clear'] = 'Clear';
$string['muform_clearselection'] = 'Clear selection';
$string['muform_clearvalue'] = 'Clear current value';
$string['muform_close'] = 'Close dialog';
$string['muform_cohortpicker_overflow'] = 'More than {$a} cohorts found, search to narrow them down.';
$string['muform_cohortpicker_title'] = 'Select cohort';
$string['muform_cohortpicker_title_multiple'] = 'Select cohorts';
$string['muform_collapsibleerrors'] = 'Contains errors';
$string['muform_continue'] = 'Continue';
$string['muform_datetimeformat'] = 'Y-m-d H:i';
$string['muform_datetimeinvalid'] = 'Invalid date and time';
$string['muform_datetimerangeends'] = '{$a->duration}, ends {$a->end}';
$string['muform_datetimerangeinvalid'] = 'Invalid date and time range';
$string['muform_datetimerangetoolong'] = 'The maximum duration is {$a}';
$string['muform_days'] = 'days';
$string['muform_duration'] = 'Duration';
$string['muform_editorformat'] = 'Text format';
$string['muform_hide'] = 'Hide';
$string['muform_hour'] = 'Hour';
$string['muform_hours'] = 'hours';
$string['muform_loading'] = 'Loading form';
$string['muform_minute'] = 'Minute';
$string['muform_minutes'] = 'minutes';
$string['muform_monthnext'] = 'Next month';
$string['muform_monthprev'] = 'Previous month';
$string['muform_months'] = 'months';
$string['muform_more'] = 'More';
$string['muform_nofiles'] = 'No files';
$string['muform_noresults'] = 'No results';
$string['muform_nosubdirs'] = 'Subfolders are not allowed';
$string['muform_notset'] = 'Not set';
$string['muform_numhour'] = '{$a} hour';
$string['muform_numminute'] = '{$a} minute';
$string['muform_numsecond'] = '{$a} second';
$string['muform_pickdatetime'] = 'Choose date and time';
$string['muform_pickdatetimerange'] = 'Choose date and time range';
$string['muform_picker_add'] = 'Add';
$string['muform_picker_change'] = 'Change';
$string['muform_picker_remove'] = 'Remove';
$string['muform_picker_select'] = 'Select';
$string['muform_rangeend'] = 'End';
$string['muform_rangestart'] = 'Start';
$string['muform_recent'] = 'Recently used';
$string['muform_remove'] = 'Remove {$a}';
$string['muform_savedraft'] = 'Save draft';
$string['muform_search'] = 'Search...';
$string['muform_searching'] = 'Searching...';
$string['muform_seconds'] = 'seconds';
$string['muform_show'] = 'Show';
$string['muform_stepprogress'] = 'Step {$a->number} of {$a->total}';
$string['muform_steps'] = 'Steps';
$string['muform_stepskipped'] = 'skipped';
$string['muform_tagnotstandard'] = 'Only standard tags can be used';
$string['muform_timezone'] = 'Time zone: {$a}';
$string['muform_today'] = 'Today';
$string['muform_toomanyfiles'] = 'Maximum number of files is {$a}';
$string['muform_toomanyresults'] = 'Too many results, keep typing';
$string['muform_typenewvalue'] = 'Type new value...';
$string['muform_unsafehtml'] = 'Unsafe HTML allowed, content is saved without cleaning';
$string['muform_userpicker_addselected'] = 'Add selected ({$a})';
$string['muform_userpicker_close'] = 'Close';
$string['muform_userpicker_filter_active'] = 'Active';
$string['muform_userpicker_found'] = 'Found: {$a}';
$string['muform_userpicker_name'] = 'Name';
$string['muform_userpicker_next'] = 'Next page';
$string['muform_userpicker_page'] = 'Page {$a}';
$string['muform_userpicker_previous'] = 'Previous page';
$string['muform_userpicker_selectall'] = 'Select all listed users';
$string['muform_userpicker_selectrow'] = 'Select';
$string['muform_userpicker_title'] = 'Select user';
$string['muform_userpicker_title_multiple'] = 'Select users';
$string['muform_usersuspended'] = 'Suspended user';
$string['muform_weeks'] = 'weeks';
$string['muform_wizard_cancelconfirm'] = 'All entered data will be discarded.';
$string['muform_wizard_draftincomplete'] = 'Complete this step to save the draft.';
$string['muform_wizard_expired'] = 'This wizard is no longer available, it was finished or cancelled.';
$string['muform_wizard_reset'] = 'Start again';
$string['muform_wizard_resetconfirm'] = 'All entered data will be discarded and the wizard starts again from the beginning.';
$string['muform_wizard_unavailable'] = 'The wizard cannot be used now.';
$string['muform_yearnext'] = 'Next year';
$string['muform_yearprev'] = 'Previous year';
$string['muform_years'] = 'years';
$string['mulib:mutaskview'] = 'View advanced task queue';
$string['mulib:useextdb'] = 'Use external queries';
$string['mutask'] = 'Advanced tasks';
$string['mutaskerrorlog'] = 'Log task runs to PHP error log';
$string['mutaskerrorlog_desc'] = 'Debugging aid: the start and end of each advanced task run are written to the PHP error log together with the run claim. This helps to find fatal errors of tasks without user interface, the claim of a failed run is stored in the task queue. Not intended for normal operation.';
$string['mutaskmaxtime'] = 'Maximum dequeue time';
$string['mutaskmaxtime_desc'] = 'Moodle cron tasks processing advanced tasks do not start new tasks after this time, it limits how long one cron runner is occupied. Keep it below the interval of the scheduled task "Sweep advanced task queue".';
$string['mutaskretention'] = 'Retention of executed tasks';
$string['mutaskretention_desc'] = 'Queue entries of executed tasks are deleted after this period. The latest successful run of each task item is always kept.';
$string['mutaskskippedretention'] = 'Retention of skipped tasks';
$string['mutaskskippedretention_desc'] = 'Queue entries that were cancelled or covered by another run are deleted after this period.';
$string['notification'] = 'Notification';
$string['notification_body'] = 'Message';
$string['notification_cc_supervisor'] = 'Send copy to supervisor';
$string['notification_create'] = 'Add notification';
$string['notification_custom'] = 'Customised';
$string['notification_delete'] = 'Delete notification';
$string['notification_delete_confirm'] = 'If notification instance is deleted and then added again later, users may be notified repeatedly.';
$string['notification_enabled'] = 'Enabled';
$string['notification_extramenu'] = 'Notification actions';
$string['notification_import'] = 'Import notifications';
$string['notification_import_from'] = 'Import from';
$string['notification_instance'] = 'Notification for';
$string['notification_subject'] = 'Subject';
$string['notification_type'] = 'Notification type';
$string['notification_types'] = 'Notification types';
$string['notification_update'] = 'Update notification';
$string['notification_view'] = 'Notification details';
$string['notifications'] = 'Notifications';
$string['notset'] = 'Not set';
$string['pluginname'] = 'Additional tools library';
$string['privacy:metadata:fieldid'] = 'Profile field';
$string['privacy:metadata:jsondata'] = 'Temporary data entered into a multi-page form';
$string['privacy:metadata:notificationid'] = 'Notification id';
$string['privacy:metadata:profilefieldvalue'] = 'Cached value of custom profile field';
$string['privacy:metadata:timecreated'] = 'Time created';
$string['privacy:metadata:timenotified'] = 'Time user notified';
$string['privacy:metadata:tool_mulib_muform_wizard:tableexplanation'] = 'Temporary state of multi-page forms, deleted when finished, cancelled or after one day';
$string['privacy:metadata:tool_mulib_mutask_queue:tableexplanation'] = 'Queue of advanced tasks, the user who requested each task is recorded for auditing';
$string['privacy:metadata:tool_mulib_notification_user:tableexplanation'] = 'Tracked user notifications';
$string['privacy:metadata:tool_mulib_profilefield:tableexplanation'] = 'Cache of custom user profile field values';
$string['privacy:metadata:usercreated'] = 'User who requested the task';
$string['privacy:metadata:userid'] = 'User';
$string['profilefieldlifetime'] = 'Full refresh interval';
$string['profilefieldlifetime_desc'] = 'Cached values are updated automatically when users or profile fields change. All values are also refreshed periodically to include changes made without events, such as direct database writes by some authentication plugins.';
$string['profilefields'] = 'Cached profile fields';
$string['profilefields_cache'] = 'Cache field';
$string['profilefields_desc'] = 'Values of custom profile fields are cached for fast filtering, sorting and searching in MuTMS plugins. All supported fields are cached by default, fields used by plugins or shown as user identity cannot be removed from cache.';
$string['profilefields_none'] = 'No custom profile fields are defined.';
$string['profilefields_status_notcached'] = 'Not cached';
$string['profilefields_status_populating'] = 'Being prepared';
$string['profilefields_status_ready'] = 'Ready, refreshed {$a}';
$string['profilefields_status_unsupported'] = 'Unsupported type';
$string['profilefields_type'] = 'Type';
$string['profilefields_uncache'] = 'Stop caching';
$string['profilefields_usage'] = 'Usage';
$string['profilefields_usage_identity'] = 'User identity';
$string['profilefields_usage_reference'] = '{$a->component} ({$a->area}): {$a->items}';
$string['purgedownloadedlang'] = 'Use translations shipped with MuTMS';
$string['purgedownloadedlang_desc'] = 'Translations shipped with MuTMS plugins are reviewed together with the code. If enabled, MuTMS strings are deleted from downloaded language packs, because they would override the shipped translations. Use language customisation to change individual strings.';
$string['task_context_map_cron'] = 'Context map cron';
$string['task_lang_cleanup'] = 'Purge downloaded translations conflicting with official MuTMS translations';
$string['task_mutask_cleanup'] = 'Advanced task queue cleanup';
$string['task_mutask_process_asap'] = 'Process advanced task queue';
$string['task_mutask_sweep'] = 'Sweep advanced task queue';
$string['task_profilefield_cron'] = 'Profile field cache maintenance';
$string['toomanyrecords'] = 'Too many records found';
$string['webuiscope_description'] = 'Endpoints of the MuTMS web user interface. They are available only in the web browser and cannot be granted to access tokens.';
$string['webuiscope_summary'] = 'Web user interface endpoints';
