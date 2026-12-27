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
 * Privileged session lang pack
 *
 * @package     tool_musudo
 * @copyright   2025 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'Context ID';
$string['error_mfadisabled'] = 'MFA is required but the MFA plugin is disabled, contact the administrator.';
$string['error_sudo_start'] = 'Could not start privileged session.';
$string['event_sudo_ended'] = 'Privileged session ended';
$string['event_sudo_started'] = 'Privileged session started';
$string['event_sudoer_created'] = 'Privileged user added';
$string['event_sudoer_deleted'] = 'Privileged user removed';
$string['event_sudoer_updated'] = 'Privileged user updated';
$string['maxduration'] = 'Maximum duration of privileged session';
$string['maxduration_desc'] = 'Privileged sessions end automatically after this time, changes apply to active sessions too. Zero means no limit.';
$string['mfarequired'] = 'MFA required';
$string['musudo:view'] = 'View privileged users';
$string['pluginname'] = 'Privileged sessions (aka sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'MFA required';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Note';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privileges JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'List of sudoers';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Creation date';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Sudoer user';
$string['privilege_delete'] = 'Delete privilege {no}';
$string['privilege_details'] = '{$a->role} in {$a->context}';
$string['privilege_heading'] = 'Privilege {no}';
$string['privilege_more'] = 'Add privilege';
$string['privileges'] = 'Privileges';
$string['settings'] = 'Privileged session settings';
$string['sudo_end'] = 'End privileged session';
$string['sudo_end_expiry'] = 'End privileged session (ends at {$a})';
$string['sudo_ended'] = 'Privileged session has ended.';
$string['sudo_ended_expired'] = 'Privileged session has ended because it reached the maximum duration, start it again if needed.';
$string['sudo_ended_mfa'] = 'Privileged session has ended because it now requires MFA verification, start it again if needed.';
$string['sudo_ended_removed'] = 'Privileged session has ended because your privileges were removed.';
$string['sudo_ended_switched'] = 'Privileged session has ended because you switched role in a privileged context.';
$string['sudo_expiry'] = 'It ends automatically at {$a}.';
$string['sudo_maxduration'] = 'Privileged session ends automatically after {$a}.';
$string['sudo_start'] = 'Start privileged session';
$string['sudo_started'] = 'Privileged session has started.';
$string['sudoer'] = 'Privileged user';
$string['sudoer_create'] = 'Add privileged user';
$string['sudoer_delete'] = 'Remove privileged user';
$string['sudoer_note'] = 'Note';
$string['sudoer_update'] = 'Update privileged user';
$string['sudoers'] = 'Privileged users';
$string['tenant'] = 'Tenant';
$string['warning_mfadisabled'] = 'Some privileged users require MFA, but the <a href="{$a}">MFA plugin</a> is disabled. They cannot start privileged sessions.';
