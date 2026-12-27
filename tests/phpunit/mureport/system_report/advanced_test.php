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

namespace tool_mucohort\phpunit\mureport\system_report;

use tool_mucohort\local\access;
use tool_mucohort\local\exception;
use tool_mucohort\local\type\curated;
use tool_mucohort\local\type\rules;
use tool_mucohort\mureport\system_report as reports;
use tool_mureport\mureport\request;
use tool_mureport\mureport\system_report;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Advanced cohort reports tests.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mucohort\mureport\system_report\access::class)]
#[CoversClass(\tool_mucohort\mureport\system_report\exceptions::class)]
#[CoversClass(\tool_mucohort\mureport\system_report\sync_history::class)]
#[CoversClass(\tool_mucohort\mureport\entity\access::class)]
#[CoversClass(\tool_mucohort\mureport\entity\exception::class)]
#[CoversClass(\tool_mucohort\mureport\entity\sync::class)]
#[Group('MuTMS')]
final class advanced_test extends \advanced_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Returns exported rows.
     *
     * @param system_report $report
     * @param request $request
     * @return array
     */
    private function get_rows(system_report $report, request $request = new request([])): array {
        $report->require_access();
        return $report->get_query()->get_page($request)->export_rows();
    }

    /**
     * Returns plain texts of a column.
     *
     * @param array $rows
     * @param string $column
     * @return string[]
     */
    private function get_texts(array $rows, string $column): array {
        return array_map(fn(array $row): string => strip_tags($row['cells'][$column]), $rows);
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

    public function test_access(): void {
        $syscontext = \core\context\system::instance();
        $curated = curated::create((object)['contextid' => $syscontext->id, 'name' => 'Curated']);
        $rules = rules::create((object)['contextid' => $syscontext->id, 'name' => 'Rules']);
        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Anna', 'lastname' => 'Alpha']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Bob', 'lastname' => 'Beta']);
        access::set($curated, (int)$user1->id, ['usecohort', 'viewmembers'], true);
        access::set($curated, (int)$user2->id, ['usecohort'], false);
        access::set($rules, (int)$user2->id, ['viewmembers'], false);

        $this->setAdminUser();
        $report = reports\access::make_instance($curated->get_id());
        $rows = $this->get_rows($report);
        $this->assertSame(['Anna Alpha', 'Bob Beta'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertSame(['Yes', 'No'], $this->get_texts($rows, 'access:iscurator'));
        $this->assertSame(['Yes', 'No'], $this->get_texts($rows, 'access:viewmembers'));
        $this->assertArrayHasKey('access:managemembers', $rows[0]['cells']);
        $this->assertSame(['update', 'remove'], $this->get_actions($rows[0], 'access:actions'));
        $rows = $this->get_rows($report, new request(['access:viewmembers' => ['value' => 1]]));
        $this->assertSame(['Anna Alpha'], $this->get_texts($rows, 'auser:fullname'));

        $rows = $this->get_rows(reports\access::make_instance($rules->get_id()));
        $this->assertSame(['Bob Beta'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertArrayNotHasKey('access:managemembers', $rows[0]['cells']);

        // Curator may see access records, other delegates may not.
        $this->setUser($user1);
        $this->assertTrue($curated->can_view_access());
        $rows = $this->get_rows(reports\access::make_instance($curated->get_id()));
        $this->assertSame(['Anna Alpha', 'Bob Beta'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertSame([], $this->get_actions($rows[0], 'access:actions'));
        $this->setUser($user2);
        $this->assertTrue($curated->can_view());
        $this->assertFalse($curated->can_view_access());
        $this->assertFalse($rules->can_view_access());
        try {
            reports\access::make_instance($curated->get_id())->require_access();
            $this->fail('Exception expected');
        } catch (\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\required_capability_exception::class, $ex);
        }
        $this->setAdminUser();

        $standard = $this->getDataGenerator()->create_cohort();
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        reports\access::make_instance((int)$standard->id)->require_access();
    }

    public function test_exceptions(): void {
        $syscontext = \core\context\system::instance();
        $rules = rules::create((object)['contextid' => $syscontext->id, 'name' => 'Rules']);
        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Anna', 'lastname' => 'Alpha']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Bob', 'lastname' => 'Beta']);
        exception::set($rules, (int)$user1->id, exception::TYPE_FORCED, 'Manager');
        exception::set($rules, (int)$user2->id, exception::TYPE_BLOCKED, null);

        $this->setAdminUser();
        $report = reports\exceptions::make_instance($rules->get_id());
        $rows = $this->get_rows($report);
        $this->assertSame(['Anna Alpha', 'Bob Beta'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertSame(['Forced', 'Blocked'], $this->get_texts($rows, 'exception:type'));
        $this->assertSame(['Yes', 'No'], $this->get_texts($rows, 'exception:member'));
        $this->assertSame('Manager', $rows[0]['cells']['exception:reason']);
        $this->assertSame(['update', 'remove'], $this->get_actions($rows[0], 'exception:actions'));
        $rows = $this->get_rows($report, new request(['exception:type' => ['values' => [(string)exception::TYPE_BLOCKED]]]));
        $this->assertSame(['Bob Beta'], $this->get_texts($rows, 'auser:fullname'));

        $viewer = $this->getDataGenerator()->create_user();
        access::set($rules, (int)$viewer->id, ['viewmembers'], false);
        $this->setUser($viewer);
        $rows = $this->get_rows(reports\exceptions::make_instance($rules->get_id()));
        $this->assertArrayNotHasKey('exception:reason', $rows[0]['cells']);
        $this->assertSame([], $this->get_actions($rows[0], 'exception:actions'));

        $this->setAdminUser();
        $curated = curated::create((object)['contextid' => $syscontext->id, 'name' => 'Curated']);
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        reports\exceptions::make_instance($curated->get_id())->require_access();
    }

    public function test_sync_history(): void {
        global $DB;
        $syscontext = \core\context\system::instance();
        $rules = rules::create((object)['contextid' => $syscontext->id, 'name' => 'Rules']);
        $mucohort = $rules->get_mucohort();
        $DB->delete_records('tool_mucohort_sync', ['mucohortid' => $mucohort->id]);
        $DB->insert_record('tool_mucohort_sync', ['mucohortid' => $mucohort->id, 'claim' => 'a', 'timestarted' => 110,
            'duration' => 65, 'added' => 3, 'removed' => 1, 'status' => \tool_mucohort\local\sync::STATUS_OK, 'message' => 'Done']);
        $DB->insert_record('tool_mucohort_sync', ['mucohortid' => $mucohort->id, 'claim' => 'b', 'timestarted' => 200, 'duration' => 5,
            'status' => \tool_mucohort\local\sync::STATUS_FAILED]);

        $this->setAdminUser();
        $report = reports\sync_history::make_instance($rules->get_id());
        $rows = $this->get_rows($report);
        $this->assertCount(2, $rows);
        $this->assertSame(['5 secs', '1 min 5 secs'], $this->get_texts($rows, 'sync:duration'));
        $this->assertSame(['0', '3'], $this->get_texts($rows, 'sync:added'));
        $this->assertSame('Done', $rows[1]['cells']['sync:message']);
        $rows = $this->get_rows($report, new request(['sync:status' => ['values' => [(string)\tool_mucohort\local\sync::STATUS_OK]]]));
        $this->assertCount(1, $rows);

        $curated = curated::create((object)['contextid' => $syscontext->id, 'name' => 'Curated']);
        $this->expectException(\core\exception\invalid_parameter_exception::class);
        reports\sync_history::make_instance($curated->get_id())->require_access();
    }
}
