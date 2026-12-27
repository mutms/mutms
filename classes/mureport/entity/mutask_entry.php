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

namespace tool_mureport\mureport\entity;

use tool_mureport\mureport\cell;
use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\filter;
use tool_mulib\local\sql;
use core\lang_string;

/**
 * MuTMS task queue entry entity, entries in tool_mulib_mutask_queue.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mutask_entry extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mulib_mutask_queue}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('entity_mutaskentry', 'tool_mureport');
    }

    #[\Override]
    public function get_column_names(): array {
        return [
            'id', 'subitemid', 'status', 'timecreated', 'timeeffective', 'timetoignore', 'timestarted', 'timedequeued',
            'duration', 'claim', 'data', 'error', 'debug',
        ];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'id' => $this->create_column('id', new lang_string('mutask_entryid', 'tool_mureport'), column::TYPE_INTEGER)
                ->add_field('id', "$alias.id")
                ->set_sortable(true),
            'subitemid' => $this->create_column(
                'subitemid',
                new lang_string('mutask_subitemid', 'tool_mureport'),
                column::TYPE_INTEGER
            )
                ->add_field('subitemid', "$alias.subitemid")
                ->set_sortable(true),
            'status' => $this->create_column('status', new lang_string('status'), column::TYPE_ENUMERATION)
                ->add_field('status', $this->get_status_sql())
                ->set_options(fn(): array => self::get_status_options())
                ->set_sortable(true)
                ->add_formatter('badge', fn(cell $cell): string => self::format_status((string)$cell->get_value()))
                ->set_default_formatter('badge'),
            'timecreated', 'timeeffective', 'timetoignore', 'timestarted', 'timedequeued' => $this->create_column(
                $selector,
                new lang_string('mutask_' . $selector, 'tool_mureport'),
                column::TYPE_TIMESTAMP
            )
                ->add_field($selector, "$alias.$selector")
                ->set_sortable(true),
            'duration' => $this->create_column(
                'duration',
                new lang_string('mutask_duration', 'tool_mureport'),
                column::TYPE_INTEGER
            )
                ->add_field('duration', "CASE
                                             WHEN $alias.claim IS NOT NULL AND $alias.timedequeued IS NOT NULL
                                             THEN $alias.timedequeued - $alias.timestarted
                                             ELSE NULL
                                         END")
                ->set_sortable(true)
                ->add_formatter(
                    'duration',
                    fn(cell $cell): string => $cell->get_value() === null ? '' : format_time((int)$cell->get_value()),
                    fn(cell $cell): export_value => $cell->get_value() === null
                        ? export_value::empty() : export_value::duration((int)$cell->get_value())
                )
                ->set_default_formatter('duration'),
            'claim' => $this->create_column('claim', new lang_string('mutask_claim', 'tool_mureport'), column::TYPE_TEXT)
                ->add_field('claim', "$alias.claim"),
            'data', 'error', 'debug' => $this->create_column(
                $selector,
                new lang_string('mutask_' . $selector, 'tool_mureport'),
                column::TYPE_TEXT
            )
                ->add_field($selector, "$alias.{$selector}json")
                ->add_formatter(
                    'json',
                    fn(cell $cell): string => $cell->get_value() === null
                        ? '' : \html_writer::tag('pre', s(self::format_json($cell->get_value())), ['class' => 'mb-0']),
                    fn(cell $cell): export_value => $cell->get_value() === null
                        ? export_value::empty() : export_value::text(self::format_json($cell->get_value()))
                )
                ->set_default_formatter('json'),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['id', 'subitemid', 'status', 'claim', 'timecreated', 'timeeffective', 'timestarted', 'timedequeued'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'id' => (new filter\number($alias, 'id', new lang_string('mutask_entryid', 'tool_mureport'), "$alias.id"))
                ->set_multisearch(),
            'subitemid' => new filter\number(
                $alias,
                'subitemid',
                new lang_string('mutask_subitemid', 'tool_mureport'),
                "$alias.subitemid"
            ),
            'status' => (new filter\checkboxes($alias, 'status', new lang_string('status'), $this->get_status_sql()))
                ->set_options(fn(): array => self::get_status_options()),
            'claim' => new filter\text($alias, 'claim', new lang_string('mutask_claim', 'tool_mureport'), "$alias.claim"),
            'timecreated', 'timeeffective', 'timestarted', 'timedequeued' => new filter\date(
                $alias,
                $selector,
                new lang_string('mutask_' . $selector, 'tool_mureport'),
                "$alias.$selector"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    /**
     * Returns entry statuses.
     *
     * @return array status => label
     */
    public static function get_status_options(): array {
        return [
            'queued' => get_string('mutask_status_queued', 'tool_mureport'),
            'running' => get_string('mutask_status_running', 'tool_mureport'),
            'executed' => get_string('mutask_status_executed', 'tool_mureport'),
            'failed' => get_string('mutask_status_failed', 'tool_mureport'),
            'skipped' => get_string('mutask_status_skipped', 'tool_mureport'),
        ];
    }

    /**
     * Returns SQL of entry status, see entry states in tool_mulib/docs/mutask.md.
     *
     * @return string
     */
    private function get_status_sql(): string {
        $alias = $this->alias;
        return "CASE
                    WHEN $alias.claim IS NULL AND $alias.timedequeued IS NULL THEN 'queued'
                    WHEN $alias.timedequeued IS NULL THEN 'running'
                    WHEN $alias.claim IS NULL THEN 'skipped'
                    WHEN $alias.errorjson IS NULL THEN 'executed'
                    ELSE 'failed'
                END";
    }

    /**
     * Returns status badge.
     *
     * @param string $status
     * @return string HTML
     */
    private static function format_status(string $status): string {
        $statuses = self::get_status_options();
        if (!isset($statuses[$status])) {
            return '';
        }
        $class = match ($status) {
            'executed' => 'text-bg-success',
            'failed' => 'text-bg-danger',
            'queued', 'running' => 'text-bg-info',
            default => 'text-bg-secondary',
        };
        return \html_writer::span(s($statuses[$status]), 'badge ' . $class);
    }

    /**
     * Returns readable JSON, invalid JSON as stored.
     *
     * @param string $json
     * @return string plain text
     */
    private static function format_json(string $json): string {
        $data = json_decode($json);
        if ($data === null) {
            return $json;
        }
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
