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

namespace tool_mucertify\mutask;

/**
 * Sync of program allocations of all certification users, items are certifications.
 *
 * Changes of individual users are synced immediately without this task.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class allocations extends \tool_mulib\mutask {
    #[\Override]
    public static function is_idempotent(): bool {
        return true;
    }

    #[\Override]
    protected function execute(int $itemid, ?int $subitemid, ?array $data, \progress_trace $trace): ?array {
        \tool_muprog\local\source\mucertify::sync_certifications($itemid, null);
        return null;
    }
}
