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

namespace tool_mureport\mureport;

use stdClass;

/**
 * One column of a row, what formatters format.
 *
 * Cells are created by rows, custom rows may expose values derived in PHP;
 * derived values are display only, sorting and filtering always use SQL expressions of the column.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class cell {
    /**
     * Constructor.
     *
     * @param row $row
     * @param column $column
     * @param stdClass $fields fields of the column
     * @param mixed $value column value, usually the first field
     * @param bool $hidden cell is not visible to the current user, fields and value are empty
     */
    public function __construct(
        /** @var row row of the cell */
        private readonly row $row,
        /** @var column column of the cell */
        private readonly column $column,
        /** @var stdClass column fields */
        private readonly stdClass $fields,
        /** @var mixed column value */
        private readonly mixed $value,
        /** @var bool hidden from the current user */
        private readonly bool $hidden = false,
    ) {
    }

    /**
     * Returns row.
     *
     * @return row
     */
    public function get_row(): row {
        return $this->row;
    }

    /**
     * Returns column.
     *
     * @return column
     */
    public function get_column(): column {
        return $this->column;
    }

    /**
     * Returns column value.
     *
     * @return mixed
     */
    public function get_value(): mixed {
        return $this->value;
    }

    /**
     * Returns column fields.
     *
     * @return stdClass
     */
    public function get_fields(): stdClass {
        return clone($this->fields);
    }

    /**
     * Is the cell hidden from the current user?
     *
     * @return bool
     */
    public function is_hidden(): bool {
        return $this->hidden;
    }
}
