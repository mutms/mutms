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

namespace tool_mucohort\mureport\system_report;

use tool_mureport\mureport\system_report;
use tool_mucohort\local\management;
use tool_mucohort\mureport\entity\cohort;
use core\exception\invalid_parameter_exception;
use core\lang_string;

/**
 * Cohorts in a category and its subcategories, or all cohorts, that the user may view.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class cohorts extends system_report {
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
        return get_string('cohorts', 'core_cohort');
    }

    #[\Override]
    public function get_context(): \core\context {
        $context = $this->get_constraint_context();
        if (!$context || !in_array((int)$context->contextlevel, [CONTEXT_SYSTEM, CONTEXT_COURSECAT], true)) {
            throw new invalid_parameter_exception('Invalid cohort context');
        }
        return $context;
    }

    #[\Override]
    protected function check_access(): void {
        if (!management::can_view_index($this->get_context())) {
            $this->require_capability('moodle/cohort:view');
        }
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new cohort('cohort'));
        $this->set_row_muted('cohort.visible = 0', ['cohort']);

        $this->set_default_columns([
            'cohort:name',
            'cohort:idnumber',
            'cohort:category',
            'cohort:type',
            'cohort:visible',
            'cohort:memberscount',
            'cohort:actions',
        ]);
        $this->set_default_filters([
            'cohort:name' => ['multisearch' => true],
            'cohort:idnumber' => ['multisearch' => true],
            'cohort:id' => ['multisearch' => true],
            'cohort:category',
            'cohort:type',
            'cohort:visible',
            'cohort:members',
            'cohort:allcustomfields',
        ]);
        $this->set_multisearch_label(new lang_string('cohortsearch', 'tool_mucohort'));
        $this->set_default_sorting(['cohort:name' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        global $USER;
        $context = $this->get_context();
        if ($context->contextlevel != CONTEXT_SYSTEM) {
            $this->add_context_restriction('cohort', $context);
        }
        $this->add_restriction(management::get_viewable_cohorts_sql((int)$USER->id, 'cohort'), ['cohort']);
        if (has_any_capability(['moodle/cohort:manage', 'moodle/cohort:view'], $context)) {
            $this->get_entity('cohort')->set_customfields_managed();
        }
    }
}
