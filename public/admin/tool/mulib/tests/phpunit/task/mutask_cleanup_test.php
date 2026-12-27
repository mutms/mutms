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

use tool_mulib\local\mulib;
use tool_mulib\task\mutask_cleanup;
use tool_mulib\tests\mutask\idempotent_fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Test mutask queue cleanup task.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(mutask_cleanup::class)]
#[Group('MuTMS')]
final class mutask_cleanup_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_registration(): void {
        global $DB;

        $record = $DB->get_record('task_scheduled', ['classname' => '\\' . mutask_cleanup::class]);
        $this->assertSame('tool_mulib', $record->component);
    }

    public function test_get_name(): void {
        $task = new mutask_cleanup();
        $this->assertSame('Advanced task queue cleanup', $task->get_name());
    }

    public function test_execute(): void {
        global $DB;

        $now = 100 * DAYSECS;
        $this->mock_clock_with_frozen($now);
        $this->assertSame((string)(30 * DAYSECS), get_config('tool_mulib', 'mutaskretention'));
        $this->assertSame((string)(7 * DAYSECS), get_config('tool_mulib', 'mutaskskippedretention'));

        $mutaskid = $DB->insert_record('tool_mulib_mutask', ['component' => 'tool_mulib', 'classname' => idempotent_fixture::class, 'itemid' => 1, 'idempotent' => 1]);
        $add = function (?int $subitemid, ?int $timedequeued, bool $claimed, ?string $error = null) use ($DB, $mutaskid): int {
            return $DB->insert_record('tool_mulib_mutask_queue', [
                'mutaskid' => $mutaskid,
                'subitemid' => $subitemid,
                'timecreated' => 1,
                'timeeffective' => 1,
                'claim' => $claimed ? mulib::uuid7() : null,
                'timestarted' => $claimed ? ($timedequeued ?? 2) - 1 : null,
                'timedequeued' => $timedequeued,
                'errorjson' => $error,
            ]);
        };
        $old = $now - 31 * DAYSECS;
        $older = $now - 40 * DAYSECS;
        $queued = $add(null, null, false);
        $running = $add(null, null, true);
        $skippedold = $add(null, $now - 8 * DAYSECS, false);
        $skippednew = $add(null, $now - 6 * DAYSECS, false);
        $executedolder = $add(null, $older, true);
        $executedlatest = $add(null, $old, true);
        $failedold = $add(null, $old + 10, true, '{"error":"exception"}');
        $subolder = $add(5, $older, true);
        $sublatest = $add(5, $old, true);
        $executednew = $add(6, $now - DAYSECS, true);

        $mutaskid2 = $DB->insert_record('tool_mulib_mutask', ['component' => 'tool_mulib', 'classname' => 'tool_mulib\\mutask\\missing', 'itemid' => 0, 'idempotent' => 1]);
        $DB->insert_record('tool_mulib_mutask_queue', ['mutaskid' => $mutaskid2, 'timecreated' => 1, 'timeeffective' => 1]);

        $task = new mutask_cleanup();
        ob_start();
        $task->execute();
        $output = ob_get_clean();
        $this->assertStringContainsString('Deleted mutask records of missing class tool_mulib\\mutask\\missing', $output);

        $remaining = $DB->get_fieldset_select('tool_mulib_mutask_queue', 'id', '1=1 ORDER BY id');
        $this->assertSame(array_map('strval', [$queued, $running, $skippednew, $executedlatest, $sublatest, $executednew]), $remaining);
        $this->assertTrue($DB->record_exists('tool_mulib_mutask', ['id' => $mutaskid]));
        $this->assertFalse($DB->record_exists('tool_mulib_mutask', ['id' => $mutaskid2]));
        unset($skippedold, $executedolder, $failedold, $subolder);
    }
}
