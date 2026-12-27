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

/**
 * Sweep mutask queue, processing the oldest due entries of all task classes.
 *
 * This catches up with whatever the scheduled tasks of plugins and adhoc dequeuing left behind.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class mutask_sweep extends \core\task\scheduled_task {
    /**
     * Name for this task.
     *
     * @return string
     */
    public function get_name() {
        return get_string('task_mutask_sweep', 'tool_mulib');
    }

    /**
     * Process due entries.
     */
    public function execute() {
        $result = dequeuer::dequeue(null, null, dequeuer::get_cron_max_time(), null, new \text_progress_trace());
        mtrace("Executed mutask entries: {$result->executed}, failed: {$result->failed}");
    }
}
