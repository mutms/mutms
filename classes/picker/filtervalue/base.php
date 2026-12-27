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

namespace tool_mureport\picker\filtervalue;

/**
 * Picker family of report filter values: the panel lists values of a picker filter present in report rows.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base extends \tool_mulib\picker\base {
    /** @var int values per page */
    public const PERPAGE = 50;

    #[\Override]
    final public function get_panel(): string {
        return 'tool_mureport/picker/filtervalue/panel';
    }

    #[\Override]
    public function get_panel_strings(bool $multiple): array {
        return [
            'title' => get_string('ui_picker', 'tool_mureport'),
            'addselected' => get_string('ui_pickeraddselected', 'tool_mureport'),
            'close' => get_string('closebuttontitle'),
            'found' => get_string('ui_pickerfound', 'tool_mureport'),
            'noresults' => get_string('ui_noresults', 'tool_mureport'),
            'overflow' => get_string('ui_pickeroverflow', 'tool_mureport', \tool_mureport\mureport\query::MAX_PRESENT_VALUES),
            'search' => get_string('ui_optionsearch', 'tool_mureport'),
            'searching' => get_string('loading'),
            'selectrow' => get_string('ui_pickerselectrow', 'tool_mureport'),
        ];
    }

    /**
     * One page of values.
     *
     * @param string $query words looked up in labels
     * @param string[] $exclude values not offered, such as values already selected
     * @param int $page page starting with 0
     * @return array with rows (value, label HTML), total, page, perpage and overflow (not all present values listed)
     */
    abstract public function search(string $query, array $exclude, int $page): array;
}
