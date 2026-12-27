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

namespace tool_mutrain\task;

/**
 * Training credits cron.
 *
 * @package    tool_mutrain
 * @copyright  2024 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cron extends \core\task\scheduled_task {
    /**
     * Name for this task.
     *
     * @return string
     */
    public function get_name() {
        return get_string('taskcron', 'tool_mutrain');
    }

    /**
     * Run training credits cron task.
     */
    public function execute() {
        $trace = new \text_progress_trace();

        $manager = \core\di::get(\tool_mulib\mutask_manager::class);
        $manager->queue_idempotent(\tool_mutrain\mutask\completions::class);
        $manager->dequeue(\tool_mutrain\mutask\completions::class, null, $trace);
        $manager->dequeue(\tool_mutrain\mutask\credits::class, null, $trace);

        $trace->finished();
    }
}
