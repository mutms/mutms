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

namespace tool_mulib\tests\mutask;

/**
 * Shared behaviour of mutask fixtures, records calls and misbehaves on demand.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait fixture_trait {
    /** @var array recorded calls */
    public static array $calls = [];

    /** @var string|null misbehaviour: exception, transaction, extend, lostclaim */
    public static ?string $behaviour = null;


    /** @var int|null subitem limit */
    public static ?int $subitemlimit = null;

    /** @var callable|null called during execution */
    public static $callback = null;

    /**
     * Reset fixture state.
     */
    public static function reset(): void {
        self::$calls = [];
        self::$behaviour = null;
        self::$subitemlimit = null;
        self::$callback = null;
    }

    /**
     * Record the call and misbehave on demand.
     *
     * @param int $itemid
     * @param int|null $subitemid
     * @param array|null $data
     * @param \progress_trace $trace
     * @return array|null
     */
    #[\Override]
    protected function execute(int $itemid, ?int $subitemid, ?array $data, \progress_trace $trace): ?array {
        global $DB, $USER;

        self::$calls[] = ['itemid' => $itemid, 'subitemid' => $subitemid, 'data' => $data, 'userid' => (int)$USER->id];

        switch (self::$behaviour) {
            case 'exception':
                throw new \core\exception\coding_exception('fixture failure');
            case 'transaction':
                $DB->start_delegated_transaction();
                break;
            case 'extend':
                $this->extend_time_limit(3600);
                break;
            case 'lostclaim':
                $DB->set_field_select('tool_mulib_mutask', 'claim', \tool_mulib\local\mulib::uuid7(), 'claim IS NOT NULL');
                // Requesting much longer time forces database update.
                $this->extend_time_limit(HOURSECS);
                break;
        }

        if (self::$callback) {
            (self::$callback)($this);
        }

        return ['itemid' => $itemid, 'subitemid' => $subitemid];
    }
}
