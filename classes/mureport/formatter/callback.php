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

namespace tool_mureport\mureport\formatter;

use tool_mureport\mureport\formatter;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\export_value;
use Closure;

/**
 * Formatter using closures, export defaults to the column type value.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class callback extends formatter {
    /**
     * Constructor.
     *
     * @param Closure $display function(cell $cell): string returning HTML
     * @param Closure|null $export function(cell $cell): export_value
     */
    public function __construct(
        /** @var Closure returns HTML */
        private readonly Closure $display,
        /** @var Closure|null returns export value */
        private readonly ?Closure $export = null,
    ) {
    }

    #[\Override]
    public function display(cell $cell): string {
        return (string)($this->display)($cell);
    }

    #[\Override]
    public function export(cell $cell): export_value {
        if ($this->export === null) {
            return parent::export($cell);
        }
        return ($this->export)($cell);
    }
}
