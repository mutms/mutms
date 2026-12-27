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
use tool_mucertify\mutask\allocations;
use tool_mucertify\local\source\manual;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Certification allocations sync task tests.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(allocations::class)]
#[CoversClass(\tool_mucertify\local\certification::class)]
#[Group('MuTMS')]
final class allocations_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->preventResetByRollback();
    }

    public function test_execute(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $program1 = $programgenerator->create_program(['sources' => ['mucertify' => []]]);
        $data = ['programid1' => $program1->id, 'sources' => ['manual' => []]];
        $certification1 = $generator->create_certification($data);
        $certification2 = $generator->create_certification($data);
        $source1 = $DB->get_record('tool_mucertify_source', ['type' => 'manual', 'certificationid' => $certification1->id]);
        $user1 = $this->getDataGenerator()->create_user();
        manual::assign_users($certification1->id, $source1->id, [$user1->id]);
        $allocation1 = $DB->get_record('tool_muprog_allocation', ['programid' => $program1->id, 'userid' => $user1->id]);
        $this->assertSame('0', $allocation1->archived);
        \core\di::get(mutask_manager::class)->dequeue(allocations::class);

        // Certification-wide changes are synced via the task.
        \tool_mucertify\local\certification::archive($certification1->id);
        $this->assertTrue(\core\di::get(mutask_manager::class)->is_pending(allocations::class, $certification1->id));
        $this->assertFalse(\core\di::get(mutask_manager::class)->is_pending(allocations::class, $certification2->id));
        $this->assertSame('0', $DB->get_field('tool_muprog_allocation', 'archived', ['id' => $allocation1->id]));

        $result = \core\di::get(mutask_manager::class)->dequeue(allocations::class);
        $this->assertSame(1, $result->executed);
        $this->assertSame(0, $result->failed);
        $this->assertSame('1', $DB->get_field('tool_muprog_allocation', 'archived', ['id' => $allocation1->id]));
        $this->assertFalse(\core\di::get(mutask_manager::class)->is_pending(allocations::class, $certification1->id));

        \tool_mucertify\local\certification::restore($certification1->id);
        \core\di::get(mutask_manager::class)->dequeue(allocations::class);
        $this->assertSame('0', $DB->get_field('tool_muprog_allocation', 'archived', ['id' => $allocation1->id]));

        // Deleted certification allocations are removed.
        \tool_mucertify\local\certification::delete($certification1->id);
        $this->assertTrue($DB->record_exists('tool_muprog_allocation', ['id' => $allocation1->id]));
        \core\di::get(mutask_manager::class)->dequeue(allocations::class);
        $this->assertFalse($DB->record_exists('tool_muprog_allocation', ['id' => $allocation1->id]));
    }
}
