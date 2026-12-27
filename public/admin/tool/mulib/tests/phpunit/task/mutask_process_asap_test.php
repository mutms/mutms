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

namespace tool_mulib\phpunit\task;

use tool_mulib\mutask_manager;
use tool_mulib\task\mutask_process_asap;
use tool_mulib\tests\mutask\idempotent_fixture;
use tool_mulib\tests\mutask\job_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Test mutask dequeue soon adhoc task.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(mutask_process_asap::class)]
#[Group('MuTMS')]
final class mutask_process_asap_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->preventResetByRollback();
        idempotent_fixture::reset();
        job_fixture::reset();
    }

    protected function tearDown(): void {
        idempotent_fixture::reset();
        job_fixture::reset();
        parent::tearDown();
    }

    public function test_get_name(): void {
        $task = new mutask_process_asap();
        $this->assertSame('Process advanced task queue', $task->get_name());
    }

    public function test_execute(): void {
        global $DB;

        $job1 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $job2 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 2);
        $job3 = \core\di::get(mutask_manager::class)->process_job(job_fixture::class, 1, 5);
        \core\di::get(mutask_manager::class)->queue_idempotent(idempotent_fixture::class, 1);
        $idem = $DB->get_field_sql(
            "SELECT q.id
               FROM {tool_mulib_mutask_queue} q
               JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
              WHERE m.classname = :classname",
            ['classname' => idempotent_fixture::class]
        );

        ob_start();
        $this->runAdhocTasks(mutask_process_asap::class);
        ob_end_clean();

        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $job1]));
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $job3]));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $job2]));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $idem]));
    }

    public function test_execute_invalid_class(): void {
        $task = new mutask_process_asap();
        $task->set_custom_data(['classname' => 'stdClass', 'itemid' => null]);
        ob_start();
        $task->execute();
        $output = ob_get_clean();
        $this->assertStringContainsString('Invalid mutask class name', $output);
    }
}
