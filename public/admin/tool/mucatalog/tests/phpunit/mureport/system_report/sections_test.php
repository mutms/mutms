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
// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace tool_mucatalog\phpunit\mureport\system_report;

use tool_mucatalog\mureport\system_report\sections;
use tool_mucatalog\local\util;
use tool_mureport\mureport\request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Catalogue sections report tests.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(sections::class)]
#[CoversClass(\tool_mucatalog\mureport\entity\section::class)]
#[Group('MuTMS')]
final class sections_test extends \advanced_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Returns exported rows.
     *
     * @param int $id constraint value
     * @param request $request
     * @return array
     */
    private function get_rows(int $id, request $request = new request([])): array {
        $report = sections::make_instance($id);
        $report->require_access();
        return $report->get_query()->get_page($request)->export_rows();
    }

    /**
     * Returns names of report rows.
     *
     * @param int $id constraint value
     * @param string $column
     * @param request $request
     * @return string[]
     */
    private function get_names(int $id, string $column, request $request = new request([])): array {
        return array_map(fn(array $row): string => strip_tags($row['cells'][$column]), $this->get_rows($id, $request));
    }

    /**
     * Returns action names of a row.
     *
     * @param array $row
     * @param string $column
     * @return string[]
     */
    private function get_actions(array $row, string $column): array {
        return array_column($row['actions'][$column] ?? [], 'name');
    }

    public function test_rows(): void {
        global $DB;

        /** @var \tool_mucatalog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $category1 = $this->getDataGenerator()->create_category();
        $category2 = $this->getDataGenerator()->create_category(['parent' => $category1->id]);
        $catcontext1 = \context_coursecat::instance($category1->id);
        $catcontext2 = \context_coursecat::instance($category2->id);
        $syscontext = \context_system::instance();
        $cohort = $this->getDataGenerator()->create_cohort(['name' => 'Cohort X']);

        $record0 = $generator->create_section(['name' => 'Alpha', 'uservisible' => 0, 'cohortvisible' => [$cohort->id], 'status' => util::STATUS_ACTIVE]);
        $record1 = $generator->create_section(['name' => 'Beta', 'contextid' => $catcontext1->id, 'guestvisible' => 1, 'status' => util::STATUS_DRAFT]);
        $generator->create_section(['name' => 'Gamma', 'contextid' => $catcontext2->id, 'frontpagepriority' => 5]);
        $course = $this->getDataGenerator()->create_course();
        $generator->create_item(['sectionid' => $record0->id, 'type' => 'course', 'referenceid' => $course->id]);

        $this->setAdminUser();
        $this->assertSame(['Alpha', 'Beta', 'Gamma'], $this->get_names($syscontext->id, 'section:name'));
        $this->assertSame(['Beta', 'Gamma'], $this->get_names($catcontext1->id, 'section:name'));
        $this->assertSame(['Gamma'], $this->get_names($catcontext2->id, 'section:name'));
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'section:name', new request([], null, 0, null, 'bet')));
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'section:name', new request(['section:guestvisible' => ['value' => 1]])));
        $this->assertSame(['Gamma'], $this->get_names($syscontext->id, 'section:name', new request(['section:frontpageshow' => ['value' => 1]])));
        $category = new request(['section:category' => ['values' => [(string)$catcontext1->id]]]);
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'section:name', $category));

        $rows = $this->get_rows($syscontext->id);
        $this->assertStringContainsString('/admin/tool/mucatalog/management/section.php?id=' . $record0->id, $rows[0]['cells']['section:name']);
        $this->assertStringContainsString('/admin/tool/mucatalog/management/section_items.php?id=' . $record0->id, $rows[0]['cells']['section:itemcount']);
        $this->assertSame('1', strip_tags($rows[0]['cells']['section:itemcount']));
        $this->assertStringContainsString('Cohort X', $rows[0]['cells']['section:cohortvisible']);
        $this->assertSame('', $rows[1]['cells']['section:cohortvisible']);
        $this->assertSame('5', $rows[2]['cells']['section:frontpagepriority']);
        $this->assertSame('Yes', $rows[2]['cells']['section:frontpageshow']);
        $this->assertArrayNotHasKey('section:hiddenfromtenants', $rows[0]['cells']);
        $this->assertSame(['update', 'archive'], $this->get_actions($rows[0], 'section:actions'));
        $this->assertSame(['update', 'activate', 'delete'], $this->get_actions($rows[1], 'section:actions'));
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'section:name', new request(['section:status' => ['values' => [(string)util::STATUS_DRAFT]]])));
        $this->assertSame('Active', $rows[0]['cells']['section:status']);
        $this->assertSame([false, true, false], array_column($rows, 'muted'));

        $viewer = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/mucatalog:view', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $viewer->id, $catcontext1->id);
        $this->setUser($viewer);
        $this->assertSame(['Beta', 'Gamma'], $this->get_names($catcontext1->id, 'section:name'));
        $this->assertSame([], $this->get_actions($this->get_rows($catcontext1->id)[0], 'section:actions'));
        try {
            $this->get_rows($syscontext->id);
            $this->fail('Exception expected');
        } catch (\core\exception\required_capability_exception $ex) {
            $this->assertInstanceOf(\core\exception\required_capability_exception::class, $ex);
        }
        $this->assertSame($record1->id, $DB->get_field('tool_mucatalog_section', 'id', ['name' => 'Beta']));
    }

    public function test_invalid_context(): void {
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        sections::make_instance(\context_course::instance($course->id)->id)->require_access();
    }
}
