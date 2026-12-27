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
use tool_mulib\tests\mutask\idempotent_fixture;
use tool_mulib\tests\mutask\job_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Test mutask manager.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(mutask_manager::class)]
#[Group('MuTMS')]
final class mutask_manager_test extends \advanced_testcase {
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
     * Returns queued entries as [itemid, subitemid] pairs.
     *
     * @return array
     */
    private function get_entries(): array {
        global $DB;
        $sql = "SELECT q.id, m.itemid, q.subitemid
                  FROM {tool_mulib_mutask_queue} q
                  JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
              ORDER BY m.itemid ASC, COALESCE(q.subitemid, 0) ASC";
        $result = [];
        foreach ($DB->get_records_sql($sql) as $r) {
            $result[] = [(int)$r->itemid, ($r->subitemid === null) ? null : (int)$r->subitemid];
        }
        return $result;
    }

    /**
     * Returns process_asap adhoc tasks as [classname, itemid] pairs.
     *
     * @return array
     */
    private function get_adhocs(): array {
        global $DB;
        $tasks = $DB->get_records('task_adhoc', ['classname' => '\\' . \tool_mulib\task\mutask_process_asap::class], 'id ASC');
        return array_values(array_map(function ($t) {
            $data = json_decode($t->customdata, true);
            return [$data['classname'], $data['itemid']];
        }, $tasks));
    }

    public function test_di(): void {
        $this->assertSame(\core\di::get(mutask_manager::class), \core\di::get(mutask_manager::class));
    }

    public function test_process(): void {
        $requests = \core\di::get(mutask_manager::class);
        $requests->process_idempotent(idempotent_fixture::class, 1, 5);
        $requests->process_idempotent('\\' . idempotent_fixture::class, 2);
        $this->assertSame([[1, 5], [2, null]], $this->get_entries());
        $this->assertSame([[idempotent_fixture::class, 1], [idempotent_fixture::class, 2]], $this->get_adhocs());
    }

    public function test_buffering(): void {
        $requests = \core\di::get(mutask_manager::class);
        $requests->start_buffering();
        $requests->process_idempotent(idempotent_fixture::class, 1, 5);
        $requests->process_idempotent(idempotent_fixture::class, 1, 5);
        $requests->process_idempotent(idempotent_fixture::class, 1, 6);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2);
        $requests->process_idempotent(idempotent_fixture::class, 2, 7);
        $requests->process_idempotent(idempotent_fixture::class, 3);
        $this->assertSame([], $this->get_entries());
        $this->assertSame([], $this->get_adhocs());

        $requests->flush();
        $this->assertSame([[1, 5], [1, 6], [2, null], [3, null]], $this->get_entries());
        $this->assertSame([
            [idempotent_fixture::class, 1],
            [idempotent_fixture::class, 2],
            [idempotent_fixture::class, 3],
        ], $this->get_adhocs());

        // Flushing stops buffering.
        $requests->process_idempotent(idempotent_fixture::class, 4);
        $this->assertCount(5, $this->get_entries());
    }

    public function test_buffering_subitem_limit(): void {
        idempotent_fixture::$subitemlimit = 2;

        $requests = \core\di::get(mutask_manager::class);
        $requests->start_buffering();
        $requests->process_idempotent(idempotent_fixture::class, 1, 5);
        $requests->process_idempotent(idempotent_fixture::class, 1, 6);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 6);
        $requests->process_idempotent(idempotent_fixture::class, 2, 7);
        $requests->flush();
        $this->assertSame([[1, 5], [1, 6], [2, null]], $this->get_entries());
    }

    public function test_buffering_transaction(): void {
        global $DB;

        $requests = \core\di::get(mutask_manager::class);
        $requests->start_buffering();
        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $this->assertSame([[1, null]], $this->get_entries());
        $transaction->allow_commit();
        $requests->flush();
        $this->assertSame([[1, null]], $this->get_entries());
        $this->assertCount(1, $this->get_adhocs());
    }

    /**
     * Returns entries as [itemid, subitemid, hasuuid] arrays.
     *
     * @return array
     */
    private function get_uuid_entries(): array {
        global $DB;
        $sql = "SELECT q.id, m.itemid, q.subitemid, q.transactionuuid
                  FROM {tool_mulib_mutask_queue} q
                  JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
              ORDER BY q.id ASC";
        $result = [];
        foreach ($DB->get_records_sql($sql) as $r) {
            $result[] = [(int)$r->itemid, ($r->subitemid === null) ? null : (int)$r->subitemid, $r->transactionuuid !== null];
        }
        return $result;
    }

    public function test_process_deduplication(): void {
        global $DB;

        $requests = \core\di::get(mutask_manager::class);
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->process_idempotent(idempotent_fixture::class, 1, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $this->assertSame([[1, null], [2, 5]], $this->get_entries());
        $this->assertCount(2, $this->get_adhocs());

        $requests->start_buffering();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 6);
        $requests->flush();
        $this->assertSame([[1, null], [2, 5], [2, 6]], $this->get_entries());
        $this->assertCount(3, $this->get_adhocs());

        // Claimed entries do not cover new requests.
        $DB->set_field('tool_mulib_mutask_queue', 'claim', \tool_mulib\local\mulib::uuid7(), ['subitemid' => null]);
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $this->assertSame([[1, null], [1, null], [2, 5], [2, 6]], $this->get_entries());
        $this->assertCount(4, $this->get_adhocs());
    }

    public function test_transaction(): void {
        global $DB;

        $requests = \core\di::get(mutask_manager::class);

        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->process_idempotent(idempotent_fixture::class, 1, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->queue_idempotent(idempotent_fixture::class, 2, 5);
        $requests->start_buffering();
        $requests->process_idempotent(idempotent_fixture::class, 2, 5);
        $requests->process_idempotent(idempotent_fixture::class, 2, 6);
        $requests->flush();
        $this->assertSame([[1, null, true], [2, 5, true], [2, 6, true]], $this->get_uuid_entries());
        $this->assertSame([], $this->get_adhocs());
        $uuids = $DB->get_fieldset_sql("SELECT DISTINCT transactionuuid FROM {tool_mulib_mutask_queue}");
        $this->assertCount(1, $uuids);
        $uuid = reset($uuids);
        $transaction->allow_commit();

        // Entries are not due until the transaction is finalised.
        $this->assertSame(0, \tool_mulib\local\mutask\dequeuer::get_status()->dueentries);

        $requests->process_idempotent(idempotent_fixture::class, 3);
        $this->assertSame([[1, null, false], [2, 5, false], [2, 6, false], [3, null, false]], $this->get_uuid_entries());
        $this->assertSame([
            [idempotent_fixture::class, 1],
            [idempotent_fixture::class, 2],
            [idempotent_fixture::class, 3],
        ], $this->get_adhocs());

        // Next transaction gets new UUID.
        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 4);
        $newuuid = $DB->get_field_sql("SELECT transactionuuid FROM {tool_mulib_mutask_queue} WHERE transactionuuid IS NOT NULL");
        $this->assertNotEmpty($newuuid);
        $this->assertNotSame($uuid, $newuuid);
        $transaction->allow_commit();

        // Dequeuing finalises the last transaction first.
        $result = $requests->dequeue(idempotent_fixture::class, 4);
        $this->assertSame(1, $result->executed);
    }

    public function test_transaction_rollback(): void {
        global $DB;

        $requests = \core\di::get(mutask_manager::class);
        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $this->assertCount(1, $this->get_entries());
        try {
            $transaction->rollback(new \moodle_exception('error'));
        } catch (\moodle_exception $ex) {
            $this->assertSame('error', $ex->errorcode);
        }
        $requests->finalise_transaction();
        $this->assertSame([], $this->get_entries());
        // The adhoc task does not know about the rollback, it finds nothing to do.
        $this->assertSame([[idempotent_fixture::class, 1]], $this->get_adhocs());
    }

    public function test_transaction_sweeper(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);
        $requests = \core\di::get(mutask_manager::class);
        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->process_idempotent(idempotent_fixture::class, 2);
        $transaction->allow_commit();

        // Recent entries may still be reused by their process.
        \tool_mulib\local\mutask\dequeuer::finalise_stale_transactions();
        $this->assertSame([[1, null, true], [2, null, true]], $this->get_uuid_entries());

        // Transaction commit was not detected before the next transaction, entries are reused.
        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $transaction->allow_commit();
        $this->assertSame([[1, null, true], [2, null, true]], $this->get_uuid_entries());

        // Old committed entries are finalised by the sweeper.
        $clock->bump(\tool_mulib\local\mutask\dequeuer::TRANSACTION_TIMEOUT + 1);
        \tool_mulib\local\mutask\dequeuer::finalise_stale_transactions();
        $this->assertSame([[1, null, false], [2, null, false]], $this->get_uuid_entries());

        // Finalised entries are not reused, the next finalisation covers the new entry.
        $transaction = $DB->start_delegated_transaction();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $transaction->allow_commit();
        $this->assertSame([[1, null, false], [2, null, false], [1, null, true]], $this->get_uuid_entries());
        $requests->finalise_transaction();
        $this->assertSame([[1, null, false], [2, null, false], [1, null, false]], $this->get_uuid_entries());
        $this->assertSame([[idempotent_fixture::class, 1], [idempotent_fixture::class, 2]], $this->get_adhocs());

        $task = new \tool_mulib\task\mutask_sweep();
        $this->expectOutputRegex('/Executed mutask entries: 2, failed: 0/');
        $task->execute();
    }

    public function test_queue(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $manager = \core\di::get(mutask_manager::class);

        $this->setUser($user1);
        $manager->queue_idempotent(idempotent_fixture::class, 3);
        $entry1 = $DB->get_record('tool_mulib_mutask_queue', [], '*', MUST_EXIST);
        $this->assertSame('100000', $entry1->timecreated);
        $this->assertSame('100000', $entry1->timeeffective);
        $this->assertSame((string)$user1->id, $entry1->usercreated);
        $this->assertNull($entry1->transactionuuid);
        $mutask = $DB->get_record('tool_mulib_mutask', ['id' => $entry1->mutaskid], '*', MUST_EXIST);
        $this->assertSame('tool_mulib', $mutask->component);
        $this->assertSame('1', $mutask->idempotent);
        $this->assertSame('3', $mutask->itemid);

        // Queued entry covers the item and its subitems, no adhoc tasks.
        $clock->bump(5);
        $manager->queue_idempotent(idempotent_fixture::class, 3);
        $manager->queue_idempotent('\\' . idempotent_fixture::class, 3, 8);
        $this->assertSame([[3, null]], $this->get_entries());
        $this->assertSame([], $this->get_adhocs());

        $this->setUser($user2);
        $manager->queue_idempotent(idempotent_fixture::class, 4, 8);
        $manager->queue_idempotent(idempotent_fixture::class, 4);
        $this->setUser(null);
        $manager->queue_idempotent(idempotent_fixture::class, 5);
        $this->assertSame([[3, null], [4, null], [4, 8], [5, null]], $this->get_entries());
        $this->assertSame((string)$user2->id, $DB->get_field('tool_mulib_mutask_queue', 'usercreated', ['subitemid' => 8]));
        $this->assertSame([], $this->get_adhocs());

        // Entries are rolled back together with other changes.
        $transaction = $DB->start_delegated_transaction();
        $manager->queue_idempotent(idempotent_fixture::class, 6);
        $this->assertCount(5, $this->get_entries());
        try {
            $transaction->rollback(new \moodle_exception('error'));
        } catch (\moodle_exception $ex) {
            $this->assertSame('error', $ex->errorcode);
        }
        $this->assertCount(4, $this->get_entries());

        try {
            $manager->queue_idempotent(job_fixture::class, 1);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('Only idempotent mutasks can be requested', $ex->getMessage());
        }
    }

    public function test_queue_syncs_idempotent_flag(): void {
        global $DB;

        $manager = \core\di::get(mutask_manager::class);
        $manager->queue_idempotent(idempotent_fixture::class, 1);
        $DB->set_field('tool_mulib_mutask', 'idempotent', 0, ['classname' => idempotent_fixture::class]);
        $manager->queue_idempotent(idempotent_fixture::class, 1);
        $this->assertSame('1', $DB->get_field('tool_mulib_mutask', 'idempotent', ['classname' => idempotent_fixture::class]));
    }

    public function test_queue_job(): void {
        global $DB;

        $clock = $this->mock_clock_with_frozen(100000);
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $manager = \core\di::get(mutask_manager::class);

        $id1 = $manager->queue_job(job_fixture::class, 5, 7, ['a' => 1], 100100, 100200);
        $id2 = $manager->queue_job(job_fixture::class, 5);
        $this->assertNotSame($id1, $id2);

        $mutask = $DB->get_record('tool_mulib_mutask', ['classname' => job_fixture::class, 'itemid' => 5], '*', MUST_EXIST);
        $this->assertSame('tool_mulib', $mutask->component);
        $this->assertSame('0', $mutask->idempotent);
        $this->assertNull($mutask->claim);
        $this->assertNull($mutask->timeclaimexpires);

        $entry1 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id1], '*', MUST_EXIST);
        $this->assertSame($mutask->id, $entry1->mutaskid);
        $this->assertSame('7', $entry1->subitemid);
        $this->assertSame('{"a":1}', $entry1->datajson);
        $this->assertSame('100000', $entry1->timecreated);
        $this->assertSame((string)$user->id, $entry1->usercreated);
        $this->assertSame('100100', $entry1->timeeffective);
        $this->assertSame('100200', $entry1->timetoignore);
        $this->assertNull($entry1->claim);
        $this->assertNull($entry1->timestarted);
        $this->assertNull($entry1->timedequeued);
        $this->assertNull($entry1->transactionuuid);

        $entry2 = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id2], '*', MUST_EXIST);
        $this->assertNull($entry2->subitemid);
        $this->assertNull($entry2->datajson);
        $this->assertSame('100000', $entry2->timeeffective);
        $this->assertNull($entry2->timetoignore);

        // Jobs may be queued in transactions, they are not tagged.
        $transaction = $DB->start_delegated_transaction();
        $id3 = $manager->queue_job(job_fixture::class, 5);
        $transaction->allow_commit();
        $this->assertTrue($DB->record_exists('tool_mulib_mutask_queue', ['id' => $id3, 'transactionuuid' => null]));

        $this->setUser(null);
        $id4 = $manager->queue_job(job_fixture::class, 5);
        $this->assertNull($DB->get_field('tool_mulib_mutask_queue', 'usercreated', ['id' => $id4]));
        $this->assertSame(1, $DB->count_records('tool_mulib_mutask'));
        $this->assertSame([], $this->get_adhocs());

        $clock->bump(1);
    }

    public function test_queue_job_guards(): void {
        $this->mock_clock_with_frozen(100000);
        $manager = \core\di::get(mutask_manager::class);

        try {
            $manager->queue_job(job_fixture::class, -1);
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('itemid must not be negative', $ex->getMessage());
        }
        try {
            $manager->queue_job(job_fixture::class, 1, 0);
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('subitemid must be null or positive', $ex->getMessage());
        }
        try {
            $manager->queue_job(job_fixture::class, 1, null, null, 100100, 100100);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('timetoignore must be after timeeffective', $ex->getMessage());
        }
        try {
            $manager->queue_job(job_fixture::class, 1, null, ['x' => str_repeat('x', \tool_mulib\mutask::MAX_DATA_LENGTH)]);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('data is too long', $ex->getMessage());
        }
        try {
            $manager->queue_job(idempotent_fixture::class, 1);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('Idempotent mutasks cannot be queued as jobs', $ex->getMessage());
        }
    }

    public function test_process_job(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);
        $manager = \core\di::get(mutask_manager::class);

        $id = $manager->process_job('\\' . job_fixture::class, 1, 3, ['n' => 1]);
        $entry = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id]);
        $this->assertSame('3', $entry->subitemid);
        $this->assertSame('{"n":1}', $entry->datajson);
        $this->assertSame('100000', $entry->timeeffective);
        $this->assertSame([[job_fixture::class, 1]], $this->get_adhocs());

        // Every job gets own entry and adhoc task.
        $this->assertNotSame($id, $manager->process_job(job_fixture::class, 1, 3, ['n' => 1]));
        $this->assertCount(2, $this->get_adhocs());

        // Adhoc task is rolled back together with the entry.
        $transaction = $DB->start_delegated_transaction();
        $id3 = $manager->process_job(job_fixture::class, 2);
        try {
            $transaction->rollback(new \moodle_exception('error'));
        } catch (\moodle_exception $ex) {
            $this->assertSame('error', $ex->errorcode);
        }
        $this->assertFalse($DB->record_exists('tool_mulib_mutask_queue', ['id' => $id3]));
        $this->assertCount(2, $this->get_adhocs());
    }

    public function test_cancel_job(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);
        $manager = \core\di::get(mutask_manager::class);

        $id1 = $manager->queue_job(job_fixture::class, 1);
        $id2 = $manager->queue_job(job_fixture::class, 1);
        $manager->queue_idempotent(idempotent_fixture::class, 1);
        $id3 = (int)$DB->get_field_sql(
            "SELECT q.id
               FROM {tool_mulib_mutask_queue} q
               JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
              WHERE m.classname = :classname",
            ['classname' => idempotent_fixture::class]
        );

        $this->assertTrue($manager->cancel_job(job_fixture::class, $id1));
        $entry = $DB->get_record('tool_mulib_mutask_queue', ['id' => $id1]);
        $this->assertSame('100000', $entry->timedequeued);
        $this->assertNull($entry->claim);
        $this->assertFalse($manager->cancel_job(job_fixture::class, $id1));

        $DB->set_field('tool_mulib_mutask_queue', 'claim', \tool_mulib\local\mulib::uuid7(), ['id' => $id2]);
        $this->assertFalse($manager->cancel_job(job_fixture::class, $id2));

        try {
            $manager->cancel_job(job_fixture::class, $id3);
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('does not belong to this mutask class', $ex->getMessage());
        }
        try {
            $manager->cancel_job(idempotent_fixture::class, $id3);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('Idempotent mutasks cannot be queued as jobs', $ex->getMessage());
        }
    }

    public function test_is_pending(): void {
        global $DB;

        $manager = \core\di::get(mutask_manager::class);
        $this->assertFalse($manager->is_pending(idempotent_fixture::class, 1));

        $manager->queue_idempotent(idempotent_fixture::class, 1);
        $queueid = $DB->get_field('tool_mulib_mutask_queue', 'id', []);
        $this->assertTrue($manager->is_pending(idempotent_fixture::class, 1));
        $this->assertFalse($manager->is_pending(idempotent_fixture::class, 2));
        $this->assertFalse($manager->is_pending(job_fixture::class, 1));

        // Running entries are pending.
        $DB->set_field('tool_mulib_mutask_queue', 'claim', \tool_mulib\local\mulib::uuid7(), ['id' => $queueid]);
        $this->assertTrue($manager->is_pending(idempotent_fixture::class, 1));

        $DB->set_field('tool_mulib_mutask_queue', 'timedequeued', time(), ['id' => $queueid]);
        $this->assertFalse($manager->is_pending(idempotent_fixture::class, 1));

        // Future jobs are pending.
        $manager->queue_job(job_fixture::class, 0, null, null, time() + 1000);
        $this->assertTrue($manager->is_pending(job_fixture::class));
    }

    public function test_get_last_clean_run(): void {
        global $DB;

        $this->mock_clock_with_frozen(100000);
        $manager = \core\di::get(mutask_manager::class);

        $this->assertNull($manager->get_last_clean_run(idempotent_fixture::class, 1));
        $this->assertNull($manager->get_last_clean_run(idempotent_fixture::class, 1, 5));

        $mutask = (object)['component' => 'tool_mulib', 'classname' => idempotent_fixture::class, 'itemid' => 1, 'idempotent' => 1];
        $mutask->id = $DB->insert_record('tool_mulib_mutask', $mutask);
        $add = function (?int $subitemid, int $timestarted, ?string $error) use ($DB, $mutask): void {
            $DB->insert_record('tool_mulib_mutask_queue', [
                'mutaskid' => $mutask->id,
                'subitemid' => $subitemid,
                'timecreated' => $timestarted,
                'timeeffective' => $timestarted,
                'claim' => \tool_mulib\local\mulib::uuid7(),
                'timestarted' => $timestarted,
                'timedequeued' => $timestarted + 1,
                'errorjson' => $error,
            ]);
        };
        $add(5, 1000, null);
        $this->assertNull($manager->get_last_clean_run(idempotent_fixture::class, 1));
        $this->assertSame(1000, $manager->get_last_clean_run(idempotent_fixture::class, 1, 5));
        $this->assertNull($manager->get_last_clean_run(idempotent_fixture::class, 1, 6));

        $add(null, 2000, null);
        $add(null, 3000, '{"error":"exception"}');
        $add(5, 4000, '{"error":"exception"}');
        $this->assertSame(2000, $manager->get_last_clean_run(idempotent_fixture::class, 1));
        $this->assertSame(2000, $manager->get_last_clean_run(idempotent_fixture::class, 1, 5));
        $this->assertSame(2000, $manager->get_last_clean_run(idempotent_fixture::class, 1, 6));
        $this->assertNull($manager->get_last_clean_run(idempotent_fixture::class, 2));

        // Queued and running entries do not count.
        $DB->insert_record('tool_mulib_mutask_queue', [
            'mutaskid' => $mutask->id, 'subitemid' => null, 'timecreated' => 5000, 'timeeffective' => 5000,
            'claim' => \tool_mulib\local\mulib::uuid7(), 'timestarted' => 5000,
        ]);
        $this->assertSame(2000, $manager->get_last_clean_run(idempotent_fixture::class, 1));
    }

    public function test_dequeue(): void {
        $this->mock_clock_with_frozen(100000);
        $manager = \core\di::get(mutask_manager::class);

        $manager->queue_job(job_fixture::class, 1);
        $manager->queue_job(job_fixture::class, 2);
        $manager->queue_idempotent(idempotent_fixture::class, 1);

        $result = $manager->dequeue(job_fixture::class, 1);
        $this->assertSame(1, $result->executed);
        $this->assertSame([1], array_column(job_fixture::$calls, 'itemid'));

        $result = $manager->dequeue('\\' . job_fixture::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame([1, 2], array_column(job_fixture::$calls, 'itemid'));
        $this->assertSame([], idempotent_fixture::$calls);
    }

    public function test_flush_on_shutdown(): void {
        global $DB;

        $requests = \core\di::get(mutask_manager::class);
        $requests->start_buffering();
        $requests->process_idempotent(idempotent_fixture::class, 1);
        $requests->flush_on_shutdown();
        $this->assertSame([[1, null]], $this->get_entries());

        // Nothing buffered.
        $requests->start_buffering();
        $requests->flush_on_shutdown();
        $this->assertCount(1, $this->get_entries());

        // Requests are dropped if transaction was left open.
        $requests->start_buffering();
        $requests->process_idempotent(idempotent_fixture::class, 2);
        $requests->process_idempotent(idempotent_fixture::class, 3);
        $transaction = $DB->start_delegated_transaction();
        $logfile = make_request_directory() . '/error.log';
        $oldlog = ini_set('error_log', $logfile);
        $requests->flush_on_shutdown();
        ini_set('error_log', $oldlog);
        $this->assertStringContainsString('2 buffered mutask requests were dropped', file_get_contents($logfile));
        $transaction->allow_commit();
        $this->assertSame([[1, null]], $this->get_entries());

        // Buffer is cleared.
        $requests->flush();
        $this->assertSame([[1, null]], $this->get_entries());
    }

    public function test_process_guards(): void {
        $requests = \core\di::get(mutask_manager::class);
        try {
            $requests->process_idempotent(job_fixture::class, 1);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('Only idempotent mutasks can be requested', $ex->getMessage());
        }
        try {
            $requests->process_idempotent('stdClass', 1);
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('Invalid mutask class name', $ex->getMessage());
        }
        try {
            $requests->process_idempotent(idempotent_fixture::class, -1);
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('itemid must not be negative', $ex->getMessage());
        }
        try {
            $requests->process_idempotent(idempotent_fixture::class, 1, 0);
            $this->fail('Exception expected');
        } catch (\core\exception\invalid_parameter_exception $ex) {
            $this->assertStringContainsString('subitemid must be null or positive', $ex->getMessage());
        }
    }
}
