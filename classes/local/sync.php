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

namespace tool_mucohort\local;

use stdClass;
use tool_mucohort\local\type\base;
use tool_mucohort\local\type\rules;

/**
 * Synchronisation of rule-based cohort membership.
 *
 * Syncs are executed by advanced task tool_mucohort\mutask\sync, sync history rows
 * are inserted when the sync starts and record the result. Only consistency of each
 * individual user matters, errors of one user do not stop the sync. Forced and blocked
 * users are not processed here, exceptions are applied immediately when they are changed.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class sync {
    /** @var int external database fetch is running, used by external database sources only */
    public const int STATUS_RUNNING = 0;
    /** @var int sync finished */
    public const int STATUS_OK = 1;
    /** @var int sync failed */
    public const int STATUS_FAILED = 2;
    /** @var int external data rejected, used by external database sources only */
    public const int STATUS_REJECTED = 3;
    /** @var int rules cannot be evaluated */
    public const int STATUS_BROKEN = 4;

    /**
     * Returns status names.
     *
     * @return array status => name
     */
    public static function get_statuses(): array {
        $result = [];
        foreach ([1, 2, 4, 3] as $status) {
            $result[$status] = get_string('sync_status_' . $status, 'tool_mucohort');
        }
        return $result;
    }

    /**
     * Is sync of the cohort requested or running?
     *
     * @param rules $cohort
     * @return bool
     */
    public static function is_pending(rules $cohort): bool {
        return \core\di::get(\tool_mulib\mutask_manager::class)->is_pending(\tool_mucohort\mutask\sync::class, $cohort->get_id());
    }

    /**
     * Returns the latest full sync of the cohort.
     *
     * @param rules $cohort
     * @return stdClass|null tool_mucohort_sync record
     */
    public static function get_last(rules $cohort): ?stdClass {
        global $DB;
        $select = 'mucohortid = :mucohortid AND userid IS NULL';
        $params = ['mucohortid' => $cohort->get_mucohort()->id];
        $records = $DB->get_records_select('tool_mucohort_sync', $select, $params, 'id DESC', '*', 0, 1);
        return $records ? reset($records) : null;
    }

    /**
     * Describe the latest sync in one sentence.
     *
     * @param rules $cohort
     * @return string html
     */
    public static function get_summary(rules $cohort): string {
        if (self::is_pending($cohort)) {
            return get_string('sync_queued', 'tool_mucohort');
        }
        $last = self::get_last($cohort);
        if (!$last) {
            return get_string('sync_summary_none', 'tool_mucohort');
        }
        $a = (object)[
            'time' => userdate($last->timestarted, get_string('strftimedatetimeshort', 'core_langconfig')),
            'status' => self::get_statuses()[(int)$last->status] ?? '',
            'added' => $last->added,
            'removed' => $last->removed,
        ];
        return get_string('sync_summary', 'tool_mucohort', $a);
    }

    /**
     * Can the cohort be synchronised?
     *
     * @param rules $cohort
     * @return bool
     */
    public static function can_sync(rules $cohort): bool {
        return $cohort->get_state() === rules::STATE_ACTIVE;
    }

    /**
     * Request sync of the cohort, it is executed by advanced task as soon as possible.
     *
     * @param rules $cohort
     */
    public static function request_sync(rules $cohort): void {
        \core\di::get(\tool_mulib\mutask_manager::class)->process_idempotent(\tool_mucohort\mutask\sync::class, $cohort->get_id());
    }

    /**
     * Request sync of one user in the cohort, it is executed by advanced task as soon as possible.
     *
     * @param int $cohortid
     * @param int $userid
     */
    public static function request_user_sync(int $cohortid, int $userid): void {
        \core\di::get(\tool_mulib\mutask_manager::class)->process_idempotent(\tool_mucohort\mutask\sync::class, $cohortid, $userid);
    }

    /**
     * Sync cohort in this request, for example from CLI or in debug mode.
     *
     * @param rules $cohort
     * @param \progress_trace $trace
     * @return stdClass|null finished tool_mucohort_sync record, null if another sync is running
     */
    public static function run(rules $cohort, \progress_trace $trace): ?stdClass {
        $last = self::get_last($cohort);
        $manager = \core\di::get(\tool_mulib\mutask_manager::class);
        $manager->queue_idempotent(\tool_mucohort\mutask\sync::class, $cohort->get_id());
        $manager->dequeue(\tool_mucohort\mutask\sync::class, $cohort->get_id(), $trace);
        $result = self::get_last($cohort);
        if (!$result || ($last && $last->id == $result->id)) {
            return null;
        }
        return $result;
    }

    /**
     * Execute sync, called from tool_mucohort\mutask\sync only.
     *
     * @param rules $cohort
     * @param \progress_trace $trace
     * @param string $claim claim of the advanced task run
     * @param callable|null $heartbeat called regularly during long syncs
     */
    public static function execute(rules $cohort, \progress_trace $trace, string $claim, ?callable $heartbeat = null): void {
        // History record is inserted after the sync finishes, interrupted syncs are visible in advanced task queue only.
        $sync = new stdClass();
        $sync->mucohortid = (int)$cohort->get_mucohort()->id;
        $sync->userid = null;
        $sync->claim = $claim;
        $sync->timestarted = time();
        $sync->added = 0;
        $sync->removed = 0;

        $trace->output('Synchronising cohort ' . $cohort->get_id() . ': ' . $cohort->get_cohort()->name);
        try {
            self::process($cohort, null, $sync, $trace, $heartbeat);
        } catch (\Throwable $ex) {
            self::finish($sync, self::STATUS_FAILED, $ex->getMessage());
            throw $ex;
        }
        self::finish($sync, $sync->status, $sync->message);

        /** @var rules $cohort */
        $cohort = base::fetch($cohort->get_id());
        $cohort->update_schedule();
        extdb_source::remove_unused($cohort);
    }

    /**
     * Request syncs of all cohorts that are due, high priority cohorts first, then the most overdue.
     *
     * @param \progress_trace $trace
     * @return int number of requested syncs
     */
    public static function queue_due(\progress_trace $trace): int {
        global $DB;

        $sql = "SELECT m.cohortid
                  FROM {tool_mucohort_rules} r
                  JOIN {tool_mucohort} m ON m.id = r.mucohortid
                 WHERE r.timenextsync IS NOT NULL AND r.timenextsync <= :now AND r.broken = 0
              ORDER BY r.syncpriority ASC, r.timenextsync ASC, r.id ASC";
        $cohortids = $DB->get_fieldset_sql($sql, ['now' => time()]);

        $count = 0;
        foreach ($cohortids as $cohortid) {
            $cohort = base::fetch((int)$cohortid, IGNORE_MISSING);
            if (!($cohort instanceof rules)) {
                continue;
            }
            if (!self::can_sync($cohort)) {
                if ($cohort->get_state() === rules::STATE_BROKEN) {
                    // Rules are not valid any more, the schedule is cleared until they are fixed.
                    $DB->set_field('tool_mucohort_rules', 'broken', 1, ['id' => $cohort->get_rules_record()->id]);
                    $trace->output('Rules of cohort ' . $cohort->get_id() . ' are broken');
                }
                $cohort->update_schedule();
                continue;
            }
            if (self::is_pending($cohort)) {
                continue;
            }
            self::request_sync($cohort);
            $trace->output('Requested sync of cohort ' . $cohort->get_id() . ': ' . $cohort->get_cohort()->name);
            $count++;
        }
        return $count;
    }

    /**
     * Delete old sync history, the latest full sync of each cohort is always kept.
     *
     * @param \progress_trace $trace
     * @return int number of deleted records
     */
    public static function purge_history(\progress_trace $trace): int {
        global $DB;

        $retention = (int)get_config('tool_mucohort', 'syncretention');
        if ($retention <= 0) {
            return 0;
        }
        $sql = "SELECT s.id
                  FROM {tool_mucohort_sync} s
                 WHERE s.timestarted < :cutoff
                       AND (s.userid IS NOT NULL
                            OR EXISTS (SELECT 'x'
                                         FROM {tool_mucohort_sync} n
                                        WHERE n.mucohortid = s.mucohortid AND n.userid IS NULL AND n.id > s.id))";
        $ids = $DB->get_fieldset_sql($sql, ['cutoff' => time() - $retention]);
        foreach (array_chunk($ids, 1000) as $chunk) {
            $DB->delete_records_list('tool_mucohort_sync', 'id', $chunk);
        }
        if ($ids) {
            $trace->output('Deleted old sync history records: ' . count($ids));
        }
        return count($ids);
    }

    /**
     * Apply membership changes of all users or one user.
     *
     * @param rules $cohort
     * @param int|null $userid null means all users
     * @param stdClass $result added and removed counters, status and message are set here
     * @param \progress_trace $trace
     * @param callable|null $heartbeat
     */
    private static function process(
        rules $cohort,
        ?int $userid,
        stdClass $result,
        \progress_trace $trace,
        ?callable $heartbeat
    ): void {
        global $DB;

        $result->status = self::STATUS_OK;
        $result->message = null;

        $rulesrecord = $cohort->get_rules_record();
        try {
            $ruleset = $cohort->get_active_ruleset();
            if (!$ruleset) {
                throw new broken_rules_exception('rules_state_inactive_desc');
            }
            $cohort->before_sync($ruleset, $userid, $trace);
            $problems = $cohort->get_problems($ruleset, false);
            if ($problems) {
                throw new broken_rules_exception('rules_state_broken_desc');
            }
            $additions = $cohort->get_additions_sql($ruleset, $userid)->wrap('SELECT u.id FROM {user} u WHERE ', ' ORDER BY u.id');
            $removals = $cohort->get_removals_sql($ruleset, $userid)->wrap('SELECT u.id FROM {user} u WHERE ', ' ORDER BY u.id');
        } catch (rule_not_ready_exception $ex) {
            // Rules are fine, sync continues normally when the data is ready.
            $trace->output('Rules are not ready: ' . $ex->getMessage(), 1);
            $result->status = self::STATUS_BROKEN;
            $result->message = $ex->getMessage();
            return;
        } catch (broken_rules_exception $ex) {
            $DB->set_field('tool_mucohort_rules', 'broken', 1, ['id' => $rulesrecord->id]);
            $trace->output('Rules are broken: ' . $ex->getMessage(), 1);
            $result->status = self::STATUS_BROKEN;
            $result->message = $ex->getMessage();
            return;
        }
        if ($rulesrecord->broken) {
            $DB->set_field('tool_mucohort_rules', 'broken', 0, ['id' => $rulesrecord->id]);
        }

        if ($cohort->get_synctype() === rules::SYNCTYPE_NONE) {
            $trace->output('Synchronisation is disabled', 1);
            $result->message = get_string('rules_state_disabled_desc', 'tool_mucohort');
            return;
        }

        // User ids are loaded into memory, the queries must not see the changes being made.
        foreach (['add' => $additions, 'remove' => $removals] as $action => $sql) {
            $userids = $DB->get_fieldset_sql($sql->sql, $sql->params);
            foreach ($userids as $memberid) {
                if ($heartbeat) {
                    $heartbeat();
                }
                try {
                    // Any problem of one user must not stop the whole sync, including errors in observers of other plugins.
                    if ($action === 'add') {
                        if (membership_writer::add_member($cohort->get_id(), (int)$memberid)) {
                            $result->added++;
                        }
                    } else {
                        if (membership_writer::remove_member($cohort->get_id(), (int)$memberid)) {
                            $result->removed++;
                        }
                    }
                } catch (\Throwable $ex) {
                    $trace->output("Error processing user $memberid: " . $ex->getMessage(), 1);
                    if ($result->status !== self::STATUS_FAILED) {
                        $result->status = self::STATUS_FAILED;
                        $result->message = $ex->getMessage();
                    }
                }
            }
        }

        $trace->output("Added: {$result->added}, removed: {$result->removed}", 1);
    }

    /**
     * Update membership of one user, used after login, user creation and changes of referenced cohorts.
     *
     * Sync history records only changes and failures, any problem is ignored, the next regular sync fixes it.
     * This must never break or slow down login or user creation.
     *
     * @param rules $cohort
     * @param int $userid
     * @param string|null $claim claim of advanced task run, null for instant syncs
     * @return bool true if membership was changed
     */
    public static function sync_user(rules $cohort, int $userid, ?string $claim = null): bool {
        $record = $cohort->get_rules_record();
        if ($record->rulesjson === null || $record->broken) {
            return false;
        }
        $sync = new stdClass();
        $sync->mucohortid = (int)$cohort->get_mucohort()->id;
        $sync->userid = $userid;
        $sync->claim = $claim;
        $sync->timestarted = time();
        $sync->added = 0;
        $sync->removed = 0;
        try {
            self::process($cohort, $userid, $sync, new \null_progress_trace(), null);
            $changed = ($sync->added + $sync->removed) > 0;
            if ($changed || $sync->status === self::STATUS_FAILED) {
                self::finish($sync, $sync->status, $sync->message);
            }
        } catch (\Throwable $ex) {
            debugging('Cohort membership update failed: ' . $ex->getMessage(), DEBUG_DEVELOPER);
            return false;
        }
        return $changed;
    }

    /**
     * Update membership of user in cohorts with instant sync.
     *
     * @param int $userid
     * @param string[] $flags tool_mucohort_rules fields, any of them enables the instant sync
     */
    public static function sync_user_instantly(int $userid, array $flags): void {
        global $DB;

        if (!$flags) {
            return;
        }
        try {
            $conditions = array_map(fn($flag) => "r.$flag = 1", $flags);
            $sql = "SELECT m.cohortid
                      FROM {tool_mucohort_rules} r
                      JOIN {tool_mucohort} m ON m.id = r.mucohortid
                     WHERE (" . implode(' OR ', $conditions) . ")
                           AND r.rulesjson IS NOT NULL AND r.broken = 0 AND r.synctype <> :none
                  ORDER BY r.syncpriority ASC, r.id ASC";
            $cohortids = $DB->get_fieldset_sql($sql, ['none' => rules::SYNCTYPE_NONE]);
            foreach ($cohortids as $cohortid) {
                $cohort = base::fetch((int)$cohortid, IGNORE_MISSING);
                if ($cohort instanceof rules) {
                    self::sync_user($cohort, $userid);
                }
            }
        } catch (\Throwable $ex) {
            debugging('Cohort membership update failed: ' . $ex->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Store sync result.
     *
     * @param stdClass $sync
     * @param int $status
     * @param string|null $message
     */
    private static function finish(stdClass $sync, int $status, ?string $message): void {
        global $DB;

        $sync->status = $status;
        $sync->message = $message;
        $sync->duration = time() - $sync->timestarted;
        $sync->id = $DB->insert_record('tool_mucohort_sync', $sync);

        $cohortid = $DB->get_field('tool_mucohort', 'cohortid', ['id' => $sync->mucohortid]);
        $cohort = $cohortid ? base::fetch((int)$cohortid, IGNORE_MISSING) : null;
        if (!($cohort instanceof rules)) {
            return;
        }
        if ($status === self::STATUS_OK) {
            \tool_mucohort\event\sync_completed::create_from_sync($sync, $cohort)->trigger();
        } else {
            \tool_mucohort\event\sync_failed::create_from_sync($sync, $cohort)->trigger();
        }
    }
}
