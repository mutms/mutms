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
 * Advanced report builder lang pack.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['allcustomfields'] = 'All custom fields';
$string['allprofilefields'] = 'All profile fields';
$string['bulknopermission'] = 'You cannot change this user account';
$string['bulksuspended'] = '{$a} user accounts suspended';
$string['bulksuspendusers'] = 'Suspend user accounts';
$string['bulkunsuspended'] = '{$a} user accounts activated';
$string['bulkunsuspendusers'] = 'Activate user accounts';
$string['cellhidden'] = 'Hidden';
$string['entity_mutask'] = 'Advanced task';
$string['entity_mutaskentry'] = 'Advanced task queue entry';
$string['entity_report'] = 'Report';
$string['entity_user'] = 'User';
$string['entityid'] = '{$a} ID';
$string['error_exportfile'] = 'Export file could not be created';
$string['error_exportnotallowed'] = 'Export is not allowed in this report';
$string['error_exportrows'] = 'Too many rows to export, one sheet may contain at most {$a} rows';
$string['error_exportrowsformat'] = 'Too many rows to export in this format, at most {$a} rows are allowed, use a spreadsheet format instead';
$string['error_reportchanged'] = 'The report was changed by somebody else, reload the page and try again';
$string['error_reportnotavailable'] = 'This report is not available on this site';
$string['export_csv'] = 'CSV';
$string['export_html'] = 'HTML table (.html)';
$string['export_ods'] = 'OpenDocument spreadsheet (.ods)';
$string['export_pdf'] = 'PDF document (.pdf)';
$string['export_sheet'] = 'Sheet';
$string['export_xlsx'] = 'Excel spreadsheet (.xlsx)';
$string['formatter_date'] = 'Date';
$string['formatter_datetime'] = 'Date and time';
$string['formatter_format'] = 'Date format';
$string['formatter_fullname'] = 'Name';
$string['formatter_link'] = 'Linked name';
$string['formatter_picturelink'] = 'Picture and name';
$string['formatter_picturelinkstatus'] = 'Picture, name and status';
$string['identityfields'] = 'User identity fields';
$string['mureport:manageownfilters'] = 'Manage own saved filters';
$string['mureport:managesystemreports'] = 'Manage system reports';
$string['mutask_claim'] = 'Claim';
$string['mutask_classname'] = 'Task class';
$string['mutask_data'] = 'Data';
$string['mutask_debug'] = 'Debug information';
$string['mutask_duration'] = 'Duration';
$string['mutask_entryid'] = 'Queue entry ID';
$string['mutask_error'] = 'Error';
$string['mutask_id'] = 'Task ID';
$string['mutask_idempotent'] = 'Idempotent';
$string['mutask_itemid'] = 'Item ID';
$string['mutask_status_executed'] = 'Executed';
$string['mutask_status_failed'] = 'Failed';
$string['mutask_status_queued'] = 'Queued';
$string['mutask_status_running'] = 'Running';
$string['mutask_status_skipped'] = 'Skipped';
$string['mutask_subitemid'] = 'Subitem ID';
$string['mutask_timeclaimexpires'] = 'Claim expires';
$string['mutask_timecreated'] = 'Time queued';
$string['mutask_timedequeued'] = 'Time dequeued';
$string['mutask_timeeffective'] = 'Effective from';
$string['mutask_timestarted'] = 'Time started';
$string['mutask_timetoignore'] = 'Ignore after';
$string['mutask_usercreated'] = 'Queued by';
$string['pluginname'] = 'Advanced report builder';
$string['privacy:metadata:field:filtersjson'] = 'Saved filter values';
$string['privacy:metadata:field:name'] = 'Name of saved filters';
$string['privacy:metadata:field:timecreated'] = 'Time created';
$string['privacy:metadata:field:timemodified'] = 'Time modified';
$string['privacy:metadata:field:userid'] = 'User';
$string['privacy:metadata:preference:pagesize'] = 'Number of rows per page in all reports';
$string['privacy:metadata:table:tool_mureport_saved_filter'] = 'Saved filters of report users';
$string['privacy:report'] = 'Report {$a}';
$string['report_addcolumn'] = 'Add column';
$string['report_checkcell'] = 'Check cell visibility';
$string['report_checkcolumn'] = 'Check column access';
$string['report_checkfilter'] = 'Check filter access';
$string['report_classname'] = 'Class';
$string['report_column'] = 'Column';
$string['report_columns'] = 'Columns';
$string['report_configure'] = 'Configure';
$string['report_configured'] = 'Configured';
$string['report_configureheading'] = 'Configure {$a}';
$string['report_customtitle'] = 'Custom title';
$string['report_customtitle_help'] = 'Leave empty to use the original title. {$a->title} is replaced by the original title, for example "HR: {$a->title}" shows "HR: Department". It is applied to each column or filter of groups such as All profile fields.';
$string['report_defaultsused'] = 'Defaults from code are used, the first change copies them.';
$string['report_entity'] = 'Entity';
$string['report_filter'] = 'Filter';
$string['report_filters'] = 'Filters';
$string['report_formatter'] = 'Display';
$string['report_id'] = 'Report ID';
$string['report_multisearch'] = 'Use in multi-search';
$string['report_mutaskqueue'] = 'Advanced task queue';
$string['report_offered'] = 'Offered';
$string['report_onlyoffered'] = 'Show only offered';
$string['report_preset'] = 'Preset';
$string['report_presetvalue'] = 'Preset value';
$string['report_reports'] = 'System reports';
$string['report_reset'] = 'Reset to defaults';
$string['report_resetcolumn'] = 'Reset columns';
$string['report_resetcolumnconfirm'] = 'Columns of this report will be returned to the defaults from code.';
$string['report_resetconfirm'] = 'Columns, filters and settings of this report will be returned to the defaults from code.';
$string['report_resetfilter'] = 'Reset filters';
$string['report_resetfilterconfirm'] = 'Filters of this report will be returned to the defaults from code.';
$string['report_resetsetting'] = 'Reset settings';
$string['report_resetsettingconfirm'] = 'Settings of this report will be returned to the defaults from code.';
$string['report_revision'] = 'Revision';
$string['report_selector'] = 'Selector';
$string['report_setting_export'] = 'Allow export';
$string['report_setting_multisearch'] = 'Multi-search';
$string['report_setting_multisearchlabel'] = 'Multi-search label';
$string['report_settingdefault'] = 'Default ({$a})';
$string['report_settings'] = 'Settings';
$string['report_showtitle'] = 'Show title';
$string['report_systemreport'] = 'System report';
$string['report_title'] = 'Report';
$string['report_unknownselector'] = 'Unknown: {$a}';
$string['searchmutasks'] = 'Search tasks';
$string['searchreports'] = 'Search reports';
$string['searchusers'] = 'Search users';
$string['sortfirstname'] = 'First name, last name';
$string['sortlastname'] = 'Last name, first name';
$string['ui_actions'] = 'Actions';
$string['ui_bulkactions'] = 'Bulk actions';
$string['ui_bulkcancel'] = 'Cancel selection';
$string['ui_bulkmaximum'] = '(maximum)';
$string['ui_bulknotshown'] = '({$a} not visible)';
$string['ui_bulkselected'] = 'Bulk action selection: {$a}';
$string['ui_bulkselectpage'] = 'Select all on this page';
$string['ui_bulkselectrow'] = 'Select row';
$string['ui_checkoff'] = 'Privacy check is switched off';
$string['ui_configure'] = 'Configure report';
$string['ui_configureall'] = 'Configure report for all users';
$string['ui_configurepage'] = 'Open configuration page';
$string['ui_count'] = '{$a} rows';
$string['ui_customtitlehint'] = '{$a->title} is replaced by the original title';
$string['ui_dateafter'] = 'after {$a}';
$string['ui_datebefore'] = 'before {$a}';
$string['ui_datethismonth'] = 'This month';
$string['ui_datethisweek'] = 'This week';
$string['ui_datethisyear'] = 'This year';
$string['ui_datetoday'] = 'Today';
$string['ui_debugsql'] = 'Show report SQL';
$string['ui_deleteconfirm'] = 'Delete "{$a}"?';
$string['ui_error'] = 'Report could not be loaded';
$string['ui_export'] = 'Export';
$string['ui_exporterror'] = 'Export failed';
$string['ui_filteradd'] = 'Filter';
$string['ui_filterafter'] = 'After';
$string['ui_filterany'] = 'Any';
$string['ui_filterbefore'] = 'Before';
$string['ui_filterfrom'] = 'From';
$string['ui_filtergroup'] = '{$a->entity} · {$a->category}';
$string['ui_filterremove'] = 'Remove filter';
$string['ui_filters'] = 'Filters';
$string['ui_filtersadd'] = 'Add filter';
$string['ui_filtersall'] = 'All filters…';
$string['ui_filterscurrent'] = 'Current filters';
$string['ui_filtersearch'] = 'Find filter';
$string['ui_filtersnone'] = 'No filters';
$string['ui_filterto'] = 'To';
$string['ui_loading'] = 'Loading...';
$string['ui_moveleft'] = 'Move left';
$string['ui_moveright'] = 'Move right';
$string['ui_multisearchused'] = 'Used in multi-search';
$string['ui_next'] = 'Next page';
$string['ui_noresults'] = 'Nothing to display';
$string['ui_optionsearch'] = 'Find option';
$string['ui_page'] = 'Page {$a}';
$string['ui_pages'] = 'Pages';
$string['ui_pagesize'] = 'Rows per page';
$string['ui_pagesizedefault'] = 'Report default ({$a})';
$string['ui_pagesizedesc'] = 'Used in all reports that offer this number of rows.';
$string['ui_panel'] = 'Report settings';
$string['ui_performance'] = 'Query {$a->query} ms, format {$a->format} ms, {$a->reads} DB reads, {$a->memory} MB';
$string['ui_picker'] = 'Pick values';
$string['ui_pickeraddselected'] = 'Add selected ({$a})';
$string['ui_pickerfound'] = 'Found: {$a}';
$string['ui_pickeroverflow'] = 'Only the first {$a} values of the report are offered.';
$string['ui_pickerselect'] = 'Select';
$string['ui_pickerselectrow'] = 'Select';
$string['ui_preferences'] = 'Report preferences';
$string['ui_previous'] = 'Previous page';
$string['ui_qualifiedtitle'] = '{$a->entity}: {$a->title}';
$string['ui_range'] = '{$a->from}–{$a->to} of {$a->total}';
$string['ui_reloadreport'] = 'Reload report after each change';
$string['ui_reporttools'] = 'Report tools';
$string['ui_reset'] = 'Reset';
$string['ui_savedfilterbroken'] = 'Saved values are damaged';
$string['ui_savedfilterdelete'] = 'Delete saved filters';
$string['ui_savedfiltermissing'] = 'Not available in this report: {$a}';
$string['ui_savedfiltername'] = 'Name of saved filters';
$string['ui_savedfilternone'] = 'No saved filters yet';
$string['ui_savedfilterpreset'] = 'Preset filters';
$string['ui_savedfilterproblems'] = 'Some saved values cannot be used in this report';
$string['ui_savedfilters'] = 'Saved filters';
$string['ui_savedfiltersave'] = 'Save current filters…';
$string['ui_savedfilterupdate'] = 'Update with current filters';
$string['ui_savedfilterupdateconfirm'] = 'Replace saved values of "{$a}" with the current filters? The previous values will be lost.';
$string['ui_search'] = 'Search';
$string['ui_searchclear'] = 'Clear search';
$string['ui_sortascending'] = 'Ascending';
$string['ui_sortby'] = 'Sort by';
$string['ui_sortdescending'] = 'Descending';
$string['ui_unknownitem'] = 'Unknown column or filter, it is not shown in the report';
$string['useraccount'] = 'Account';
$string['userid'] = 'User ID';
$string['userorder'] = 'Default user order';
$string['userorder_desc'] = 'Default sorting of user names in reports, users may choose the other order in each report.';
$string['userperson'] = 'Person';
