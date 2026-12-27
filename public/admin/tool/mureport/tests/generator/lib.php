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

use tool_mureport\mureport\system_report;
use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\registry;

/**
 * Advanced report builder generators.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class tool_mureport_generator extends component_generator_base {
    /**
     * Returns definition of system report given by class name or title.
     *
     * @param string $report
     * @return system_report
     */
    public function get_report_definition(string $report): system_report {
        foreach (registry::get_system_report_classes() as $classname) {
            if ($classname === ltrim($report, '\\') || $classname::get_title() === $report) {
                return registry::make_definition((int)registry::get_system_report($classname)->id);
            }
        }
        throw new coding_exception('Unknown system report: ' . $report);
    }

    /**
     * Append column to configured list of system report, the first column replaces code defaults.
     *
     * @param array|stdClass $record report, selector, optional checkcolumn, checkcell, title, formatter and format (JSON)
     * @return array stored entry
     */
    public function create_report_column(array|stdClass $record): array {
        return $this->append_entry(overlay::TYPE_COLUMN, (array)$record);
    }

    /**
     * Append filter to configured list of system report, the first filter replaces code defaults.
     *
     * @param array|stdClass $record report, selector, optional checkfilter, multisearch, title, preset and presetvalue (JSON)
     * @return array stored entry
     */
    public function create_report_filter(array|stdClass $record): array {
        return $this->append_entry(overlay::TYPE_FILTER, (array)$record);
    }

    /**
     * Change setting of system report.
     *
     * @param array|stdClass $record report, name, value (empty means default)
     */
    public function create_report_setting(array|stdClass $record): void {
        $record = (array)$record;
        $definition = $this->get_report_definition($record['report']);
        $value = ($record['value'] ?? '') === '' ? null : $record['value'];
        if ($value !== null && overlay::get_setting_types()[$record['name']] === 'bool') {
            $value = (bool)$value;
        }
        overlay::set_setting($definition, $record['name'], $value, (int)$definition->get_report_record()->revision);
    }

    /**
     * Append entry to stored list.
     *
     * @param string $type
     * @param array $record
     * @return array
     */
    private function append_entry(string $type, array $record): array {
        global $DB;

        $definition = $this->get_report_definition($record['report']);
        $selector = $record['selector'];
        $names = ($type === overlay::TYPE_COLUMN) ? $definition->get_column_names() : $definition->get_filter_names();
        if (!in_array($selector, $names, true)) {
            throw new coding_exception('Unknown selector: ' . $selector);
        }
        $field = $type . 'sjson';
        $reportrecord = $DB->get_record('tool_mureport_report', ['id' => $definition->get_reportid()], '*', MUST_EXIST);
        $entries = overlay::decode($reportrecord->$field, $type) ?? [];
        $entry = ['selector' => $selector];
        foreach (overlay::get_flags($type) as $flag => $default) {
            $value = $record[$flag] ?? '';
            $entry[$flag] = ($value === '') ? $default : (bool)$value;
        }
        $entry['title'] = overlay::clean_title($record['title'] ?? null);
        if ($type === overlay::TYPE_COLUMN) {
            $entry['formatter'] = overlay::clean_formatter($record['formatter'] ?? null);
            $format = $record['format'] ?? null;
            $entry['format'] = overlay::clean_format(is_string($format) ? json_decode($format, true) : $format);
        }
        if ($type === overlay::TYPE_FILTER) {
            $entry['preset'] = !empty($record['preset']);
            $value = ($record['presetvalue'] ?? '') === '' ? null : json_decode($record['presetvalue'], true);
            $entry['presetvalue'] = $entry['preset'] && is_array($value) ? $value : null;
        }
        $entries[] = $entry;
        $DB->update_record('tool_mureport_report', [
            'id' => $reportrecord->id,
            $field => json_encode($entries, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'revision' => $reportrecord->revision + 1,
            'timemodified' => time(),
        ]);
        return $entry;
    }
}
