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

use tool_mulib\local\mutask\dequeuer;
use tool_mulib\mutask;

/**
 * Process queued mutask entries as soon as possible, see mutask_manager::process() and process_job().
 *
 * Custom data contains only the filter, all other information is in the mutask queue.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class mutask_process_asap extends \core\task\adhoc_task {
    /**
     * Schedule dequeuing of one mutask item as soon as possible.
     *
     * @param string $classname mutask class
     * @param int $itemid
     */
    public static function schedule_dequeue(string $classname, int $itemid): void {
        $task = new self();
        $task->set_custom_data(['classname' => $classname, 'itemid' => $itemid]);
        \core\task\manager::queue_adhoc_task($task, false);
    }

    /**
     * Name for this task.
     *
     * @return string
     */
    public function get_name() {
        return get_string('task_mutask_process_asap', 'tool_mulib');
    }

    /**
     * Process queued entries.
     */
    public function execute() {
        $data = $this->get_custom_data();
        $classname = $data->classname ?? null;
        $itemid = isset($data->itemid) ? (int)$data->itemid : null;
        if (!$classname || !mutask::is_valid_classname($classname)) {
            mtrace('Invalid mutask class name');
            return;
        }
        $result = dequeuer::dequeue($classname, $itemid, dequeuer::get_cron_max_time(), null, new \text_progress_trace());
        mtrace("Executed mutask entries: {$result->executed}, failed: {$result->failed}");
    }
}
