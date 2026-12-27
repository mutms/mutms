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
// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace tool_mucohort\phpunit;

use tool_mucohort\local\access;
use tool_mucohort\local\type\base;
use tool_mucohort\local\type\curated;
use tool_mucohort\local\type\rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Advanced cohort generator tests.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mucohort_generator::class)]
#[Group('MuTMS')]
final class generator_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_create_cohort(): void {
        /** @var \tool_mucohort_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucohort');
        $category = $this->getDataGenerator()->create_category(['idnumber' => 'CAT1']);
        $candidate = $this->getDataGenerator()->create_cohort(['idnumber' => 'CAND']);

        $record = $generator->create_cohort();
        $cohort = base::fetch((int)$record->id);
        $this->assertInstanceOf(curated::class, $cohort);
        $this->assertSame('Cohort 1', $record->name);
        $this->assertSame(\context_system::instance()->id, (int)$record->contextid);

        $record = $generator->create_cohort([
            'type' => 'rules',
            'name' => 'Rules',
            'idnumber' => 'R1',
            'category' => 'CAT1',
            'candidatecohort' => 'CAND',
            'visible' => 0,
        ]);
        $cohort = base::fetch((int)$record->id);
        $this->assertInstanceOf(rules::class, $cohort);
        $this->assertSame('R1', $record->idnumber);
        $this->assertSame('0', (string)$record->visible);
        $this->assertSame(\context_coursecat::instance($category->id)->id, (int)$record->contextid);
        $this->assertSame((int)$candidate->id, (int)$cohort->get_mucohort()->candidatecohortid);

        $record = $generator->create_cohort(['maxmembers' => 5]);
        $this->assertSame('5', (string)base::fetch((int)$record->id)->get_curated()->maxmembers);

        $this->expectException(\coding_exception::class);
        $generator->create_cohort(['type' => 'standard']);
    }

    public function test_create_access(): void {
        /** @var \tool_mucohort_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucohort');
        $user1 = $this->getDataGenerator()->create_user(['username' => 'user1']);
        $user2 = $this->getDataGenerator()->create_user();
        $record = $generator->create_cohort(['idnumber' => 'C1']);
        $cohort = base::fetch((int)$record->id);

        $generator->create_access(['cohort' => 'C1', 'user' => 'user1', 'flags' => 'usecohort, viewmembers', 'iscurator' => 1]);
        $access = access::get_record($cohort, (int)$user1->id);
        $this->assertSame('1', (string)$access->iscurator);
        $this->assertSame('1', (string)$access->usecohort);
        $this->assertSame('1', (string)$access->viewmembers);
        $this->assertSame('0', (string)$access->managemembers);

        $generator->create_access(['cohortid' => $cohort->get_id(), 'userid' => $user2->id]);
        $access = access::get_record($cohort, (int)$user2->id);
        $this->assertNull($access->iscurator);
        $this->assertSame('0', (string)$access->usecohort);
    }
}
