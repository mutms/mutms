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
use tool_mulib\local\mulib;
use core\exception\invalid_parameter_exception;
use core\exception\required_capability_exception;
use stdClass;

/**
 * Saved filters of reports: filter values only, never multi-search text, sorting or constraints.
 *
 * Stored values are validated every time they are loaded, filters that are missing or reject their value
 * are reported as problems, never as errors.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class saved_filters {
    /** @var int maximum length of names */
    public const MAX_NAME_LENGTH = 254;

    /**
     * Can the current user save filters?
     *
     * @return bool
     */
    public static function can_save(): bool {
        return has_capability('tool/mureport:manageownfilters', \core\context\system::instance());
    }

    /**
     * Clean filter values against the report.
     *
     * @param system_report $report
     * @param mixed $filters filter id => raw value
     * @return array [filter id => cleaned value, list of filter ids with problems]
     */
    public static function clean(system_report $report, mixed $filters): array {
        $values = [];
        $problems = [];
        if (!is_array($filters)) {
            return [$values, $problems];
        }
        $reportfilters = $report->get_filters();
        foreach ($filters as $id => $value) {
            $id = (string)$id;
            $filter = $reportfilters[$id] ?? null;
            $cleaned = $filter ? $filter->clean_value($value) : null;
            if ($cleaned === null) {
                $problems[] = $id;
                continue;
            }
            $values[$id] = $cleaned;
        }
        ksort($values);
        return [$values, $problems];
    }

    /**
     * Returns saved filters of the current user for the report.
     *
     * @param system_report $report
     * @return array list of ['id', 'name', 'filters', 'problems', 'own']
     */
    public static function get_list(system_report $report): array {
        global $DB, $USER;

        $records = $DB->get_records('tool_mureport_saved_filter', ['reportid' => $report->get_reportid(), 'userid' => $USER->id]);
        $result = [];
        foreach ($records as $record) {
            $result[] = self::export($report, $record);
        }
        \core_collator::asort_array_of_arrays_by_key($result, 'name');
        return array_values($result);
    }

    /**
     * Export saved filter for UI, the name is HTML.
     *
     * @param system_report $report
     * @param stdClass $record
     * @return array
     */
    private static function export(system_report $report, stdClass $record): array {
        global $USER;

        $filters = json_decode((string)$record->filtersjson, true);
        [$values, $problems] = self::clean($report, $filters);
        if (!is_array($filters)) {
            $problems[] = '';
        }
        return [
            'id' => (int)$record->id,
            'name' => clean_string((string)$record->name),
            'filters' => (object)$values,
            'problems' => $problems,
            'own' => (int)$record->userid === (int)$USER->id,
        ];
    }

    /**
     * Create or update own saved filter.
     *
     * @param system_report $report
     * @param int|null $id null means new saved filter
     * @param string $name
     * @param array $filters filter id => raw value, invalid values are not saved
     * @return int saved filter id
     */
    public static function save(system_report $report, ?int $id, string $name, array $filters): int {
        global $DB, $USER;

        if (!self::can_save()) {
            throw new required_capability_exception(
                \core\context\system::instance(),
                'tool/mureport:manageownfilters',
                'nopermissions',
                ''
            );
        }
        $name = self::clean_name($name);
        [$values] = self::clean($report, $filters);
        $now = time();
        if ($id) {
            $record = self::get_own($report, $id);
            $record->name = $name;
            $record->filtersjson = mulib::json_encode((object)$values);
            $record->revision++;
            $record->timemodified = $now;
            $DB->update_record('tool_mureport_saved_filter', $record);
            return (int)$record->id;
        }
        $record = (object)[
            'reportid' => $report->get_reportid(),
            'userid' => $USER->id,
            'name' => $name,
            'filtersjson' => mulib::json_encode((object)$values),
            'revision' => 1,
            'timecreated' => $now,
            'timemodified' => $now,
        ];
        return (int)$DB->insert_record('tool_mureport_saved_filter', $record);
    }

    /**
     * Rename own saved filter, values are kept.
     *
     * @param system_report $report
     * @param int $id
     * @param string $name
     */
    public static function rename(system_report $report, int $id, string $name): void {
        global $DB;

        if (!self::can_save()) {
            throw new required_capability_exception(
                \core\context\system::instance(),
                'tool/mureport:manageownfilters',
                'nopermissions',
                ''
            );
        }
        $record = self::get_own($report, $id);
        $record->name = self::clean_name($name);
        $record->revision++;
        $record->timemodified = time();
        $DB->update_record('tool_mureport_saved_filter', $record);
    }

    /**
     * Clean name of saved filter.
     *
     * @param string $name
     * @return string
     */
    private static function clean_name(string $name): string {
        $name = trim(clean_param($name, PARAM_TEXT));
        if ($name === '' || \core_text::strlen($name) > self::MAX_NAME_LENGTH) {
            throw new invalid_parameter_exception('Invalid name');
        }
        return $name;
    }

    /**
     * Delete own saved filter.
     *
     * @param system_report $report
     * @param int $id
     */
    public static function delete(system_report $report, int $id): void {
        global $DB;

        $record = self::get_own($report, $id);
        $DB->delete_records('tool_mureport_saved_filter', ['id' => $record->id]);
    }

    /**
     * Returns own saved filter of the report.
     *
     * @param system_report $report
     * @param int $id
     * @return stdClass
     */
    private static function get_own(system_report $report, int $id): stdClass {
        global $DB, $USER;

        $conditions = ['id' => $id, 'reportid' => $report->get_reportid(), 'userid' => $USER->id];
        $record = $DB->get_record('tool_mureport_saved_filter', $conditions);
        if (!$record) {
            throw new invalid_parameter_exception('Invalid saved filter');
        }
        return $record;
    }
}
