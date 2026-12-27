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

use tool_mucatalog\mureport\system_report\section_items;
use tool_mucatalog\local\util;
use tool_mureport\mureport\request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Section items report tests.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(section_items::class)]
#[CoversClass(\tool_mucatalog\mureport\entity\item::class)]
#[Group('MuTMS')]
final class section_items_test extends \advanced_testcase {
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
        $report = section_items::make_instance($id);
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

    /**
     * Create a section with items and return report constraint value.
     *
     * @return array [constraint id, items]
     */
    private function create_data(): array {
        /** @var \tool_mucatalog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $category = $this->getDataGenerator()->create_category();
        $section = $generator->create_section(['name' => 'Section 1', 'status' => util::STATUS_ACTIVE,
            'contextid' => \context_coursecat::instance($category->id)->id]);
        $section2 = $generator->create_section(['name' => 'Section 2', 'status' => util::STATUS_ACTIVE]);
        $course1 = $this->getDataGenerator()->create_course(['fullname' => 'Course A']);
        $course2 = $this->getDataGenerator()->create_course(['fullname' => 'Course B']);
        $course3 = $this->getDataGenerator()->create_course(['fullname' => 'Course C']);
        $items = [
            $generator->create_item(['sectionid' => $section->id, 'type' => 'course', 'referenceid' => $course1->id]),
            $generator->create_item(['sectionid' => $section->id, 'type' => 'course', 'referenceid' => $course2->id,
                'status' => util::STATUS_DRAFT, 'hiddenbefore' => time() + DAYSECS]),
            $generator->create_item(['sectionid' => $section2->id, 'type' => 'course', 'referenceid' => $course3->id]),
        ];
        return [$section->id, $items];
    }

    public function test_rows(): void {
        [$sectionid, $items] = $this->create_data();

        $this->setAdminUser();
        $this->assertSame(['Course A', 'Course B'], $this->get_names($sectionid, 'item:name'));
        $this->assertSame(['Course B'], $this->get_names($sectionid, 'item:name', new request([], null, 0, null, 'B')));
        $draft = new request(['item:status' => ['values' => [(string)util::STATUS_DRAFT]]]);
        $this->assertSame(['Course B'], $this->get_names($sectionid, 'item:name', $draft));
        $this->assertSame(['Course A', 'Course B'], $this->get_names($sectionid, 'item:name', new request(['item:type' => ['values' => ['course']]])));

        $rows = $this->get_rows($sectionid);
        $this->assertStringContainsString('/admin/tool/mucatalog/management/item.php?id=' . $items[0]->id, $rows[0]['cells']['item:name']);
        $this->assertSame('Course', $rows[0]['cells']['item:type']);
        $this->assertStringContainsString('/course/view.php?id=' . $items[0]->referenceid, $rows[0]['cells']['item:reference']);
        $this->assertSame('Active', $rows[0]['cells']['item:status']);
        $this->assertSame([false, true], array_column($rows, 'muted'));
        $this->assertSame('', $rows[0]['cells']['item:hiddenbefore']);
        $this->assertNotSame('', $rows[1]['cells']['item:hiddenbefore']);
        $this->assertSame(['update', 'move', 'archive', 'delete'], $this->get_actions($rows[0], 'item:actions'));
        $this->assertSame(['update', 'move', 'activate', 'delete'], $this->get_actions($rows[1], 'item:actions'));

        $viewer = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/mucatalog:view', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $viewer->id, \context_system::instance()->id);
        $this->setUser($viewer);
        $this->assertSame([], $this->get_actions($this->get_rows($sectionid)[0], 'item:actions'));

        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\core\exception\required_capability_exception::class);
        $this->get_rows($sectionid);
    }

    public function test_invalid_section(): void {
        $this->setAdminUser();
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        section_items::make_instance(-1)->require_access();
    }
}
