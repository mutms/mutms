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
 * Cohorts report tests.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mucohort\mureport\system_report\cohorts::class)]
#[CoversClass(\tool_mucohort\mureport\entity\cohort::class)]
#[Group('MuTMS')]
final class cohorts_test extends \advanced_testcase {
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

    public function test_visibility(): void {
        $category1 = $this->getDataGenerator()->create_category();
        $category2 = $this->getDataGenerator()->create_category(['parent' => $category1->id]);
        $category3 = $this->getDataGenerator()->create_category();
        $catcontext1 = \core\context\coursecat::instance($category1->id);
        $catcontext2 = \core\context\coursecat::instance($category2->id);
        $catcontext3 = \core\context\coursecat::instance($category3->id);
        $syscontext = \core\context\system::instance();

        $this->getDataGenerator()->create_cohort(['name' => 'Cohort sys']);
        $this->getDataGenerator()->create_cohort(['name' => 'Cohort cat1', 'contextid' => $catcontext1->id]);
        $this->getDataGenerator()->create_cohort(['name' => 'Cohort cat2', 'contextid' => $catcontext2->id]);
        $this->getDataGenerator()->create_cohort(['name' => 'Cohort cat3', 'contextid' => $catcontext3->id]);

        $user = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/cohort:view', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $user->id, $catcontext1);
        \tool_mulib\local\context_map_builder::build();

        $this->setAdminUser();
        $names = fn(\core\context $context): array
            => $this->get_texts($this->get_rows(reports\cohorts::make_instance((int)$context->id)), 'cohort:name');
        $this->assertSame(['Cohort cat1', 'Cohort cat2', 'Cohort cat3', 'Cohort sys'], $names($syscontext));
        $this->assertSame(['Cohort cat1', 'Cohort cat2'], $names($catcontext1));

        $this->setUser($user);
        $this->assertSame(['Cohort cat1', 'Cohort cat2'], $names($catcontext1));
        $roleid2 = $this->getDataGenerator()->create_role();
        assign_capability('moodle/cohort:view', CAP_PROHIBIT, $roleid2, $syscontext);
        role_assign($roleid2, $user->id, $catcontext2);
        \tool_mulib\local\context_map_builder::build();
        $this->assertSame(['Cohort cat1'], $names($catcontext1));
        $this->expectException(\core\exception\required_capability_exception::class);
        $names($syscontext);
    }

    public function test_access_records(): void {
        $category = $this->getDataGenerator()->create_category();
        $catcontext = \core\context\coursecat::instance($category->id);
        $syscontext = \core\context\system::instance();
        $curated1 = curated::create((object)['contextid' => $catcontext->id, 'name' => 'Curated 1']);
        curated::create((object)['contextid' => $catcontext->id, 'name' => 'Curated 2']);
        $this->getDataGenerator()->create_cohort(['name' => 'Cohort sys']);

        $user = $this->getDataGenerator()->create_user();
        access::set($curated1, $user->id, [], false);
        \tool_mulib\local\context_map_builder::build();

        $this->setUser($user);
        $rows = $this->get_rows(reports\cohorts::make_instance((int)$syscontext->id));
        $this->assertSame(['Curated 1'], $this->get_texts($rows, 'cohort:name'));
        $this->assertSame([], $this->get_actions($rows[0], 'cohort:actions'));
        $rows = $this->get_rows(reports\cohorts::make_instance((int)$catcontext->id));
        $this->assertSame(['Curated 1'], $this->get_texts($rows, 'cohort:name'));
    }

    public function test_columns_and_filters(): void {
        $syscontext = \core\context\system::instance();
        $standard = $this->getDataGenerator()->create_cohort(['name' => 'Alpha', 'idnumber' => 'A1', 'visible' => 0]);
        $curated = curated::create((object)['contextid' => $syscontext->id, 'name' => 'Beta']);
        $this->getDataGenerator()->create_cohort(['name' => 'Gamma', 'component' => 'core_user']);
        $member = $this->getDataGenerator()->create_user();
        $suspended = $this->getDataGenerator()->create_user(['suspended' => 1]);
        cohort_add_member($standard->id, $member->id);
        $curated->add_members([$suspended->id]);

        $this->setAdminUser();
        $report = reports\cohorts::make_instance((int)$syscontext->id);
        $rows = $this->get_rows($report);
        $this->assertSame(['Alpha', 'Beta', 'Gamma'], $this->get_texts($rows, 'cohort:name'));
        $this->assertStringContainsString('/admin/tool/mucohort/cohort.php?id=' . $standard->id, $rows[0]['cells']['cohort:name']);
        $this->assertSame(['Standard', 'Curated'], array_slice($this->get_texts($rows, 'cohort:type'), 0, 2));
        $this->assertSame(['1', '1', '0'], $this->get_texts($rows, 'cohort:memberscount'));
        $this->assertSame([true, false, false], array_column($rows, 'muted'));
        $this->assertSame(['update', 'delete'], $this->get_actions($rows[0], 'cohort:actions'));
        $types = fn(string $type): array => $this->get_texts($this->get_rows(
            $report,
            new request(['cohort:type' => ['values' => [$type]]])
        ), 'cohort:name');
        $this->assertSame(['Beta'], $types('curated'));
        $this->assertSame(['Gamma'], $types('plugin'));
        $members = fn(string $value): array => $this->get_texts($this->get_rows(
            $report,
            new request(['cohort:members' => ['value' => $value]])
        ), 'cohort:name');
        $this->assertSame(['Gamma'], $members('none'));
        $this->assertSame(['Beta'], $members('suspended'));
        $this->assertSame(['Alpha'], $members('active'));
        $this->assertSame(['Alpha'], $this->get_texts($this->get_rows($report, new request([], null, 0, null, 'a1')), 'cohort:name'));
    }

    public function test_customfields(): void {
        /** @var \core_customfield_generator $cfgenerator */
        $cfgenerator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        /** @var \tool_mureport_generator $mureportgenerator */
        $mureportgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mureport');
        $cfcategory = $cfgenerator->create_category(['component' => 'core_cohort', 'area' => 'cohort']);
        $field = $cfgenerator->create_field(['categoryid' => $cfcategory->get('id'), 'shortname' => 'region']);
        $mureportgenerator->create_report_column(['report' => reports\cohorts::class, 'selector' => 'cohort:name']);
        $mureportgenerator->create_report_column(['report' => reports\cohorts::class, 'selector' => 'cohort:customfield:region']);
        $category = $this->getDataGenerator()->create_category();
        $catcontext = \core\context\coursecat::instance($category->id);
        $alpha = $this->getDataGenerator()->create_cohort(['name' => 'Alpha', 'contextid' => $catcontext->id]);
        $beta = $this->getDataGenerator()->create_cohort(['name' => 'Beta', 'contextid' => $catcontext->id]);
        $cfgenerator->add_instance_data($field, (int)$alpha->id, 'North');
        $cfgenerator->add_instance_data($field, (int)$beta->id, 'South');

        $region = fn(int $contextid, string $value): array => $this->get_texts($this->get_rows(
            reports\cohorts::make_instance($contextid),
            new request(['cohort:customfield:region' => ['value' => $value]])
        ), 'cohort:name');
        $this->setAdminUser();
        $this->assertSame(['Beta'], $region((int)\core\context\system::instance()->id, 'south'));

        $viewer = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/cohort:view', CAP_ALLOW, $roleid, \core\context\system::instance());
        role_assign($roleid, $viewer->id, $catcontext->id);
        $this->setUser($viewer);
        $this->assertSame(['Beta'], $region((int)$catcontext->id, 'south'));
        $rows = $this->get_rows(reports\cohorts::make_instance((int)$catcontext->id));
        $this->assertSame(['North', 'South'], $this->get_texts($rows, 'cohort:customfield:region'));
    }
}
