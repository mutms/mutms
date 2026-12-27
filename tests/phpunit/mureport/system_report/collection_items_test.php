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

use tool_mucatalog\mureport\system_report\collection_items;
use tool_mucatalog\local\util;
use tool_mureport\mureport\request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Collection items report tests.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(collection_items::class)]
#[Group('MuTMS')]
final class collection_items_test extends \advanced_testcase {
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
        $report = collection_items::make_instance($id);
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
        $collection = $generator->create_collection(['name' => 'Collection 1',
            'contextid' => \context_coursecat::instance($category->id)->id]);
        $generator->create_collection_item(['collectionid' => $collection->id, 'itemid' => $items[0]->id]);
        $generator->create_collection_item(['collectionid' => $collection->id, 'itemid' => $items[2]->id]);
        return [$collection->id, $items];
    }

    public function test_rows(): void {
        global $DB;
        [$collectionid, $items] = $this->create_data();

        $this->setAdminUser();
        $this->assertSame(['Course A', 'Course C'], $this->get_names($collectionid, 'item:name'));
        $this->assertSame(['Course C'], $this->get_names($collectionid, 'item:name', new request([], null, 0, null, 'Section 2')));
        $rows = $this->get_rows($collectionid);
        $this->assertStringContainsString('Section 1', $rows[0]['cells']['section:name']);
        $this->assertSame('Active', $rows[0]['cells']['section:status']);
        $this->assertSame(['remove'], $this->get_actions($rows[0], 'item:actions'));
        $this->assertSame([false, false], array_column($rows, 'muted'));
        $DB->set_field('tool_mucatalog_section', 'status', util::STATUS_ARCHIVED, ['name' => 'Section 2']);
        $this->assertSame([false, true], array_column($this->get_rows($collectionid), 'muted'));
        $url = $rows[0]['actions']['item:actions'][0]['url'];
        $this->assertStringContainsString('collectionid=' . $collectionid, $url);
        $this->assertStringContainsString('itemid=' . $items[0]->id, $url);
        $this->assertArrayNotHasKey('section:actions', $rows[0]['cells']);

        $viewer = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/mucatalog:view', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $viewer->id, \context_system::instance()->id);
        $this->setUser($viewer);
        $this->assertSame([], $this->get_actions($this->get_rows($collectionid)[0], 'item:actions'));

        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\core\exception\required_capability_exception::class);
        $this->get_rows($collectionid);
    }

    public function test_invalid_collection(): void {
        $this->setAdminUser();
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        collection_items::make_instance(-1)->require_access();
    }
}
