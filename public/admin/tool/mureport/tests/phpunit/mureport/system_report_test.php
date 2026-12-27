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

namespace tool_mureport\phpunit\mureport;

use tool_mureport\mureport\base;
use tool_mureport\mureport\request;
use tool_mureport\mureport\system_report;
use tool_mureport\mureport\util\registry;
use tool_mureport\mureport\system_report\test_fixture_users;
use tool_mureport\phpunit\fixtures\test_report;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * System report lifecycle tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(system_report::class)]
#[CoversClass(base::class)]
#[Group('MuTMS')]
final class system_report_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        require_once(__DIR__ . '/../fixtures/test_report.php');
    }

    public function test_make_instance(): void {
        $report = test_fixture_users::make_instance();
        $this->assertSame([], $report->get_constraints());

        $report = test_report::make_instance(userid: 5);
        $this->assertSame(['userid' => 5, 'guests' => false], $report->get_constraints());
        $this->assertSame(5, $report->get_constraint('userid'));
        $this->assertNull($report->get_constraint('programid'));
    }

    public function test_joined_entity_actions(): void {
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'secret', 'name' => 'Secret']);
        $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'public', 'name' => 'Public']);
        \tool_mulib\local\profilefield_cache::add_supported_fields();
        \tool_mulib\local\profilefield_cache::populate_pending_fields(new \null_progress_trace());
        $user = $generator->create_user();
        $nologin = $this->getDataGenerator()->create_user(['auth' => 'nologin']);
        require_once(__DIR__ . '/../fixtures/joined_actions_report.php');
        $report = \tool_mureport\phpunit\fixtures\joined_actions_report::make_instance();
        $this->assertTrue($report->get_column('creator:actions')->is_actions());
        $this->assertSame(['learner:fullname', 'creator:actions'], array_keys($report->get_columns()));
        $this->assertSame(['learner:fullname'], array_keys($report->get_filters()));
        $this->assertNotContains('creator:email', $report->get_column_names());
        $this->assertNotContains('creator:email', $report->get_filter_names());
        $this->assertContains('learner:email', $report->get_filter_names());
        $this->assertContains('learner:profilefield:public', $report->get_column_names());
        $this->assertNotContains('learner:profilefield:secret', $report->get_column_names());
        $this->assertNotContains('creator:allprofilefields', $report->get_column_names());
        $this->assertSame([], $report->get_selector_columns('creator:allprofilefields'));
        $this->assertSame([], $report->get_selector_columns('learner:profilefield:secret'));
        $learnerfields = array_keys($report->get_selector_columns('learner:allprofilefields'));
        $this->assertSame(['learner:profilefield:public'], $learnerfields);
        $rows = $report->get_query()->get_page(new request([], bulkaction: 'suspend'))->export_rows();
        $rows = array_column($rows, null, 'key');
        $this->assertSame(['edit', 'suspend'], array_column($rows[$user->id]['actions']['creator:actions'], 'name'));
        $this->assertSame(['id' => (string)$user->id, 'selectable' => true], $rows[$user->id]['bulk']);
        $this->assertSame([], $rows[$nologin->id]['actions']['creator:actions']);
        $this->assertSame(['id' => null, 'selectable' => false], $rows[$nologin->id]['bulk']);
    }

    public function test_derived_table_entity(): void {
        $generator = $this->getDataGenerator();
        $user1 = $generator->create_user();
        $user2 = $generator->create_user();
        $course1 = $generator->create_course();
        $course2 = $generator->create_course();
        $generator->enrol_user($user1->id, $course1->id);
        $generator->enrol_user($user1->id, $course2->id);
        $generator->enrol_user($user2->id, $course1->id, null, 'manual', 0, 0, ENROL_USER_SUSPENDED);
        $this->setAdminUser();

        require_once(__DIR__ . '/../fixtures/enrolment_count.php');
        require_once(__DIR__ . '/../fixtures/derived_report.php');
        $report = \tool_mureport\phpunit\fixtures\derived_report::make_instance();
        $rows = $report->get_query()->get_page(new request([]))->export_rows();
        $rows = array_column($rows, null, 'key');
        $this->assertSame((int)$user1->id, array_key_first($rows));
        $this->assertSame('2', $rows[$user1->id]['cells']['ec:enrolments']);
        $this->assertSame('0', $rows[$user2->id]['cells']['ec:enrolments']);
        $this->assertSame(3, $report->get_query()->get_count(new request([])));
    }

    public function test_get_cached_record(): void {
        global $DB;

        $user = $this->getDataGenerator()->create_user();
        $report = test_report::make_instance(userid: $user->id);
        $record = $report->get_cached_record('user', $user->id);
        $this->assertSame($user->username, $record->username);
        $record->username = 'changed';
        $DB->set_field('user', 'username', 'other', ['id' => $user->id]);
        $this->assertSame($user->username, $report->get_cached_record('user', $user->id)->username);
        $this->assertSame($user->username, $report->create_row('1', [], [])->get_cached_record('user', $user->id)->username);

        try {
            $report->get_cached_record('user', -1);
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\dml_missing_record_exception::class, $ex);
        }
    }

    public function test_require_access(): void {
        $this->setAdminUser();
        $report = test_fixture_users::make_instance();
        $report->require_access();
        $record = registry::get_system_report(test_fixture_users::class);
        $this->assertSame((int)$record->id, $report->get_reportid());
        $this->assertSame((int)$record->id, (int)$report->get_report_record()->id);
        $this->assertSame(\context_system::instance(), $report->get_context());
        $this->assertInstanceOf(\tool_mureport\mureport\query::class, $report->get_query());
        $this->assertTrue($report->can_view());

        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $this->assertFalse($report->can_view());
        try {
            $report->require_access();
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\required_capability_exception::class, $ex);
        }
    }

    public function test_guests(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->assertSame(\core\context\user::instance($user->id), test_report::make_instance(userid: $user->id)->get_context());

        $this->setGuestUser();
        $this->assertFalse(test_report::make_instance(userid: $user->id)->can_view());
        try {
            test_report::make_instance(userid: $user->id)->require_access();
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\require_login_exception::class, $ex);
        }

        $this->assertTrue(test_report::make_instance(userid: $user->id, guests: true)->can_view());
        test_report::make_instance(userid: $user->id, guests: true)->require_access();

        $this->setUser(null);
        $this->assertFalse(test_report::make_instance(userid: $user->id)->can_view());
        $this->assertTrue(test_report::make_instance(userid: $user->id, guests: true)->can_view());
    }

    public function test_require_access_before_constraints(): void {
        $user = $this->getDataGenerator()->create_user();

        // Anonymous users must not be able to tell valid and invalid constraints apart.
        $this->setUser(null);
        foreach ([$user->id, -1] as $userid) {
            try {
                test_report::make_instance(userid: $userid)->require_access();
                $this->fail('Exception expected');
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertSame(\core\exception\moodle_exception::class, get_class($ex));
                $this->assertStringContainsString('Unsupported redirect detected', $ex->getMessage());
            }
        }

        $this->setGuestUser();
        foreach ([$user->id, -1] as $userid) {
            try {
                test_report::make_instance(userid: $userid)->require_access();
                $this->fail('Exception expected');
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertInstanceOf(\core\exception\require_login_exception::class, $ex);
            }
        }

        // Invalid constraints are reported to logged-in users only.
        $this->setUser($user);
        try {
            test_report::make_instance(userid: -1)->require_access();
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\dml_missing_record_exception::class, $ex);
        }
    }

    public function test_definition(): void {
        $report = test_report::make_instance(userid: 2);
        $this->assertSame(['learner:fullname', 'learner:email', 'allocator:fullname'], array_keys($report->get_columns()));
        $this->assertSame('learner', $report->get_main_entity()->get_alias());
    }

    public function test_lazy_join(): void {
        global $DB;
        $this->resetAfterTest();

        $this->getDataGenerator()->create_user(['auth' => 'nologin']);
        $this->getDataGenerator()->create_user(['auth' => 'manual']);
        $manual = $DB->count_records('user', ['auth' => 'manual', 'deleted' => 0]);

        $this->setAdminUser();
        $query = test_report::make_instance(userid: 2)->get_query();
        $this->assertSame($manual, $query->get_count(new request()));
        $this->assertSame(0, $query->get_count(new request(['allocator:city' => ['value' => 'x']])));
    }
}
