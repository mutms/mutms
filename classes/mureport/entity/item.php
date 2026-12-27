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

namespace tool_mucatalog\mureport\entity;

use tool_mureport\mureport\action;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\filter;
use tool_mureport\mureport\row;
use tool_mucatalog\local\util;
use tool_mulib\local\sql;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Catalogue item entity, courses, programs and certifications in sections in tool_mucatalog_item.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class item extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mucatalog_item}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('item', 'tool_mucatalog');
    }

    #[\Override]
    public function get_context_sql(): ?sql {
        $section = "{$this->alias}_ctxs";
        return new sql("(SELECT $section.contextid
                           FROM {tool_mucatalog_section} $section
                          WHERE $section.id = {$this->alias}.sectionid)");
    }

    #[\Override]
    public function get_context_for_key(int|string $key): ?\core\context {
        global $DB;
        $sql = "SELECT s.contextid
                  FROM {tool_mucatalog_item} i
                  JOIN {tool_mucatalog_section} s ON s.id = i.sectionid
                 WHERE i.id = :id";
        $contextid = $DB->get_field_sql($sql, ['id' => $key]);
        return $contextid ? (\core\context::instance_by_id($contextid, IGNORE_MISSING) ?: null) : null;
    }

    #[\Override]
    public function get_column_names(): array {
        return ['name', 'id', 'type', 'reference', 'status', 'hiddenbefore', 'hiddenafter', 'timecreated', 'actions'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'id' => $this->create_id_column(),
            'name' => $this->define_name_column(),
            'type' => $this->create_column('type', new lang_string('item_type', 'tool_mucatalog'), column::TYPE_ENUMERATION)
                ->add_field('type', "$alias.type")
                ->set_options(fn(): array => \tool_mucatalog\local\item::get_type_names())
                ->set_sortable(true),
            'reference' => $this->define_reference_column(),
            'status' => $this->create_column('status', new lang_string('item_status', 'tool_mucatalog'), column::TYPE_ENUMERATION)
                ->add_field('status', "$alias.status")
                ->set_options(fn(): array => util::get_statuses_menu())
                ->set_sortable(true),
            'hiddenbefore', 'hiddenafter' => $this->create_column(
                $selector,
                new lang_string($selector, 'tool_mucatalog'),
                column::TYPE_TIMESTAMP
            )
                ->add_field($selector, "$alias.$selector")
                ->set_sortable(true),
            'timecreated' => $this->create_column(
                'timecreated',
                new lang_string('timecreated', 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timecreated', "$alias.timecreated")
                ->set_sortable(true),
            'actions' => $this->define_actions_column(),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['name', 'id', 'type', 'status', 'hiddenbefore', 'hiddenafter', 'timecreated'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'id' => $this->create_id_filter(),
            'name' => new filter\text($alias, 'name', new lang_string('item_name', 'tool_mucatalog'), "$alias.name"),
            'type' => (new filter\checkboxes($alias, 'type', new lang_string('item_type', 'tool_mucatalog'), "$alias.type"))
                ->set_options(fn(): array => \tool_mucatalog\local\item::get_type_names()),
            'status' => (new filter\checkboxes($alias, 'status', new lang_string('item_status', 'tool_mucatalog'), "$alias.status"))
                ->set_options(fn(): array => util::get_statuses_menu()),
            'hiddenbefore', 'hiddenafter', 'timecreated' => new filter\date(
                $alias,
                $selector,
                $selector === 'timecreated'
                    ? new lang_string('timecreated', 'core_reportbuilder')
                    : new lang_string($selector, 'tool_mucatalog'),
                "$alias.$selector"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    /**
     * Define item name column, linked to item management.
     *
     * @return column
     */
    private function define_name_column(): column {
        $alias = $this->alias;
        $name = fn(stdClass $fields, bool $escape): string => format_string($fields->name, true, ['escape' => $escape]);
        $url = fn(stdClass $fields): url => new url('/admin/tool/mucatalog/management/item.php', ['id' => $fields->id]);
        return $this->create_column('name', new lang_string('item_name', 'tool_mucatalog'), column::TYPE_TEXT)
            ->add_field('name', "$alias.name")
            ->add_field('id', "$alias.id")
            ->set_sortable(true)
            ->add_formatter(
                'name',
                fn(cell $cell): string => $name($cell->get_fields(), true),
                fn(cell $cell): export_value => export_value::text($name($cell->get_fields(), false))
            )
            ->add_formatter(
                'link',
                fn(cell $cell): string => \html_writer::link($url($cell->get_fields()), $name($cell->get_fields(), true)),
                fn(cell $cell): export_value => export_value::link($url($cell->get_fields()), $name($cell->get_fields(), false))
            )
            ->set_default_formatter('link');
    }

    /**
     * Define referenced course, program or certification column.
     *
     * @return column
     */
    private function define_reference_column(): column {
        $alias = $this->alias;
        $html = function (stdClass $fields): string {
            $classname = \tool_mucatalog\local\item::get_type_classname($fields->type);
            if (!$classname) {
                return get_string('error');
            }
            return $classname::get_reference((int)$fields->id);
        };
        return $this->create_column('reference', new lang_string('item_reference', 'tool_mucatalog'), column::TYPE_TEXT)
            ->add_field('id', "$alias.id")
            ->add_field('type', "$alias.type")
            ->add_formatter(
                'link',
                fn(cell $cell): string => $html($cell->get_fields()),
                fn(cell $cell): export_value => export_value::text_from_html($html($cell->get_fields()))
            )
            ->set_default_formatter('link');
    }

    /**
     * Define item actions column.
     *
     * @return column
     */
    private function define_actions_column(): column {
        $alias = $this->alias;
        $column = $this->create_actions_column('actions', new lang_string('actions'))
            ->add_field('id', "$alias.id")
            ->add_field('type', "$alias.type")
            ->add_field('status', "$alias.status");
        $manage = function (row $row) use ($alias): bool {
            $context = $row->get_context($alias);
            return $context && has_capability('tool/mucatalog:manage', $context);
        };
        $possible = function (stdClass $fields, row $row, string $check) use ($manage): bool {
            $classname = \tool_mucatalog\local\item::get_type_classname($fields->type);
            $item = (object)['id' => $fields->id, 'type' => $fields->type, 'status' => $fields->status];
            if (!$classname || !$classname::$check($item)) {
                return false;
            }
            return $manage($row);
        };
        $url = fn(string $script): \Closure => fn(stdClass $fields): url
            => new url("/admin/tool/mucatalog/management/$script.php", ['id' => $fields->id]);

        $column->add_action(new action('update', new lang_string('item_update', 'tool_mucatalog'), 'i/settings'))
            ->set_available(fn(stdClass $fields, row $row): bool => $manage($row))
            ->set_url($url('item_update'))
            ->set_dialog('lg');
        $column->add_action(new action('move', new lang_string('item_move', 'tool_mucatalog'), 'i/move_2d'))
            ->set_available(fn(stdClass $fields, row $row): bool => $manage($row))
            ->set_url($url('item_move'))
            ->set_dialog('sm');
        $column->add_action(new action('activate', new lang_string('item_activate', 'tool_mucatalog'), 'i/show'))
            ->set_available(fn(stdClass $fields, row $row): bool => $possible($fields, $row, 'is_activate_possible'))
            ->set_url($url('item_activate'))
            ->set_dialog('sm');
        $column->add_action(new action('archive', new lang_string('item_archive', 'tool_mucatalog'), 'i/lock'))
            ->set_available(fn(stdClass $fields, row $row): bool => $possible($fields, $row, 'is_archive_possible'))
            ->set_url($url('item_archive'))
            ->set_dialog('sm');
        $column->add_action(new action('restore', new lang_string('item_restore', 'tool_mucatalog'), 'i/unlock'))
            ->set_available(fn(stdClass $fields, row $row): bool => $possible($fields, $row, 'is_restore_possible'))
            ->set_url($url('item_restore'))
            ->set_dialog('sm');
        $column->add_action(new action('delete', new lang_string('item_delete', 'tool_mucatalog'), 'i/delete'))
            ->set_available(fn(stdClass $fields, row $row): bool => $possible($fields, $row, 'is_delete_possible'))
            ->set_url($url('item_delete'))
            ->set_dialog('sm')
            ->set_destructive();

        return $column;
    }
}
