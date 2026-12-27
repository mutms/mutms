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
use tool_mucatalog\mureport\entity\section;
use tool_mucatalog\local\util;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;

/**
 * Catalogue sections in a category and its subcategories, or all sections, for catalogue managers.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class sections extends system_report {
    /**
     * Make report instance.
     *
     * @param int $contextid system or category context
     * @return self
     */
    public static function make_instance(int $contextid): self {
        return self::from_constraints(['contextid' => $contextid]);
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('sections', 'tool_mucatalog');
    }

    #[\Override]
    public function get_context(): \core\context {
        $context = $this->get_constraint_context();
        if (!$context || !in_array((int)$context->contextlevel, [CONTEXT_SYSTEM, CONTEXT_COURSECAT], true)) {
            throw new invalid_parameter_exception('Invalid section context');
        }
        return $context;
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('tool/mucatalog:view');
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new section('section'));
        $this->set_row_muted(new sql('section.status <> :mutedstatus', ['mutedstatus' => util::STATUS_ACTIVE]), ['section']);
        $this->add_capability_restriction('section', 'tool/mucatalog:view');

        $this->set_default_columns([
            'section:name',
            'section:itemcount',
            'section:category',
            'section:frontpageshow',
            'section:frontpagepriority',
            'section:guestvisible',
            'section:uservisible',
            'section:cohortvisible',
            'section:hiddenfromtenants',
            'section:status',
            'section:actions',
        ]);
        $this->set_default_filters([
            'section:name' => ['multisearch' => true],
            'section:id' => ['multisearch' => true],
            'section:category',
            'section:status',
            'section:frontpageshow',
            'section:guestvisible',
            'section:uservisible',
        ]);
        $this->set_multisearch_label(new lang_string('sectionsearch', 'tool_mucatalog'));
        $this->set_default_sorting(['section:name' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $context = $this->get_context();
        if ($context->contextlevel != CONTEXT_SYSTEM) {
            $this->add_context_restriction('section', $context);
        }
    }
}
