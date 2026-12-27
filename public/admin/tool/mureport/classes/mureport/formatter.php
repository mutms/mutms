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

/**
 * Column formatter: HTML for screen display and typed value for export of one cell into any file format.
 *
 * Export defaults to the column type value, formatters override it only when they show something else
 * than the raw column value (full name from name fields, labels).
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class formatter {
    /**
     * Load data for a chunk of rows before formatting, never per row.
     *
     * @param row[] $rows
     */
    public function prepare(array $rows): void {
    }

    /**
     * Format cell for screen display.
     *
     * @param cell $cell
     * @return string HTML
     */
    abstract public function display(cell $cell): string;

    /**
     * Format cell for export, file writers (spreadsheets, CSV, HTML, PDF) map the typed value.
     *
     * @param cell $cell
     * @return export_value
     */
    public function export(cell $cell): export_value {
        return export_value::from_cell($cell);
    }

    /**
     * Returns options administrators may change in the column settings.
     *
     * @return array name => ['title' => string, 'default' => string, 'choices' => [value => plain text label]]
     */
    public function get_options(): array {
        return [];
    }

    /**
     * Returns formatter with option values, values are already checked against get_options().
     *
     * @param array $values name => value
     * @return formatter
     */
    public function with_options(array $values): formatter {
        return $this;
    }

    /**
     * Returns option values that are declared by get_options(), invalid values are ignored.
     *
     * @param mixed $values
     * @return array name => value
     */
    final public function clean_options(mixed $values): array {
        if (!is_array($values)) {
            return [];
        }
        $result = [];
        foreach ($this->get_options() as $name => $option) {
            $value = $values[$name] ?? null;
            if (is_string($value) && array_key_exists($value, $option['choices'])) {
                $result[$name] = $value;
            }
        }
        return $result;
    }
}
