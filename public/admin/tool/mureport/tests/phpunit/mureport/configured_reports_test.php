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
// phpcs:disable moodle.Files.LineLength.TooLong
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\mureport;

use tool_mureport\mureport\request;
use tool_mureport\mureport\writer;
use tool_mureport\mureport\util\export;
use tool_mureport\mureport\util\registry;
use tool_mulib\local\profilefield_cache;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Group;

/**
 * Every column and filter of every system report configured into the report and executed.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversNothing]
#[Group('MuTMS')]
final class configured_reports_test extends \advanced_testcase {
    public function test_all_columns_and_filters(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'dept', 'name' => 'Dept', 'defaultdata' => 'None']);
        $generator->create_custom_profile_field(['datatype' => 'menu', 'shortname' => 'level', 'name' => 'Level', 'param1' => "Junior\nSenior"]);
        $generator->create_custom_profile_field(['datatype' => 'checkbox', 'shortname' => 'vip', 'name' => 'VIP']);
        $generator->create_custom_profile_field(['datatype' => 'datetime', 'shortname' => 'hired', 'name' => 'Hired', 'param1' => 2000, 'param2' => 2050]);
        $generator->create_user(['profile_field_dept' => 'Sales', 'profile_field_level' => 'Senior', 'profile_field_vip' => 1,
            'profile_field_hired' => make_timestamp(2020, 5, 1)]);
        $generator->create_user();
        profilefield_cache::add_supported_fields();
        profilefield_cache::populate_pending_fields(new \null_progress_trace());

        /** @var \tool_mureport_generator $reportgenerator */
        $reportgenerator = $generator->get_plugin_generator('tool_mureport');
        $samples = [['value' => 'a'], ['value' => 1], ['values' => ['a']], ['from' => 1, 'to' => time()], ['value' => 'CZ'],
            ['values' => ['CZ']], ['values' => ['1']], ['values' => ['manual']], ['values' => ['en']], ['value' => 'Senior'], ['values' => ['Senior']]];

        foreach (registry::get_system_report_classes() as $classname) {
            $constraints = $this->get_constraints($classname);
            if ($constraints === null) {
                continue;
            }
            $definition = $classname::make_definition();
            foreach ($definition->get_column_names() as $selector) {
                $reportgenerator->create_report_column(['report' => $classname, 'selector' => $selector, 'checkcolumn' => 0, 'checkcell' => 0]);
            }
            foreach ($definition->get_filter_names() as $selector) {
                $reportgenerator->create_report_filter(['report' => $classname, 'selector' => $selector, 'checkfilter' => 0]);
            }

            $report = $classname::make_instance(...$constraints);
            $columns = $report->get_columns();
            $this->assertNotEmpty($columns, $classname);
            $hasrows = (bool)$report->get_query()->get_page(new request())->export_rows();
            foreach ($columns as $id => $column) {
                if (!$column->is_sortable()) {
                    continue;
                }
                foreach (array_keys($column->get_sorts()) as $sort) {
                    foreach (['asc', 'desc'] as $direction) {
                        $request = new request([], [['column' => $id, 'sort' => $sort, 'direction' => $direction]]);
                        $rows = $report->get_query()->get_page($request)->export_rows();
                        $this->assertSame($hasrows, (bool)$rows, "$id $sort $direction");
                    }
                }
            }
            foreach ($report->get_filters() as $id => $filter) {
                $tested = false;
                $options = method_exists($filter, 'get_options') ? array_keys($filter->get_options()) : null;
                if ($options === []) {
                    continue;
                }
                $filtersamples = $options ? [['value' => (string)reset($options)], ['values' => [(string)reset($options)]]] : [];
                foreach (array_merge($samples, $filtersamples) as $sample) {
                    $value = $filter->clean_value($sample);
                    if ($value === null) {
                        continue;
                    }
                    $report->get_query()->get_page(new request([$id => $value]))->export_rows();
                    $tested = true;
                }
                $this->assertTrue($tested, $id);
            }
            $filepath = make_request_directory() . '/export.csv';
            export::write($report, new request(), writer::create('csv'), $filepath);
            $this->assertFileExists($filepath);
        }
    }

    /**
     * Returns constraint values of the current site for make_instance() parameters.
     *
     * @param string $classname
     * @return array|null name => value, null when a constraint is not known here
     */
    private function get_constraints(string $classname): ?array {
        global $USER;
        $result = [];
        foreach ((new \ReflectionMethod($classname, 'make_instance'))->getParameters() as $parameter) {
            if ($parameter->isOptional()) {
                continue;
            }
            $result[$parameter->getName()] = match ($parameter->getName()) {
                'contextid' => \context_system::instance()->id,
                'userid' => (int)$USER->id,
                'programid' => \core_component::get_component_directory('tool_muprog') ? $this->get_program_id() : null,
                'certificationid' => \core_component::get_component_directory('tool_mucertify')
                    ? (int)$this->get_assignment()->certificationid : null,
                'assignmentid' => \core_component::get_component_directory('tool_mucertify')
                    ? (int)$this->get_assignment()->id : null,
                default => null,
            };
            if ($result[$parameter->getName()] === null) {
                return null;
            }
        }
        return $result;
    }

    /**
     * Returns a tool_mucertify assignment of the current user.
     *
     * @return \stdClass
     */
    private function get_assignment(): \stdClass {
        global $DB, $USER;
        $certificationid = $DB->get_field('tool_mucertify_certification', 'id', ['idnumber' => 'configuredreports']);
        if (!$certificationid) {
            /** @var \tool_mucertify_generator $generator */
            $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
            $certificationid = $generator->create_certification(['idnumber' => 'configuredreports', 'sources' => ['manual' => []]])->id;
            $generator->create_certification_assignment(['certificationid' => $certificationid, 'userid' => $USER->id]);
        }
        return $DB->get_record('tool_mucertify_assignment', ['certificationid' => $certificationid, 'userid' => $USER->id], '*', MUST_EXIST);
    }

    /**
     * Returns id of a tool_muprog program with an allocation of the current user.
     *
     * @return int
     */
    private function get_program_id(): int {
        global $DB, $USER;
        $programid = $DB->get_field('tool_muprog_program', 'id', ['idnumber' => 'configuredreports']);
        if ($programid) {
            return (int)$programid;
        }
        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $program = $generator->create_program(['idnumber' => 'configuredreports', 'sources' => ['manual' => []]]);
        $generator->create_program_allocation(['programid' => $program->id, 'userid' => $USER->id]);
        return (int)$program->id;
    }
}
