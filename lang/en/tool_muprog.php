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
 * Program enrolment plugin language file.
 *
 * @package    tool_muprog
 * @copyright  2022 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allocation'] = 'Allocation';
$string['allocation_archive'] = 'Archive allocation';
$string['allocation_reset'] = 'Reset program progress';
$string['allocation_reset_updateallocation'] = 'Update allocation';
$string['allocation_restore'] = 'Restore allocation';
$string['allocation_update'] = 'Update allocation';
$string['allocationdate'] = 'Allocation date';
$string['allocationend'] = 'Allocation end';
$string['allocationend_help'] = 'Allocation end date meaning depends on enabled allocation sources. Usually new allocations are not possible after this date if specified.';
$string['allocations'] = 'Allocations';
$string['allocationsources'] = 'Allocation sources';
$string['allocationstart'] = 'Allocation start';
$string['allocationstart_help'] = 'Allocation start date meaning depends on enabled allocation sources. Usually new allocations are possible only after this date if specified.';
$string['appenditem'] = 'Append item';
$string['archived'] = 'Archived';
$string['attendance'] = 'Offline attendance';
$string['attendance_effective'] = 'Effective date';
$string['attendance_status'] = 'Status';
$string['attendance_status_completed'] = 'Completed';
$string['attendance_status_failed'] = 'Failed';
$string['attendance_status_noshow'] = 'No show';
$string['attendance_take'] = 'Take attendance';
$string['calendarprogramdue'] = '{$a} is due';
$string['calendarprogramend'] = '{$a} ends';
$string['calendarprogramstart'] = '{$a} starts';
$string['certificatetemplatechoose'] = 'Choose a template...';
$string['cohort_usage_source'] = 'Programs: {$a}';
$string['completiondate'] = 'Completion date';
$string['completiondelay'] = 'Completion delay';
$string['completionoverride'] = 'Override completion';
$string['creategroups'] = 'Course groups';
$string['creategroups_help'] = 'If enabled a group will be created in each course added to program and all allocated users will be added as group members.';
$string['credits'] = 'Credits';
$string['credits_progress'] = 'Current credits: {$a->current}/{$a->total}';
$string['credits_requiredcredits'] = 'Required credits: {$a}';
$string['customfields'] = 'Program custom fields';
$string['customfields_allocation'] = 'Program allocation custom fields';
$string['customfieldsettings'] = 'Common programs custom fields settings';
$string['customfieldvisible:allocated'] = 'Users allocated to programs';
$string['customfieldvisible:allocatee'] = 'Allocatee';
$string['customfieldvisible:everyone'] = 'Everybody who can see other program details';
$string['customfieldvisible:viewcapability'] = 'Users with view programs capability';
$string['customfieldvisibleto'] = 'Field content is visible to';
$string['delay_oneunit'] = 'Use one time unit only.';
$string['deleteallocation'] = 'Delete program allocation';
$string['deleteattendance'] = 'Delete offline attendance';
$string['deletecourse'] = 'Remove course';
$string['deletecredits'] = 'Remove credits';
$string['deleteset'] = 'Delete set';
$string['draft'] = 'Draft';
$string['draft_cataloguenotice'] = 'Draft programs cannot be added to catalogue, release the program first.';
$string['draft_help'] = 'Draft programs can be configured the same way as other programs, but users cannot be allocated and the program cannot be used in catalogue or certifications until it is released. Released program cannot be returned to draft.';
$string['duedate'] = 'Due date';
$string['enrolrole'] = 'Course role';
$string['enrolrole_desc'] = 'Select role that will be used by programs for course enrolment';
$string['errorcontentproblem'] = 'Problem detected in the program content structure, program completion will not be tracked correctly!';
$string['errorcoursemissing'] = 'Course is missing';
$string['errorcoursesmissing'] = 'Missing courses: {$a}';
$string['errordifferenttenant'] = 'Program from another tenant cannot be accessed';
$string['errornomyprograms'] = 'You are not allocated to any programs.';
$string['errorprogramfrozen'] = 'Program cannot be modified, it is frozen by an unfinished operation.';
$string['event_allocation_archived'] = 'User allocation archived';
$string['event_allocation_completed'] = 'User completed program';
$string['event_allocation_created'] = 'User allocated to program';
$string['event_allocation_deleted'] = 'User deallocated from program';
$string['event_allocation_restored'] = 'User allocation restored';
$string['event_allocation_updated'] = 'User program allocation updated';
$string['event_allocation_viewed'] = 'Program allocation viewed';
$string['event_program_archived'] = 'Program archived';
$string['event_program_created'] = 'Program created';
$string['event_program_deleted'] = 'Program deleted';
$string['event_program_released'] = 'Program released';
$string['event_program_restored'] = 'Program restored';
$string['event_program_updated'] = 'Program updated';
$string['event_program_viewed'] = 'Program viewed';
$string['evidence'] = 'Other evidence';
$string['evidence_details'] = 'Details';
$string['evidence_detailsdefault'] = 'Default details';
$string['evidencedate'] = 'Completion date in evidence';
$string['evidenceupdate'] = 'Update other evidence';
$string['evidenceupload'] = 'Upload completion evidence';
$string['evidenceupload_column_ignore'] = 'Not used';
$string['evidenceupload_column_number'] = 'Column {$a}';
$string['evidenceupload_columns'] = 'Column meaning';
$string['evidenceupload_columns_headers'] = 'First line holds column names';
$string['evidenceupload_columns_info'] = 'Say what each column holds. {$a} rows were read.';
$string['evidenceupload_counts'] = 'Ready to update: {$a->updated}. Skipped: {$a->skipped}. Problems: {$a->error}.';
$string['evidenceupload_done'] = 'Completion evidence updated for {$a->updated} users, skipped {$a->skipped}.';
$string['evidenceupload_error_ambiguous'] = 'More than one user matches "{$a}".';
$string['evidenceupload_error_archived'] = 'The user allocation is archived.';
$string['evidenceupload_error_columntwice'] = 'Each column meaning can be used only once.';
$string['evidenceupload_error_columnunknown'] = 'This column meaning is not known.';
$string['evidenceupload_error_date'] = 'Invalid date "{$a}".';
$string['evidenceupload_error_duplicate'] = 'The user is listed more than once.';
$string['evidenceupload_error_empty'] = 'No usable rows were found.';
$string['evidenceupload_error_headers'] = 'Say whether the first line holds column names.';
$string['evidenceupload_error_missing'] = 'No user matches "{$a}".';
$string['evidenceupload_error_nocompletion'] = 'One column must hold the completion date.';
$string['evidenceupload_error_nodatarows'] = 'Apart from the column names there is no data.';
$string['evidenceupload_error_nodate'] = 'The completion date is missing.';
$string['evidenceupload_error_notallocated'] = 'The user is not allocated.';
$string['evidenceupload_error_nouser'] = 'One column must identify the user.';
$string['evidenceupload_error_nouservalue'] = 'The row does not identify a user.';
$string['evidenceupload_error_rowsize'] = 'Every row must hold the same number of columns.';
$string['evidenceupload_failed'] = 'Nothing was updated, {$a->error} rows have problems.';
$string['evidenceupload_more_rows'] = '{$a} more rows are not shown.';
$string['evidenceupload_options'] = 'Upload options';
$string['evidenceupload_refresh'] = 'Refresh preview';
$string['evidenceupload_result_error'] = 'Problem';
$string['evidenceupload_result_skipped'] = 'Skipped';
$string['evidenceupload_result_updated'] = 'Will be updated';
$string['evidenceupload_skip_ambiguous'] = 'Skip rows matching more than one user';
$string['evidenceupload_skip_archived'] = 'Skip users with archived allocation';
$string['evidenceupload_skip_info'] = 'Rows with a problem stop the upload unless they are skipped here. Nothing is written until the data has been checked.';
$string['evidenceupload_skip_invalid'] = 'Skip rows with missing user, invalid dates or users listed more than once';
$string['evidenceupload_skip_missing'] = 'Skip rows without a matching user';
$string['evidenceupload_skip_nodate'] = 'Skip rows without completion date';
$string['evidenceupload_skip_notallocated'] = 'Skip users that are not allocated';
$string['evidenceupload_source'] = 'Upload';
$string['evidenceupload_source_info'] = 'Upload a CSV file or paste the data. Users may be identified by username, email address or ID number, one column must hold the completion date, another may hold evidence details.';
$string['export'] = 'Export programs';
$string['exportfile_programs'] = 'programs';
$string['exportformat'] = 'File format';
$string['exportformat_csv'] = 'CSV';
$string['exportformat_json'] = 'JSON';
$string['extdb_query_allocation'] = 'Program allocation';
$string['favourite'] = 'Starred program';
$string['fixeddate'] = 'At a fixed date';
$string['formatter_allocationlink'] = 'Name linked to allocation';
$string['importallocationend'] = 'Allocation end ({$a})';
$string['importallocationstart'] = 'Allocation start ({$a})';
$string['importprogramallocation'] = 'Import allocation settings';
$string['importprogramallocationconfirmation'] = 'You are importing allocation settings from program __{$a->fullname} / {$a->idnumber} / {$a->category}__.

Please select all settings that you want to import.';
$string['importprogramcontent'] = 'Import program content';
$string['importprogramcontentconfirmation'] = 'You are importing content from program __{$a->fullname} / {$a->idnumber} / {$a->category}__.';
$string['importprogramdue'] = 'Program due ({$a})';
$string['importprogramend'] = 'Program end ({$a})';
$string['importprogramstart'] = 'Program start ({$a})';
$string['importselectprogram'] = 'Select program';
$string['includesubcontexts'] = 'Include sub-contexts';
$string['invalidallocationdates'] = 'Invalid program allocation dates';
$string['invalidcompletiondate'] = 'Invalid program completion date';
$string['item'] = 'Item';
$string['item_create_attendance'] = 'Add offline attendance';
$string['item_create_course'] = 'Add courses';
$string['item_create_credits'] = 'Add credits';
$string['item_create_set'] = 'Add set';
$string['item_type'] = 'Item type';
$string['item_update_attendance'] = 'Update offline attendance';
$string['itemcompletion'] = 'Program item completion';
$string['itempoints'] = 'Points';
$string['itemrecalculate'] = 'Recalculate item completion';
$string['management'] = 'Program management';
$string['management_index_actions'] = 'Programs actions';
$string['management_program_allocation_actions'] = 'Allocation settings actions';
$string['management_program_general_actions'] = 'Program actions';
$string['management_program_users_actions'] = 'Users actions';
$string['messageprovider:allocation_notification'] = 'Program allocation notification';
$string['messageprovider:approval_reject_notification'] = 'Program request rejection notification';
$string['messageprovider:approval_request_notification'] = 'Program approval request notification';
$string['messageprovider:cc_supervisor_notification'] = 'Copy of subordinate program notifications';
$string['messageprovider:completion_notification'] = 'Program completed notification';
$string['messageprovider:deallocation_notification'] = 'Program deallocation notification';
$string['messageprovider:due_notification'] = 'Program overdue notification';
$string['messageprovider:duesoon_notification'] = 'Program due date soon notification';
$string['messageprovider:endcompleted_notification'] = 'Completed program ended notification';
$string['messageprovider:endfailed_notification'] = 'Failed program ended notification';
$string['messageprovider:endsoon_notification'] = 'Program end date soon notification';
$string['messageprovider:endverysoon_notification'] = 'Program last warning before end notification';
$string['messageprovider:reminder_notification'] = 'Program weekly reminder notification';
$string['messageprovider:reset_notification'] = 'Program reset notification';
$string['messageprovider:start_notification'] = 'Program started notification';
$string['moveafter'] = 'Move "{$a->item}" after "{$a->target}"';
$string['movebefore'] = 'Move "{$a->item}" before "{$a->target}"';
$string['moveinto'] = 'Move "{$a->item}" into "{$a->target}"';
$string['moveitem'] = 'Move item';
$string['moveitemcancel'] = 'Cancel moving';
$string['muprog:addcourse'] = 'Add course to programs';
$string['muprog:addtocertifications'] = 'Add program to certifications';
$string['muprog:admin'] = 'Advanced program administration';
$string['muprog:allocate'] = 'Allocate users to programs';
$string['muprog:clone'] = 'Clone program content and settings';
$string['muprog:configurecustomfields'] = 'Configure program custom fields';
$string['muprog:deallocate'] = 'De-allocate users from programs';
$string['muprog:delete'] = 'Delete programs';
$string['muprog:edit'] = 'Add and update programs';
$string['muprog:export'] = 'Export programs';
$string['muprog:manageallocation'] = 'Manage user allocations';
$string['muprog:manageevidence'] = 'Manage other completion evidence';
$string['muprog:reset'] = 'Reset program progress';
$string['muprog:takeattendance'] = 'Take offline attendance';
$string['muprog:upload'] = 'Upload programs';
$string['muprog:view'] = 'View programs management';
$string['muprog:viewuserprograms'] = 'View other users\' programs';
$string['myprograms'] = 'My programs';
$string['notification_allocation'] = 'User allocated';
$string['notification_allocation_body'] = 'Hello {$a->user_fullname},

you have been allocated to program "{$a->program_fullname}", the start date is {$a->program_startdate}.
';
$string['notification_allocation_description'] = 'Notification sent to users when they are allocated to program.';
$string['notification_allocation_subject'] = 'Program allocation notification';
$string['notification_cc_supervisor_body'] = 'Hello {$a->supervisor_fullname},

a notification was sent to the following user:

* {$a->subordinate_title}: {$a->user_fullname}
* Notification type: {$a->notification_name}
* Related program: {$a->program_fullname}

';
$string['notification_cc_supervisor_subject'] = '{$a->supervisor_title} notification - {$a->program_fullname}';
$string['notification_completion'] = 'Program completed';
$string['notification_completion_body'] = 'Hello {$a->user_fullname},

you have completed program "{$a->program_fullname}".
';
$string['notification_completion_description'] = 'Notification sent to users when they complete their program.';
$string['notification_completion_subject'] = 'Program completed';
$string['notification_deallocation'] = 'User deallocated';
$string['notification_deallocation_body'] = 'Hello {$a->user_fullname},

you have been deallocated from program "{$a->program_fullname}".
';
$string['notification_deallocation_description'] = 'Notification sent to users when they are deallocated from program.';
$string['notification_deallocation_subject'] = 'Program deallocation notification';
$string['notification_due'] = 'Program overdue';
$string['notification_due_body'] = 'Hello {$a->user_fullname},

completion of program "{$a->program_fullname}" was expected before {$a->program_duedate}.
';
$string['notification_due_description'] = 'Notification sent to users when their program completion is overdue.';
$string['notification_due_subject'] = 'Program completion is overdue';
$string['notification_duesoon'] = 'Program due date soon';
$string['notification_duesoon_body'] = 'Hello {$a->user_fullname},

completion of program "{$a->program_fullname}" is expected on {$a->program_duedate}.
';
$string['notification_duesoon_description'] = 'Notification sent to users ahead of their program completion date unless program is already completed. The time before due date is configurable, the default is 3 days.';
$string['notification_duesoon_interval'] = 'Time before due date';
$string['notification_duesoon_subject'] = 'Program completion is expected soon';
$string['notification_endcompleted'] = 'Completed program ended';
$string['notification_endcompleted_body'] = 'Hello {$a->user_fullname},

program "{$a->program_fullname}" ended, you have completed it earlier.
';
$string['notification_endcompleted_description'] = 'Notification sent to users when their completed program ends.';
$string['notification_endcompleted_subject'] = 'Completed program ended';
$string['notification_endfailed'] = 'Failed program ended';
$string['notification_endfailed_body'] = 'Hello {$a->user_fullname},

program "{$a->program_fullname}" ended, you have failed to complete it.
';
$string['notification_endfailed_description'] = 'Notification sent to users when program they failed to complete ends.';
$string['notification_endfailed_subject'] = 'Failed program ended';
$string['notification_endsoon'] = 'Program end date soon';
$string['notification_endsoon_body'] = 'Hello {$a->user_fullname},

program "{$a->program_fullname}" is ending on {$a->program_enddate}.
';
$string['notification_endsoon_description'] = 'Notification sent to users ahead of their program end date unless program is already completed. The time before end date is configurable, the default is 3 days.';
$string['notification_endsoon_interval'] = 'Time before end date';
$string['notification_endsoon_subject'] = 'Program ends soon';
$string['notification_endverysoon'] = 'Last warning before program end';
$string['notification_endverysoon_body'] = 'Hello {$a->user_fullname},

**this is the last warning**, program "{$a->program_fullname}" is ending on {$a->program_enddate} and you have not completed it yet.

Complete the program immediately, it will not be possible after the end date.
';
$string['notification_endverysoon_description'] = 'Last warning sent to users shortly before their program end date unless program is already completed. The time before end date is configurable, the default is 1 day.';
$string['notification_endverysoon_interval'] = 'Time before end date';
$string['notification_endverysoon_subject'] = 'Urgent: complete your program before it ends';
$string['notification_reminder'] = 'Weekly reminder';
$string['notification_reminder_body'] = 'Hello {$a->user_fullname},

this is a reminder that you have not yet completed program "{$a->program_fullname}".
';
$string['notification_reminder_description'] = 'Weekly notification sent to users who have not yet completed the program, for up to 3 months after the program start date.';
$string['notification_reminder_subject'] = 'Reminder: program completion pending';
$string['notification_reset'] = 'User progress reset';
$string['notification_reset_body'] = 'Hello {$a->user_fullname},

your progress in program "{$a->program_fullname}" was reset.
';
$string['notification_reset_description'] = 'Notification sent to users when their program progress is reset.';
$string['notification_reset_subject'] = 'Program reset notification';
$string['notification_start'] = 'Program started';
$string['notification_start_body'] = 'Hello {$a->user_fullname},

program "{$a->program_fullname}" has started.
';
$string['notification_start_description'] = 'Notification sent to users when their program started.';
$string['notification_start_subject'] = 'Program started';
$string['notificationdates'] = 'Notification dates';
$string['notset'] = 'Not set';
$string['operation_aborted'] = 'Operation was aborted before it finished.';
$string['operation_courses'] = 'Created courses: {$a}';
$string['operation_failed'] = 'Duplication of this program started on {$a->started} and failed after copying {$a->done} of {$a->total} courses: {$a->error} The program is frozen. Either delete it together with the courses created for it and duplicate the original program again, or dismiss the failed operation and fix the program manually.';
$string['operation_running'] = 'This program is being duplicated since {$a->started}, {$a->done} of {$a->total} courses are copied. The program cannot be modified until the duplication finishes.';
$string['plugindisabled'] = 'Program enrolment plugin is disabled, programs will not be functional.

[Enable plugin now]({$a->url})';
$string['pluginname'] = 'Programs';
$string['privacy:favourites'] = 'Favourite programs';
$string['privacy:metadata:core_customfield'] = 'Allocation custom field values';
$string['privacy:metadata:core_favourites'] = 'Programs marked as favourite';
$string['privacy:metadata:field:allocationid'] = 'Program allocation id';
$string['privacy:metadata:field:archived'] = 'Is the record archived';
$string['privacy:metadata:field:createdby'] = 'Evidence created by';
$string['privacy:metadata:field:datajson'] = 'Information about the request';
$string['privacy:metadata:field:evidencejson'] = 'Information about completion evidence';
$string['privacy:metadata:field:issueid'] = 'Issue ID';
$string['privacy:metadata:field:itemid'] = 'Item ID';
$string['privacy:metadata:field:programid'] = 'Program id';
$string['privacy:metadata:field:rejectedby'] = 'Request rejected by';
$string['privacy:metadata:field:sourcedatajson'] = 'Information about the source of the allocation';
$string['privacy:metadata:field:sourceid'] = 'Source of allocation';
$string['privacy:metadata:field:status'] = 'Status';
$string['privacy:metadata:field:takenby'] = 'Attendance taken by';
$string['privacy:metadata:field:timeallocated'] = 'Program allocation date';
$string['privacy:metadata:field:timecompleted'] = 'Completion date';
$string['privacy:metadata:field:timecreated'] = 'Creation date';
$string['privacy:metadata:field:timedue'] = 'Due date';
$string['privacy:metadata:field:timeeffective'] = 'Effective date';
$string['privacy:metadata:field:timeend'] = 'End date';
$string['privacy:metadata:field:timerejected'] = 'Rejection date';
$string['privacy:metadata:field:timerequested'] = 'Request date';
$string['privacy:metadata:field:timestart'] = 'Start date';
$string['privacy:metadata:field:timestarted'] = 'Date the operation was started';
$string['privacy:metadata:field:userid'] = 'User id';
$string['privacy:metadata:table:tool_muprog_allocation'] = 'Information about program allocations';
$string['privacy:metadata:table:tool_muprog_attendance'] = 'Offline attendance';
$string['privacy:metadata:table:tool_muprog_cert_issue'] = 'Program allocation certificate issues';
$string['privacy:metadata:table:tool_muprog_completion'] = 'Program allocation completions';
$string['privacy:metadata:table:tool_muprog_evidence'] = 'Information about other completion evidence';
$string['privacy:metadata:table:tool_muprog_operation'] = 'Lengthy program operations, such as duplication of programs, and the users who started them';
$string['privacy:metadata:table:tool_muprog_request'] = 'Information about allocation request';
$string['program'] = 'Program';
$string['program_actions'] = 'Program actions';
$string['program_allocations_edit'] = 'Update allocations';
$string['program_archive'] = 'Archive program';
$string['program_archive_info'] = 'Archiving program:

* suspends enrolments in program courses,
* deletes program events from calendar,
* prevents updates of program,
* and in general it hides program from regular users.

Archiving is a required step before program can be deleted.';
$string['program_create'] = 'Add program';
$string['program_delete'] = 'Delete program';
$string['program_delete_info'] = 'During program deletion all program data is deleted and users are unenrolled from program courses.';
$string['program_draftdefault'] = 'New programs are drafts';
$string['program_draftdefault_desc'] = 'Default value of the Draft setting when adding new programs manually.';
$string['program_move'] = 'Move program';
$string['program_operation_dismiss'] = 'Dismiss failed operation';
$string['program_operation_dismiss_info'] = 'The operation did not finish, the program and its courses are incomplete:

* some courses may be missing or only partially copied,
* program content may be missing.

After dismissing the failed operation the program can be modified again. Fix everything manually before releasing the program.';
$string['program_release'] = 'Release program';
$string['program_release_info'] = 'Releasing of draft program:

* allows allocation of users using enabled allocation sources,
* adds program enrolment methods to program courses,
* allows adding of program to catalogue and certifications.

Released program cannot be returned to draft.';
$string['program_restore'] = 'Restore program';
$string['program_restore_info'] = 'Restoring of program reverts changes done during program archiving.

It is however recommended to verify all program settings and allocated users afterwards.';
$string['program_update'] = 'Update program';
$string['programallocations'] = 'Program allocations';
$string['programautofix'] = 'Auto repair program';
$string['programcategory'] = 'Program category';
$string['programcompletion'] = 'Program completion date';
$string['programcompletionoverride'] = 'Override program completion';
$string['programdue'] = 'Program due';
$string['programdue_date'] = 'Due date';
$string['programdue_delay'] = 'Due after start';
$string['programdue_help'] = 'Program due date indicates when users are expected to complete the program.';
$string['programend'] = 'Program end';
$string['programend_date'] = 'Program end date';
$string['programend_delay'] = 'End after start';
$string['programend_help'] = 'Users cannot enter program courses after program end.';
$string['programidnumber'] = 'Program ID';
$string['programimage'] = 'Program image';
$string['programinternalid'] = 'Program internal ID';
$string['programname'] = 'Program name';
$string['programprogress'] = 'Progress';
$string['programs'] = 'Programs';
$string['programsearch'] = 'Search programs';
$string['programstart'] = 'Program start';
$string['programstart_allocation'] = 'Start immediately after allocation';
$string['programstart_date'] = 'Program start date';
$string['programstart_delay'] = 'Delay start after allocation';
$string['programstart_help'] = 'Users cannot enter program courses before program start.';
$string['programstatus'] = 'Program status';
$string['programstatus_archived'] = 'Archived';
$string['programstatus_archivedcompleted'] = 'Archived completed';
$string['programstatus_completed'] = 'Completed';
$string['programstatus_failed'] = 'Failed';
$string['programstatus_future'] = 'Not open yet';
$string['programstatus_open'] = 'Open';
$string['programstatus_overdue'] = 'Overdue';
$string['programurl'] = 'Program URL';
$string['resettype'] = 'Reset type';
$string['resettype_deallocate'] = 'Program de-allocation only';
$string['resettype_full'] = 'Full course purge';
$string['resettype_none'] = 'None';
$string['resettype_standard'] = 'Standard course purge';
$string['scheduling'] = 'Scheduling';
$string['sequencetype'] = 'Completion type';
$string['sequencetype_allinanyorder'] = 'All in any order';
$string['sequencetype_allinorder'] = 'All in order';
$string['sequencetype_atleast'] = 'At least {$a->min}';
$string['sequencetype_minpoints'] = 'Minimum {$a->minpoints} points';
$string['set'] = 'Set';
$string['settings'] = 'Program settings';
$string['source'] = 'Source';
$string['source_active_locked'] = 'The source cannot be deactivated while users are allocated through it.';
$string['source_approval'] = 'Requests with approval';
$string['source_approval_active_desc'] = 'Users request allocation and program managers approve or reject the requests.';
$string['source_approval_allownew'] = 'Allow approvals';
$string['source_approval_allownew_desc'] = 'Allow adding new _requests with approval_ sources to programs';
$string['source_approval_allowrequest'] = 'Allow new requests';
$string['source_approval_confirm'] = 'Please confirm that you want to request allocation to the program.';
$string['source_approval_daterejected'] = 'Date rejected';
$string['source_approval_daterequested'] = 'Date requested';
$string['source_approval_inactive_desc'] = 'Users cannot request allocation, pending requests are deleted.';
$string['source_approval_makerequest'] = 'Request access';
$string['source_approval_notification_approval_reject_body'] = 'Hello {$a->user_fullname},

your request to access "{$a->program_fullname}" program was rejected.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Program request rejection notification';
$string['source_approval_notification_approval_request_body'] = '
User {$a->user_fullname} requested access to program "{$a->program_fullname}".
';
$string['source_approval_notification_approval_request_subject'] = 'Program request notification';
$string['source_approval_rejectionreason'] = 'Rejection reason';
$string['source_approval_request'] = 'Request';
$string['source_approval_requestallowed'] = 'Requests are allowed';
$string['source_approval_requestapprove'] = 'Approve request';
$string['source_approval_requestdelete'] = 'Delete request';
$string['source_approval_requestnotallowed'] = 'Requests are not allowed';
$string['source_approval_requestpending'] = 'Access request pending';
$string['source_approval_requestreject'] = 'Reject request';
$string['source_approval_requestrejected'] = 'Access request was rejected';
$string['source_approval_requests'] = 'Requests';
$string['source_cohort'] = 'Automatic cohort allocation';
$string['source_cohort_active_desc'] = 'Members of the selected cohorts are allocated automatically.';
$string['source_cohort_allownew'] = 'Allow cohort allocation';
$string['source_cohort_allownew_desc'] = 'Allow adding new _cohort auto allocation_ sources to programs';
$string['source_cohort_cohortstoallocate'] = 'Allocate cohorts';
$string['source_cohort_inactive_desc'] = 'Cohort members are not allocated automatically, the cohort selection is discarded.';
$string['source_extdb'] = 'External database allocation';
$string['source_extdb_active_desc'] = 'Users returned by the selected external database query are allocated automatically.';
$string['source_extdb_allownew'] = 'Allow external database sync';
$string['source_extdb_allownew_desc'] = 'External database sync requires the selection of a predefined query.
To use this allocation source, site administrators need to configure external database server and queries in _Site administration / Server / External databases_.';
$string['source_extdb_archiveremoved'] = 'Archive missing users';
$string['source_extdb_inactive_desc'] = 'Users are not allocated from an external database, the query selection is discarded.';
$string['source_extdb_lastsync'] = 'Last allocation update';
$string['source_extdb_pendingsync'] = 'Allocation update pending';
$string['source_extdb_sync'] = 'Process allocations';
$string['source_extdb_sync_notqueued'] = 'Allocation update cannot be requested';
$string['source_extdb_sync_queued'] = 'Allocation update requested';
$string['source_manual'] = 'Manual allocation';
$string['source_manual_active_desc'] = 'Program managers allocate users one by one or upload them in bulk.';
$string['source_manual_allocateusers'] = 'Allocate users';
$string['source_manual_inactive_desc'] = 'Users cannot be allocated manually.';
$string['source_manual_upload_column_ignore'] = 'Not used';
$string['source_manual_upload_column_number'] = 'Column {$a}';
$string['source_manual_upload_columns'] = 'Column meaning';
$string['source_manual_upload_columns_headers'] = 'First line holds column names';
$string['source_manual_upload_columns_info'] = 'Say what each column holds. {$a} rows were read.';
$string['source_manual_upload_counts'] = 'Ready to allocate: {$a->allocated}. Skipped: {$a->skipped}. Problems: {$a->error}.';
$string['source_manual_upload_done'] = 'Allocated {$a->allocated} users, skipped {$a->skipped}.';
$string['source_manual_upload_error_allocated'] = 'The user is already allocated.';
$string['source_manual_upload_error_ambiguous'] = 'More than one user matches "{$a}".';
$string['source_manual_upload_error_columntwice'] = 'Each column meaning can be used only once.';
$string['source_manual_upload_error_columnunknown'] = 'This column meaning is not known.';
$string['source_manual_upload_error_date'] = 'Invalid date "{$a}".';
$string['source_manual_upload_error_dates'] = 'Program dates are not valid.';
$string['source_manual_upload_error_duplicate'] = 'The user is listed more than once.';
$string['source_manual_upload_error_empty'] = 'No usable rows were found.';
$string['source_manual_upload_error_headers'] = 'Say whether the first line holds column names.';
$string['source_manual_upload_error_missing'] = 'No user matches "{$a}".';
$string['source_manual_upload_error_nodatarows'] = 'Apart from the column names there is no data.';
$string['source_manual_upload_error_nouser'] = 'One column must identify the user.';
$string['source_manual_upload_error_nouservalue'] = 'The row does not identify a user.';
$string['source_manual_upload_error_rowsize'] = 'Every row must hold the same number of columns.';
$string['source_manual_upload_failed'] = 'Nothing was allocated, {$a->error} rows have problems.';
$string['source_manual_upload_more_rows'] = '{$a} more rows are not shown.';
$string['source_manual_upload_options'] = 'Upload options';
$string['source_manual_upload_refresh'] = 'Refresh preview';
$string['source_manual_upload_result_allocated'] = 'Will be allocated';
$string['source_manual_upload_result_error'] = 'Problem';
$string['source_manual_upload_result_skipped'] = 'Skipped';
$string['source_manual_upload_skip_allocated'] = 'Skip users that are already allocated or listed more than once';
$string['source_manual_upload_skip_ambiguous'] = 'Skip rows matching more than one user';
$string['source_manual_upload_skip_info'] = 'Rows with a problem stop the upload unless they are skipped here. Nothing is written until the data has been checked.';
$string['source_manual_upload_skip_invalid'] = 'Skip rows with missing values or invalid dates';
$string['source_manual_upload_skip_missing'] = 'Skip rows without a matching user';
$string['source_manual_upload_source'] = 'Upload';
$string['source_manual_upload_source_info'] = 'Upload a CSV file or paste the data. Users may be identified by username, email address or ID number, other columns may hold program start, due and end dates.';
$string['source_manual_uploadusers'] = 'Upload allocations';
$string['source_manual_userupload_allocated'] = 'Allocated to \'{$a}\'';
$string['source_manual_userupload_alreadyallocated'] = 'Already allocated to \'{$a}\'';
$string['source_manual_userupload_invalidprogram'] = 'Cannot allocate to \'{$a}\'';
$string['source_mucertify'] = 'Certifications';
$string['source_mucertify_active_desc'] = 'Certifications that use this program allocate their users automatically.';
$string['source_mucertify_allownew'] = 'Allow certifications allocation';
$string['source_mucertify_allownew_desc'] = 'Allow adding new _certification_ sources to programs';
$string['source_mucertify_inactive_desc'] = 'Certifications cannot allocate users to this program.';
$string['source_program'] = 'Completed program';
$string['source_program_active_desc'] = 'Users who complete the selected program are allocated automatically.';
$string['source_program_allownew'] = 'Allow program completion allocation';
$string['source_program_allownew_desc'] = 'Allow adding new _program completion_ sources to programs';
$string['source_program_completedprogram'] = 'Program to complete';
$string['source_program_inactive_desc'] = 'Users are not allocated after completing another program, the program selection is discarded.';
$string['source_selfallocation'] = 'Self allocation';
$string['source_selfallocation_active_desc'] = 'Users allocate themselves to the program, a sign up key and a limit on the number of users are optional.';
$string['source_selfallocation_allocate'] = 'Sign up';
$string['source_selfallocation_allownew'] = 'Allow self allocation';
$string['source_selfallocation_allownew_desc'] = 'Allow adding new _self allocation_ sources to programs';
$string['source_selfallocation_allowsignup'] = 'Allow new sign ups';
$string['source_selfallocation_confirm'] = 'Please confirm that you want to be allocated to the program.';
$string['source_selfallocation_inactive_desc'] = 'Users cannot allocate themselves, self allocation settings are discarded.';
$string['source_selfallocation_key'] = 'Sign up key';
$string['source_selfallocation_keyrequired'] = 'Sign up key is required';
$string['source_selfallocation_maxusers'] = 'Max users';
$string['source_selfallocation_maxusers_status'] = 'Users {$a->count}/{$a->max}';
$string['source_selfallocation_maxusersreached'] = 'Maximum number of users self-allocated already';
$string['source_selfallocation_signupallowed'] = 'Sign ups are allowed';
$string['source_selfallocation_signupnotallowed'] = 'Sign ups are not allowed';
$string['taballocation'] = 'Allocation settings';
$string['tabcontent'] = 'Content';
$string['tabgeneral'] = 'General';
$string['tabusers'] = 'Users';
$string['tabvisibility'] = 'Catalogue visibility';
$string['tagarea_tool_muprog_program'] = 'Programs';
$string['task_extdb_cron'] = 'External database program allocation cron';
$string['taskcertificate'] = 'Programs certificate issuing cron';
$string['taskcron'] = 'Programs plugin cron';
$string['unlinkeditems'] = 'Unlinked items';
$string['updateattendance'] = 'Update offline attendance';
$string['updatecourse'] = 'Update course';
$string['updatecredits'] = 'Update credits';
$string['updatescheduling'] = 'Update scheduling';
$string['updateset'] = 'Update set';
$string['updatesource'] = 'Update {$a}';
$string['upload'] = 'Upload programs';
$string['upload_files'] = 'Files';
$string['upload_files_error'] = 'Multiple CSV files, one JSON file or one Zip archive are expected';
$string['upload_invalidcount'] = 'Invalid records';
$string['upload_preview'] = 'Data preview';
$string['upload_status'] = 'Status';
$string['upload_status_invalid'] = 'Invalid';
$string['upload_targetcontext'] = 'Add programs into context';
$string['upload_uploadcount'] = 'Programs to upload';
$string['upload_usecategory'] = 'Use category column for contexts';
$string['userprograms'] = 'User programs';
$string['userupload_completion_error'] = 'Program completion cannot be updated';
$string['userupload_completion_updated'] = 'Program completion was updated';
