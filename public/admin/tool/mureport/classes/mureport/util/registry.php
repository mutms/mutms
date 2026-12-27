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
use tool_mulib\local\mudb;
use core\exception\coding_exception;
use core\exception\invalid_parameter_exception;
use stdClass;

/**
 * Registry of report types and reports.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class registry {
    /**
     * Validate system report class name.
     *
     * @param string $classname
     */
    public static function validate_system_report_class(string $classname): void {
        if (!class_exists($classname) || !is_subclass_of($classname, system_report::class)) {
            throw new coding_exception('Invalid system report class: ' . $classname);
        }
        if (self::is_test_fixture($classname) && !self::is_test_site()) {
            throw new coding_exception('Invalid system report class: ' . $classname);
        }
        $reflection = new \ReflectionClass($classname);
        if ($reflection->isAbstract() || $reflection->getName() !== ltrim($classname, '\\')) {
            throw new coding_exception('Invalid system report class: ' . $classname);
        }
    }

    /**
     * Is the class a test fixture report, named test_fixture_* in the mureport\system_report namespace?
     *
     * @param string $classname
     * @return bool
     */
    public static function is_test_fixture(string $classname): bool {
        return (bool)preg_match('/\\\\mureport\\\\system_report\\\\test_fixture_[a-z0-9_]+$/D', $classname);
    }

    /**
     * Are test fixture reports allowed, on Behat sites and in PHPUnit tests only.
     *
     * @return bool
     */
    public static function is_test_site(): bool {
        return defined('BEHAT_SITE_RUNNING') || (defined('PHPUNIT_TEST') && PHPUNIT_TEST);
    }

    /**
     * Returns system report record, report type and report records are created on first use.
     *
     * @param string $classname
     * @return stdClass tool_mureport_report record with extra classname property
     */
    public static function get_system_report(string $classname): stdClass {
        global $DB;

        $classname = ltrim($classname, '\\');
        self::validate_system_report_class($classname);

        $type = $DB->get_record('tool_mureport_type', ['classname' => $classname]);
        if (!$type) {
            $component = \core_component::get_component_from_classname($classname);
            if (!$component) {
                throw new coding_exception('Invalid system report class: ' . $classname);
            }
            $record = [
                'component' => $component,
                'classname' => $classname,
                'systemreport' => 1,
                'timecreated' => time(),
            ];
            mudb::insert_record_if_missing('tool_mureport_type', $record, ['classname']);
            $type = $DB->get_record('tool_mureport_type', ['classname' => $classname], '*', MUST_EXIST);
        }

        $conditions = ['typeid' => $type->id, 'contextid' => SYSCONTEXTID, 'itemid' => 0];
        $report = $DB->get_record('tool_mureport_report', $conditions);
        if (!$report) {
            mudb::insert_record_if_missing(
                'tool_mureport_report',
                $conditions + ['timecreated' => time()],
                ['typeid', 'contextid', 'itemid']
            );
            $report = $DB->get_record('tool_mureport_report', $conditions, '*', MUST_EXIST);
        }
        $report->classname = $classname;

        return $report;
    }

    /**
     * Make report from address used in routes: report id and constraint values.
     *
     * Values are cleaned by the declared types of make_instance() parameters of the report class,
     * unknown, missing or mistyped parameters mean invalid address.
     *
     * @param int $reportid
     * @param array $constraints name => scalar value
     * @return system_report
     */
    public static function make_report(int $reportid, array $constraints): system_report {
        $record = self::get_system_report_record($reportid);
        $classname = $record->classname;
        if (!method_exists($classname, 'make_instance')) {
            throw new invalid_parameter_exception('Invalid report');
        }

        $method = new \ReflectionMethod($classname, 'make_instance');
        $args = [];
        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->getName();
            if (!array_key_exists($name, $constraints) || $constraints[$name] === null) {
                continue;
            }
            $args[$name] = self::clean_constraint_value($constraints[$name], $parameter->getType());
            unset($constraints[$name]);
        }
        foreach ($constraints as $name => $value) {
            if ($value !== null) {
                throw new invalid_parameter_exception('Unknown constraint: ' . $name);
            }
        }
        try {
            $report = $classname::make_instance(...$args);
        } catch (\Error | coding_exception $ex) {
            throw new invalid_parameter_exception('Invalid constraints');
        }
        if (!$report instanceof system_report || get_class($report) !== $classname) {
            throw new invalid_parameter_exception('Invalid report');
        }
        $report->set_report_record($record);
        return $report;
    }

    /**
     * Make definition of system report without constraints.
     *
     * @param int $reportid
     * @return system_report
     */
    public static function make_definition(int $reportid): system_report {
        $record = self::get_system_report_record($reportid);
        $classname = $record->classname;
        $report = $classname::make_definition();
        $report->set_report_record($record);
        return $report;
    }

    /**
     * Returns system report record with classname property.
     *
     * @param int $reportid
     * @return stdClass
     */
    private static function get_system_report_record(int $reportid): stdClass {
        global $DB;

        $sql = "SELECT r.*, t.classname, t.systemreport
                  FROM {tool_mureport_report} r
                  JOIN {tool_mureport_type} t ON t.id = r.typeid
                 WHERE r.id = :reportid";
        $record = $DB->get_record_sql($sql, ['reportid' => $reportid]);
        if (!$record || !$record->systemreport) {
            throw new invalid_parameter_exception('Invalid report');
        }
        try {
            self::validate_system_report_class($record->classname);
        } catch (coding_exception) {
            throw new invalid_parameter_exception('Invalid report');
        }
        unset($record->systemreport);
        return $record;
    }

    /**
     * Returns classes of system reports available on this site.
     *
     * @return string[]
     */
    public static function get_system_report_classes(): array {
        $result = [];
        $classes = \core_component::get_component_classes_in_namespace(null, 'mureport\\system_report');
        foreach (array_keys($classes) as $classname) {
            try {
                self::validate_system_report_class($classname);
            } catch (coding_exception) {
                continue;
            }
            if ($classname::is_available()) {
                $result[] = $classname;
            }
        }
        sort($result);
        return $result;
    }

    /**
     * Create missing records of available system reports.
     */
    public static function sync_system_reports(): void {
        foreach (self::get_system_report_classes() as $classname) {
            self::get_system_report($classname);
        }
    }

    /**
     * Clean constraint value by declared parameter type.
     *
     * @param mixed $value
     * @param \ReflectionType|null $type
     * @return int|string|bool|float
     */
    private static function clean_constraint_value(mixed $value, ?\ReflectionType $type): int|string|bool|float {
        if (!is_scalar($value) || !$type instanceof \ReflectionNamedType) {
            throw new invalid_parameter_exception('Invalid constraint value');
        }
        $value = is_bool($value) ? (string)(int)$value : (string)$value;
        switch ($type->getName()) {
            case 'int':
                if (!preg_match('/^-?[0-9]{1,18}$/D', $value)) {
                    throw new invalid_parameter_exception('Invalid constraint value');
                }
                return (int)$value;
            case 'string':
                return $value;
            case 'bool':
                if ($value !== '0' && $value !== '1') {
                    throw new invalid_parameter_exception('Invalid constraint value');
                }
                return (bool)$value;
            case 'float':
                if (!is_numeric($value)) {
                    throw new invalid_parameter_exception('Invalid constraint value');
                }
                return (float)$value;
        }
        throw new invalid_parameter_exception('Invalid constraint value');
    }
}
