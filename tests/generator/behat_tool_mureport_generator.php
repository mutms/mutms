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

/**
 * Advanced report builder behat generators.
 *
 * Rows for one report are appended in order, the first column or filter row replaces the code defaults:
 * Given the following "tool_mureport > report_columns" exist:
 *   | report | selector    | checkcell | title            |
 *   | Users  | auser:email | 0         | Work {$a->title} |
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_tool_mureport_generator extends behat_generator_base {
    #[\Override]
    protected function get_creatable_entities(): array {
        return [
            'report_columns' => [
                'singular' => 'report_column',
                'datagenerator' => 'report_column',
                'required' => ['report', 'selector'],
            ],
            'report_filters' => [
                'singular' => 'report_filter',
                'datagenerator' => 'report_filter',
                'required' => ['report', 'selector'],
            ],
            'report_settings' => [
                'singular' => 'report_setting',
                'datagenerator' => 'report_setting',
                'required' => ['report', 'name', 'value'],
            ],
        ];
    }
}
