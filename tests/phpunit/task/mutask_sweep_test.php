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
use tool_mulib\task\mutask_sweep;
use tool_mulib\tests\mutask\job_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Test mutask queue sweeping task.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(mutask_sweep::class)]
#[Group('MuTMS')]
final class mutask_sweep_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->preventResetByRollback();
        job_fixture::reset();
    }

    protected function tearDown(): void {
        job_fixture::reset();
        parent::tearDown();
    }

    public function test_registration(): void {
        global $DB;

        $record = $DB->get_record('task_scheduled', ['classname' => '\\' . mutask_sweep::class]);
        $this->assertSame('tool_mulib', $record->component);
        $this->assertSame('*/20', $record->minute);
    }

    public function test_get_name(): void {
        $task = new mutask_sweep();
        $this->assertSame('Sweep advanced task queue', $task->get_name());
    }

    public function test_execute(): void {
        global $DB;

        $this->assertSame((string)(10 * MINSECS), get_config('tool_mulib', 'mutaskmaxtime'));

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $task = new mutask_sweep();
        ob_start();
        $task->execute();
        $output = ob_get_clean();
        $this->assertStringContainsString('Executed mutask entries: 1, failed: 0', $output);
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id]));
    }

    public function test_execute_failure(): void {
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 2);
        job_fixture::$behaviour = 'exception';
        $task = new mutask_sweep();
        ob_start();
        $task->execute();
        $output = ob_get_clean();
        $this->assertStringContainsString('subitem full claim', $output);
        $this->assertStringContainsString('failed: core\\exception\\coding_exception', $output);
        $this->assertStringContainsString('Executed mutask entries: 0, failed: 2', $output);
    }
}
