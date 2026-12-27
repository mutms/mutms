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
 * Certifications upgrade helpers.
 *
 * NOTE: do not use plugin classes here, upgrade code must work with the database structure of the upgrade step.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Delete data of deleted users and custom field data of deleted assignments.
 */
function tool_mucertify_upgrade_purge_orphaned_data(): void {
    global $DB;

    foreach (['tool_mucertify_period', 'tool_mucertify_request'] as $table) {
        $sql = "SELECT t.id
                  FROM {{$table}} t
             LEFT JOIN {user} u ON u.id = t.userid AND u.deleted = 0
                 WHERE u.id IS NULL";
        $ids = $DB->get_fieldset_sql($sql);
        foreach (array_chunk($ids, 1000) as $chunk) {
            $DB->delete_records_list($table, 'id', $chunk);
        }
    }

    // Assignments last, the custom field data are deleted below.
    $sql = "SELECT ca.id
              FROM {tool_mucertify_assignment} ca
         LEFT JOIN {user} u ON u.id = ca.userid AND u.deleted = 0
             WHERE u.id IS NULL";
    $ids = $DB->get_fieldset_sql($sql);
    foreach (array_chunk($ids, 1000) as $chunk) {
        $DB->delete_records_list('tool_mucertify_assignment', 'id', $chunk);
    }

    $fs = get_file_storage();
    $sql = "SELECT d.id, d.contextid, f.type
              FROM {customfield_data} d
              JOIN {customfield_field} f ON f.id = d.fieldid
              JOIN {customfield_category} c ON c.id = f.categoryid
                   AND c.component = 'tool_mucertify' AND c.area = 'assignment'
         LEFT JOIN {tool_mucertify_assignment} ca ON ca.id = d.instanceid
             WHERE ca.id IS NULL
          ORDER BY d.id ASC";
    $rs = $DB->get_recordset_sql($sql);
    foreach ($rs as $record) {
        if ($record->contextid) {
            // Custom field types may store files in their own component, the area name is not known here.
            $fs->delete_area_files($record->contextid, 'customfield_' . $record->type, false, $record->id);
        }
        $DB->delete_records('customfield_data', ['id' => $record->id]);
    }
    $rs->close();
}
