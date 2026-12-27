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

use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\filter;
use tool_mulib\local\sql;
use core\lang_string;

/**
 * Cohort access entity, permissions of users in advanced cohorts in tool_mucohort_access.
 *
 * Flags not supported by the cohort type are removed by reports.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class access extends entity {
    /** @var string[] access flags */
    public const FLAGS = ['usecohort', 'viewmembers', 'managemembers', 'manageexceptions'];

    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mucohort_access}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('tab_access', 'tool_mucohort');
    }

    #[\Override]
    public function get_column_names(): array {
        return array_merge(['iscurator'], self::FLAGS, ['timemodified', 'actions']);
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match (true) {
            $selector === 'iscurator' => $this->create_column(
                'iscurator',
                new lang_string('curator', 'tool_mucohort'),
                column::TYPE_BOOLEAN
            )
                ->add_field('iscurator', "COALESCE($alias.iscurator, 0)")
                ->set_sortable(true),
            in_array($selector, self::FLAGS, true) => $this->create_column(
                $selector,
                new lang_string('access_' . $selector, 'tool_mucohort'),
                column::TYPE_BOOLEAN
            )
                ->add_field($selector, "$alias.$selector")
                ->set_sortable(true),
            $selector === 'timemodified' => $this->create_column(
                'timemodified',
                new lang_string('timemodified', 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timemodified', "$alias.timemodified")
                ->set_sortable(true),
            $selector === 'actions' => $this->create_actions_column('actions', new lang_string('actions'))
                ->add_field('id', "$alias.id"),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return array_merge(['iscurator'], self::FLAGS);
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match (true) {
            $selector === 'iscurator' => new filter\boolean(
                $alias,
                'iscurator',
                new lang_string('curator', 'tool_mucohort'),
                "COALESCE($alias.iscurator, 0)"
            ),
            in_array($selector, self::FLAGS, true) => new filter\boolean(
                $alias,
                $selector,
                new lang_string('access_' . $selector, 'tool_mucohort'),
                "$alias.$selector"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }
}
