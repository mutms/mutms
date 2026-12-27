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

namespace tool_mureport\mureport\filter;

use tool_mureport\mureport\filter;
use tool_mulib\local\sql;
use core\exception\coding_exception;

/**
 * Placeholder of a group or dynamic filters, definition-only mode only.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class placeholder extends filter {
    #[\Override]
    public static function get_type_name(): string {
        return 'placeholder';
    }

    #[\Override]
    public function is_placeholder(): bool {
        return true;
    }

    #[\Override]
    protected function clean_operands(array $value): ?array {
        return null;
    }

    #[\Override]
    public function get_sql(array $value): sql {
        throw new coding_exception('Placeholder filter cannot be used in queries: ' . $this->get_id());
    }
}
