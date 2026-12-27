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

namespace tool_mulib\task;

use tool_mulib\mutask;

/**
 * Purge old mutask queue entries and records of removed task classes.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class mutask_cleanup extends \core\task\scheduled_task {
    /**
     * Name for this task.
     *
     * @return string
     */
    public function get_name() {
        return get_string('task_mutask_cleanup', 'tool_mulib');
    }

    /**
     * Purge old data.
     */
    public function execute() {
        global $DB;

        $now = \core\di::get(\core\clock::class)->time();

        // Skipped entries, they were cancelled or covered by another run.
        $retention = (int)get_config('tool_mulib', 'mutaskskippedretention');
        if ($retention > 0) {
            $DB->delete_records_select(
                'tool_mulib_mutask_queue',
                'claim IS NULL AND timedequeued IS NOT NULL AND timedequeued < :cutoff',
                ['cutoff' => $now - $retention]
            );
        }

        // Executed entries, the latest successful run of each item and subitem is kept.
        $retention = (int)get_config('tool_mulib', 'mutaskretention');
        if ($retention > 0) {
            $sql = "SELECT mutaskid, subitemid, MAX(timestarted) AS timestarted
                      FROM {tool_mulib_mutask_queue}
                     WHERE claim IS NOT NULL AND timedequeued IS NOT NULL AND errorjson IS NULL
                  GROUP BY mutaskid, subitemid";
            $latest = [];
            $rs = $DB->get_recordset_sql($sql);
            foreach ($rs as $r) {
                $latest[$r->mutaskid . '/' . ($r->subitemid ?? '')] = (int)$r->timestarted;
            }
            $rs->close();

            $sql = "SELECT id, mutaskid, subitemid, timestarted, errorjson
                      FROM {tool_mulib_mutask_queue}
                     WHERE claim IS NOT NULL AND timedequeued IS NOT NULL AND timedequeued < :cutoff
                  ORDER BY id ASC";
            $delete = [];
            $rs = $DB->get_recordset_sql($sql, ['cutoff' => $now - $retention]);
            foreach ($rs as $r) {
                $key = $r->mutaskid . '/' . ($r->subitemid ?? '');
                if ($r->errorjson === null && isset($latest[$key]) && $latest[$key] === (int)$r->timestarted) {
                    continue;
                }
                $delete[] = $r->id;
                if (count($delete) >= 1000) {
                    $DB->delete_records_list('tool_mulib_mutask_queue', 'id', $delete);
                    $delete = [];
                }
            }
            $rs->close();
            if ($delete) {
                $DB->delete_records_list('tool_mulib_mutask_queue', 'id', $delete);
            }
        }

        // Task classes that do not exist any more.
        $records = $DB->get_records('tool_mulib_mutask', [], 'id ASC', 'id, classname, claim');
        foreach ($records as $record) {
            if (mutask::is_valid_classname($record->classname)) {
                continue;
            }
            $DB->delete_records('tool_mulib_mutask_queue', ['mutaskid' => $record->id]);
            $DB->delete_records('tool_mulib_mutask', ['id' => $record->id]);
            mtrace("Deleted mutask records of missing class {$record->classname}");
        }
    }
}
