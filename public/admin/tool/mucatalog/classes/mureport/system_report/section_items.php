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

namespace tool_mucatalog\mureport\system_report;

use tool_mureport\mureport\system_report;
use tool_mucatalog\mureport\entity\item;
use tool_mucatalog\local\util;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;

/**
 * Items of one catalogue section, for catalogue managers.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class section_items extends system_report {
    /**
     * Make report instance.
     *
     * @param int $sectionid
     * @return self
     */
    public static function make_instance(int $sectionid): self {
        return self::from_constraints(['sectionid' => $sectionid]);
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('sectionitems', 'tool_mucatalog');
    }

    #[\Override]
    public function get_context(): \core\context {
        $section = $this->get_constraint_record('tool_mucatalog_section', 'sectionid');
        if (!$section) {
            throw new invalid_parameter_exception('Invalid section');
        }
        return \core\context::instance_by_id($section->contextid);
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('tool/mucatalog:view');
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new item('item'));
        $this->set_row_muted(new sql('item.status <> :mutedstatus', ['mutedstatus' => util::STATUS_ACTIVE]), ['item']);

        $this->set_default_columns([
            'item:name',
            'item:type',
            'item:reference',
            'item:hiddenbefore',
            'item:hiddenafter',
            'item:status',
            'item:actions',
        ]);
        $this->set_default_filters([
            'item:name' => ['multisearch' => true],
            'item:type',
            'item:status',
        ]);
        $this->set_multisearch_label(new lang_string('itemsearch', 'tool_mucatalog'));
        $this->set_default_sorting(['item:name' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $this->add_constraint_restriction('sectionid', 'item', 'sectionid');
    }
}
