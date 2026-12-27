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

namespace tool_mucohort\mutask;

use tool_mucohort\local\type\base;
use tool_mucohort\local\type\rules;

/**
 * Sync of rule-based cohort membership, items are cohorts, subitems are users.
 *
 * @package    tool_mucohort
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class sync extends \tool_mulib\mutask {
    #[\Override]
    public static function is_idempotent(): bool {
        return true;
    }

    #[\Override]
    public static function get_initial_time_limit(): int {
        // External database fetch may be slow.
        return HOURSECS;
    }

    #[\Override]
    public static function get_subitem_limit(): ?int {
        // Full sync is faster than many single user syncs.
        return 20;
    }

    #[\Override]
    protected function execute(int $itemid, ?int $subitemid, ?array $data, \progress_trace $trace): ?array {
        $cohort = base::fetch($itemid, IGNORE_MISSING);
        if (!($cohort instanceof rules)) {
            return ['skipped' => 'not a rule-based cohort'];
        }
        if ($subitemid !== null) {
            return ['changed' => \tool_mucohort\local\sync::sync_user($cohort, $subitemid, $this->get_claim())];
        }
        \tool_mucohort\local\sync::execute($cohort, $trace, $this->get_claim(), fn() => $this->extend_time_limit());
        return null;
    }
}
