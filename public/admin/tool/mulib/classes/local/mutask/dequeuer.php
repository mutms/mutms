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

namespace tool_mulib\local\mutask;

use tool_mulib\local\mulib;
use tool_mulib\local\sql;
use tool_mulib\mutask;

/**
 * Processing of mutask queue entries.
 *
 * Only one run of each mutask record (task class and item) may execute at any time,
 * the run is identified by a unique UUIDv7 claim stored in the mutask record
 * and in the executed queue entry. Claims expire, running tasks may extend them.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class dequeuer {
    /** @var int entries of committed transactions are finalised by the sweeper after this time */
    public const TRANSACTION_TIMEOUT = HOURSECS;

    /**
     * Returns maximum dequeue time of Moodle cron tasks.
     *
     * @return int seconds
     */
    public static function get_cron_max_time(): int {
        $maxtime = (int)get_config('tool_mulib', 'mutaskmaxtime');
        return $maxtime > 0 ? $maxtime : 10 * MINSECS;
    }

    /**
     * Process due queue entries.
     *
     * Failures are recorded in the queue and reported in the result, processing continues
     * with other entries. Failed entries are never retried.
     *
     * @param string|null $classname limit processing to one task class
     * @param int|null $itemid limit processing to one item, requires $classname
     * @param int $maxtime no new entry is started after this number of seconds
     * @param int|null $maxtasks maximum number of executed entries, null means no limit
     * @param \progress_trace $trace
     * @return \stdClass with executed and failed counts and failures list
     *      of [classname, itemid, subitemid, claim] arrays
     */
    public static function dequeue(
        ?string $classname,
        ?int $itemid,
        int $maxtime,
        ?int $maxtasks,
        \progress_trace $trace
    ): \stdClass {
        global $DB;

        if ($DB->is_transaction_started()) {
            throw new \core\exception\coding_exception(
                'Mutask queue cannot be processed inside transactions, use $this->preventResetByRollback() in PHPUnit tests'
            );
        }
        if (\core\session\manager::is_session_active()) {
            throw new \core\exception\coding_exception('Mutask queue cannot be processed with active session, close it first');
        }

        // Make entries of committed transactions visible, the last transaction of this process ended.
        \core\di::get(\tool_mulib\mutask_manager::class)->finalise_transaction();
        self::finalise_stale_transactions();
        if ($maxtime <= 0) {
            throw new \core\exception\coding_exception('Mutask dequeuing must have a positive time limit');
        }
        if ($maxtasks !== null && $maxtasks < 0) {
            throw new \core\exception\coding_exception('Mutask maxtasks must not be negative');
        }
        if ($classname !== null) {
            $classname = ltrim($classname, '\\');
            if (!mutask::is_valid_classname($classname)) {
                throw new \core\exception\invalid_parameter_exception('Invalid mutask class name');
            }
        } else if ($itemid !== null) {
            throw new \core\exception\coding_exception('Mutask itemid filter requires class name');
        }

        $result = (object)['executed' => 0, 'failed' => 0, 'failures' => []];
        // Entries effective after the start are left for the next dequeuing,
        // this includes entries created by tasks executed in this dequeuing.
        $start = self::now();
        $skipped = [];

        while (true) {
            if ($maxtasks !== null && $result->executed + $result->failed >= $maxtasks) {
                break;
            }
            if (self::now() - $start >= $maxtime) {
                break;
            }
            $mutask = self::get_candidate($classname, $itemid, $skipped, $start);
            if (!$mutask) {
                break;
            }
            if (!mutask::is_valid_classname($mutask->classname)) {
                $trace->output("Skipping invalid mutask class {$mutask->classname}");
                $skipped[] = (int)$mutask->id;
                continue;
            }
            self::process_mutask($mutask, $start, $result, $trace);
        }

        return $result;
    }

    /**
     * Returns the next mutask record with due entries that is not claimed.
     *
     * @param string|null $classname
     * @param int|null $itemid
     * @param int[] $skipped
     * @param int $cutoff only entries effective before or at this time are due
     * @return \stdClass|null
     */
    private static function get_candidate(?string $classname, ?int $itemid, array $skipped, int $cutoff): ?\stdClass {
        global $DB;

        $now = self::now();
        $sql = new sql(
            "SELECT m.id, m.classname, m.itemid, m.claim, m.timeclaimexpires, MIN(q.timeeffective) AS firstdue
               FROM {tool_mulib_mutask} m
               JOIN {tool_mulib_mutask_queue} q ON q.mutaskid = m.id
              WHERE q.timedequeued IS NULL AND q.claim IS NULL AND q.transactionuuid IS NULL AND q.timeeffective <= :cutoff
                    AND (q.timetoignore IS NULL OR q.timetoignore > :duenow)
                    AND (m.claim IS NULL OR m.timeclaimexpires < :now)
                    /* classname */ /* itemid */ /* skipped */
           GROUP BY m.id, m.classname, m.itemid, m.claim, m.timeclaimexpires
           ORDER BY firstdue ASC, m.id ASC",
            ['cutoff' => $cutoff, 'duenow' => $now, 'now' => $now]
        );
        if ($classname === null) {
            $sql = $sql->replace_comment('classname', '');
        } else {
            $sql = $sql->replace_comment('classname', 'AND m.classname = :classname', ['classname' => $classname]);
        }
        if ($itemid === null) {
            $sql = $sql->replace_comment('itemid', '');
        } else {
            $sql = $sql->replace_comment('itemid', 'AND m.itemid = :itemid', ['itemid' => $itemid]);
        }
        if (!$skipped) {
            $sql = $sql->replace_comment('skipped', '');
        } else {
            [$skippedsql, $skippedparams] = $DB->get_in_or_equal($skipped, SQL_PARAMS_NAMED, 'skipped', false);
            $sql = $sql->replace_comment('skipped', "AND m.id $skippedsql", $skippedparams);
        }
        $records = $DB->get_records_sql($sql->sql, $sql->params, 0, 1);
        return $records ? reset($records) : null;
    }

    /**
     * Claim mutask record and execute one queue entry.
     *
     * @param \stdClass $mutask
     * @param int $cutoff only entries effective before or at this time are due
     * @param \stdClass $result executed and failed counts and failures list are updated
     * @param \progress_trace $trace
     */
    private static function process_mutask(\stdClass $mutask, int $cutoff, \stdClass $result, \progress_trace $trace): void {
        global $DB, $USER;

        /** @var class-string<mutask> $classname */
        $classname = $mutask->classname;
        $now = self::now();

        // Claim the mutask record, expired claims are taken over only if they were not extended
        // since the candidate was selected, the claim and expiration time must match.
        $claim = mulib::uuid7();
        $expires = $now + $classname::get_initial_time_limit();
        if ($mutask->claim === null) {
            $DB->execute(
                "UPDATE {tool_mulib_mutask}
                    SET claim = :claim, timeclaimexpires = :expires
                  WHERE id = :id AND claim IS NULL",
                ['claim' => $claim, 'expires' => $expires, 'id' => $mutask->id]
            );
        } else {
            $DB->execute(
                "UPDATE {tool_mulib_mutask}
                    SET claim = :claim, timeclaimexpires = :expires
                  WHERE id = :id AND claim = :oldclaim AND timeclaimexpires = :oldexpires AND timeclaimexpires < :now",
                [
                    'claim' => $claim,
                    'expires' => $expires,
                    'id' => $mutask->id,
                    'oldclaim' => $mutask->claim,
                    'oldexpires' => $mutask->timeclaimexpires,
                    'now' => $now,
                ]
            );
        }
        if ($DB->get_field('tool_mulib_mutask', 'claim', ['id' => $mutask->id]) !== $claim) {
            return;
        }

        if ($mutask->claim !== null) {
            $error = ['error' => 'claimexpired', 'claim' => $mutask->claim];
            $DB->execute(
                "UPDATE {tool_mulib_mutask_queue}
                    SET timedequeued = :now, errorjson = :errorjson
                  WHERE mutaskid = :mutaskid AND claim = :oldclaim AND timedequeued IS NULL",
                ['now' => $now, 'errorjson' => mulib::json_encode($error), 'mutaskid' => $mutask->id,
                    'oldclaim' => $mutask->claim]
            );
            $trace->output("Mutask claim {$mutask->claim} expired, taken over by claim $claim");
        }

        $entry = self::pick_entry($mutask, $cutoff);
        if (!$entry) {
            self::release($mutask, $claim);
            return;
        }

        // Mark the entry as executed by this run.
        $DB->execute(
            "UPDATE {tool_mulib_mutask_queue}
                SET claim = :claim, timestarted = :now
              WHERE id = :id AND claim IS NULL AND timedequeued IS NULL",
            ['claim' => $claim, 'now' => $now, 'id' => $entry->id]
        );
        if ($DB->get_field('tool_mulib_mutask_queue', 'claim', ['id' => $entry->id]) !== $claim) {
            self::release($mutask, $claim);
            return;
        }

        if ($classname::is_idempotent()) {
            // Everything visible now is covered by this run, later entries stay queued.
            $sql = new sql(
                "UPDATE {tool_mulib_mutask_queue}
                    SET timedequeued = :now
                  WHERE mutaskid = :mutaskid AND id <> :id AND claim IS NULL AND timedequeued IS NULL
                        AND transactionuuid IS NULL /* subitem */",
                ['now' => $now, 'mutaskid' => $mutask->id, 'id' => $entry->id]
            );
            if ($entry->subitemid === null) {
                $sql = $sql->replace_comment('subitem', '');
            } else {
                $sql = $sql->replace_comment('subitem', 'AND subitemid = :subitemid', ['subitemid' => $entry->subitemid]);
            }
            $DB->execute($sql->sql, $sql->params);
        }

        $subitem = $entry->subitemid ?? 'full';
        self::log($trace, "mutask {$classname} item {$mutask->itemid} subitem {$subitem} claim {$claim} started");

        // Each task runs as cron user with an empty session and site language,
        // it is safe to switch users without active session.
        \core\cron::setup_user();
        moodle_setlocale();
        $cronuserid = (int)$USER->id;
        set_time_limit($classname::get_initial_time_limit());

        // Requests of idempotent tasks made by the task are merged and written after the run.
        $manager = \core\di::get(\tool_mulib\mutask_manager::class);
        $manager->start_buffering();

        $exception = null;
        $error = null;
        $debug = null;
        $lost = false;
        try {
            $task = new $classname();
            $debug = $task->execute_claimed_entry($entry, $claim, $trace);
        } catch (claim_lost_exception $ex) {
            $lost = true;
        } catch (\Throwable $ex) {
            $exception = $ex;
            $error = [
                'error' => 'exception',
                'class' => get_class($ex),
                'message' => $ex->getMessage(),
                'debuginfo' => ($ex instanceof \core\exception\moodle_exception) ? $ex->debuginfo : null,
                'file' => $ex->getFile(),
                'line' => $ex->getLine(),
            ];
        }

        // Exceptions may leave open transactions or other user behind, that is not an additional problem.
        if ($DB->is_transaction_started()) {
            if (!$exception && !$lost) {
                $error = $error ?? ['error' => 'transactionleftopen'];
                debugging("Mutask {$classname} left open transaction", DEBUG_DEVELOPER);
            }
            $DB->force_transaction_rollback();
        }
        if (!$exception && !$lost && (int)$USER->id !== $cronuserid) {
            $error = $error ?? ['error' => 'userchanged'];
            debugging("Mutask {$classname} changed current user", DEBUG_DEVELOPER);
        }
        \core\cron::setup_user();
        moodle_setlocale();
        if (CLI_SCRIPT) {
            set_time_limit(0);
        }

        // Flush even after failures, changes committed before the failure may need processing.
        $manager->flush();

        $now = self::now();
        $failure = [
            'classname' => $classname,
            'itemid' => (int)$mutask->itemid,
            'subitemid' => ($entry->subitemid === null) ? null : (int)$entry->subitemid,
            'claim' => $claim,
        ];
        if ($lost) {
            self::log($trace, "mutask {$classname} item {$mutask->itemid} subitem {$subitem} claim {$claim} lost");
            $result->failed++;
            $result->failures[] = $failure;
            return;
        }

        $DB->execute(
            "UPDATE {tool_mulib_mutask_queue}
                SET timedequeued = :now, errorjson = :errorjson, debugjson = :debugjson
              WHERE id = :id AND claim = :claim AND timedequeued IS NULL",
            [
                'now' => $now,
                'errorjson' => ($error === null) ? null : mulib::json_encode($error),
                'debugjson' => ($debug === null) ? null : mulib::json_encode($debug),
                'id' => $entry->id,
                'claim' => $claim,
            ]
        );
        self::release($mutask, $claim);

        if ($error === null) {
            self::log($trace, "mutask {$classname} item {$mutask->itemid} subitem {$subitem} claim {$claim} finished");
            $result->executed++;
            return;
        }
        $reason = $exception ? get_class($exception) . ': ' . $exception->getMessage() : $error['error'];
        self::log($trace, "mutask {$classname} item {$mutask->itemid} subitem {$subitem} claim {$claim} failed: {$reason}");
        if ($exception && debugging('', DEBUG_DEVELOPER)) {
            $trace->output(format_backtrace($exception->getTrace(), true));
        }
        $result->failed++;
        $result->failures[] = $failure;
    }

    /**
     * Pick the queue entry to execute.
     *
     * @param \stdClass $mutask
     * @param int $cutoff only entries effective before or at this time are due
     * @return \stdClass|null
     */
    private static function pick_entry(\stdClass $mutask, int $cutoff): ?\stdClass {
        global $DB;

        /** @var class-string<mutask> $classname */
        $classname = $mutask->classname;
        $now = self::now();
        $params = ['cutoff' => $cutoff, 'duenow' => $now, 'mutaskid' => $mutask->id];
        $oldestsql = "SELECT q.*
                        FROM {tool_mulib_mutask_queue} q
                       WHERE q.mutaskid = :mutaskid
                             AND q.timedequeued IS NULL AND q.claim IS NULL AND q.transactionuuid IS NULL
                             AND q.timeeffective <= :cutoff
                             AND (q.timetoignore IS NULL OR q.timetoignore > :duenow)
                    ORDER BY q.timeeffective ASC, q.id ASC";

        if (!$classname::is_idempotent()) {
            $records = $DB->get_records_sql($oldestsql, $params, 0, 1);
            return $records ? reset($records) : null;
        }

        $sql = "SELECT q.*
                  FROM {tool_mulib_mutask_queue} q
                 WHERE q.mutaskid = :mutaskid AND q.subitemid IS NULL
                       AND q.timedequeued IS NULL AND q.claim IS NULL AND q.transactionuuid IS NULL
                       AND q.timeeffective <= :cutoff
                       AND (q.timetoignore IS NULL OR q.timetoignore > :duenow)
              ORDER BY q.timeeffective ASC, q.id ASC";
        $records = $DB->get_records_sql($sql, $params, 0, 1);
        if ($records) {
            return reset($records);
        }

        $limit = $classname::get_subitem_limit();
        if ($limit !== null) {
            $sql = "SELECT COUNT(DISTINCT q.subitemid)
                      FROM {tool_mulib_mutask_queue} q
                     WHERE q.mutaskid = :mutaskid
                           AND q.timedequeued IS NULL AND q.claim IS NULL AND q.transactionuuid IS NULL
                           AND q.timeeffective <= :cutoff
                           AND (q.timetoignore IS NULL OR q.timetoignore > :duenow)";
            if ($DB->count_records_sql($sql, $params) > $limit) {
                // Too many subitems, one full run covers all of them.
                $record = (object)[
                    'mutaskid' => $mutask->id,
                    'subitemid' => null,
                    'datajson' => null,
                    'timecreated' => $now,
                    'usercreated' => null,
                    'timeeffective' => $now,
                    'timetoignore' => null,
                ];
                $record->id = $DB->insert_record('tool_mulib_mutask_queue', $record);
                return $DB->get_record('tool_mulib_mutask_queue', ['id' => $record->id]);
            }
        }

        $records = $DB->get_records_sql($oldestsql, $params, 0, 1);
        return $records ? reset($records) : null;
    }

    /**
     * Finalise queue entries of committed transaction, they become visible to dequeuers.
     *
     * @param string $transactionuuid
     */
    public static function finalise_transaction(string $transactionuuid): void {
        global $DB;

        if ($DB->is_transaction_started()) {
            throw new \core\exception\coding_exception('Mutask transactions cannot be finalised inside transactions');
        }
        $DB->execute(
            "UPDATE {tool_mulib_mutask_queue}
                SET transactionuuid = NULL, timeeffective = :now
              WHERE transactionuuid = :uuid",
            ['now' => self::now(), 'uuid' => $transactionuuid]
        );
    }

    /**
     * Finalise entries of committed transactions that were not finalised by their process.
     *
     * Entries visible outside of transactions with READ COMMITTED isolation were committed.
     * The process that created them may still reuse them in its next transaction until it finalises
     * them, so only entries older than TRANSACTION_TIMEOUT are finalised here, no process
     * keeps them that long unless it was killed.
     */
    public static function finalise_stale_transactions(): void {
        global $DB;

        $now = self::now();
        $DB->execute(
            "UPDATE {tool_mulib_mutask_queue}
                SET transactionuuid = NULL, timeeffective = :now
              WHERE transactionuuid IS NOT NULL AND timecreated < :cutoff",
            ['now' => $now, 'cutoff' => $now - self::TRANSACTION_TIMEOUT]
        );
    }

    /**
     * Release claim of mutask record.
     *
     * @param \stdClass $mutask
     * @param string $claim
     */
    private static function release(\stdClass $mutask, string $claim): void {
        global $DB;

        $DB->execute(
            "UPDATE {tool_mulib_mutask}
                SET claim = NULL, timeclaimexpires = NULL
              WHERE id = :id AND claim = :claim",
            ['id' => $mutask->id, 'claim' => $claim]
        );
    }

    /**
     * Log run start or end, the claim works as correlation id in error logs.
     *
     * @param \progress_trace $trace
     * @param string $message
     */
    private static function log(\progress_trace $trace, string $message): void {
        $trace->output($message);
        if (get_config('tool_mulib', 'mutaskerrorlog')) {
            // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative
            error_log($message);
        }
    }

    /**
     * Returns state of the whole queue.
     *
     * @return \stdClass with dueentries, duemutasks, running, nexteffective and classes properties
     */
    public static function get_status(): \stdClass {
        global $DB;

        $now = self::now();
        $classes = [];
        $blank = ['dueentries' => 0, 'duemutasks' => 0, 'running' => 0, 'nexteffective' => null];

        $sql = "SELECT m.classname, COUNT(q.id) AS dueentries,
                       COUNT(DISTINCT CASE WHEN m.claim IS NULL OR m.timeclaimexpires < :now THEN m.id END) AS duemutasks
                  FROM {tool_mulib_mutask} m
                  JOIN {tool_mulib_mutask_queue} q ON q.mutaskid = m.id
                 WHERE q.timedequeued IS NULL AND q.claim IS NULL AND q.transactionuuid IS NULL
                       AND q.timeeffective <= :duenow1
                       AND (q.timetoignore IS NULL OR q.timetoignore > :duenow2)
              GROUP BY m.classname";
        $rs = $DB->get_recordset_sql($sql, ['now' => $now, 'duenow1' => $now, 'duenow2' => $now]);
        foreach ($rs as $r) {
            $classes[$r->classname] = $classes[$r->classname] ?? $blank;
            $classes[$r->classname]['dueentries'] = (int)$r->dueentries;
            $classes[$r->classname]['duemutasks'] = (int)$r->duemutasks;
        }
        $rs->close();

        $sql = "SELECT m.classname, COUNT(m.id) AS running
                  FROM {tool_mulib_mutask} m
                 WHERE m.claim IS NOT NULL AND m.timeclaimexpires >= :now
              GROUP BY m.classname";
        $rs = $DB->get_recordset_sql($sql, ['now' => $now]);
        foreach ($rs as $r) {
            $classes[$r->classname] = $classes[$r->classname] ?? $blank;
            $classes[$r->classname]['running'] = (int)$r->running;
        }
        $rs->close();

        $sql = "SELECT m.classname, MIN(q.timeeffective) AS nexteffective
                  FROM {tool_mulib_mutask} m
                  JOIN {tool_mulib_mutask_queue} q ON q.mutaskid = m.id
                 WHERE q.timedequeued IS NULL AND q.claim IS NULL AND q.transactionuuid IS NULL
                       AND q.timeeffective > :now1
                       AND (q.timetoignore IS NULL OR q.timetoignore > q.timeeffective)
              GROUP BY m.classname";
        $rs = $DB->get_recordset_sql($sql, ['now1' => $now]);
        foreach ($rs as $r) {
            $classes[$r->classname] = $classes[$r->classname] ?? $blank;
            $classes[$r->classname]['nexteffective'] = (int)$r->nexteffective;
        }
        $rs->close();

        ksort($classes);
        $status = (object)$blank;
        foreach ($classes as $class) {
            $status->dueentries += $class['dueentries'];
            $status->duemutasks += $class['duemutasks'];
            $status->running += $class['running'];
            if ($class['nexteffective'] !== null) {
                $status->nexteffective = min($status->nexteffective ?? $class['nexteffective'], $class['nexteffective']);
            }
        }
        $status->classes = $classes;
        return $status;
    }

    /**
     * Current time.
     *
     * @return int
     */
    private static function now(): int {
        return \core\di::get(\core\clock::class)->time();
    }
}
