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

namespace tool_mulib\phpunit\local\mutask;

use tool_mulib\mutask_manager;
use tool_mulib\local\mulib;
use tool_mulib\local\mutask\dequeuer;
use tool_mulib\tests\mutask\idempotent_fixture;
use tool_mulib\tests\mutask\job_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Test mutask dequeuer.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(dequeuer::class)]
#[CoversClass(\tool_mulib\mutask::class)]
#[Group('MuTMS')]
final class dequeuer_test extends \advanced_testcase {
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

    /**
     * Insert idempotent entry directly, the manager would merge duplicate requests.
     *
     * @param int $itemid
     * @param int|null $subitemid
     * @return int queue entry id
     */
    private function insert_idempotent(int $itemid, ?int $subitemid = null): int {
        global $DB, $USER;
        $mutask = \tool_mulib\local\mutask\queue::get_mutask_record(idempotent_fixture::class, $itemid, true);
        $now = \core\di::get(\core\clock::class)->time();
        return (int)$DB->insert_record('tool_mulib_mutask_queue', [
            'mutaskid' => $mutask->id,
            'subitemid' => $subitemid,
            'timecreated' => $now,
            'usercreated' => (isloggedin() && !isguestuser()) ? $USER->id : null,
            'timeeffective' => $now,
        ]);
    }

    /**
     * Run dequeuer with defaults.
     *
     * @param string|null $classname
     * @param int|null $itemid
     * @param int|null $maxtasks
     * @return \stdClass
     */
    private function dequeue(?string $classname = null, ?int $itemid = null, ?int $maxtasks = null): \stdClass {
        return dequeuer::dequeue($classname, $itemid, 60, $maxtasks, new \null_progress_trace());
    }

    public function test_get_cron_max_time(): void {
        $this->assertSame(10 * MINSECS, dequeuer::get_cron_max_time());
        set_config('mutaskmaxtime', 2 * MINSECS, 'tool_mulib');
        $this->assertSame(2 * MINSECS, dequeuer::get_cron_max_time());
        set_config('mutaskmaxtime', 0, 'tool_mulib');
        $this->assertSame(10 * MINSECS, dequeuer::get_cron_max_time());
    }

    public function test_dequeue_guards(): void {
        global $DB;

        try {
            dequeuer::dequeue(null, null, 0, null, new \null_progress_trace());
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('positive time limit', $ex->getMessage());
        }
        try {
            dequeuer::dequeue(null, null, 10, -1, new \null_progress_trace());
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('maxtasks must not be negative', $ex->getMessage());
        }
        try {
            dequeuer::dequeue('stdClass', null, 10, null, new \null_progress_trace());
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('Invalid mutask class name', $ex->getMessage());
        }
        try {
            dequeuer::dequeue(null, 1, 10, null, new \null_progress_trace());
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('itemid filter requires class name', $ex->getMessage());
        }

        $transaction = $DB->start_delegated_transaction();
        try {
            dequeuer::dequeue(null, null, 10, null, new \null_progress_trace());
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('preventResetByRollback', $ex->getMessage());
        }
        $transaction->allow_commit();
    }

    public function test_dequeue_job(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        $id1 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1, null, ['n' => 1]);
        $id2 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1, 3, ['n' => 2], 99000);
        $id3 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1, null, ['n' => 3], 100100);
        $id4 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1, null, ['n' => 4], 99000, 99500);

        $result = $this->dequeue();
        $this->assertSame(2, $result->executed);
        $this->assertSame(0, $result->failed);
        // Ordered by timeeffective, ignored and future entries are skipped.
        $this->assertSame([
            ['itemid' => 1, 'subitemid' => 3, 'data' => ['n' => 2], 'userid' => (int)get_admin()->id],
            ['itemid' => 1, 'subitemid' => null, 'data' => ['n' => 1], 'userid' => (int)get_admin()->id],
        ], job_fixture::$calls);

        $entry1 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id1]);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', $entry1->claim);
        $this->assertSame('100000', $entry1->timestarted);
        $this->assertSame('100000', $entry1->timedequeued);
        $this->assertNull($entry1->errorjson);
        $this->assertSame('{"itemid":1,"subitemid":null}', $entry1->debugjson);
        $entry2 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id2]);
        $this->assertNotSame($entry1->claim, $entry2->claim);
        $this->assertSame('{"itemid":1,"subitemid":3}', $entry2->debugjson);
        $entry3 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id3]);
        $this->assertNull($entry3->timedequeued);
        $entry4 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id4]);
        $this->assertNull($entry4->timedequeued);
        $this->assertNull($entry4->claim);

        $mutask = $DB->get_record('tool_mulib_mutask', ['classname' => job_fixture::class, 'itemid' => 1]);
        $this->assertNull($mutask->claim);
        $this->assertNull($mutask->timeclaimexpires);

        $clock->set_to(100100);
        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);
        $this->assertCount(3, job_fixture::$calls);
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'claim', ['id' => $id4]));
    }

    public function test_dequeue_idempotent(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $s1 = $this->insert_idempotent(1, 5);
        $s2 = $this->insert_idempotent(1, 5);
        $s3 = $this->insert_idempotent(1, 6);
        $this->setUser(null);
        $f1 = $this->insert_idempotent(1);
        $f2 = $this->insert_idempotent(1);
        $o1 = $this->insert_idempotent(2, 5);

        // Full run covers all entries of the item.
        $result = $this->dequeue(idempotent_fixture::class, 1);
        $this->assertSame(1, $result->executed);
        $this->assertSame([
            ['itemid' => 1, 'subitemid' => null, 'data' => null, 'userid' => (int)get_admin()->id],
        ], idempotent_fixture::$calls);
        $entry = $DB->get_record('tool_mulib_mutask_queue', ['id' => $f1]);
        $this->assertNotNull($entry->claim);
        $this->assertSame('100000', $entry->timedequeued);
        foreach ([$s1, $s2, $s3, $f2] as $id) {
            $entry = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id]);
            $this->assertNull($entry->claim);
            $this->assertSame('100000', $entry->timedequeued);
        }
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $o1]));

        // Subitem run covers only the same subitem.
        idempotent_fixture::$calls = [];
        $clock->bump(10);
        $s4 = $this->insert_idempotent(1, 5);
        $s5 = $this->insert_idempotent(1, 5);
        $s6 = $this->insert_idempotent(1, 6);
        $result = $this->dequeue(idempotent_fixture::class, 1, 1);
        $this->assertSame(1, $result->executed);
        $this->assertSame([
            ['itemid' => 1, 'subitemid' => 5, 'data' => null, 'userid' => (int)get_admin()->id],
        ], idempotent_fixture::$calls);
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'claim', ['id' => $s4]));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'claim', ['id' => $s5]));
        $this->assertSame('100010', $DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $s5]));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $s6]));

        $result = $this->dequeue();
        $this->assertSame(2, $result->executed);
        $this->assertCount(3, idempotent_fixture::$calls);
        $this->assertSame(0, $DB->count_records('tool_mulib_mutask_queue', ['timedequeued' => null]));
    }

    public function test_dequeue_transaction_entries(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        // Entries of other processes are ignored until they are finalised or stale.
        $id1 = $this->insert_idempotent(1);
        $id2 = $this->insert_idempotent(2);
        $DB->set_field('tool_mulib_mutask_queue', 'transactionuuid', \tool_mulib\local\mulib::uuid7(), ['id' => $id1]);
        $result = $this->dequeue(idempotent_fixture::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame([2], array_column(idempotent_fixture::$calls, 'itemid'));
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'transactionuuid', ['id' => $id1]));
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id2]));

        $clock->bump(dequeuer::TRANSACTION_TIMEOUT + 1);
        $result = $this->dequeue(idempotent_fixture::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame([2, 1], array_column(idempotent_fixture::$calls, 'itemid'));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'transactionuuid', ['id' => $id1]));

        // Entries of the last transaction of this process are finalised.
        $transaction = $DB->start_delegated_transaction();
        \core\di::get(mutask_manager::class)->queue_idempotent(idempotent_fixture::class, 3);
        $transaction->allow_commit();
        $result = $this->dequeue(idempotent_fixture::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame([2, 1, 3], array_column(idempotent_fixture::$calls, 'itemid'));
    }

    public function test_dequeue_subitem_limit(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);
        idempotent_fixture::$subitemlimit = 2;

        $this->insert_idempotent(1, 1);
        $this->insert_idempotent(1, 2);
        $result = $this->dequeue(idempotent_fixture::class, 1, 1);
        $this->assertSame(1, $result->executed);
        $this->assertSame(1, idempotent_fixture::$calls[0]['subitemid']);
        $this->dequeue();

        idempotent_fixture::$calls = [];
        $this->insert_idempotent(1, 1);
        $this->insert_idempotent(1, 2);
        $this->insert_idempotent(1, 3);
        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);
        $this->assertSame([
            ['itemid' => 1, 'subitemid' => null, 'data' => null, 'userid' => (int)get_admin()->id],
        ], idempotent_fixture::$calls);
        $full = $DB->get_record_select('tool_mulib_mutask_queue', 'subitemid IS NULL', []);
        $this->assertNotNull($full->claim);
        $this->assertNull($full->usercreated);
        $this->assertSame(0, $DB->count_records('tool_mulib_mutask_queue', ['timedequeued' => null]));
    }

    public function test_dequeue_filters_and_order(): void {
        $clock = $this->mock_clock_with_frozen(100000);

        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 2, null, null, 99000);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1, null, null, 99500);
        $this->insert_idempotent(1);

        $result = $this->dequeue(job_fixture::class, 1);
        $this->assertSame(1, $result->executed);
        $this->assertSame(1, job_fixture::$calls[0]['itemid']);
        $this->assertSame([], idempotent_fixture::$calls);

        $result = $this->dequeue(null, null, 0);
        $this->assertSame(0, $result->executed);

        $result = $this->dequeue();
        $this->assertSame(2, $result->executed);
        $this->assertSame(2, job_fixture::$calls[1]['itemid']);
        $this->assertCount(1, idempotent_fixture::$calls);

        $clock->bump(1);
        $this->assertSame(0, $this->dequeue()->executed);
    }

    public function test_dequeue_skips_claimed(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $mutask = $DB->get_record('tool_mulib_mutask', ['classname' => job_fixture::class]);
        $claim = mulib::uuid7();
        $DB->update_record('tool_mulib_mutask', ['id' => $mutask->id, 'claim' => $claim, 'timeclaimexpires' => 100000]);

        $result = $this->dequeue();
        $this->assertSame(0, $result->executed);
        $this->assertSame([], job_fixture::$calls);
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id]));
        $this->assertSame($claim, $DB->get_field('tool_mulib_mutask', 'claim', ['id' => $mutask->id]));
    }

    public function test_dequeue_stale_takeover(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        $id1 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $id2 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $mutask = $DB->get_record('tool_mulib_mutask', ['classname' => job_fixture::class]);
        $oldclaim = mulib::uuid7();
        $DB->update_record('tool_mulib_mutask', ['id' => $mutask->id, 'claim' => $oldclaim, 'timeclaimexpires' => 100000]);
        $DB->update_record('tool_mulib_mutask_queue', ['id' => $id1, 'claim' => $oldclaim, 'timestarted' => 99000]);

        $clock->bump(1);
        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);

        $entry1 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id1]);
        $this->assertSame($oldclaim, $entry1->claim);
        $this->assertSame('100001', $entry1->timedequeued);
        $this->assertSame(['error' => 'claimexpired', 'claim' => $oldclaim], json_decode($entry1->errorjson, true));
        $entry2 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id2]);
        $this->assertNotSame($oldclaim, $entry2->claim);
        $this->assertNull($entry2->errorjson);
        $this->assertNull($DB->get_field('tool_mulib_mutask', 'claim', ['id' => $mutask->id]));
    }

    public function test_dequeue_stale_takeover_race(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $mutask = $DB->get_record('tool_mulib_mutask', ['classname' => job_fixture::class]);
        $oldclaim = mulib::uuid7();
        $DB->update_record('tool_mulib_mutask', ['id' => $mutask->id, 'claim' => $oldclaim, 'timeclaimexpires' => 99000]);
        $clock->bump(1);

        $getcandidate = new \ReflectionMethod(dequeuer::class, 'get_candidate');
        $candidate = $getcandidate->invoke(null, null, null, [], 100001);
        $this->assertSame($oldclaim, $candidate->claim);

        // The old run extends its claim, its clock is behind, so the claim still looks expired.
        $DB->set_field('tool_mulib_mutask', 'timeclaimexpires', 100000, ['id' => $mutask->id]);

        $result = (object)['executed' => 0, 'failed' => 0, 'failures' => []];
        $process = new \ReflectionMethod(dequeuer::class, 'process_mutask');
        $process->invoke(null, $candidate, 100001, $result, new \null_progress_trace());
        $this->assertSame(0, $result->executed);
        $this->assertSame([], job_fixture::$calls);
        $this->assertSame($oldclaim, $DB->get_field('tool_mulib_mutask', 'claim', ['id' => $mutask->id]));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id]));
    }

    public function test_dequeue_exception(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        $id1 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $id2 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        job_fixture::$behaviour = 'exception';

        // Failure does not stop processing of other entries.
        $result = $this->dequeue();
        $this->assertSame(0, $result->executed);
        $this->assertSame(2, $result->failed);
        $entry1 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id1]);
        $entry2 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id2]);
        $this->assertSame([
            ['classname' => job_fixture::class, 'itemid' => 1, 'subitemid' => null, 'claim' => $entry1->claim],
            ['classname' => job_fixture::class, 'itemid' => 1, 'subitemid' => null, 'claim' => $entry2->claim],
        ], $result->failures);
        $this->assertSame('100000', $entry1->timedequeued);
        $error = json_decode($entry1->errorjson, true);
        $this->assertSame('exception', $error['error']);
        $this->assertSame(\core\exception\coding_exception::class, $error['class']);
        $this->assertNull($entry1->debugjson);
        $this->assertNull($DB->get_field('tool_mulib_mutask', 'claim', ['classname' => job_fixture::class]));
        $this->assertSame('100000', $entry2->timedequeued);
        $this->assertCount(2, job_fixture::$calls);

        // Failed entries are never retried.
        job_fixture::$behaviour = null;
        $result = $this->dequeue();
        $this->assertSame(0, $result->executed);
        $this->assertSame(0, $result->failed);
        $this->assertSame([], $result->failures);
        $this->assertCount(2, job_fixture::$calls);
    }

    public function test_dequeue_transaction_left_open(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        job_fixture::$behaviour = 'transaction';
        $result = $this->dequeue();
        $this->assertDebuggingCalled('Mutask ' . job_fixture::class . ' left open transaction');
        $this->assertSame(0, $result->executed);
        $this->assertSame(1, $result->failed);
        $this->assertFalse($DB->is_transaction_started());
        $this->assertSame(['error' => 'transactionleftopen'], json_decode($DB->get_field('tool_mulib_mutask_queue', 'errorjson', ['id' => $id]), true));
        $this->assertNull($DB->get_field('tool_mulib_mutask', 'claim', ['classname' => job_fixture::class]));
    }

    public function test_dequeue_transaction_exception(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        job_fixture::$callback = function () use ($DB): void {
            $DB->start_delegated_transaction();
            throw new \core\exception\coding_exception('failure in transaction');
        };
        $result = $this->dequeue();
        $this->assertSame(1, $result->failed);
        $this->assertFalse($DB->is_transaction_started());
        $error = json_decode($DB->get_field('tool_mulib_mutask_queue', 'errorjson', ['id' => $id]), true);
        $this->assertSame('exception', $error['error']);
    }

    public function test_dequeue_user_changed(): void {
        global $DB, $USER;

        $this->mock_clock_with_frozen(100000);
        $user = $this->getDataGenerator()->create_user();

        $id1 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $id2 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        job_fixture::$callback = function () use ($user): void {
            if (count(job_fixture::$calls) === 1) {
                \core\session\manager::set_user($user);
            }
        };
        $this->setUser($user);
        $result = $this->dequeue();
        $this->assertDebuggingCalled('Mutask ' . job_fixture::class . ' changed current user');
        $this->assertSame(1, $result->executed);
        $this->assertSame(1, $result->failed);
        // Tasks run as cron user, the user is reset after each task.
        $adminid = (int)get_admin()->id;
        $this->assertSame($adminid, (int)$USER->id);
        $this->assertSame([$adminid, $adminid], array_column(job_fixture::$calls, 'userid'));
        $this->assertSame(['error' => 'userchanged'], json_decode($DB->get_field('tool_mulib_mutask_queue', 'errorjson', ['id' => $id1]), true));
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'errorjson', ['id' => $id2]));
    }

    public function test_dequeue_user_changed_exception(): void {
        global $DB, $USER;

        $this->mock_clock_with_frozen(100000);
        $user = $this->getDataGenerator()->create_user();

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        job_fixture::$callback = function () use ($user): void {
            \core\cron::setup_user($user);
            throw new \core\exception\coding_exception('failure as other user');
        };
        $result = $this->dequeue();
        $this->assertSame(1, $result->failed);
        $this->assertSame((int)get_admin()->id, (int)$USER->id);
        $error = json_decode($DB->get_field('tool_mulib_mutask_queue', 'errorjson', ['id' => $id]), true);
        $this->assertSame('exception', $error['error']);
    }

    public function test_dequeue_buffers_requests(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 2);
        $counts = [];
        job_fixture::$callback = function () use ($DB, &$counts): void {
            $requests = \core\di::get(mutask_manager::class);
            $requests->process_idempotent(idempotent_fixture::class, 7, 3);
            $requests->process_idempotent(idempotent_fixture::class, 7, 3);
            $requests->process_idempotent(idempotent_fixture::class, 7);
            $counts[] = $DB->count_records('tool_mulib_mutask_queue', ['timedequeued' => null, 'claim' => null]);
            if (count($counts) === 2) {
                throw new \core\exception\coding_exception('failure after requests');
            }
        };
        $result = $this->dequeue(job_fixture::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame(1, $result->failed);

        // Nothing written during the runs, one full request after the first run, also after failure,
        // the queued entry covers the request of the second run.
        $this->assertSame([1, 1], $counts);
        $mutaskid = $DB->get_field('tool_mulib_mutask', 'id', ['classname' => idempotent_fixture::class, 'itemid' => 7]);
        $entries = $DB->get_records('tool_mulib_mutask_queue', ['mutaskid' => $mutaskid]);
        $this->assertCount(1, $entries);
        $this->assertNull(reset($entries)->subitemid);
        $this->assertSame(1, $DB->count_records('task_adhoc', ['classname' => '\\' . \tool_mulib\task\mutask_process_asap::class]));
    }

    public function test_dequeue_cutoff(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        $id1 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $id2 = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $new = [];
        job_fixture::$callback = function () use ($clock, &$new): void {
            // Time passes during the run, new entries are not processed by this dequeuing.
            $clock->bump(10);
            if (count($new) < 3) {
                $new[] = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
            }
        };
        $result = $this->dequeue();
        $this->assertSame(2, $result->executed);
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id1]));
        $this->assertNotNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id2]));
        $this->assertCount(2, $new);
        foreach ($new as $id) {
            $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'timedequeued', ['id' => $id]));
        }

        // The next dequeuing processes them.
        $result = $this->dequeue();
        $this->assertSame(2, $result->executed);
    }

    public function test_extend_time_limit(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $expires = null;
        job_fixture::$callback = function () use ($DB, &$expires): void {
            $expires = $DB->get_field('tool_mulib_mutask', 'timeclaimexpires', ['classname' => job_fixture::class]);
        };
        job_fixture::$behaviour = 'extend';
        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);
        $this->assertSame('103600', $expires);
        $this->assertNull($DB->get_field('tool_mulib_mutask', 'timeclaimexpires', ['classname' => job_fixture::class]));
    }

    public function test_get_claim(): void {
        global $DB;

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $claim = null;
        job_fixture::$callback = function (job_fixture $task) use (&$claim): void {
            $claim = (new \ReflectionMethod($task, 'get_claim'))->invoke($task);
        };
        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);
        $this->assertSame($DB->get_field('tool_mulib_mutask_queue', 'claim', ['id' => $id]), $claim);
    }

    public function test_extend_time_limit_skipped(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $expires = [];
        job_fixture::$callback = function (job_fixture $task) use ($DB, $clock, &$expires): void {
            $method = new \ReflectionMethod($task, 'extend_time_limit');
            // Less than a third of the initial limit passed, no database update.
            $method->invoke($task);
            $expires[] = $DB->get_field('tool_mulib_mutask', 'timeclaimexpires', ['classname' => job_fixture::class]);
            $clock->bump(199);
            $method->invoke($task);
            $expires[] = $DB->get_field('tool_mulib_mutask', 'timeclaimexpires', ['classname' => job_fixture::class]);
            $clock->bump(1);
            $method->invoke($task);
            $expires[] = $DB->get_field('tool_mulib_mutask', 'timeclaimexpires', ['classname' => job_fixture::class]);
            $method->invoke($task);
            $expires[] = $DB->get_field('tool_mulib_mutask', 'timeclaimexpires', ['classname' => job_fixture::class]);
        };
        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);
        $this->assertSame(['100600', '100600', '100800', '100800'], $expires);
    }

    public function test_claim_lost(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        $id = \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        job_fixture::$behaviour = 'lostclaim';
        $result = $this->dequeue(null, null, 1);
        $this->assertSame(0, $result->executed);
        $this->assertSame(1, $result->failed);

        // The new owner of the claim is not touched.
        $entry = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id]);
        $this->assertNull($entry->timedequeued);
        $this->assertNotNull($DB->get_field('tool_mulib_mutask', 'claim', ['classname' => job_fixture::class]));
    }

    public function test_dequeue_invalid_class(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);

        $mutaskid = $DB->insert_record('tool_mulib_mutask', ['component' => 'tool_mulib', 'classname' => 'tool_mulib\\mutask\\missing', 'itemid' => 0, 'idempotent' => 0]);
        $DB->insert_record('tool_mulib_mutask_queue', ['mutaskid' => $mutaskid, 'timecreated' => 100000, 'timeeffective' => 100000]);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);

        $result = $this->dequeue();
        $this->assertSame(1, $result->executed);
        $this->assertNull($DB->get_field('tool_mulib_mutask', 'claim', ['id' => $mutaskid]));
    }

    public function test_errorlog(): void {
        $this->mock_clock_with_frozen(100000);

        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        $trace = new \progress_trace_buffer(new \text_progress_trace(), false);
        dequeuer::dequeue(null, null, 60, null, $trace);
        $output = $trace->get_buffer();
        $this->assertMatchesRegularExpression('/mutask tool_mulib\\\\tests\\\\mutask\\\\job_fixture item 1 subitem full claim [0-9a-f-]{36} started/', $output);
        $this->assertMatchesRegularExpression('/claim [0-9a-f-]{36} finished/', $output);
    }

    public function test_get_status(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);

        $status = dequeuer::get_status();
        $this->assertSame(0, $status->dueentries);
        $this->assertSame(0, $status->duemutasks);
        $this->assertSame(0, $status->running);
        $this->assertNull($status->nexteffective);
        $this->assertSame([], $status->classes);

        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 1);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 2);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 3, null, null, 100500);
        \core\di::get(mutask_manager::class)->queue_job(job_fixture::class, 3, null, null, 99000, 99500);
        $this->insert_idempotent(1);
        $DB->update_record('tool_mulib_mutask', [
            'id' => $DB->get_field('tool_mulib_mutask', 'id', ['classname' => job_fixture::class, 'itemid' => 2]),
            'claim' => mulib::uuid7(),
            'timeclaimexpires' => 100100,
        ]);

        $status = dequeuer::get_status();
        $this->assertSame(4, $status->dueentries);
        $this->assertSame(2, $status->duemutasks);
        $this->assertSame(1, $status->running);
        $this->assertSame(100500, $status->nexteffective);
        $this->assertSame([
            idempotent_fixture::class => ['dueentries' => 1, 'duemutasks' => 1, 'running' => 0, 'nexteffective' => null],
            job_fixture::class => ['dueentries' => 3, 'duemutasks' => 1, 'running' => 1, 'nexteffective' => 100500],
        ], $status->classes);

        // Expired claims make the mutask due again.
        $clock->set_to(100101);
        $status = dequeuer::get_status();
        $this->assertSame(3, $status->duemutasks);
        $this->assertSame(0, $status->running);
    }
}
