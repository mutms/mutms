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
 * Programs plugin upgrade.
 *
 * @package    tool_muprog
 * @copyright  2022 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade programs.
 *
 * @param mixed $oldversion
 * @return true
 */
function xmldb_tool_muprog_upgrade($oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2025042200) {
        $table = new xmldb_table('tool_muprog_prg_snapshot');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }

        $table = new xmldb_table('tool_muprog_usr_snapshot');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }

        $table = new xmldb_table('tool_muprog_allocation');
        $field = new xmldb_field('calendarupdated', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'timecompleted');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2025042200, 'tool', 'muprog');
    }

    if ($oldversion < 2025052300) {
        // Fix program fields area.
        $DB->set_field('customfield_category', 'area', 'program', ['component' => 'tool_muprog', 'area' => 'fields']);

        upgrade_plugin_savepoint(true, 2025052300, 'tool', 'muprog');
    }

    if ($oldversion < 2025080950.01) {
        // Rename field public on table tool_muprog_program to publicaccess.
        $table = new xmldb_table('tool_muprog_program');
        $field = new xmldb_field('public', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, null, 'presentationjson');

        // Launch rename field public.
        $dbman->rename_field($table, $field, 'publicaccess');

        // Muprog savepoint reached.
        upgrade_plugin_savepoint(true, 2025080950.01, 'tool', 'muprog');
    }

    if ($oldversion < 2025092450.01) {
        // Use program table name for tag itemtype.
        $DB->set_field(
            'tag_instance',
            'itemtype',
            'tool_muprog_program',
            ['itemtype' => 'program', 'component' => 'tool_muprog']
        );

        upgrade_plugin_savepoint(true, 2025092450.01, 'tool', 'muprog');
    }

    if ($oldversion < 2025111845) {
        $table = new xmldb_table('tool_muprog_source');

        $field = new xmldb_field('auxint4', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'auxint3');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $field = new xmldb_field('auxint5', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'auxint4');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2025111845, 'tool', 'muprog');
    }

    if ($oldversion < 2025120945) {
        $table = new xmldb_table('tool_muprog_item');

        $index = new xmldb_index('trainingid', XMLDB_INDEX_NOTUNIQUE, ['trainingid']);
        if ($dbman->index_exists($table, $index)) {
            $dbman->drop_index($table, $index);
        }

        $field = new xmldb_field('trainingid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'courseid');
        if ($dbman->field_exists($table, $field)) {
            $dbman->rename_field($table, $field, 'creditframeworkid');
        }

        $index = new xmldb_index('creditframeworkid', XMLDB_INDEX_NOTUNIQUE, ['creditframeworkid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        upgrade_plugin_savepoint(true, 2025120945, 'tool', 'muprog');
    }

    if ($oldversion < 2025121145) {
        $table = new xmldb_table('tool_muprog_program');
        $field = new xmldb_field('itemscount', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'enddatejson');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $sql = "UPDATE {tool_muprog_program}
                   SET itemscount = (SELECT COUNT('x')
                                       FROM {tool_muprog_item} i
                                      WHERE i.programid = {tool_muprog_program}.id
                                            AND (i.courseid IS NOT NULL OR i.creditframeworkid IS NOT NULL)
                                    )";
        $DB->execute($sql);

        $table = new xmldb_table('tool_muprog_allocation');
        $field = new xmldb_field('itemscompleted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'calendarupdated');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $sql = "UPDATE {tool_muprog_allocation}
                   SET itemscompleted = (SELECT COUNT('x')
                                          FROM {tool_muprog_completion} c
                                          JOIN {tool_muprog_item} i ON i.id = c.itemid AND i.programid = {tool_muprog_allocation}.programid
                                         WHERE c.allocationid = {tool_muprog_allocation}.id
                                               AND (i.courseid IS NOT NULL OR i.creditframeworkid IS NOT NULL)
                                               AND c.timecompleted IS NOT NULL
                                       )";
        $DB->execute($sql);

        upgrade_plugin_savepoint(true, 2025121145, 'tool', 'muprog');
    }

    if ($oldversion < 2026010545) {
        $table = new xmldb_table('tool_muprog_item');
        $field = new xmldb_field('type', XMLDB_TYPE_CHAR, '50', null, null, null, null, 'programid');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $sql = "UPDATE {tool_muprog_item}
                   SET type = 'top'
                 WHERE topitem = 1 AND type IS NULL";
        $DB->execute($sql);

        $sql = "UPDATE {tool_muprog_item}
                   SET type = 'course'
                 WHERE courseid IS NOT NULL AND type IS NULL";
        $DB->execute($sql);

        $sql = "UPDATE {tool_muprog_item}
                   SET type = 'credits'
                 WHERE creditframeworkid IS NOT NULL AND type IS NULL";
        $DB->execute($sql);

        $sql = "UPDATE {tool_muprog_item}
                   SET type = 'set'
                 WHERE courseid IS NULL AND creditframeworkid IS NULL AND type IS NULL";
        $DB->execute($sql);

        $table = new xmldb_table('tool_muprog_item');
        $field = new xmldb_field('type', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, null, 'programid');
        $dbman->change_field_notnull($table, $field);

        upgrade_plugin_savepoint(true, 2026010545, 'tool', 'muprog');
    }

    if ($oldversion < 2026010645) {
        $table = new xmldb_table('tool_muprog_attendance');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('itemid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('timeeffective', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('takenby', XMLDB_TYPE_INTEGER, '10', null, null, null, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('itemid', XMLDB_KEY_FOREIGN, ['itemid'], 'tool_muprog_item', ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_key('takenby', XMLDB_KEY_FOREIGN, ['takenby'], 'user', ['id']);

        $table->add_index('itemid-userid', XMLDB_INDEX_UNIQUE, ['itemid', 'userid']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026010645, 'tool', 'muprog');
    }

    if ($oldversion < 2026022045) {
        $syscontext = context_system::instance();
        $fs = get_file_storage();

        $sql = "SELECT f.contextid, f.itemid, f.filearea
                  FROM {files} f
                 WHERE f.component = 'tool_muprog' AND f.contextid <> :syscontextid
              GROUP BY f.contextid, f.itemid, f.filearea";
        $rs = $DB->get_recordset_sql($sql, ['syscontextid' => $syscontext->id]);
        foreach ($rs as $area) {
            $fs->move_area_files_to_new_context($area->contextid, $syscontext->id, 'tool_muprog', $area->filearea, $area->itemid);
        }
        $rs->close();

        upgrade_plugin_savepoint(true, 2026022045, 'tool', 'muprog');
    }

    if ($oldversion < 2026022045.02) {
        $syscontext = context_system::instance();
        $DB->set_field('tag_instance', 'contextid', $syscontext->id, ['component' => 'tool_muprog']);

        upgrade_plugin_savepoint(true, 2026022045.02, 'tool', 'muprog');
    }

    if ($oldversion < 2026100553) {
        $table = new xmldb_table('tool_muprog_program');
        $field = new xmldb_field('publicaccess');
        $cohorttable = new xmldb_table('tool_muprog_cohort');

        // Migrate legacy program catalogue to Universal catalogue sections,
        // tool_mucatalog is guaranteed to be installed or upgraded already.
        if ($dbman->field_exists($table, $field)) {
            $cohortsexist = $dbman->table_exists($cohorttable);

            // Ignore archived and anything with invalid context.
            $sql = "SELECT p.id, p.contextid, p.publicaccess
                      FROM {tool_muprog_program} p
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
                              FROM {tool_muprog_cohort} pc
                              JOIN {cohort} c ON c.id = pc.cohortid
                              JOIN {context} ctx ON ctx.id = c.contextid
                             WHERE pc.programid = :id
                          ORDER BY c.id ASC";
                    $cohortids = $DB->get_fieldset_sql($sql, ['id' => $record->id]);
                    if (!$cohortids) {
                        // Not visible to anybody in legacy catalogue.
                        continue;
                    }
                }
                \tool_mucatalog\local\migration::add_migrated_item(
                    'program',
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

        upgrade_plugin_savepoint(true, 2026100553, 'tool', 'muprog');
    }

    if ($oldversion < 2026100653) {
        $table = new xmldb_table('tool_muprog_program');

        $field = new xmldb_field('draft', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'archived');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026100653, 'tool', 'muprog');
    }

    if ($oldversion < 2026100753) {
        $table = new xmldb_table('tool_muprog_operation');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('programid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('type', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timestarted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timefailed', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('statejson', XMLDB_TYPE_TEXT, null, null, null, null, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('programid', XMLDB_KEY_FOREIGN_UNIQUE, ['programid'], 'tool_muprog_program', ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026100753, 'tool', 'muprog');
    }

    if ($oldversion < 2026112653) {
        $classes = [
            'tool_muprog\\reportbuilder\\local\\systemreports\\programs',
            'tool_muprog\\reportbuilder\\local\\systemreports\\allocations_user',
            'tool_muprog\\reportbuilder\\local\\systemreports\\allocations',
            'tool_muprog\\reportbuilder\\local\\systemreports\\requests',
        ];
        foreach ($classes as $classname) {
            foreach (\core_reportbuilder\local\models\report::get_records(['source' => $classname]) as $report) {
                $report->delete();
            }
        }

        upgrade_plugin_savepoint(true, 2026112653, 'tool', 'muprog');
    }

    if ($oldversion < 2026120653) {
        // Delete attendance of deleted users and custom field data of deleted allocations.
        require_once(__DIR__ . '/upgradelib.php');
        tool_muprog_upgrade_purge_orphaned_data();

        upgrade_plugin_savepoint(true, 2026120653, 'tool', 'muprog');
    }

    if ($oldversion < 2026121253) {
        // External database allocations are synced by advanced tasks now.
        $DB->delete_records('task_adhoc', ['classname' => '\\tool_muprog\\task\\extdb_sync']);
        $DB->execute("UPDATE {tool_muprog_source} SET auxint3 = NULL, auxint4 = NULL WHERE type = 'extdb'");

        upgrade_plugin_savepoint(true, 2026121253, 'tool', 'muprog');
    }

    return true;
}
