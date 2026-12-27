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

namespace tool_mulib;

use tool_mulib\local\mulib;
use tool_mulib\local\mutask\dequeuer;
use tool_mulib\local\mutask\queue;

/**
 * Manager of MuTMS tasks, use via \core\di::get(mutask_manager::class), see docs/mutask.md.
 *
 * Idempotent tasks: process_idempotent() (asap, buffered) or queue_idempotent() (before own dequeue()).
 * Jobs: queue_job(), process_job(), cancel_job(). Status: is_pending(), get_last_clean_run().
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class mutask_manager {
    /** @var bool buffering enabled */
    private bool $buffering = false;

    /** @var array requested subitems indexed by classname and itemid, true means full run */
    private array $buffer = [];

    /** @var bool shutdown flushing registered */
    private bool $shutdownregistered = false;

    /** @var string|null UUIDv7 of the current or last transaction with requests, null if finalised */
    private ?string $transactionuuid = null;

    /** @var array items requested in the transaction indexed by classname and itemid, processed after commit */
    private array $transactionitems = [];

    /**
     * Constructor, buffering is enabled by default in web requests.
     */
    public function __construct() {
        if (!CLI_SCRIPT) {
            $this->start_buffering();
        }
    }

    /**
     * Request processing of idempotent task as soon as possible.
     *
     * @param string $classname idempotent mutask class
     * @param int $itemid item id, meaning is defined by the task class, 0 if not used
     * @param int|null $subitemid optional item limiting the run, null means full run
     */
    public function process_idempotent(string $classname, int $itemid = 0, ?int $subitemid = null): void {
        global $DB;

        $this->finalise_transaction();
        $classname = self::validate_classname($classname, true);
        queue::validate_item($itemid, $subitemid);

        if (!$this->buffering || $DB->is_transaction_started()) {
            $transactionuuid = $this->get_transaction_uuid();
            if (queue::queue_idempotent($classname, $itemid, $subitemid, $transactionuuid) !== null) {
                \tool_mulib\task\mutask_process_asap::schedule_dequeue($classname, $itemid);
            }
            if ($transactionuuid !== null) {
                $this->transactionitems[$classname][$itemid] = true;
            }
            return;
        }

        // Merge immediately to conserve memory.
        $subitems = $this->buffer[$classname][$itemid] ?? [];
        if ($subitems === true) {
            // Full run already requested, it covers all subitems.
            return;
        }
        if ($subitemid === null) {
            $this->buffer[$classname][$itemid] = true;
            return;
        }
        $subitems[$subitemid] = $subitemid;
        /** @var class-string<mutask> $taskclass */
        $taskclass = $classname;
        $limit = $taskclass::get_subitem_limit();
        if ($limit !== null && count($subitems) > $limit) {
            // Too many subitems, one full run is better.
            $this->buffer[$classname][$itemid] = true;
            return;
        }
        $this->buffer[$classname][$itemid] = $subitems;
    }

    /**
     * Queue idempotent task without adhoc processing.
     *
     * Intended for cron code that calls dequeue() afterwards, nothing is added
     * if an unclaimed queued entry already covers the request.
     *
     * @param string $classname idempotent mutask class
     * @param int $itemid item id, meaning is defined by the task class, 0 if not used
     * @param int|null $subitemid optional item limiting the run, null means full run
     */
    public function queue_idempotent(string $classname, int $itemid = 0, ?int $subitemid = null): void {
        $this->finalise_transaction();
        $classname = self::validate_classname($classname, true);
        queue::queue_idempotent($classname, $itemid, $subitemid, $this->get_transaction_uuid());
    }

    /**
     * Queue job execution.
     *
     * Jobs may be queued inside transactions, they are rolled back together with other changes.
     * Future jobs may be pre-created by producers, change them with cancel_job() and a new queue_job().
     *
     * @param string $classname job class
     * @param int $itemid item id, meaning is defined by the task class, 0 if not used
     * @param int|null $subitemid optional item limiting the run
     * @param array|null $data job data
     * @param int|null $timeeffective job must not be processed before this time, null means now
     * @param int|null $timetoignore job not started before this time is never processed
     * @return int queue entry id
     */
    public function queue_job(
        string $classname,
        int $itemid = 0,
        ?int $subitemid = null,
        ?array $data = null,
        ?int $timeeffective = null,
        ?int $timetoignore = null
    ): int {
        $this->finalise_transaction();
        $classname = self::validate_classname($classname, false);
        return queue::insert_job($classname, $itemid, $subitemid, $data, $timeeffective, $timetoignore);
    }

    /**
     * Queue job and process it as soon as possible via adhoc task.
     *
     * Use queue_job() instead in cron and bulk operations.
     *
     * @param string $classname job class
     * @param int $itemid item id, meaning is defined by the task class, 0 if not used
     * @param int|null $subitemid optional item limiting the run
     * @param array|null $data job data
     * @return int queue entry id
     */
    public function process_job(string $classname, int $itemid = 0, ?int $subitemid = null, ?array $data = null): int {
        $queueid = $this->queue_job($classname, $itemid, $subitemid, $data);
        \tool_mulib\task\mutask_process_asap::schedule_dequeue(ltrim($classname, '\\'), $itemid);
        return $queueid;
    }

    /**
     * Cancel queued job that was not started yet.
     *
     * @param string $classname job class
     * @param int $queueid
     * @return bool true if cancelled, false if already started or dequeued
     */
    public function cancel_job(string $classname, int $queueid): bool {
        $classname = self::validate_classname($classname, false);
        return queue::cancel_job($classname, $queueid);
    }

    /**
     * Process due entries of task class.
     *
     * This is supposed to be called only from Moodle cron tasks (scheduled or adhoc) of the plugin,
     * usually after queueing its periodic work. It must not be called inside transactions.
     *
     * No new entry is started after the maximum dequeue time from site settings.
     *
     * @param string $classname mutask class
     * @param int|null $itemid limit processing to one item, null means all items
     * @param \progress_trace|null $trace
     * @return \stdClass counts of executed and failed entries and failures list
     */
    public function dequeue(string $classname, ?int $itemid = null, ?\progress_trace $trace = null): \stdClass {
        $classname = self::validate_classname($classname, null);
        return dequeuer::dequeue(
            $classname,
            $itemid,
            dequeuer::get_cron_max_time(),
            null,
            $trace ?? new \null_progress_trace()
        );
    }

    /**
     * Is there any queued or running entry for the item?
     *
     * Entries queued for the future and entries of open transactions are included.
     *
     * @param string $classname mutask class
     * @param int $itemid
     * @return bool
     */
    public function is_pending(string $classname, int $itemid = 0): bool {
        $classname = self::validate_classname($classname, null);
        return queue::is_pending($classname, $itemid);
    }

    /**
     * Returns start time of the last successful run that covered the item or subitem.
     *
     * Changes made before this time are guaranteed to be processed.
     *
     * @param string $classname mutask class
     * @param int $itemid
     * @param int|null $subitemid null means full runs only
     * @return int|null
     */
    public function get_last_clean_run(string $classname, int $itemid = 0, ?int $subitemid = null): ?int {
        $classname = self::validate_classname($classname, null);
        return queue::get_last_clean_run($classname, $itemid, $subitemid);
    }

    /**
     * Start buffering of process_idempotent() requests, intended for bulk operations.
     *
     * Web requests buffer by default. Duplicates are merged, full requests replace subitem requests
     * and items with more subitems than the task limit become full requests. Remaining buffer
     * is flushed during shutdown, unless a transaction was left open.
     */
    public function start_buffering(): void {
        $this->buffering = true;
        $this->register_shutdown();
    }

    /**
     * Write buffered requests and stop buffering.
     *
     * One adhoc task is created for each requested item that got a new entry.
     */
    public function flush(): void {
        $this->finalise_transaction();

        $buffer = $this->buffer;
        $this->buffer = [];
        $this->buffering = false;

        $transactionuuid = $this->get_transaction_uuid();
        foreach ($buffer as $classname => $items) {
            foreach ($items as $itemid => $subitems) {
                $added = false;
                if ($subitems === true) {
                    $added = (queue::queue_idempotent($classname, $itemid, null, $transactionuuid) !== null);
                } else {
                    foreach ($subitems as $subitemid) {
                        $added = (queue::queue_idempotent($classname, $itemid, $subitemid, $transactionuuid) !== null)
                            || $added;
                    }
                }
                if ($added) {
                    \tool_mulib\task\mutask_process_asap::schedule_dequeue($classname, $itemid);
                }
                if ($transactionuuid !== null) {
                    $this->transactionitems[$classname][$itemid] = true;
                }
            }
        }
    }

    /**
     * Finalise entries queued in the last transaction if it is not active any more.
     *
     * Idempotent requests inside transactions are tagged with a UUIDv7 of the transaction,
     * dequeuers ignore them. Core has no commit hooks, so this is called by every manager method,
     * dequeuing and shutdown; the sweeper finalises entries of killed processes after one hour.
     *
     * Entries of committed transaction become visible to dequeuers and adhoc tasks
     * are queued for items requested via process_idempotent(), entries of rolled back transactions
     * do not exist and their adhoc tasks find nothing to do.
     */
    public function finalise_transaction(): void {
        global $DB;

        if ($this->transactionuuid === null || $DB->is_transaction_started()) {
            return;
        }
        $transactionuuid = $this->transactionuuid;
        $items = $this->transactionitems;
        $this->transactionuuid = null;
        $this->transactionitems = [];

        dequeuer::finalise_transaction($transactionuuid);
        foreach ($items as $classname => $itemids) {
            foreach ($itemids as $itemid => $unused) {
                \tool_mulib\task\mutask_process_asap::schedule_dequeue($classname, $itemid);
            }
        }
    }

    /**
     * Flush remaining buffer during shutdown, this is the normal end of buffering in web requests.
     *
     * If a transaction was left open the requests are dropped, the writes would be rolled back anyway.
     * Tasks are idempotent, the items get synchronised later by other requests or cron.
     */
    public function flush_on_shutdown(): void {
        global $DB;

        if ($DB->is_transaction_started()) {
            $count = 0;
            foreach ($this->buffer as $items) {
                $count += count($items);
            }
            $this->buffer = [];
            $this->buffering = false;
            // Entries of the open transaction get rolled back, committed ones are finalised by the sweeper.
            $this->transactionuuid = null;
            $this->transactionitems = [];
            if ($count) {
                // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative
                error_log("Database transaction left open during shutdown, {$count} buffered mutask requests were dropped");
            }
            return;
        }
        $this->flush();
    }

    /**
     * Returns UUIDv7 for entries queued in current transaction.
     *
     * The transaction is not visible to the code, a transaction committed without
     * calling this manager before the start of the next transaction keeps the UUID,
     * the next finalisation or the sweeper covers both of them.
     *
     * @return string|null null if not in transaction
     */
    private function get_transaction_uuid(): ?string {
        global $DB;

        $this->finalise_transaction();
        if (!$DB->is_transaction_started()) {
            return null;
        }
        if ($this->transactionuuid === null) {
            $this->transactionuuid = mulib::uuid7();
            $this->register_shutdown();
        }
        return $this->transactionuuid;
    }

    /**
     * Register shutdown flushing and finalisation.
     */
    private function register_shutdown(): void {
        if (!$this->shutdownregistered) {
            \core_shutdown_manager::register_function([$this, 'flush_on_shutdown']);
            $this->shutdownregistered = true;
        }
    }

    /**
     * Validate mutask class name.
     *
     * @param string $classname
     * @param bool|null $idempotent true means idempotent tasks only, false jobs only, null any
     * @return string normalised class name
     */
    private static function validate_classname(string $classname, ?bool $idempotent): string {
        /** @var class-string<mutask> $classname */
        $classname = ltrim($classname, '\\');
        if (!mutask::is_valid_classname($classname)) {
            throw new \core\exception\invalid_parameter_exception('Invalid mutask class name');
        }
        $classname::validate_class();
        if ($idempotent === true && !$classname::is_idempotent()) {
            throw new \core\exception\coding_exception('Only idempotent mutasks can be requested');
        }
        if ($idempotent === false && $classname::is_idempotent()) {
            throw new \core\exception\coding_exception('Idempotent mutasks cannot be queued as jobs');
        }
        return $classname;
    }
}
