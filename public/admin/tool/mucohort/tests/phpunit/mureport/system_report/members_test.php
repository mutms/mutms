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

namespace tool_mucohort\phpunit\mureport\system_report;

use tool_mucohort\local\access;
use tool_mucohort\local\exception;
use tool_mucohort\local\type\curated;
use tool_mucohort\local\type\rules;
use tool_mucohort\mureport\system_report as reports;
use tool_mureport\mureport\request;
use tool_mureport\mureport\system_report;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Cohort members and compare reports tests.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mucohort\mureport\system_report\members::class)]
#[CoversClass(\tool_mucohort\mureport\system_report\compare::class)]
#[CoversClass(\tool_mucohort\mureport\entity\member::class)]
#[Group('MuTMS')]
final class members_test extends \advanced_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Returns exported rows.
     *
     * @param system_report $report
     * @param request $request
     * @return array
     */
    private function get_rows(system_report $report, request $request = new request([])): array {
        $report->require_access();
        return $report->get_query()->get_page($request)->export_rows();
    }

    /**
     * Returns plain texts of a column.
     *
     * @param array $rows
     * @param string $column
     * @return string[]
     */
    private function get_texts(array $rows, string $column): array {
        return array_map(fn(array $row): string => strip_tags($row['cells'][$column]), $rows);
    }

    /**
     * Returns action names of a row.
     *
     * @param array $row
     * @param string $column
     * @return string[]
     */
    private function get_actions(array $row, string $column): array {
        return array_column($row['actions'][$column] ?? [], 'name');
    }

    public function test_members(): void {
        $syscontext = \core\context\system::instance();
        $curated = curated::create((object)['contextid' => $syscontext->id, 'name' => 'Curated']);
        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Anna', 'lastname' => 'Alpha']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Bob', 'lastname' => 'Beta', 'suspended' => 1]);
        $curated->add_members([$user1->id, $user2->id]);

        $this->setAdminUser();
        $rows = $this->get_rows(reports\members::make_instance($curated->get_id()));
        $this->assertSame(['Anna Alpha', 'Bob Beta'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertArrayNotHasKey('member:forced', $rows[0]['cells']);
        $this->assertSame([false, true], array_column($rows, 'muted'));
        $this->assertSame(['remove'], $this->get_actions($rows[0], 'member:actions'));
        $this->assertSame(['remove'], $this->get_actions($rows[1], 'member:actions'));

        $rules = rules::create((object)['contextid' => $syscontext->id, 'name' => 'Rules']);
        cohort_add_member($rules->get_id(), $user2->id);
        exception::set($rules, (int)$user1->id, exception::TYPE_FORCED, null);
        $rows = $this->get_rows(reports\members::make_instance($rules->get_id()));
        $this->assertSame(['Anna Alpha', 'Bob Beta'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertSame(['Forced', 'No'], $this->get_texts($rows, 'member:forced'));
        $this->assertSame([], $this->get_actions($rows[0], 'member:actions'));

        $standard = $this->getDataGenerator()->create_cohort(['name' => 'Standard']);
        cohort_add_member($standard->id, $user1->id);
        $report = reports\members::make_instance((int)$standard->id);
        $rows = $this->get_rows($report);
        $this->assertSame(['Anna Alpha'], $this->get_texts($rows, 'auser:fullname'));
        $this->assertArrayNotHasKey('member:forced', $rows[0]['cells']);

        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\core\exception\required_capability_exception::class);
        $this->get_rows(reports\members::make_instance($curated->get_id()));
    }

    public function test_compare(): void {
        $standard = $this->getDataGenerator()->create_cohort(['name' => 'Standard']);
        $other = $this->getDataGenerator()->create_cohort(['name' => 'Other']);
        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Anna', 'lastname' => 'Alpha']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Bob', 'lastname' => 'Beta']);
        $user3 = $this->getDataGenerator()->create_user(['firstname' => 'Cyril', 'lastname' => 'Gamma']);
        cohort_add_member($standard->id, $user1->id);
        cohort_add_member($standard->id, $user2->id);
        cohort_add_member($other->id, $user2->id);
        cohort_add_member($other->id, $user3->id);

        $this->setAdminUser();
        $names = fn(string $mode): array => $this->get_texts(
            $this->get_rows(reports\compare::make_instance((int)$standard->id, (string)$other->id, $mode)),
            'auser:fullname'
        );
        $this->assertSame(['Cyril Gamma'], $names('missing'));
        $this->assertSame(['Bob Beta'], $names('shared'));
        $this->assertSame(['Anna Alpha'], $names('extra'));
        $rows = $this->get_rows(reports\compare::make_instance((int)$standard->id, (string)$other->id, 'missing'));
        $this->assertSame(['add'], $this->get_actions($rows[0], 'auser:actions'));
        $this->assertStringContainsString('userid=' . $user3->id, $rows[0]['actions']['auser:actions'][0]['url']);
        $rows = $this->get_rows(reports\compare::make_instance((int)$standard->id, (string)$other->id, 'extra'));
        $this->assertSame(['remove'], $this->get_actions($rows[0], 'auser:actions'));
        $rows = $this->get_rows(reports\compare::make_instance((int)$standard->id, (string)$other->id, 'shared'));
        $this->assertSame([], $this->get_actions($rows[0], 'auser:actions'));

        $this->expectException(\core\exception\invalid_parameter_exception::class);
        reports\compare::make_instance((int)$standard->id, (string)$other->id, 'invalid')->require_access();
    }
}
