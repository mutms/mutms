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

use tool_mucatalog\mureport\system_report\collections;
use tool_mucatalog\local\util;
use tool_mureport\mureport\request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Catalogue collections report tests.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(collections::class)]
#[CoversClass(\tool_mucatalog\mureport\entity\collection::class)]
#[Group('MuTMS')]
final class collections_test extends \advanced_testcase {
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
        $report = collections::make_instance($id);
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

        $record0 = $generator->create_collection(['name' => 'Alpha', 'uservisible' => 0, 'cohortvisible' => [$cohort->id]]);
        $record1 = $generator->create_collection(['name' => 'Beta', 'contextid' => $catcontext1->id, 'guestvisible' => 1]);
        $generator->create_collection(['name' => 'Gamma', 'contextid' => $catcontext2->id, 'frontpagepriority' => 5]);
        $course = $this->getDataGenerator()->create_course();
        $section = $generator->create_section(['status' => util::STATUS_ACTIVE]);
        $item = $generator->create_item(['sectionid' => $section->id, 'type' => 'course', 'referenceid' => $course->id]);
        $generator->create_collection_item(['collectionid' => $record0->id, 'itemid' => $item->id]);

        $this->setAdminUser();
        $this->assertSame(['Alpha', 'Beta', 'Gamma'], $this->get_names($syscontext->id, 'collection:name'));
        $this->assertSame(['Beta', 'Gamma'], $this->get_names($catcontext1->id, 'collection:name'));
        $this->assertSame(['Gamma'], $this->get_names($catcontext2->id, 'collection:name'));
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'collection:name', new request([], null, 0, null, 'bet')));
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'collection:name', new request(['collection:guestvisible' => ['value' => 1]])));
        $this->assertSame(['Gamma'], $this->get_names($syscontext->id, 'collection:name', new request(['collection:frontpageshow' => ['value' => 1]])));
        $category = new request(['collection:category' => ['values' => [(string)$catcontext1->id]]]);
        $this->assertSame(['Beta'], $this->get_names($syscontext->id, 'collection:name', $category));

        $rows = $this->get_rows($syscontext->id);
        $this->assertStringContainsString('/admin/tool/mucatalog/management/collection.php?id=' . $record0->id, $rows[0]['cells']['collection:name']);
        $this->assertStringContainsString('/admin/tool/mucatalog/management/collection_items.php?id=' . $record0->id, $rows[0]['cells']['collection:itemcount']);
        $this->assertSame('1', strip_tags($rows[0]['cells']['collection:itemcount']));
        $this->assertStringContainsString('Cohort X', $rows[0]['cells']['collection:cohortvisible']);
        $this->assertSame('', $rows[1]['cells']['collection:cohortvisible']);
        $this->assertSame('5', $rows[2]['cells']['collection:frontpagepriority']);
        $this->assertSame('Yes', $rows[2]['cells']['collection:frontpageshow']);
        $this->assertArrayNotHasKey('collection:hiddenfromtenants', $rows[0]['cells']);
        $this->assertSame(['update', 'delete'], $this->get_actions($rows[0], 'collection:actions'));

        $viewer = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/mucatalog:view', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $viewer->id, $catcontext1->id);
        $this->setUser($viewer);
        $this->assertSame(['Beta', 'Gamma'], $this->get_names($catcontext1->id, 'collection:name'));
        $this->assertSame([], $this->get_actions($this->get_rows($catcontext1->id)[0], 'collection:actions'));
        try {
            $this->get_rows($syscontext->id);
            $this->fail('Exception expected');
        } catch (\core\exception\required_capability_exception $ex) {
            $this->assertInstanceOf(\core\exception\required_capability_exception::class, $ex);
        }
        $this->assertSame($record1->id, $DB->get_field('tool_mucatalog_collection', 'id', ['name' => 'Beta']));
    }

    public function test_invalid_context(): void {
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        collections::make_instance(\context_course::instance($course->id)->id)->require_access();
    }
}
