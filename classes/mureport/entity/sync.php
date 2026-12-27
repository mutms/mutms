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
use tool_mucohort\local\sync as sync_util;
use tool_mulib\local\sql;
use core\lang_string;

/**
 * Cohort sync entity, sync runs of rule-based cohorts in tool_mucohort_sync.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sync extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mucohort_sync}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('tab_sync', 'tool_mucohort');
    }

    #[\Override]
    public function get_column_names(): array {
        return ['timestarted', 'duration', 'status', 'added', 'removed', 'message', 'claim'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'timestarted' => $this->create_column(
                'timestarted',
                new lang_string('sync_timestarted', 'tool_mucohort'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timestarted', "$alias.timestarted")
                ->set_sortable(true),
            'duration' => $this->create_column('duration', new lang_string('sync_duration', 'tool_mucohort'), column::TYPE_INTEGER)
                ->add_field('duration', "$alias.duration")
                ->set_sortable(true)
                ->add_formatter(
                    'duration',
                    fn(cell $cell): string => $cell->get_value() === null ? '' : format_time((int)$cell->get_value()),
                    fn(cell $cell): export_value => $cell->get_value() === null
                        ? export_value::empty() : export_value::duration((int)$cell->get_value())
                )
                ->set_default_formatter('duration'),
            'status' => $this->create_column('status', new lang_string('sync_status', 'tool_mucohort'), column::TYPE_ENUMERATION)
                ->add_field('status', "$alias.status")
                ->set_options(fn(): array => sync_util::get_statuses())
                ->set_sortable(true)
                ->add_formatter('badge', fn(cell $cell): string => self::format_status((int)$cell->get_value()))
                ->set_default_formatter('badge'),
            'added', 'removed' => $this->create_column(
                $selector,
                new lang_string('sync_' . $selector, 'tool_mucohort'),
                column::TYPE_INTEGER
            )
                ->add_field($selector, "$alias.$selector")
                ->set_sortable(true),
            'message' => $this->create_column('message', new lang_string('sync_message', 'tool_mucohort'), column::TYPE_TEXT)
                ->add_field('message', "$alias.message"),
            'claim' => $this->create_column('claim', new lang_string('mutask_claim', 'tool_mureport'), column::TYPE_TEXT)
                ->add_field('claim', "$alias.claim"),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['status', 'timestarted'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'status' => (new filter\checkboxes($alias, 'status', new lang_string('sync_status', 'tool_mucohort'), "$alias.status"))
                ->set_options(fn(): array => sync_util::get_statuses()),
            'timestarted' => new filter\date(
                $alias,
                'timestarted',
                new lang_string('sync_timestarted', 'tool_mucohort'),
                "$alias.timestarted"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    /**
     * Returns status badge.
     *
     * @param int $status
     * @return string HTML
     */
    private static function format_status(int $status): string {
        $statuses = sync_util::get_statuses();
        if (!isset($statuses[$status])) {
            return '';
        }
        $class = match ($status) {
            sync_util::STATUS_OK => 'text-bg-success',
            sync_util::STATUS_FAILED, sync_util::STATUS_BROKEN => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
        return \html_writer::span(s($statuses[$status]), 'badge ' . $class);
    }
}
