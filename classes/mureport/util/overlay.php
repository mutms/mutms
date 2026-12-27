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
use core\exception\coding_exception;
use core\exception\moodle_exception;

/**
 * Configured column and filter lists of system reports.
 *
 * The lists replace code defaults completely, null means defaults. Entries are selectors with checks,
 * stored lists are never trusted: broken entries are skipped, unknown selectors produce nothing.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class overlay {
    /** @var string column list */
    public const TYPE_COLUMN = 'column';
    /** @var string filter list */
    public const TYPE_FILTER = 'filter';

    /**
     * Returns flags of list type with default values.
     *
     * @param string $type
     * @return array flag => default
     */
    public static function get_flags(string $type): array {
        return match ($type) {
            self::TYPE_COLUMN => ['checkcolumn' => true, 'checkcell' => true, 'showtitle' => false],
            self::TYPE_FILTER => ['checkfilter' => true, 'multisearch' => false],
            default => throw new coding_exception('Invalid overlay type: ' . $type),
        };
    }

    /**
     * Returns database field of list type.
     *
     * @param string $type
     * @return string
     */
    private static function get_field(string $type): string {
        self::get_flags($type);
        return $type . 'sjson';
    }

    /**
     * Decode stored list.
     *
     * @param string|null $json
     * @param string $type
     * @return array|null list of ['selector' => string, 'title' => ?string] + flags, columns have also 'formatter' => ?string
     *     and 'format' => ?array, filters 'preset' => bool and 'presetvalue' => ?array, null means code defaults
     */
    public static function decode(?string $json, string $type): ?array {
        $flags = self::get_flags($type);
        if ($json === null) {
            return null;
        }
        $data = json_decode($json, true);
        if (!is_array($data)) {
            return [];
        }
        $result = [];
        $selectors = [];
        foreach ($data as $item) {
            if (!is_array($item) || !isset($item['selector']) || !is_string($item['selector']) || $item['selector'] === '') {
                continue;
            }
            if (isset($selectors[$item['selector']])) {
                continue;
            }
            $selectors[$item['selector']] = true;
            $entry = ['selector' => $item['selector']];
            foreach ($flags as $flag => $default) {
                $entry[$flag] = is_bool($item[$flag] ?? null) ? $item[$flag] : $default;
            }
            $entry['title'] = self::clean_title($item['title'] ?? null);
            if ($type === self::TYPE_COLUMN) {
                $entry['formatter'] = self::clean_formatter($item['formatter'] ?? null);
                $entry['format'] = self::clean_format($item['format'] ?? null);
            }
            if ($type === self::TYPE_FILTER) {
                $entry['preset'] = is_bool($item['preset'] ?? null) ? $item['preset'] : false;
                $entry['presetvalue'] = $entry['preset'] && is_array($item['presetvalue'] ?? null) ? $item['presetvalue'] : null;
            }
            $result[] = $entry;
        }
        return $result;
    }

    /**
     * Returns names of report settings with their types.
     *
     * @return string[] name => 'bool' or 'text'
     */
    public static function get_setting_types(): array {
        return ['export' => 'bool', 'multisearch' => 'bool', 'multisearchlabel' => 'text'];
    }

    /**
     * Decode stored settings, invalid values are ignored.
     *
     * @param string|null $json
     * @return array name => value
     */
    public static function decode_settings(?string $json): array {
        if ($json === null) {
            return [];
        }
        $data = json_decode($json, true);
        if (!is_array($data)) {
            return [];
        }
        $result = [];
        foreach (self::get_setting_types() as $name => $type) {
            if ($type === 'bool' && is_bool($data[$name] ?? null)) {
                $result[$name] = $data[$name];
            } else if ($type === 'text') {
                $value = self::clean_title($data[$name] ?? null);
                if ($value !== null) {
                    $result[$name] = $value;
                }
            }
        }
        return $result;
    }

    /**
     * Returns current settings changed by administrator.
     *
     * @param system_report $definition
     * @return array name => value
     */
    public static function get_settings(system_report $definition): array {
        global $DB;
        $json = $DB->get_field('tool_mureport_report', 'settingsjson', ['id' => $definition->get_reportid()], MUST_EXIST);
        return self::decode_settings($json);
    }

    /**
     * Change one setting, null returns it to the default from code.
     *
     * @param system_report $definition
     * @param string $name
     * @param mixed $value
     * @param int $revision
     */
    public static function set_setting(system_report $definition, string $name, mixed $value, int $revision): void {
        $types = self::get_setting_types();
        if (!isset($types[$name])) {
            throw new coding_exception('Unknown report setting: ' . $name);
        }
        $settings = self::get_settings($definition);
        if ($types[$name] === 'text') {
            $value = self::clean_title($value);
        }
        if ($value === null) {
            unset($settings[$name]);
        } else {
            $settings[$name] = $types[$name] === 'bool' ? (bool)$value : $value;
        }
        $json = $settings ? json_encode($settings, JSON_THROW_ON_ERROR) : null;
        self::update($definition, ['settingsjson' => $json], $revision);
    }

    /**
     * Clean custom title template.
     *
     * @param mixed $title
     * @return string|null
     */
    public static function clean_title(mixed $title): ?string {
        if (!is_string($title)) {
            return null;
        }
        $title = trim(clean_param($title, PARAM_TEXT));
        if ($title === '') {
            return null;
        }
        return \core_text::substr($title, 0, 255);
    }

    /**
     * Clean formatter id, null means the column default.
     *
     * @param mixed $formatter
     * @return string|null
     */
    public static function clean_formatter(mixed $formatter): ?string {
        if (!is_string($formatter) || !preg_match('/^[a-z][a-z0-9]*$/D', $formatter)) {
            return null;
        }
        return $formatter;
    }

    /**
     * Clean formatter option values, names and values are checked again by the formatter when used.
     *
     * @param mixed $format
     * @return array|null name => value, null means formatter defaults
     */
    public static function clean_format(mixed $format): ?array {
        if (!is_array($format)) {
            return null;
        }
        $result = [];
        foreach ($format as $name => $value) {
            if (is_string($name) && preg_match('/^[a-z][a-z0-9]*$/D', $name) && is_string($value) && strlen($value) <= 100) {
                $result[$name] = $value;
            }
        }
        return $result ?: null;
    }

    /**
     * Returns current list of report, configured or code defaults.
     *
     * @param system_report $definition
     * @param string $type
     * @return array list of entries as returned by decode()
     */
    public static function get_entries(system_report $definition, string $type): array {
        $entries = self::decode(self::load($definition, $type), $type);
        if ($entries !== null) {
            return $entries;
        }
        if ($type === self::TYPE_COLUMN) {
            return array_map(
                fn(array $entry): array => $entry + ['title' => null, 'formatter' => null, 'format' => null],
                $definition->get_default_column_selectors()
            );
        }
        $presets = $definition->get_default_preset_filters();
        return array_map(fn(array $entry): array => $entry + [
            'title' => null,
            'preset' => array_key_exists($entry['selector'], $presets),
            'presetvalue' => $presets[$entry['selector']] ?? null,
        ], $definition->get_default_filter_selectors());
    }

    /**
     * Is the list configured?
     *
     * @param system_report $definition
     * @param string $type
     * @return bool
     */
    public static function is_configured(system_report $definition, string $type): bool {
        return self::load($definition, $type) !== null;
    }

    /**
     * Load current stored list, never cached.
     *
     * @param system_report $definition
     * @param string $type
     * @return string|null
     */
    private static function load(system_report $definition, string $type): ?string {
        global $DB;
        return $DB->get_field('tool_mureport_report', self::get_field($type), ['id' => $definition->get_reportid()], MUST_EXIST);
    }

    /**
     * Returns selectors that may be added to the list.
     *
     * @param system_report $definition
     * @param string $type
     * @return string[]
     */
    public static function get_addable_selectors(system_report $definition, string $type): array {
        $used = array_column(self::get_entries($definition, $type), 'selector');
        $names = ($type === self::TYPE_COLUMN) ? $definition->get_column_names() : $definition->get_filter_names();
        return array_values(array_diff($names, $used));
    }

    /**
     * Returns title of selector, null for unknown selectors.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @return string|null
     */
    public static function get_selector_title(system_report $definition, string $type, string $selector): ?string {
        if ($type === self::TYPE_COLUMN) {
            $items = $definition->get_selector_columns($selector);
        } else {
            $items = $definition->get_selector_filters($selector);
        }
        $item = $items[$selector] ?? reset($items);
        if (!$item) {
            return null;
        }
        $entity = $definition->get_entity($item->get_alias());
        $title = $item->get_title();
        if (count($definition->get_entity_aliases()) > 1) {
            $a = (object)['entity' => $entity->get_title(), 'title' => $title];
            $title = get_string('ui_qualifiedtitle', 'tool_mureport', $a);
        }
        return $title;
    }

    /**
     * Returns names of flags that apply to selector, actions columns have only showtitle.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @return string[]
     */
    public static function get_selector_flags(system_report $definition, string $type, string $selector): array {
        $flags = array_keys(self::get_flags($type));
        if ($type === self::TYPE_FILTER) {
            foreach ($definition->get_selector_filters($selector) as $filter) {
                if ($filter->supports_multisearch()) {
                    return $flags;
                }
            }
            return array_values(array_diff($flags, ['multisearch']));
        }
        $items = $definition->get_selector_columns($selector);
        $item = $items[$selector] ?? reset($items);
        if ($item && $item->is_actions()) {
            return ['showtitle'];
        }
        return array_values(array_diff($flags, ['showtitle']));
    }

    /**
     * Add selector, columns at the end of list, filters at their place in the order of filter names.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @param int $revision revision the change is based on
     */
    public static function add(system_report $definition, string $type, string $selector, int $revision): void {
        if (!in_array($selector, self::get_addable_selectors($definition, $type), true)) {
            throw new coding_exception('Selector cannot be added: ' . $selector);
        }
        $entries = self::get_entries($definition, $type);
        $entry = ['selector' => $selector] + self::get_flags($type) + ['title' => null];
        if ($type === self::TYPE_COLUMN) {
            $entries[] = $entry + ['formatter' => null, 'format' => null];
        } else {
            $entry += ['preset' => false, 'presetvalue' => null];
            $order = array_flip($definition->get_filter_names());
            $position = count($entries);
            foreach ($entries as $index => $other) {
                if (isset($order[$other['selector']]) && $order[$other['selector']] > $order[$selector]) {
                    $position = $index;
                    break;
                }
            }
            array_splice($entries, $position, 0, [$entry]);
        }
        self::save($definition, $type, $entries, $revision);
    }

    /**
     * Remove selector from list.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @param int $revision
     */
    public static function remove(system_report $definition, string $type, string $selector, int $revision): void {
        $entries = self::get_entries($definition, $type);
        $index = self::find($entries, $selector);
        unset($entries[$index]);
        self::save($definition, $type, array_values($entries), $revision);
    }

    /**
     * Move selector to position in list.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @param int $position new index, limited to the list
     * @param int $revision
     */
    public static function move(system_report $definition, string $type, string $selector, int $position, int $revision): void {
        $entries = self::get_entries($definition, $type);
        $index = self::find($entries, $selector);
        $position = max(0, min($position, count($entries) - 1));
        if ($position === $index) {
            return;
        }
        $entry = array_splice($entries, $index, 1);
        array_splice($entries, $position, 0, $entry);
        self::save($definition, $type, $entries, $revision);
    }

    /**
     * Update checks, custom title and preset of selector.
     *
     * Preset values are stored as given, reports ignore values their filters reject.
     *
     * @param system_report $definition
     * @param string $type
     * @param string $selector
     * @param array $values flag => bool, 'title' => custom title template or null,
     *     columns also 'formatter' => formatter id or null and 'format' => formatter options or null,
     *     filters also 'preset' => bool and 'presetvalue' => array or null
     * @param int $revision
     */
    public static function update_entry(
        system_report $definition,
        string $type,
        string $selector,
        array $values,
        int $revision
    ): void {
        $entries = self::get_entries($definition, $type);
        $index = self::find($entries, $selector);
        foreach (self::get_flags($type) as $flag => $default) {
            if (array_key_exists($flag, $values)) {
                $entries[$index][$flag] = (bool)$values[$flag];
            }
        }
        if (array_key_exists('title', $values)) {
            $entries[$index]['title'] = self::clean_title($values['title']);
        }
        if ($type === self::TYPE_COLUMN && array_key_exists('formatter', $values)) {
            $entries[$index]['formatter'] = self::clean_formatter($values['formatter']);
        }
        if ($type === self::TYPE_COLUMN && array_key_exists('format', $values)) {
            $entries[$index]['format'] = self::clean_format($values['format']);
        }
        if ($type === self::TYPE_FILTER) {
            if (array_key_exists('preset', $values)) {
                $entries[$index]['preset'] = (bool)$values['preset'];
            }
            if (array_key_exists('presetvalue', $values)) {
                $entries[$index]['presetvalue'] = is_array($values['presetvalue']) ? $values['presetvalue'] : null;
            }
            if (!$entries[$index]['preset']) {
                $entries[$index]['presetvalue'] = null;
            }
        }
        self::save($definition, $type, $entries, $revision);
    }

    /**
     * Return lists to code defaults.
     *
     * @param system_report $definition
     * @param int $revision
     * @param string|null $type list type, 'setting' for settings, null means everything
     */
    public static function reset(system_report $definition, int $revision, ?string $type = null): void {
        if ($type === null) {
            $fields = ['columnsjson' => null, 'filtersjson' => null, 'settingsjson' => null];
        } else if ($type === 'setting') {
            $fields = ['settingsjson' => null];
        } else {
            $fields = [self::get_field($type) => null];
        }
        self::update($definition, $fields, $revision);
    }

    /**
     * Find selector in list.
     *
     * @param array $entries
     * @param string $selector
     * @return int index
     */
    private static function find(array $entries, string $selector): int {
        foreach ($entries as $index => $entry) {
            if ($entry['selector'] === $selector) {
                return $index;
            }
        }
        throw new coding_exception('Selector is not in list: ' . $selector);
    }

    /**
     * Store list.
     *
     * @param system_report $definition
     * @param string $type
     * @param array $entries
     * @param int $revision
     */
    private static function save(system_report $definition, string $type, array $entries, int $revision): void {
        $json = json_encode(array_values($entries), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        self::update($definition, [self::get_field($type) => $json], $revision);
    }

    /**
     * Update report record when revision matches.
     *
     * @param system_report $definition
     * @param array $fields
     * @param int $revision
     */
    private static function update(system_report $definition, array $fields, int $revision): void {
        global $DB;

        $reportid = $definition->get_reportid();
        if ((int)$DB->get_field('tool_mureport_report', 'revision', ['id' => $reportid], MUST_EXIST) !== $revision) {
            throw new moodle_exception('error_reportchanged', 'tool_mureport');
        }
        $sets = [];
        $params = ['id' => $reportid, 'revision' => $revision, 'newrevision' => $revision + 1, 'now' => time()];
        foreach ($fields as $field => $value) {
            $sets[] = "$field = :$field";
            $params[$field] = $value;
        }
        $sets = implode(', ', $sets);
        $sql = "UPDATE {tool_mureport_report}
                   SET $sets, revision = :newrevision, timemodified = :now
                 WHERE id = :id AND revision = :revision";
        $DB->execute($sql, $params);
    }
}
