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

use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\filter;
use tool_mulib\local\sql;
use core\lang_string;

/**
 * MuTMS task entity, task items in tool_mulib_mutask.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mutask extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mulib_mutask}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('entity_mutask', 'tool_mureport');
    }

    #[\Override]
    public function get_column_names(): array {
        return ['id', 'component', 'classname', 'itemid', 'idempotent', 'claim', 'timeclaimexpires'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'id' => $this->create_column('id', new lang_string('mutask_id', 'tool_mureport'), column::TYPE_INTEGER)
                ->add_field('id', "$alias.id")
                ->set_sortable(true),
            'component' => $this->create_column('component', new lang_string('plugin'), column::TYPE_TEXT)
                ->add_field('component', "$alias.component")
                ->set_sortable(true),
            'classname' => $this->create_column(
                'classname',
                new lang_string('mutask_classname', 'tool_mureport'),
                column::TYPE_TEXT
            )
                ->add_field('classname', "$alias.classname")
                ->set_sortable(true),
            'itemid' => $this->create_column('itemid', new lang_string('mutask_itemid', 'tool_mureport'), column::TYPE_INTEGER)
                ->add_field('itemid', "$alias.itemid")
                ->set_sortable(true),
            'idempotent' => $this->create_column(
                'idempotent',
                new lang_string('mutask_idempotent', 'tool_mureport'),
                column::TYPE_BOOLEAN
            )
                ->add_field('idempotent', "$alias.idempotent")
                ->set_sortable(true),
            'claim' => $this->create_column('claim', new lang_string('mutask_claim', 'tool_mureport'), column::TYPE_TEXT)
                ->add_field('claim', "$alias.claim"),
            'timeclaimexpires' => $this->create_column(
                'timeclaimexpires',
                new lang_string('mutask_timeclaimexpires', 'tool_mureport'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timeclaimexpires', "$alias.timeclaimexpires")
                ->set_sortable(true),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['id', 'component', 'classname', 'itemid', 'idempotent'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'id' => (new filter\number($alias, 'id', new lang_string('mutask_id', 'tool_mureport'), "$alias.id"))
                ->set_multisearch(),
            'component' => (new filter\checkboxes($alias, 'component', new lang_string('plugin'), "$alias.component"))
                ->set_present_values_only(),
            'classname' => (new filter\checkboxes(
                $alias,
                'classname',
                new lang_string('mutask_classname', 'tool_mureport'),
                "$alias.classname"
            ))->set_present_values_only(),
            'itemid' => (new filter\number(
                $alias,
                'itemid',
                new lang_string('mutask_itemid', 'tool_mureport'),
                "$alias.itemid"
            ))->set_multisearch(),
            'idempotent' => new filter\boolean(
                $alias,
                'idempotent',
                new lang_string('mutask_idempotent', 'tool_mureport'),
                "$alias.idempotent"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }
}
