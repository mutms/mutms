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
 * Advanced cohort plugin upgrades.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade tool_mucohort.
 *
 * @param mixed $oldversion
 * @return true
 */
function xmldb_tool_mucohort_upgrade($oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026111653) {
        // Define field usecohort to be added to tool_mucohort_access.
        $table = new xmldb_table('tool_mucohort_access');
        $field = new xmldb_field('usecohort', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'iscurator');

        // Conditionally launch add field usecohort.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);

            // Any access record allowed using of the cohort before the permission was added.
            $DB->set_field('tool_mucohort_access', 'usecohort', 1, []);
        }

        // Mucohort savepoint reached.
        upgrade_plugin_savepoint(true, 2026111653, 'tool', 'mucohort');
    }

    if ($oldversion < 2026112053) {
        $table = new xmldb_table('tool_mucohort_profilefield');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }
        unset_config('profilefields', 'tool_mucohort');
        unset_config('profilefieldlifetime', 'tool_mucohort');

        $select = 'rulesjson IS NOT NULL OR pendingrulesjson IS NOT NULL';
        $mucohortids = $DB->get_fieldset_select('tool_mucohort_rules', 'mucohortid', $select);
        foreach ($mucohortids as $mucohortid) {
            \tool_mucohort\local\profilefield_util::update_references((int)$mucohortid);
        }

        upgrade_plugin_savepoint(true, 2026112053, 'tool', 'mucohort');
    }

    if ($oldversion < 2026112653) {
        $classes = [
            'tool_mucohort\\reportbuilder\\local\\systemreports\\access',
            'tool_mucohort\\reportbuilder\\local\\systemreports\\cohorts',
            'tool_mucohort\\reportbuilder\\local\\systemreports\\compare',
            'tool_mucohort\\reportbuilder\\local\\systemreports\\exceptions',
            'tool_mucohort\\reportbuilder\\local\\systemreports\\members',
            'tool_mucohort\\reportbuilder\\local\\systemreports\\sync_history',
        ];
        foreach ($classes as $classname) {
            foreach (\core_reportbuilder\local\models\report::get_records(['source' => $classname]) as $report) {
                $report->delete();
            }
        }

        upgrade_plugin_savepoint(true, 2026112653, 'tool', 'mucohort');
    }

    if ($oldversion < 2026120753) {
        // Exceptions are supported in rule-based cohorts only.
        $sql = "DELETE FROM {tool_mucohort_exception}
                 WHERE mucohortid IN (SELECT id FROM {tool_mucohort} WHERE type <> :rules)";
        $DB->execute($sql, ['rules' => 'rules']);

        // Revoke access permissions not supported by the cohort type, they would be hidden but still effective after conversion.
        $sql = "UPDATE {tool_mucohort_access}
                   SET manageexceptions = 0
                 WHERE manageexceptions = 1
                       AND mucohortid IN (SELECT id FROM {tool_mucohort} WHERE type <> :rules)";
        $DB->execute($sql, ['rules' => 'rules']);
        $sql = "UPDATE {tool_mucohort_access}
                   SET managemembers = 0
                 WHERE managemembers = 1
                       AND mucohortid IN (SELECT id FROM {tool_mucohort} WHERE type <> :curated)";
        $DB->execute($sql, ['curated' => 'curated']);

        upgrade_plugin_savepoint(true, 2026120753, 'tool', 'mucohort');
    }

    if ($oldversion < 2026120853) {
        $table = new xmldb_table('tool_mucohort_rule_ref');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('mucohortid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('component', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('type', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('itemid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('mucohortid', XMLDB_KEY_FOREIGN, ['mucohortid'], 'tool_mucohort', ['id']);
        $table->add_index('component-type-itemid-mucohortid', XMLDB_INDEX_UNIQUE, ['component', 'type', 'itemid', 'mucohortid']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        $mucohortids = $DB->get_fieldset_select('tool_mucohort_rules', 'mucohortid', 'rulesjson IS NOT NULL');
        foreach ($mucohortids as $mucohortid) {
            \tool_mucohort\local\rule_reference::update((int)$mucohortid);
        }

        upgrade_plugin_savepoint(true, 2026120853, 'tool', 'mucohort');
    }

    if ($oldversion < 2026121253) {
        // Cohort syncs are executed by advanced tasks now, sync history records only executed syncs.
        $DB->delete_records('task_adhoc', ['classname' => '\\tool_mucohort\\task\\sync_cohort']);
        $DB->delete_records('task_adhoc', ['classname' => '\\tool_mucohort\\task\\role_sync']);
        // Queued syncs are requested again by scheduled task.
        $sql = "UPDATE {tool_mucohort_rules}
                   SET timenextsync = :now
                 WHERE mucohortid IN (SELECT mucohortid FROM {tool_mucohort_sync} WHERE status = 6)";
        $DB->execute($sql, ['now' => time()]);
        // Sync history was not released yet, recreate the table.
        $table = new xmldb_table('tool_mucohort_sync');
        if ($dbman->table_exists($table)) {
            $dbman->drop_table($table);
        }
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('mucohortid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('claim', XMLDB_TYPE_CHAR, '36', null, null, null, null);
        $table->add_field('timestarted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('duration', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('added', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('removed', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('status', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null);
        $table->add_field('message', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('mucohortid', XMLDB_KEY_FOREIGN, ['mucohortid'], 'tool_mucohort', ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('claim', XMLDB_INDEX_NOTUNIQUE, ['claim']);
        $table->add_index('timestarted', XMLDB_INDEX_NOTUNIQUE, ['timestarted']);
        $table->add_index('duration', XMLDB_INDEX_NOTUNIQUE, ['duration']);
        $dbman->create_table($table);

        upgrade_plugin_savepoint(true, 2026121253, 'tool', 'mucohort');
    }

    return true;
}
