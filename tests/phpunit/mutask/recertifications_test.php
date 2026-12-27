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

namespace tool_mucertify\phpunit\mutask;

use tool_mulib\mutask_manager;
use tool_mucertify\mutask\recertifications;
use tool_mucertify\local\period;
use tool_mucertify\local\source\manual;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Recertification task tests.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(recertifications::class)]
#[CoversClass(period::class)]
#[Group('MuTMS')]
final class recertifications_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->preventResetByRollback();
    }

    public function test_cron(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $now = time();
        $program1 = $programgenerator->create_program(['sources' => 'mucertify']);
        $program2 = $programgenerator->create_program(['sources' => 'mucertify']);
        $certification1 = $generator->create_certification([
            'sources' => 'manual',
            'programid1' => $program1->id,
            'recertify' => DAYSECS,
            'programid2' => $program2->id,
        ]);
        $certification2 = $generator->create_certification([
            'sources' => 'manual',
            'programid1' => $program1->id,
            'recertify' => DAYSECS,
            'programid2' => $program2->id,
        ]);
        $user1 = $this->getDataGenerator()->create_user();
        $dates = [
            'timewindowstart' => $now - YEARSECS,
            'timewindowdue' => null,
            'timewindowend' => null,
            'timefrom' => $now - YEARSECS,
            'timeuntil' => $now + DAYSECS - 77,
            'timecertified' => $now - YEARSECS + 10,
        ];
        $source1 = $DB->get_record('tool_mucertify_source', ['type' => 'manual', 'certificationid' => $certification1->id]);
        manual::assign_users($certification1->id, $source1->id, [$user1->id], $dates);
        $dates['timeuntil'] = $now + YEARSECS;
        $source2 = $DB->get_record('tool_mucertify_source', ['type' => 'manual', 'certificationid' => $certification2->id]);
        manual::assign_users($certification2->id, $source2->id, [$user1->id], $dates);
        $this->assertSame(1, $DB->count_records('tool_mucertify_period', ['certificationid' => $certification1->id]));

        // Only certifications with due recertifications are queued.
        period::cron();
        $this->assertFalse(\core\di::get(mutask_manager::class)->is_pending(recertifications::class, $certification1->id));
        $this->assertSame(2, $DB->count_records('tool_mucertify_period', ['certificationid' => $certification1->id]));
        $this->assertSame(1, $DB->count_records('tool_mucertify_period', ['certificationid' => $certification2->id]));
        $this->assertSame(1, $DB->count_records_select(
            'tool_mulib_mutask',
            'classname = :classname',
            ['classname' => recertifications::class]
        ));

        // Repeated runs do not create more periods.
        \core\di::get(mutask_manager::class)->queue_idempotent(recertifications::class, $certification1->id);
        $result = \core\di::get(mutask_manager::class)->dequeue(recertifications::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame(2, $DB->count_records('tool_mucertify_period', ['certificationid' => $certification1->id]));
    }
}
