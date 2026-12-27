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

namespace tool_mureport\output;

use tool_mureport\mureport\query;
use tool_mureport\mureport\system_report;
use core\output\renderable;
use core\output\templatable;
use core\output\renderer_base;

/**
 * Full report UI: filters, table, pager and panel, the page contains no rows, the browser loads them
 * through report routes.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class report_full implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param system_report $report report after access was verified
     */
    public function __construct(
        /** @var system_report report */
        private readonly system_report $report,
    ) {
    }

    /**
     * Returns localised strings of the report UI.
     *
     * @return array
     */
    public static function get_strings(): array {
        $names = [
            'actions', 'bulkactions', 'bulkcancel', 'bulkmaximum', 'bulknotshown', 'bulkselected',
            'bulkselectpage', 'bulkselectrow',
            'dateafter', 'datebefore', 'datetoday', 'datethisweek', 'datethismonth', 'datethisyear', 'filterafter', 'filterbefore',
            'filteradd', 'filterany', 'filterfrom', 'filterremove', 'filters', 'filtersadd', 'filtersall',
            'filterscurrent', 'filtersnone', 'filterto',
            'count', 'error', 'export', 'exporterror', 'filtersearch', 'loading', 'next', 'noresults', 'optionsearch', 'page',
            'pages', 'previous',
            'pagesize', 'pagesizedefault', 'pagesizedesc', 'panel', 'preferences', 'range', 'reset',
            'searchclear', 'sortascending', 'sortdescending', 'sortby', 'reporttools', 'configurepage', 'debugsql', 'performance',
            'multisearchused', 'pickeraddselected', 'pickerfound', 'pickerselect', 'pickerselectrow',
        ];
        $strings = [];
        foreach ($names as $name) {
            $strings[$name] = get_string('ui_' . $name, 'tool_mureport');
        }
        $names = [
            'savedfilters', 'savedfiltersave', 'savedfiltername', 'savedfilternone', 'savedfilterproblems',
            'savedfilterbroken', 'savedfilterpreset', 'savedfilterdelete', 'savedfiltermissing',
            'savedfilterupdate', 'savedfilterupdateconfirm', 'deleteconfirm',
        ];
        foreach ($names as $name) {
            $strings[$name] = get_string('ui_' . $name, 'tool_mureport');
        }
        $strings['save'] = get_string('save');
        $strings['cancel'] = get_string('cancel');
        $strings['close'] = get_string('closebuttontitle');
        $strings['pickeroverflow'] = get_string('ui_pickeroverflow', 'tool_mureport', query::MAX_PRESENT_VALUES);
        $strings['copytoclipboard'] = get_string('copytoclipboard');
        $strings['textcopiedtoclipboard'] = get_string('textcopiedtoclipboard');
        $strings['rename'] = get_string('rename');
        $strings['update'] = get_string('update');
        $strings['delete'] = get_string('delete');
        $strings['yes'] = get_string('yes');
        $strings['no'] = get_string('no');
        return $strings;
    }

    #[\Override]
    public function export_for_template(renderer_base $output): array {
        global $USER;

        if ($this->report->is_always_empty()) {
            return ['emptymessage' => $this->report->get_always_empty_message()];
        }
        $constraints = $this->report->get_constraints();
        return [
            'emptymessage' => null,
            'uniqid' => 'tool_mureport_report_' . random_string(8),
            'reportid' => $this->report->get_reportid(),
            'constraints' => json_encode((object)$constraints),
            'structure' => json_encode($this->report->export_structure()),
            'strings' => json_encode($this->report->is_configurable() ? report_configure::get_strings() : self::get_strings()),
            'userid' => (int)$USER->id,
            'pageowner' => $this->report->is_page_owner(),
            'savedfilterid' => (int)$this->report->get_page_savedfilterid(),
        ];
    }
}
