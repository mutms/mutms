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

use tool_mureport\mureport\cell;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\formatter;

/**
 * Decimal number formatter.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class decimal extends formatter {
    /**
     * Constructor.
     *
     * @param int $decimals number of decimal places
     * @param bool $stripzeros true means trailing zeros are removed, 1.50 is shown as 1.5
     */
    public function __construct(
        /** @var int number of decimal places */
        private readonly int $decimals = 2,
        /** @var bool remove trailing zeros */
        private readonly bool $stripzeros = true,
    ) {
    }

    #[\Override]
    public function display(cell $cell): string {
        $value = $cell->get_value();
        if ($value === null || $value === '') {
            return '';
        }
        return format_float((float)$value, $this->decimals, true, $this->stripzeros);
    }

    #[\Override]
    public function export(cell $cell): export_value {
        $value = $cell->get_value();
        if ($value === null || $value === '') {
            return export_value::empty();
        }
        return export_value::number(round((float)$value, $this->decimals), $this->stripzeros ? 0 : $this->decimals);
    }
}
