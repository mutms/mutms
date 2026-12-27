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
 * Interactive book upgrades.
 *
 * @package    mod_mubook
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade interactive books.
 *
 * @param int $oldversion
 * @return true
 */
function xmldb_mubook_upgrade($oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2025103050) {
        $sql = "UPDATE {mubook_content}
                   SET type = 'markdown', data2 = NULL
                 WHERE type = 'collapsiblemd'";
        $DB->execute($sql);

        $sql = "UPDATE {mubook_content}
                   SET type = 'html', data2 = NULL
                 WHERE type = 'collapsible'";
        $DB->execute($sql);

        upgrade_plugin_savepoint(true, 2025103050, 'mod', 'mubook');
    }

    if ($oldversion < 2025103150) {
        // Define field markdownflavor to be dropped from mubook.
        $table = new xmldb_table('mubook');
        $field = new xmldb_field('markdownflavor');

        // Conditionally launch drop field markdownflavor.
        if ($dbman->field_exists($table, $field)) {
            $dbman->drop_field($table, $field);
        }

        // Mubook savepoint reached.
        upgrade_mod_savepoint(true, 2025103150, 'mubook');
    }

    if ($oldversion < 2026110553) {
        // Remove unused group restriction of content items.
        $table = new xmldb_table('mubook_content');
        $key = new xmldb_key('groupid', XMLDB_KEY_FOREIGN, ['groupid'], 'group', ['id']);
        $field = new xmldb_field('groupid');

        if ($dbman->field_exists($table, $field)) {
            $dbman->drop_key($table, $key);
            $dbman->drop_field($table, $field);
        }

        // Mubook savepoint reached.
        upgrade_mod_savepoint(true, 2026110553, 'mubook');
    }

    return true;
}
