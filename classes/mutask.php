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

use tool_mulib\local\mutask\claim_lost_exception;

/**
 * Base class of MuTMS tasks, see docs/mutask.md.
 *
 * Subclasses live in the "<component>\mutask\" namespace, test fixtures
 * may use "<component>\tests\mutask\" namespace.
 *
 * Idempotent tasks may run any number of times with the same result,
 * one run covers all queued entries of the same item (and subitem).
 * Non-idempotent tasks (jobs) process each queued entry exactly once
 * in timeeffective order.
 *
 * Tasks are requested, queued and dequeued via \tool_mulib\mutask_manager.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class mutask {
    /** @var int maximum length of JSON encoded job data */
    public const MAX_DATA_LENGTH = 65536;

    /** @var int|null id of mutask record of the current run */
    private ?int $mutaskid = null;

    /** @var string|null claim of the current run */
    private ?string $claim = null;

    /** @var int|null claim expiration of the current run */
    private ?int $timeclaimexpires = null;

    /**
     * Final constructor, all run state is set by the dequeuer.
     */
    final public function __construct() {
    }

    /**
     * Is this task idempotent?
     *
     * Idempotent task results depend only on current data, itemid and subitemid,
     * running it twice gives the same result. Queued entries are merged.
     *
     * @return bool
     */
    abstract public static function is_idempotent(): bool;

    /**
     * Initial claim duration and PHP time limit of one run in seconds.
     *
     * Long running tasks should call extend_time_limit() between steps,
     * so this value needs to cover only the longest step, not the whole run.
     *
     * @return int
     */
    public static function get_initial_time_limit(): int {
        return 10 * MINSECS;
    }

    /**
     * Maximum number of due subitems of idempotent task that are processed separately,
     * one full run is executed instead if there are more of them.
     *
     * @return int|null null means no limit
     */
    public static function get_subitem_limit(): ?int {
        return null;
    }

    /**
     * Execute the task.
     *
     * This must be written in a "cron like" way, never rely on current user,
     * always switch back with \core\cron::setup_user(null) after acting as another user,
     * never leave open transactions and never throw exceptions for expected conditions.
     * Failed entries are never retried.
     *
     * @param int $itemid
     * @param int|null $subitemid null means full run
     * @param array|null $data job data, always null for idempotent tasks
     * @param \progress_trace $trace
     * @return array|null debug information stored in debugjson
     */
    abstract protected function execute(int $itemid, ?int $subitemid, ?array $data, \progress_trace $trace): ?array;

    /**
     * Extend the claim of the current run and the PHP time limit.
     *
     * Call this as often as needed in long running tasks, for example after every processed record.
     * The claim is updated in the database only after a third of the requested time passed,
     * otherwise this is just a clock read and comparison.
     *
     * @param int|null $seconds null means initial time limit
     */
    final protected function extend_time_limit(?int $seconds = null): void {
        global $DB;

        if ($this->claim === null) {
            throw new \core\exception\coding_exception('Mutask time limit can be extended only during execution');
        }
        $seconds = $seconds ?? static::get_initial_time_limit();
        if ($seconds <= 0) {
            throw new \core\exception\coding_exception('Mutask time limit must be positive');
        }
        $now = self::now();
        if ($this->timeclaimexpires - $now > $seconds * 2 / 3) {
            // Nobody can take over the claim before it expires.
            return;
        }
        $expires = $now + $seconds;
        $DB->execute(
            "UPDATE {tool_mulib_mutask}
                SET timeclaimexpires = :expires
              WHERE id = :id AND claim = :claim",
            ['expires' => $expires, 'id' => $this->mutaskid, 'claim' => $this->claim]
        );
        $record = $DB->get_record('tool_mulib_mutask', ['id' => $this->mutaskid], 'id, claim, timeclaimexpires');
        if (!$record || $record->claim !== $this->claim || (int)$record->timeclaimexpires !== $expires) {
            throw new claim_lost_exception($this->claim);
        }
        $this->timeclaimexpires = $expires;
        set_time_limit($seconds);
    }

    /**
     * Returns the claim of the current run.
     *
     * Tasks may store it in their own records to link them with the queue entry.
     *
     * @return string
     */
    final protected function get_claim(): string {
        if ($this->claim === null) {
            throw new \core\exception\coding_exception('Mutask claim is available only during execution');
        }
        return $this->claim;
    }

    /**
     * Execute claimed queue entry, to be called from dequeuer only.
     *
     * The claim is verified in the database, so this cannot be used to bypass dequeuing.
     *
     * @param \stdClass $entry queue entry
     * @param string $claim claim of the current run
     * @param \progress_trace $trace
     * @return array|null debug information
     */
    final public function execute_claimed_entry(\stdClass $entry, string $claim, \progress_trace $trace): ?array {
        global $DB;

        static::validate_class();

        $sql = "SELECT q.id, q.mutaskid, q.subitemid, q.datajson, m.itemid, m.timeclaimexpires
                  FROM {tool_mulib_mutask_queue} q
                  JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid AND m.claim = q.claim
                 WHERE q.id = :id AND q.claim = :claim AND q.timedequeued IS NULL AND m.classname = :classname";
        $current = $DB->get_record_sql($sql, ['id' => $entry->id, 'claim' => $claim, 'classname' => static::class]);
        if (!$current) {
            throw new claim_lost_exception($claim);
        }

        $this->mutaskid = (int)$current->mutaskid;
        $this->claim = $claim;
        $this->timeclaimexpires = (int)$current->timeclaimexpires;
        try {
            $data = ($current->datajson === null) ? null : json_decode($current->datajson, true, 512, JSON_THROW_ON_ERROR);
            $subitemid = ($current->subitemid === null) ? null : (int)$current->subitemid;
            return $this->execute((int)$current->itemid, $subitemid, $data, $trace);
        } finally {
            $this->mutaskid = null;
            $this->claim = null;
            $this->timeclaimexpires = null;
        }
    }

    /**
     * Returns component of this task class.
     *
     * @return string
     */
    final public static function get_component(): string {
        return explode('\\', static::class)[0];
    }

    /**
     * Make sure the class can be used as mutask.
     */
    final public static function validate_class(): void {
        if (static::class === self::class) {
            throw new \core\exception\coding_exception('Mutask base class cannot be used directly');
        }
        $reflection = new \ReflectionClass(static::class);
        if ($reflection->isAbstract()) {
            throw new \core\exception\coding_exception('Abstract mutask class cannot be used');
        }
        if (!self::is_valid_classname(static::class)) {
            throw new \core\exception\coding_exception('Mutask class must be in <component>\\mutask\\ namespace');
        }
    }

    /**
     * Is the class name a valid mutask class name?
     *
     * @param string $classname
     * @return bool
     */
    final public static function is_valid_classname(string $classname): bool {
        $classname = ltrim($classname, '\\');
        if (!class_exists($classname) || !is_subclass_of($classname, self::class)) {
            return false;
        }
        $parts = explode('\\', $classname);
        if (count($parts) < 3) {
            return false;
        }
        $component = $parts[0];
        [$type, $name] = \core_component::normalize_component($component);
        if (!\core_component::get_component_directory("{$type}_{$name}")) {
            return false;
        }
        if ($parts[1] === 'mutask') {
            return true;
        }
        if ($parts[1] === 'tests' && $parts[2] === 'mutask' && count($parts) > 3) {
            return true;
        }
        return false;
    }

    /**
     * Current time.
     *
     * @return int
     */
    final protected static function now(): int {
        return \core\di::get(\core\clock::class)->time();
    }
}
