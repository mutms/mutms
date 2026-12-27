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
use tool_mucohort\local\exception;
use tool_mulib\local\sql;
use core\lang_string;

/**
 * Cohort member entity, memberships in cohort_members.
 *
 * Reports add actions to the actions column, they depend on the cohort type.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class member extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{cohort_members}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('tab_members', 'tool_mucohort');
    }

    #[\Override]
    public function get_column_names(): array {
        return ['timeadded', 'forced', 'actions'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'timeadded' => $this->create_column(
                'timeadded',
                new lang_string('timeadded', 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timeadded', "$alias.timeadded")
                ->set_sortable(true),
            'forced' => $this->create_column('forced', new lang_string('member_forced', 'tool_mucohort'), column::TYPE_BOOLEAN)
                ->add_field('forced', $this->get_forced_sql())
                ->set_sortable(true)
                ->add_formatter('badge', function (cell $cell): string {
                    if (!$cell->get_value()) {
                        return get_string('no');
                    }
                    return \html_writer::span(get_string('exception_forced', 'tool_mucohort'), 'badge text-bg-success');
                }, fn(cell $cell): export_value => export_value::boolean((bool)$cell->get_value()))
                ->set_default_formatter('badge'),
            'actions' => $this->create_actions_column('actions', new lang_string('actions'))
                ->add_field('id', "$alias.id")
                ->add_field('userid', "$alias.userid"),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['timeadded', 'forced'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'timeadded' => new filter\date(
                $alias,
                'timeadded',
                new lang_string('timeadded', 'core_reportbuilder'),
                "$alias.timeadded"
            ),
            'forced' => new filter\boolean(
                $alias,
                'forced',
                new lang_string('member_forced', 'tool_mucohort'),
                $this->get_forced_sql()
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    /**
     * Returns SQL of forced membership, 1 when the member has a forced exception.
     *
     * @return sql
     */
    private function get_forced_sql(): sql {
        $alias = $this->alias;
        return new sql(
            "CASE WHEN EXISTS (SELECT 'x'
                                 FROM {tool_mucohort} fmc
                                 JOIN {tool_mucohort_exception} fe ON fe.mucohortid = fmc.id
                                WHERE fmc.cohortid = $alias.cohortid AND fe.userid = $alias.userid AND fe.type = :{$alias}forced)
                  THEN 1 ELSE 0 END",
            ["{$alias}forced" => exception::TYPE_FORCED]
        );
    }
}
