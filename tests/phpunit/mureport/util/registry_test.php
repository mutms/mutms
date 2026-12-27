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

namespace tool_mureport\phpunit\mureport\util;

use tool_mureport\mureport\util\registry;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Report registry tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(registry::class)]
#[Group('MuTMS')]
final class registry_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_get_system_report(): void {
        global $DB;

        $this->assertSame(0, $DB->count_records('tool_mureport_type'));
        $this->assertSame(0, $DB->count_records('tool_mureport_report'));

        $report = registry::get_system_report(test_fixture_users::class);
        $type = $DB->get_record('tool_mureport_type', []);
        $this->assertSame('tool_mureport', $type->component);
        $this->assertSame(test_fixture_users::class, $type->classname);
        $this->assertSame('1', $type->systemreport);
        $this->assertSame($type->id, $report->typeid);
        $this->assertSame((string)SYSCONTEXTID, $report->contextid);
        $this->assertSame('0', $report->itemid);
        $this->assertSame(test_fixture_users::class, $report->classname);

        $report2 = registry::get_system_report('\\' . test_fixture_users::class);
        $this->assertEquals($report, $report2);
        $this->assertSame(1, $DB->count_records('tool_mureport_type'));
        $this->assertSame(1, $DB->count_records('tool_mureport_report'));
    }

    public function test_validate_system_report_class(): void {
        global $DB;

        $classes = [
            'tool_mureport\\local\\systemreports\\nonexistent',
            \tool_mureport\mureport\system_report::class,
            \tool_mureport\mureport\base::class,
            \stdClass::class,
            'TOOL_MUREPORT\\local\\systemreports\\users',
        ];
        foreach ($classes as $classname) {
            try {
                registry::get_system_report($classname);
                $this->fail('Exception expected: ' . $classname);
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
            }
        }
        $this->assertSame(0, $DB->count_records('tool_mureport_type'));
    }

    public function test_is_test_fixture(): void {
        $this->assertTrue(registry::is_test_fixture(\tool_mureport\mureport\system_report\test_fixture_users::class));
        $this->assertTrue(registry::is_test_fixture('tool_muprog\\mureport\\system_report\\test_fixture_programs'));
        $this->assertFalse(registry::is_test_fixture(\tool_mureport\mureport\system_report\reports::class));
        $this->assertFalse(registry::is_test_fixture('tool_muprog\\mureport\\system_report\\programs_test_fixture_x'));
        $this->assertFalse(registry::is_test_fixture('tool_muprog\\local\\test_fixture_programs'));
        $this->assertTrue(registry::is_test_site());
        $this->assertContains(
            \tool_mureport\mureport\system_report\test_fixture_users::class,
            registry::get_system_report_classes()
        );
    }

    public function test_sync_and_definition(): void {
        global $DB;
        $this->resetAfterTest();

        $classes = registry::get_system_report_classes();
        $this->assertContains(test_fixture_users::class, $classes);
        $this->assertContains(\tool_mureport\mureport\system_report\reports::class, $classes);
        $this->assertSame(0, $DB->count_records('tool_mureport_report'));
        registry::sync_system_reports();
        $this->assertSame(count($classes), $DB->count_records('tool_mureport_report'));
        registry::sync_system_reports();
        $this->assertSame(count($classes), $DB->count_records('tool_mureport_report'));

        $reportid = (int)registry::get_system_report(test_fixture_users::class)->id;
        $definition = registry::make_definition($reportid);
        $this->assertInstanceOf(test_fixture_users::class, $definition);
        $this->assertTrue($definition->is_definition_only());
        $this->assertSame($reportid, $definition->get_reportid());
        $report = registry::make_report($reportid, []);
        $this->assertFalse($report->is_definition_only());
        $this->assertSame($reportid, $report->get_reportid());

        $this->expectException(\core\exception\invalid_parameter_exception::class);
        registry::make_definition(-1);
    }

    public function test_all_report_names_define(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        foreach (registry::get_system_report_classes() as $classname) {
            $definition = $classname::make_definition();
            foreach ($definition->get_column_names() as $selector) {
                $this->assertSame([$selector], array_keys($definition->get_selector_columns($selector)), $selector);
            }
            foreach ($definition->get_filter_names() as $selector) {
                $this->assertSame([$selector], array_keys($definition->get_selector_filters($selector)), $selector);
            }
            foreach ($definition->get_default_column_selectors() as $entry) {
                $this->assertNotEmpty($definition->get_selector_columns($entry['selector']), $entry['selector']);
            }
            foreach ($definition->get_default_filter_selectors() as $entry) {
                $this->assertNotEmpty($definition->get_selector_filters($entry['selector']), $entry['selector']);
            }
        }
    }
}
