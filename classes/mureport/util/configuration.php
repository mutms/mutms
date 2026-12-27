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

namespace tool_mureport\mureport\util;

use tool_mureport\mureport\system_report;
use tool_mureport\mureport\column;
use tool_mureport\mureport\filter;
use core\url;

/**
 * Configuration of system reports for the configuration editor.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class configuration {
    /**
     * Returns editor data of report, always loaded fresh.
     *
     * @param system_report $definition
     * @return array
     */
    public static function export(system_report $definition): array {
        global $DB;

        $record = $DB->get_record('tool_mureport_report', ['id' => $definition->get_reportid()], '*', MUST_EXIST);
        $settings = overlay::decode_settings($record->settingsjson);
        return [
            'reportid' => (int)$record->id,
            'revision' => (int)$record->revision,
            'title' => clean_string($definition::get_title()),
            'columns' => self::export_columns($definition),
            'filters' => self::export_filters($definition),
            'settings' => [
                'configured' => (bool)$settings,
                'export' => array_key_exists('export', $settings) ? $settings['export'] : null,
                'exportdefault' => $definition->is_export_allowed_by_default(),
                'multisearch' => array_key_exists('multisearch', $settings) ? $settings['multisearch'] : null,
                'multisearchlabel' => $settings['multisearchlabel'] ?? null,
                'multisearchlabeldefault' => $definition->get_multisearch_default_label(),
            ],
            'reseturl' => (new url('/admin/tool/mureport/action/report/reset.php', ['id' => $record->id]))->out(false),
        ];
    }

    /**
     * Returns editor data of columns.
     *
     * @param system_report $definition
     * @return array
     */
    private static function export_columns(system_report $definition): array {
        $entries = [];
        foreach (overlay::get_entries($definition, overlay::TYPE_COLUMN) as $entry) {
            $choices = self::get_formatter_choices($definition, $entry['selector']);
            $formatters = [];
            foreach ($choices as $id => $title) {
                $formatters[] = ['id' => $id, 'title' => clean_string($title)];
            }
            $entries[] = self::export_item($definition, overlay::TYPE_COLUMN, $entry['selector']) + [
                'customtitle' => $entry['title'],
                'flags' => self::export_flags($definition, overlay::TYPE_COLUMN, $entry),
                'formatters' => $formatters,
                'formatter' => isset($choices[$entry['formatter'] ?? '']) ? $entry['formatter'] : null,
                'defaultformatter' => $choices
                    ? self::get_selector_column($definition, $entry['selector'])->get_default_formatter_id() : null,
                'formatoptions' => self::export_format_options($definition, $entry),
            ];
        }
        $addable = [];
        foreach (overlay::get_addable_selectors($definition, overlay::TYPE_COLUMN) as $selector) {
            $addable[] = self::export_item($definition, overlay::TYPE_COLUMN, $selector);
        }
        return [
            'configured' => overlay::is_configured($definition, overlay::TYPE_COLUMN),
            'entries' => $entries,
            'addable' => $addable,
        ];
    }

    /**
     * Returns the only column of selector, null for unknown and group selectors.
     *
     * @param system_report $definition
     * @param string $selector
     * @return column|null
     */
    private static function get_selector_column(system_report $definition, string $selector): ?column {
        $columns = $definition->get_selector_columns($selector);
        return (count($columns) === 1 && isset($columns[$selector])) ? $columns[$selector] : null;
    }

    /**
     * Returns formatter chosen in configured entry of selector, null means the column default.
     *
     * @param system_report $definition
     * @param string $selector
     * @return string|null
     */
    public static function get_entry_formatter(system_report $definition, string $selector): ?string {
        foreach (overlay::get_entries($definition, overlay::TYPE_COLUMN) as $entry) {
            if ($entry['selector'] === $selector) {
                $choices = self::get_formatter_choices($definition, $selector);
                return isset($choices[$entry['formatter'] ?? '']) ? $entry['formatter'] : null;
            }
        }
        return null;
    }

    /**
     * Returns option values the formatter of selector accepts.
     *
     * @param system_report $definition
     * @param string $selector
     * @param string|null $formatter formatter id, null means the column default
     * @param mixed $values
     * @return array name => value
     */
    public static function clean_format_options(
        system_report $definition,
        string $selector,
        ?string $formatter,
        mixed $values
    ): array {
        $column = self::get_selector_column($definition, $selector);
        if (!$column) {
            return [];
        }
        $formatters = $column->get_formatters();
        $instance = $formatters[$formatter ?? $column->get_default_formatter_id()] ?? null;
        return $instance ? $instance->clean_options($values) : [];
    }

    /**
     * Returns editor data of options of the column formatter.
     *
     * @param system_report $definition
     * @param array $entry column entry
     * @return array list of ['name', 'title', 'value', 'default', 'choices' => list of ['value', 'label']]
     */
    private static function export_format_options(system_report $definition, array $entry): array {
        $column = self::get_selector_column($definition, $entry['selector']);
        if (!$column) {
            return [];
        }
        $formatter = self::get_entry_formatter($definition, $entry['selector']);
        $values = self::clean_format_options($definition, $entry['selector'], $formatter, $entry['format'] ?? null);
        $result = [];
        foreach ($column->get_format_options($formatter) as $name => $option) {
            $choices = [];
            foreach ($option['choices'] as $value => $label) {
                $choices[] = ['value' => (string)$value, 'label' => clean_string($label)];
            }
            $result[] = [
                'name' => $name,
                'title' => clean_string($option['title']),
                'value' => $values[$name] ?? null,
                'default' => (string)$option['default'],
                'choices' => $choices,
            ];
        }
        return $result;
    }

    /**
     * Returns formatters administrators may choose for selector, columns of groups have no choice.
     *
     * @param system_report $definition
     * @param string $selector
     * @return string[] id => plain text title
     */
    public static function get_formatter_choices(system_report $definition, string $selector): array {
        $column = self::get_selector_column($definition, $selector);
        return $column ? $column->get_formatter_choices() : [];
    }

    /**
     * Returns editor data of filters, offered and addable in the order of filter names, unknown first.
     *
     * @param system_report $definition
     * @return array
     */
    private static function export_filters(system_report $definition): array {
        $entries = [];
        foreach (overlay::get_entries($definition, overlay::TYPE_FILTER) as $entry) {
            $entries[$entry['selector']] = $entry;
        }
        $items = [];
        $names = $definition->get_filter_names();
        foreach (array_diff(array_keys($entries), $names) as $selector) {
            $items[] = self::export_filter($definition, $selector, $entries[$selector]);
        }
        foreach ($names as $selector) {
            $items[] = self::export_filter($definition, $selector, $entries[$selector] ?? null);
        }
        return [
            'configured' => overlay::is_configured($definition, overlay::TYPE_FILTER),
            'items' => $items,
        ];
    }

    /**
     * Returns editor data of one filter.
     *
     * @param system_report $definition
     * @param string $selector
     * @param array|null $entry overlay entry, null when not offered
     * @return array
     */
    private static function export_filter(system_report $definition, string $selector, ?array $entry): array {
        $result = self::export_item($definition, overlay::TYPE_FILTER, $selector);
        $filter = self::get_filter($definition, $selector);
        $offered = $entry !== null;
        $entry ??= ['selector' => $selector, 'title' => null, 'preset' => false, 'presetvalue' => null]
            + overlay::get_flags(overlay::TYPE_FILTER);
        return $result + [
            'offered' => $offered,
            'customtitle' => $entry['title'],
            'flags' => self::export_flags($definition, overlay::TYPE_FILTER, $entry),
            'type' => $filter ? $filter::get_type_name() : null,
            'presetallowed' => $filter !== null,
            'preset' => $entry['preset'],
            'presetvalue' => $filter && $entry['presetvalue'] !== null ? $filter->clean_value($entry['presetvalue']) : null,
        ];
    }

    /**
     * Returns the filter of selector that may have preset value, placeholders and groups have none.
     *
     * @param system_report $definition
     * @param string $selector
     * @return filter|null
     */
    public static function get_filter(system_report $definition, string $selector): ?filter {
        $filter = $definition->get_selector_filters($selector)[$selector] ?? null;
        if (!$filter || $filter->is_placeholder()) {
            return null;
        }
        return $filter;
    }

    /**
     * Returns common editor data of selector.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @return array
     */
    private static function export_item(system_report $definition, string $type, string $selector): array {
        if ($type === overlay::TYPE_COLUMN) {
            $items = $definition->get_selector_columns($selector);
        } else {
            $items = $definition->get_selector_filters($selector);
        }
        /** @var column|filter|false $item */
        $item = $items[$selector] ?? reset($items);
        if (!$item) {
            return [
                'selector' => $selector,
                'title' => clean_string(get_string('report_unknownselector', 'tool_mureport', $selector)),
                'group' => null,
                'unknown' => true,
                'actions' => false,
            ];
        }
        return [
            'selector' => $selector,
            'title' => clean_string($item->get_title()),
            'group' => clean_string($definition->get_entity($item->get_alias())->get_title()),
            'unknown' => false,
            'actions' => $item instanceof column && $item->is_actions(),
        ];
    }

    /**
     * Returns flags that apply to selector.
     *
     * @param system_report $definition
     * @param string $type
     * @param array $entry
     * @return array flag => bool
     */
    private static function export_flags(system_report $definition, string $type, array $entry): array {
        $result = [];
        foreach (overlay::get_selector_flags($definition, $type, $entry['selector']) as $flag) {
            $result[$flag] = (bool)$entry[$flag];
        }
        return $result;
    }
}
