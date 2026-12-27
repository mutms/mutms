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

use tool_mulib\local\mudb;
use tool_mulib\local\mulib;
use tool_mulib\local\sql;
use tool_mulib\mutask;

/**
 * Writing and reading of mutask queue entries, internal API of \tool_mulib\mutask_manager.
 *
 * Class names are expected to be validated by the caller.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class queue {
    /**
     * Validate item and subitem ids.
     *
     * @param int $itemid
     * @param int|null $subitemid
     */
    public static function validate_item(int $itemid, ?int $subitemid): void {
        if ($itemid < 0) {
            throw new \core\exception\invalid_parameter_exception('itemid must not be negative');
        }
        if ($subitemid !== null && $subitemid <= 0) {
            throw new \core\exception\invalid_parameter_exception('subitemid must be null or positive');
        }
    }

    /**
     * Insert job entry.
     *
     * Jobs may be queued inside transactions, they are rolled back together with other changes.
     *
     * @param string $classname job class
     * @param int $itemid
     * @param int|null $subitemid
     * @param array|null $data
     * @param int|null $timeeffective null means now
     * @param int|null $timetoignore
     * @return int queue entry id
     */
    public static function insert_job(
        string $classname,
        int $itemid,
        ?int $subitemid,
        ?array $data,
        ?int $timeeffective,
        ?int $timetoignore
    ): int {
        global $DB;

        /** @var class-string<mutask> $taskclass */
        $taskclass = $classname;
        if ($taskclass::is_idempotent()) {
            throw new \core\exception\coding_exception('Idempotent mutasks cannot be queued as jobs');
        }
        self::validate_item($itemid, $subitemid);
        $now = self::now();

        $datajson = null;
        if ($data !== null) {
            $datajson = mulib::json_encode($data);
            if (strlen($datajson) > mutask::MAX_DATA_LENGTH) {
                throw new \core\exception\coding_exception('Mutask job data is too long, pass ids instead of data');
            }
        }
        $timeeffective = $timeeffective ?? $now;
        if ($timetoignore !== null && $timetoignore <= $timeeffective) {
            throw new \core\exception\coding_exception('Mutask timetoignore must be after timeeffective');
        }

        $mutask = self::get_mutask_record($classname, $itemid, true);

        $record = (object)[
            'mutaskid' => $mutask->id,
            'subitemid' => $subitemid,
            'datajson' => $datajson,
            'timecreated' => $now,
            'usercreated' => self::get_usercreated(),
            'timeeffective' => $timeeffective,
            'timetoignore' => $timetoignore,
        ];
        return (int)$DB->insert_record('tool_mulib_mutask_queue', $record);
    }

    /**
     * Queue idempotent entry unless an equivalent entry is already queued.
     *
     * Outside of transactions nothing is added if an unclaimed queued entry covers the request,
     * any run that claims it later sees the already committed changes.
     *
     * Inside transactions the entry is tagged with the transaction UUID, dequeuers ignore it
     * until the UUID is cleared after commit (see mutask_manager::finalise_transaction()
     * and dequeuer::finalise_stale_transactions()). Entries with the same UUID are reused.
     *
     * @param string $classname idempotent task class
     * @param int $itemid
     * @param int|null $subitemid null means full run
     * @param string|null $transactionuuid UUID of current transaction, null if not in transaction
     * @return int|null id of new entry outside of transaction,
     *      null if the request is covered by queued entry or it was made inside transaction
     */
    public static function queue_idempotent(string $classname, int $itemid, ?int $subitemid, ?string $transactionuuid): ?int {
        global $DB;

        /** @var class-string<mutask> $taskclass */
        $taskclass = $classname;
        if (!$taskclass::is_idempotent()) {
            throw new \core\exception\coding_exception('Only idempotent mutasks can be requested');
        }
        self::validate_item($itemid, $subitemid);
        $now = self::now();

        $mutask = self::get_mutask_record($classname, $itemid, true);

        $sql = new sql(
            "SELECT 'x'
               FROM {tool_mulib_mutask_queue} q
              WHERE q.mutaskid = :mutaskid AND q.claim IS NULL AND q.timedequeued IS NULL
                    /* transaction */ /* subitem */",
            ['mutaskid' => $mutask->id]
        );
        if ($transactionuuid === null) {
            $sql = $sql->replace_comment('transaction', 'AND q.transactionuuid IS NULL');
        } else {
            $sql = $sql->replace_comment('transaction', 'AND q.transactionuuid = :uuid', ['uuid' => $transactionuuid]);
        }
        if ($subitemid === null) {
            $sql = $sql->replace_comment('subitem', 'AND q.subitemid IS NULL');
        } else {
            $sql = $sql->replace_comment(
                'subitem',
                'AND (q.subitemid IS NULL OR q.subitemid = :subitemid)',
                ['subitemid' => $subitemid]
            );
        }
        if ($DB->record_exists_sql($sql->sql, $sql->params)) {
            // Queued entry covers the request.
            return null;
        }

        $record = (object)[
            'mutaskid' => $mutask->id,
            'subitemid' => $subitemid,
            'datajson' => null,
            'timecreated' => $now,
            'usercreated' => self::get_usercreated(),
            'timeeffective' => $now,
            'timetoignore' => null,
            'transactionuuid' => $transactionuuid,
        ];
        $queueid = (int)$DB->insert_record('tool_mulib_mutask_queue', $record);

        return ($transactionuuid === null) ? $queueid : null;
    }

    /**
     * Cancel queued job entry that was not started yet.
     *
     * @param string $classname job class
     * @param int $queueid
     * @return bool true if cancelled, false if already started or dequeued
     */
    public static function cancel_job(string $classname, int $queueid): bool {
        global $DB;

        $sql = "SELECT q.*
                  FROM {tool_mulib_mutask_queue} q
                  JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
                 WHERE q.id = :id AND m.classname = :classname";
        $entry = $DB->get_record_sql($sql, ['id' => $queueid, 'classname' => $classname]);
        if (!$entry) {
            throw new \core\exception\invalid_parameter_exception('Queue entry does not belong to this mutask class');
        }
        if ($entry->claim !== null || $entry->timedequeued !== null) {
            return false;
        }

        $now = self::now();
        $DB->execute(
            "UPDATE {tool_mulib_mutask_queue}
                SET timedequeued = :now
              WHERE id = :id AND claim IS NULL AND timedequeued IS NULL",
            ['now' => $now, 'id' => $queueid]
        );
        $entry = $DB->get_record('tool_mulib_mutask_queue', ['id' => $queueid], 'id, claim, timedequeued');
        return $entry->claim === null && (int)$entry->timedequeued === $now;
    }

    /**
     * Returns start time of the last successful run that covered the item or subitem.
     *
     * @param string $classname
     * @param int $itemid
     * @param int|null $subitemid null means full runs only
     * @return int|null
     */
    public static function get_last_clean_run(string $classname, int $itemid, ?int $subitemid): ?int {
        global $DB;

        $sql = new sql(
            "SELECT MAX(q.timestarted)
               FROM {tool_mulib_mutask_queue} q
               JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
              WHERE m.classname = :classname AND m.itemid = :itemid
                    /* subitem */
                    AND q.claim IS NOT NULL AND q.timedequeued IS NOT NULL AND q.errorjson IS NULL",
            ['classname' => $classname, 'itemid' => $itemid]
        );
        if ($subitemid === null) {
            $sql = $sql->replace_comment('subitem', 'AND q.subitemid IS NULL');
        } else {
            $sql = $sql->replace_comment(
                'subitem',
                'AND (q.subitemid IS NULL OR q.subitemid = :subitemid)',
                ['subitemid' => $subitemid]
            );
        }
        $time = $DB->get_field_sql($sql->sql, $sql->params);
        return $time ? (int)$time : null;
    }

    /**
     * Is there any queued or running entry for the item?
     *
     * @param string $classname
     * @param int $itemid
     * @return bool
     */
    public static function is_pending(string $classname, int $itemid): bool {
        global $DB;

        $sql = "SELECT 'x'
                  FROM {tool_mulib_mutask_queue} q
                  JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
                 WHERE m.classname = :classname AND m.itemid = :itemid AND q.timedequeued IS NULL";
        return $DB->record_exists_sql($sql, ['classname' => $classname, 'itemid' => $itemid]);
    }

    /**
     * Returns the mutask record of task class and item.
     *
     * @param string $classname
     * @param int $itemid
     * @param bool $create
     * @return \stdClass|null
     */
    public static function get_mutask_record(string $classname, int $itemid, bool $create): ?\stdClass {
        global $DB;

        /** @var class-string<mutask> $taskclass */
        $taskclass = $classname;
        $idempotent = (int)$taskclass::is_idempotent();
        $record = $DB->get_record('tool_mulib_mutask', ['classname' => $classname, 'itemid' => $itemid]);
        if (!$record && $create) {
            mudb::insert_record_if_missing('tool_mulib_mutask', [
                'component' => $taskclass::get_component(),
                'classname' => $classname,
                'itemid' => $itemid,
                'idempotent' => $idempotent,
            ], ['classname', 'itemid']);
            $record = $DB->get_record('tool_mulib_mutask', ['classname' => $classname, 'itemid' => $itemid], '*', MUST_EXIST);
        }
        if ($record && (int)$record->idempotent !== $idempotent) {
            // Class definition changed, keep the informational flag in sync.
            $DB->set_field('tool_mulib_mutask', 'idempotent', $idempotent, ['id' => $record->id]);
            $record->idempotent = $idempotent;
        }
        return $record ?: null;
    }

    /**
     * Returns user recorded as creator of new entries.
     *
     * @return int|null
     */
    private static function get_usercreated(): ?int {
        global $USER;
        return (isloggedin() && !isguestuser()) ? (int)$USER->id : null;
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
