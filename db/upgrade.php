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
 * This file keeps track of upgrades to My programs overview  block.
 *
 * @package block_muprogmyoverview
 * @copyright 2019 Jake Dallimore <jrhdallimore@gmail.com>
 * @copyright 2025 Petr Skoda
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade code for the muprogmyoverview block.
 *
 * @param int $oldversion
 */
function xmldb_block_muprogmyoverview_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026022045.02) {
        $syscontext = context_system::instance();
        $DB->set_field('favourite', 'contextid', $syscontext->id, ['component' => 'block_muprogmyoverview']);

        upgrade_plugin_savepoint(true, 2026022045.02, 'block', 'muprogmyoverview');
    }

    if ($oldversion < 2026120653) {
        // Fix the 2026022045.02 step, favourites are stored with tool_muprog component.
        require_once(__DIR__ . '/upgradelib.php');
        block_muprogmyoverview_upgrade_favourites();

        upgrade_plugin_savepoint(true, 2026120653, 'block', 'muprogmyoverview');
    }

    return true;
}
