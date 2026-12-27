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

namespace tool_mureport\phpunit\mureport\system_report;

use tool_mulib\mutask_manager;
use tool_mureport\mureport\system_report\mutask_queue;
use tool_mureport\mureport\request;
use tool_mulib\tests\mutask\job_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * MuTMS task queue report tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(mutask_queue::class)]
#[CoversClass(\tool_mureport\mureport\entity\mutask::class)]
#[CoversClass(\tool_mureport\mureport\entity\mutask_entry::class)]
#[Group('MuTMS')]
final class mutask_queue_test extends \advanced_testcase {
    public function test_access(): void {
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $this->assertFalse(mutask_queue::make_instance()->can_view());

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/mulib:mutaskview', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->assertTrue(mutask_queue::make_instance()->can_view());
    }

    public function test_rows(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $queued = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1, null, ['x' => 1]);
        $running = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 2);
        $executed = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 3, 7);
        $failed = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 4);
        $skipped = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 5);
        $DB->set_field('tool_mulib_mutask_queue', 'claim', 'abc', ['id' => $running]);
        $DB->update_record('tool_mulib_mutask_queue', (object)[
            'id' => $executed, 'claim' => 'def', 'timestarted' => 100, 'timedequeued' => 130, 'debugjson' => '{"done":1}',
        ]);
        $DB->update_record('tool_mulib_mutask_queue', (object)[
            'id' => $failed, 'claim' => 'ghi', 'timestarted' => 100, 'timedequeued' => 100, 'errorjson' => '{"error":"exception"}',
        ]);
        $DB->set_field('tool_mulib_mutask_queue', 'timedequeued', 200, ['id' => $skipped]);

        $report = mutask_queue::make_instance();
        $rows = $report->get_query()->get_page(new request([], null, 0, 100))->export_rows();
        $this->assertCount(5, $rows);
        $statuses = [];
        foreach ($rows as $row) {
            $statuses[$row['key']] = strip_tags($row['cells']['entry:status']);
            $this->assertSame(job_fixture::class, $row['cells']['mutask:classname']);
        }
        // The jobs may be queued in different seconds, which changes the default sort order.
        ksort($statuses);
        $this->assertSame([
            $queued => 'Queued',
            $running => 'Running',
            $executed => 'Executed',
            $failed => 'Failed',
            $skipped => 'Skipped',
        ], $statuses);

        $rows = $report->get_query()->get_page(new request(['entry:status' => ['values' => ['failed']]]))->export_rows();
        $this->assertSame([(string)$failed], array_column($rows, 'key'));
        $this->assertStringContainsString('&quot;error&quot;: &quot;exception&quot;', $rows[0]['cells']['entry:error']);

        $rows = $report->get_query()->get_page(new request(['mutask:itemid' => ['from' => 3, 'to' => 3]]))->export_rows();
        $this->assertSame([(string)$executed], array_column($rows, 'key'));
        $this->assertSame('30 secs', $rows[0]['cells']['entry:duration']);
    }
}
