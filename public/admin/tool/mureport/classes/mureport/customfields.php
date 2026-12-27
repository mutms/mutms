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

namespace tool_mureport\mureport;

use tool_mulib\local\sql;
use core_customfield\data_controller;
use core_customfield\field_controller;
use core_customfield\handler;
use core\lang_string;
use Closure;
use stdClass;

/**
 * Custom field columns and filters of an entity, for example program custom fields of the program entity.
 *
 * Only fields of the handler's own area are offered, never shared custom fields.
 * Columns and filters are named "customfield:shortname", placeholder "allcustomfields" returns all of them.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class customfields {
    /** @var string prefix of column and filter names */
    public const PREFIX = 'customfield:';

    /** @var string name of the placeholder of all fields */
    public const PLACEHOLDER = 'allcustomfields';

    /** @var handler */
    private readonly handler $handler;

    /** @var field_controller[]|null shortname => field */
    private ?array $fields = null;

    /** @var Closure|null fn(field_controller $field, row $row): bool */
    private ?Closure $cellvisibility = null;

    /** @var Closure fn(field_controller $field): bool */
    private Closure $unrestricted;

    /** @var Closure fn(field_controller $field): bool */
    private Closure $allowed;

    /**
     * Constructor.
     *
     * @param entity $entity entity of the custom field instances, the entity key is the instance id
     * @param string $component
     * @param string $area
     * @param int $itemid
     */
    public function __construct(
        /** @var entity */
        private readonly entity $entity,
        string $component,
        string $area,
        int $itemid = 0
    ) {
        $this->handler = handler::get_handler($component, $area, $itemid);
        $this->unrestricted = fn(field_controller $field): bool => false;
        $this->allowed = fn(field_controller $field): bool => true;
    }

    /**
     * Set check of values in each row, used only for fields that are not unrestricted.
     *
     * Default is the can_view() method of the handler.
     *
     * @param Closure $visible fn(field_controller $field, row $row): bool
     * @return self
     */
    public function set_cell_visibility(Closure $visible): self {
        $this->cellvisibility = $visible;
        return $this;
    }

    /**
     * Set check of fields with values of all rows visible to the current user, they can be filtered and sorted.
     *
     * @param Closure $unrestricted fn(field_controller $field): bool
     * @return self
     */
    public function set_unrestricted(Closure $unrestricted): self {
        $this->unrestricted = $unrestricted;
        return $this;
    }

    /**
     * Set check of fields shown to the current user, values are then checked in each row.
     *
     * @param Closure $allowed fn(field_controller $field): bool
     * @return self
     */
    public function set_allowed(Closure $allowed): self {
        $this->allowed = $allowed;
        return $this;
    }

    /**
     * Returns custom field handler.
     *
     * @return handler
     */
    public function get_handler(): handler {
        return $this->handler;
    }

    /**
     * Returns fields of the own area of the handler.
     *
     * @return field_controller[] shortname => field
     */
    public function get_fields(): array {
        if ($this->fields === null) {
            $this->fields = [];
            $categories = \core_customfield\api::get_categories_with_fields(
                $this->handler->get_component(),
                $this->handler->get_area(),
                $this->handler->get_itemid()
            );
            foreach ($categories as $category) {
                foreach ($category->get_fields() as $field) {
                    $this->fields[$field->get('shortname')] = $field;
                }
            }
        }
        return $this->fields;
    }

    /**
     * Returns column names.
     *
     * @return string[]
     */
    public function get_column_names(): array {
        $names = [self::PLACEHOLDER];
        foreach ($this->get_fields() as $shortname => $field) {
            $names[] = self::PREFIX . $shortname;
        }
        return $names;
    }

    /**
     * Returns filter names.
     *
     * @return string[]
     */
    public function get_filter_names(): array {
        return $this->get_column_names();
    }

    /**
     * Is this a custom field selector?
     *
     * @param string $selector
     * @return bool
     */
    public static function is_selector(string $selector): bool {
        return $selector === self::PLACEHOLDER || str_starts_with($selector, self::PREFIX);
    }

    /**
     * Define columns of custom field selector.
     *
     * @param string $selector
     * @return column[]|null null if not a custom field selector
     */
    public function define_columns(string $selector): ?array {
        if (!self::is_selector($selector)) {
            return null;
        }
        if ($selector === self::PLACEHOLDER) {
            if ($this->entity->is_definition_only()) {
                $title = new lang_string('allcustomfields', 'tool_mureport');
                return [new column($this->entity->get_alias(), self::PLACEHOLDER, $title, column::TYPE_PLACEHOLDER)];
            }
            $columns = [];
            foreach ($this->get_fields() as $shortname => $field) {
                $columns += $this->entity->get_selector_columns(self::PREFIX . $shortname);
            }
            return $columns;
        }
        $field = $this->get_fields()[substr($selector, strlen(self::PREFIX))] ?? null;
        if (!$field) {
            return [];
        }
        return [$this->create_column($field)];
    }

    /**
     * Define filters of custom field selector.
     *
     * @param string $selector
     * @return filter[]|null null if not a custom field selector
     */
    public function define_filters(string $selector): ?array {
        if (!self::is_selector($selector)) {
            return null;
        }
        if ($selector === self::PLACEHOLDER) {
            if ($this->entity->is_definition_only()) {
                $title = new lang_string('allcustomfields', 'tool_mureport');
                return [new filter\placeholder($this->entity->get_alias(), self::PLACEHOLDER, $title, '')];
            }
            $filters = [];
            foreach ($this->get_fields() as $shortname => $field) {
                $filters += $this->entity->get_selector_filters(self::PREFIX . $shortname);
            }
            return $filters;
        }
        $field = $this->get_fields()[substr($selector, strlen(self::PREFIX))] ?? null;
        if (!$field) {
            return [];
        }
        return [$this->create_filter($field)];
    }

    /**
     * Returns helper join of custom field data, for example "program_cf12".
     *
     * @param string $helperalias
     * @return sql|null null if not a custom field helper alias
     */
    public function get_helper_join(string $helperalias): ?sql {
        $alias = $this->entity->get_alias();
        $prefix = preg_quote($alias, '/');
        if (!preg_match("/^{$prefix}_cf(\d+)$/D", $helperalias, $matches)) {
            return null;
        }
        return new sql(
            "LEFT JOIN {customfield_data} $helperalias
                    ON $helperalias.fieldid = :fieldid AND $helperalias.instanceid = $alias.id",
            ['fieldid' => (int)$matches[1]]
        );
    }

    /**
     * Create column of custom field.
     *
     * @param field_controller $field
     * @return column
     */
    private function create_column(field_controller $field): column {
        $alias = $this->entity->get_alias();
        $name = self::PREFIX . $field->get('shortname');
        $title = $field->get_formatted_name();
        $data = $this->get_data_alias($field);
        $datacontroller = data_controller::create(0, null, $field);
        $datafield = $datacontroller->datafield();
        $type = $field->get('type');

        $columntype = match (true) {
            $type === 'checkbox' => column::TYPE_BOOLEAN,
            $type === 'date' => column::TYPE_TIMESTAMP,
            $type === 'select' => column::TYPE_ENUMERATION,
            $datafield === 'intvalue' => column::TYPE_INTEGER,
            $datafield === 'decvalue' => column::TYPE_DECIMAL,
            default => column::TYPE_TEXT,
        };
        $column = (new column($alias, $name, $title, $columntype))
            ->add_field('value', $this->get_value_sql($field))
            ->add_field('dataid', "$data.id")
            ->add_field('datacontextid', "$data.contextid")
            ->add_helper_join($data)
            ->set_sortable($datafield !== 'value');
        if ($datafield === 'value') {
            $column->add_field('valueformat', "$data.valueformat");
            $column->add_field('valuetrust', "$data.valuetrust");
        }

        if ($type === 'date') {
            if (!$field->get_configdata_property('includetime')) {
                $column->set_default_formatter('date');
            }
        } else if ($type === 'select') {
            $column->set_options(fn(): array => $field->get_options());
        } else if ($type !== 'checkbox') {
            $column->add_formatter(
                'customfield',
                fn(cell $cell): string => $this->display_cell($field, $cell),
                fn(cell $cell): export_value => $this->export_cell($field, $cell, $columntype)
            )->set_default_formatter('customfield');
        }

        return $column
            ->set_allowed(fn(): bool => ($this->allowed)($field))
            ->set_sort_allowed(fn(): bool => ($this->unrestricted)($field))
            ->set_cell_visibility(function (stdClass $fields, row $row) use ($field, $alias): bool {
                if (($this->unrestricted)($field)) {
                    return true;
                }
                if ($this->cellvisibility) {
                    return ($this->cellvisibility)($field, $row);
                }
                $key = $row->get_entity_key($alias);
                return $key !== null && $this->handler->can_view($field, (int)$key);
            });
    }

    /**
     * Create filter of custom field.
     *
     * @param field_controller $field
     * @return filter
     */
    private function create_filter(field_controller $field): filter {
        $alias = $this->entity->get_alias();
        $name = self::PREFIX . $field->get('shortname');
        $title = $field->get_formatted_name();
        $expression = $this->get_value_sql($field);
        $datafield = data_controller::create(0, null, $field)->datafield();
        $type = $field->get('type');

        $filter = match (true) {
            $type === 'checkbox' => new filter\boolean($alias, $name, $title, $expression),
            $type === 'date' => new filter\date($alias, $name, $title, $expression),
            $type === 'select' => (new filter\checkboxes($alias, $name, $title, $expression))
                ->set_options(fn(): array => array_slice($field->get_options(), 1, null, true)),
            $datafield === 'intvalue' => new filter\number($alias, $name, $title, $expression),
            $datafield === 'decvalue' => (new filter\number($alias, $name, $title, $expression))->set_decimal(),
            default => new filter\text($alias, $name, $title, $expression),
        };
        return $filter
            ->add_helper_join($this->get_data_alias($field))
            ->set_category($field->get_category()->get_formatted_name())
            ->set_allowed(fn(): bool => ($this->allowed)($field) && ($this->unrestricted)($field));
    }

    /**
     * Returns alias of custom field data helper join.
     *
     * @param field_controller $field
     * @return string
     */
    private function get_data_alias(field_controller $field): string {
        return $this->entity->get_alias() . '_cf' . $field->get('id');
    }

    /**
     * Returns value of the field, the default value when instance has no data.
     *
     * @param field_controller $field
     * @return sql
     */
    private function get_value_sql(field_controller $field): sql {
        $alias = $this->entity->get_alias();
        $datacontroller = data_controller::create(0, null, $field);
        $value = $this->get_data_alias($field) . '.' . $datacontroller->datafield();
        $default = $datacontroller->get_default_value();
        if ($default === null || $default === '') {
            return new sql($value);
        }
        if ($datacontroller->datafield() === 'value' || $datacontroller->datafield() === 'charvalue') {
            $default = (string)$default;
        }
        return new sql(
            "CASE WHEN $alias.id IS NULL THEN NULL ELSE COALESCE($value, :cfdefault) END",
            ['cfdefault' => $default]
        );
    }

    /**
     * Create data controller of cell.
     *
     * @param field_controller $field
     * @param cell $cell
     * @return data_controller
     */
    private function create_data_controller(field_controller $field, cell $cell): data_controller {
        $fields = $cell->get_fields();
        $datafield = data_controller::create(0, null, $field)->datafield();
        $record = (object)[
            'id' => $fields->dataid,
            'contextid' => $fields->datacontextid,
            $datafield => $fields->dataid ? $fields->value : null,
        ];
        if ($datafield === 'value') {
            $record->valueformat = $fields->valueformat ?? FORMAT_HTML;
            $record->valuetrust = $fields->valuetrust ?? 0;
        }
        return data_controller::create(0, $record, $field);
    }

    /**
     * Display cell of custom field by its data controller.
     *
     * @param field_controller $field
     * @param cell $cell
     * @return string HTML
     */
    private function display_cell(field_controller $field, cell $cell): string {
        if ($cell->get_row()->get_entity_key($this->entity->get_alias()) === null) {
            return '';
        }
        return (string)$this->create_data_controller($field, $cell)->export_value();
    }

    /**
     * Export cell of custom field displayed by its data controller.
     *
     * @param field_controller $field
     * @param cell $cell
     * @param string $columntype
     * @return export_value
     */
    private function export_cell(field_controller $field, cell $cell, string $columntype): export_value {
        $value = $cell->get_value();
        if ($value === null || $value === '') {
            return export_value::empty();
        }
        if ($columntype === column::TYPE_INTEGER) {
            return export_value::number((int)$value);
        }
        if ($columntype === column::TYPE_DECIMAL) {
            $decimals = (int)($field->get_configdata_property('decimalplaces') ?? 2);
            return export_value::number((float)$value, $decimals);
        }
        return export_value::text_from_html($this->display_cell($field, $cell));
    }
}
