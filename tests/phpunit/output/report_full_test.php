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
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\output;

use tool_mureport\output\report_full;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Full report UI shell tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(report_full::class)]
#[Group('MuTMS')]
final class report_full_test extends \advanced_testcase {
    public function test_render(): void {
        global $PAGE, $USER;
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->getDataGenerator()->create_user(['firstname' => 'Petr', 'lastname' => 'Novak']);

        $report = test_fixture_users::make_instance();
        $report->require_access();
        $PAGE->set_context($report->get_context());
        $output = $PAGE->get_renderer('core');
        $data = (new report_full($report))->export_for_template($output);
        $this->assertSame($report->get_reportid(), $data['reportid']);
        $this->assertSame('{}', $data['constraints']);
        $this->assertSame((int)$USER->id, $data['userid']);
        $this->assertFalse($data['pageowner']);
        $this->assertSame(0, $data['savedfilterid']);
        $structure = json_decode($data['structure'], true);
        $this->assertSame('auser:fullname', $structure['columns'][0]['id']);
        $this->assertSame('Search users', $structure['multisearch']);
        $strings = json_decode($data['strings'], true);
        $this->assertSame('{$a} rows', $strings['count']);
        $this->assertSame('Yes', $strings['yes']);

        $html = $output->render(new report_full($report));
        $this->assertStringContainsString('data-report-id="' . $report->get_reportid() . '"', $html);
        $this->assertStringContainsString("@moodle/lms/tool_mureport/report", $html);
        $this->assertStringNotContainsString('Novak', $html);
        $this->assertStringContainsString('data-page-owner="0"', $html);
    }

    public function test_init_page(): void {
        global $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();

        $_GET['sfid'] = '7';
        $report = test_fixture_users::make_instance();
        $report->require_access();
        $report->init_page(new \core\url('/admin/tool/mureport/tests/behat/fixtures/report.php', ['component' => 'tool_mureport', 'report' => 'test_fixture_users', 'sfid' => 7]));
        unset($_GET['sfid']);
        $this->assertTrue($report->is_page_owner());
        $this->assertSame(7, $report->get_page_savedfilterid());
        $this->assertSame('/admin/tool/mureport/tests/behat/fixtures/report.php?component=tool_mureport&report=test_fixture_users', $PAGE->url->out_as_local_url(false));
        $this->assertSame($report->get_context(), $PAGE->context);

        $data = (new report_full($report))->export_for_template($PAGE->get_renderer('core'));
        $this->assertTrue($data['pageowner']);
        $this->assertSame(7, $data['savedfilterid']);
        $html = $PAGE->get_renderer('core')->render(new report_full($report));
        $this->assertStringContainsString('data-page-owner="1" data-saved-filter-id="7"', $html);
    }
}
