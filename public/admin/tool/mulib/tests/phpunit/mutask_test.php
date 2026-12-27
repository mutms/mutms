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

namespace tool_mulib\phpunit;

use tool_mulib\mutask_manager;
use tool_mulib\mutask;
use tool_mulib\tests\mutask\idempotent_fixture;
use tool_mulib\tests\mutask\job_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Test mutask base class.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(mutask::class)]
#[Group('MuTMS')]
final class mutask_test extends \advanced_testcase {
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

    public function test_is_valid_classname(): void {
        $this->assertTrue(mutask::is_valid_classname(idempotent_fixture::class));
        $this->assertTrue(mutask::is_valid_classname('\\' . job_fixture::class));
        $this->assertFalse(mutask::is_valid_classname(mutask::class));
        $this->assertFalse(mutask::is_valid_classname('tool_mulib\\mutask\\missing'));
        $this->assertFalse(mutask::is_valid_classname(\tool_mulib\task\mutask_sweep::class));
        $this->assertFalse(mutask::is_valid_classname('stdClass'));
    }

    public function test_get_component(): void {
        $this->assertSame('tool_mulib', idempotent_fixture::get_component());
    }

    public function test_defaults(): void {
        $this->assertSame(10 * MINSECS, idempotent_fixture::get_initial_time_limit());
        $this->assertNull(idempotent_fixture::get_subitem_limit());
        $this->assertTrue(idempotent_fixture::is_idempotent());
        $this->assertFalse(job_fixture::is_idempotent());
    }

    public function test_extend_time_limit_outside_run(): void {
        $task = new job_fixture();
        $method = new \ReflectionMethod($task, 'extend_time_limit');
        try {
            $method->invoke($task);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('can be extended only during execution', $ex->getMessage());
        }
    }

    public function test_get_claim_outside_run(): void {
        $task = new job_fixture();
        $method = new \ReflectionMethod($task, 'get_claim');
        try {
            $method->invoke($task);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('available only during execution', $ex->getMessage());
        }
    }

    public function test_execute_claimed_entry_requires_claim(): void {
        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $task = new job_fixture();
        $this->expectException(\tool_mulib\local\mutask\claim_lost_exception::class);
        $task->execute_claimed_entry((object)['id' => $id], \tool_mulib\local\mulib::uuid7(), new \null_progress_trace());
    }
}
