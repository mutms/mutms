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
 * My programs overview block upgrade helpers.
 *
 * @package    block_muprogmyoverview
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Move program favourites to system context.
 *
 * Favourites are stored with tool_muprog component and programs item type,
 * old favourites were created in program contexts.
 */
function block_muprogmyoverview_upgrade_favourites(): void {
    global $DB;

    $syscontext = context_system::instance();

    // Remove old favourites that already exist in system context.
    $sql = "SELECT f.id
              FROM {favourite} f
              JOIN {favourite} f2 ON f2.component = f.component AND f2.itemtype = f.itemtype
                                     AND f2.itemid = f.itemid AND f2.userid = f.userid AND f2.contextid = :syscontextid2
             WHERE f.component = 'tool_muprog' AND f.itemtype = 'programs' AND f.contextid <> :syscontextid";
    $duplicates = $DB->get_fieldset_sql($sql, ['syscontextid' => $syscontext->id, 'syscontextid2' => $syscontext->id]);
    foreach (array_chunk($duplicates, 1000) as $chunk) {
        $DB->delete_records_list('favourite', 'id', $chunk);
    }

    $select = "component = 'tool_muprog' AND itemtype = 'programs' AND contextid <> :syscontextid";
    $DB->set_field_select('favourite', 'contextid', $syscontext->id, $select, ['syscontextid' => $syscontext->id]);
}
