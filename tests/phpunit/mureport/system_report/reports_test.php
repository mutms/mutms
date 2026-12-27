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

namespace tool_mureport\phpunit\mureport\system_report;

use tool_mureport\mureport\system_report\reports;
use tool_mureport\mureport\system_report\test_fixture_users;
use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\registry;
use tool_mureport\mureport\request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * System reports report tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(reports::class)]
#[CoversClass(\tool_mureport\mureport\entity\report::class)]
#[Group('MuTMS')]
final class reports_test extends \advanced_testcase {
    public function test_access(): void {
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $this->assertFalse(reports::make_instance()->can_view());

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/mureport:managesystemreports', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->assertTrue(reports::make_instance()->can_view());
    }

    public function test_rows(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        registry::sync_system_reports();
        $DB->insert_record('tool_mureport_type', [
            'component' => 'tool_mureport',
            'classname' => 'tool_mureport\\mureport\\system_report\\missing',
            'systemreport' => 1,
            'timecreated' => time(),
        ]);
        $userid = (int)registry::get_system_report(test_fixture_users::class)->id;
        overlay::add(registry::make_definition($userid), overlay::TYPE_FILTER, 'auser:lang', 1);

        $report = reports::make_instance();
        $this->assertFalse($report->is_export_allowed());
        $rows = $report->get_query()->get_page(new request([], null, 0, 100))->export_rows();
        $titles = array_map(fn(array $row) => strip_tags($row['cells']['mureport:title']), $rows);
        $this->assertContains('Users test report', $titles);
        $this->assertContains('System reports', $titles);
        foreach ($rows as $row) {
            $this->assertSame($row['key'] === (string)$userid ? 'Yes' : 'No', $row['cells']['mureport:configured']);
            $actions = array_column($row['actions']['mureport:actions'], 'name');
            $this->assertSame($row['key'] === (string)$userid ? ['configure', 'reset'] : ['configure'], $actions);
        }

        $rows = $report->get_query()->get_page(new request(['mureport:configured' => ['value' => 1]]))->export_rows();
        $this->assertSame([(string)$userid], array_column($rows, 'key'));
    }
}
