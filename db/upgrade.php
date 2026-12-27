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
// phpcs:disable moodle.Files.LineLength.TooLong

/**
 * Certification upgrade.
 *
 * @package tool_mucertify
 * @author Andrew Hancox <andrewdchancox@googlemail.com>
 * @author Open Source Learning <enquiries@opensourcelearning.co.uk>
 * @link https://opensourcelearning.co.uk
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright 2023, Andrew Hancox
 */

/**
 * Upgrade certifications.
 *
 * @param mixed $oldversion
 * @return true
 */
function xmldb_tool_mucertify_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2025042300) {
        $table = new xmldb_table('tool_mucertify_crt_snapshot');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }

        $table = new xmldb_table('tool_mucertify_usr_snapshot');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }

        upgrade_plugin_savepoint(true, 2025042300, 'tool', 'mucertify');
    }

    if ($oldversion < 2025052300) {
        // Fix certification fields area.
        $DB->set_field('customfield_category', 'area', 'certification', ['component' => 'tool_mucertify', 'area' => 'fields']);

        upgrade_plugin_savepoint(true, 2025052300, 'tool', 'mucertify');
    }

    if ($oldversion < 2025080950.01) {
        // Rename field public on table tool_mucertify_certification to publicaccess.
        $table = new xmldb_table('tool_mucertify_certification');
        $field = new xmldb_field('public', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, null, 'presentationjson');

        // Launch rename field public.
        $dbman->rename_field($table, $field, 'publicaccess');

        // Mucertify savepoint reached.
        upgrade_plugin_savepoint(true, 2025080950.01, 'tool', 'mucertify');
    }

    if ($oldversion < 2025083145.01) {
        $table = new xmldb_table('tool_mucertify_period');
        $index = new xmldb_index('allocationid', XMLDB_INDEX_UNIQUE, ['allocationid']);
        if ($dbman->index_exists($table, $index)) {
            $dbman->drop_index($table, $index);
        }

        $table = new xmldb_table('tool_mucertify_period');
        $index = new xmldb_index('allocationid', XMLDB_INDEX_NOTUNIQUE, ['allocationid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        upgrade_plugin_savepoint(true, 2025083145.01, 'tool', 'mucertify');
    }

    if ($oldversion < 2025092450.01) {
        // Use certification table name for tag itemtype.
        $DB->set_field(
            'tag_instance',
            'itemtype',
            'tool_mucertify_certification',
            ['itemtype' => 'certification', 'component' => 'tool_mucertify']
        );

        upgrade_plugin_savepoint(true, 2025092450.01, 'tool', 'mucertify');
    }

    if ($oldversion < 2026022045) {
        $syscontext = context_system::instance();
        $fs = get_file_storage();

        $sql = "SELECT f.contextid, f.itemid, f.filearea
                  FROM {files} f
                 WHERE f.component = 'tool_mucertify' AND f.contextid <> :syscontextid
              GROUP BY f.contextid, f.itemid, f.filearea";
        $rs = $DB->get_recordset_sql($sql, ['syscontextid' => $syscontext->id]);
        foreach ($rs as $area) {
            $fs->move_area_files_to_new_context($area->contextid, $syscontext->id, 'tool_mucertify', $area->filearea, $area->itemid);
        }
        $rs->close();

        upgrade_plugin_savepoint(true, 2026022045, 'tool', 'mucertify');
    }

    if ($oldversion < 2026022045.02) {
        $syscontext = context_system::instance();
        $DB->set_field('tag_instance', 'contextid', $syscontext->id, ['component' => 'tool_mucertify']);

        upgrade_plugin_savepoint(true, 2026022045.02, 'tool', 'mucertify');
    }

    if ($oldversion < 2026100553) {
        $table = new xmldb_table('tool_mucertify_certification');
        $field = new xmldb_field('publicaccess');
        $cohorttable = new xmldb_table('tool_mucertify_cohort');

        // Migrate legacy certification catalogue to Universal catalogue sections,
        // tool_mucatalog is guaranteed to be installed or upgraded already.
        if ($dbman->field_exists($table, $field)) {
            $cohortsexist = $dbman->table_exists($cohorttable);

            // Ignore archived and anything with invalid context.
            $sql = "SELECT p.id, p.contextid, p.publicaccess
                      FROM {tool_mucertify_certification} p
                      JOIN {context} ctx ON ctx.id = p.contextid AND ctx.contextlevel IN (:syslevel, :catlevel)
                     WHERE p.archived = 0
                  ORDER BY p.contextid ASC, p.fullname ASC, p.id ASC";
            $records = $DB->get_records_sql($sql, ['syslevel' => CONTEXT_SYSTEM, 'catlevel' => CONTEXT_COURSECAT]);

            $trans = $DB->start_delegated_transaction();
            foreach ($records as $record) {
                $cohortids = [];
                if (!$record->publicaccess) {
                    if (!$cohortsexist) {
                        continue;
                    }
                    // Ignore deleted cohorts and cohorts with invalid context.
                    $sql = "SELECT c.id
                              FROM {tool_mucertify_cohort} pc
                              JOIN {cohort} c ON c.id = pc.cohortid
                              JOIN {context} ctx ON ctx.id = c.contextid
                             WHERE pc.certificationid = :id
                          ORDER BY c.id ASC";
                    $cohortids = $DB->get_fieldset_sql($sql, ['id' => $record->id]);
                    if (!$cohortids) {
                        // Not visible to anybody in legacy catalogue.
                        continue;
                    }
                }
                \tool_mucatalog\local\migration::add_migrated_item(
                    'certification',
                    (int)$record->id,
                    (int)$record->contextid,
                    (bool)$record->publicaccess,
                    $cohortids
                );
            }
            $trans->allow_commit();
            unset($records);
        }

        if ($dbman->table_exists($cohorttable)) {
            $dbman->drop_table($cohorttable);
        }

        if ($dbman->field_exists($table, $field)) {
            $dbman->drop_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026100553, 'tool', 'mucertify');
    }

    if ($oldversion < 2026100853) {
        $table = new xmldb_table('tool_mucertify_certification');
        $field = new xmldb_field('blockprogramreuse', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'recertify');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026100853, 'tool', 'mucertify');
    }

    if ($oldversion < 2026112653) {
        $classes = [
            'tool_mucertify\\reportbuilder\\local\\systemreports\\certifications',
            'tool_mucertify\\reportbuilder\\local\\systemreports\\assignments',
            'tool_mucertify\\reportbuilder\\local\\systemreports\\assignments_user',
            'tool_mucertify\\reportbuilder\\local\\systemreports\\assignment_periods',
            'tool_mucertify\\reportbuilder\\local\\systemreports\\assignment_periods_user',
            'tool_mucertify\\reportbuilder\\local\\systemreports\\requests',
        ];
        foreach ($classes as $classname) {
            foreach (\core_reportbuilder\local\models\report::get_records(['source' => $classname]) as $report) {
                $report->delete();
            }
        }

        upgrade_plugin_savepoint(true, 2026112653, 'tool', 'mucertify');
    }

    if ($oldversion < 2026120653) {
        // Delete data of deleted users and custom field data of deleted assignments.
        require_once(__DIR__ . '/upgradelib.php');
        tool_mucertify_upgrade_purge_orphaned_data();

        upgrade_plugin_savepoint(true, 2026120653, 'tool', 'mucertify');
    }

    if ($oldversion < 2026121253) {
        // Certificates are issued by advanced tasks now, remove queued instances of deleted ad-hoc task.
        $DB->delete_records('task_adhoc', ['classname' => '\\tool_mucertify\\task\\trigger_certificate']);

        upgrade_plugin_savepoint(true, 2026121253, 'tool', 'mucertify');
    }

    return true;
}
