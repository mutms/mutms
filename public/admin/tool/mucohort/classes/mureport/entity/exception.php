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

namespace tool_mucohort\mureport\entity;

use tool_mureport\mureport\cell;
use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\filter;
use tool_mucohort\local\exception as exception_util;
use tool_mulib\local\sql;
use core\lang_string;

/**
 * Cohort exception entity, forced and blocked users of advanced cohorts in tool_mucohort_exception.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class exception extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mucohort_exception}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('tab_exceptions', 'tool_mucohort');
    }

    #[\Override]
    public function get_column_names(): array {
        return ['type', 'member', 'reason', 'timemodified', 'actions'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'type' => $this->create_column('type', new lang_string('exception_type', 'tool_mucohort'), column::TYPE_ENUMERATION)
                ->add_field('type', "$alias.type")
                ->set_options(fn(): array => exception_util::get_types())
                ->set_sortable(true)
                ->add_formatter('badge', function (cell $cell): string {
                    $types = exception_util::get_types();
                    $value = (int)$cell->get_value();
                    if (!isset($types[$value])) {
                        return '';
                    }
                    $class = ($value === exception_util::TYPE_FORCED) ? 'text-bg-success' : 'text-bg-danger';
                    return \html_writer::span(s($types[$value]), 'badge ' . $class);
                })
                ->set_default_formatter('badge'),
            'member' => $this->create_column('member', new lang_string('exception_member', 'tool_mucohort'), column::TYPE_BOOLEAN)
                ->add_field('member', $this->get_member_sql())
                ->set_sortable(true),
            'reason' => $this->create_column('reason', new lang_string('exception_reason', 'tool_mucohort'), column::TYPE_TEXT)
                ->add_field('reason', "$alias.reason"),
            'timemodified' => $this->create_column(
                'timemodified',
                new lang_string('timemodified', 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timemodified', "$alias.timemodified")
                ->set_sortable(true),
            'actions' => $this->create_actions_column('actions', new lang_string('actions'))
                ->add_field('id', "$alias.id"),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['type', 'member'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'type' => (new filter\checkboxes($alias, 'type', new lang_string('exception_type', 'tool_mucohort'), "$alias.type"))
                ->set_options(fn(): array => exception_util::get_types()),
            'member' => new filter\boolean(
                $alias,
                'member',
                new lang_string('exception_member', 'tool_mucohort'),
                $this->get_member_sql()
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    /**
     * Returns SQL of cohort membership of the exception user.
     *
     * @return string
     */
    private function get_member_sql(): string {
        $alias = $this->alias;
        return "CASE WHEN EXISTS (SELECT 'x'
                                    FROM {tool_mucohort} emc
                                    JOIN {cohort_members} ecm ON ecm.cohortid = emc.cohortid
                                   WHERE emc.id = $alias.mucohortid AND ecm.userid = $alias.userid)
                     THEN 1 ELSE 0 END";
    }
}
