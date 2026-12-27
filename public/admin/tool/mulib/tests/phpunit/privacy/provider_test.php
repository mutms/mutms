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

namespace tool_mulib\phpunit\privacy;

use tool_mulib\mutask_manager;
use tool_mulib\privacy\provider;
use core_privacy\local\request\writer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Privacy provider tests.
 *
 * @package     tool_mulib
 * @copyright   2025 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mulib\privacy\provider::class)]
#[Group('MuTMS')]
final class provider_test extends \core_privacy\tests\provider_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Set up some test data.
     *
     * @return array users and notifications.
     */
    public function set_up_data(): array {
        global $DB;

        $now = \core\di::get(\core\clock::class)->time();

        $notification1 = (object)[
            'component' => 'tool_xyz',
            'notificationtype' => 'user_is_happy',
            'instanceid' => 123,
        ];
        $notification1->id = $DB->insert_record('tool_mulib_notification', $notification1);

        $notification2 = (object)[
            'component' => 'tool_xyz',
            'notificationtype' => 'user_is_sad',
            'instanceid' => 321,
        ];
        $notification2->id = $DB->insert_record('tool_mulib_notification', $notification2);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $notifications = [];

        $notifications[$user1->id][] = $DB->insert_record('tool_mulib_notification_user', [
            'notificationid' => $notification1->id,
            'userid' => $user1->id,
            'timenotified' => $now - DAYSECS,
        ]);
        $notifications[$user1->id][] = $DB->insert_record('tool_mulib_notification_user', [
            'notificationid' => $notification1->id,
            'userid' => $user1->id,
            'timenotified' => $now - HOURSECS,
        ]);
        $notifications[$user2->id][] = $DB->insert_record('tool_mulib_notification_user', [
            'notificationid' => $notification2->id,
            'userid' => $user1->id,
            'timenotified' => $now - DAYSECS,
        ]);
        $notifications[$user2->id][] = $DB->insert_record('tool_mulib_notification_user', [
            'notificationid' => $notification1->id,
            'userid' => $user2->id,
            'timenotified' => $now - HOURSECS,
        ]);

        return [[$user1, $user2], $notifications];
    }

    public function test_get_metadata(): void {
        $collection = provider::get_metadata(new \core_privacy\local\metadata\collection('tool_mulib'));

        $itemcollection = $collection->get_collection();
        $this->assertCount(4, $itemcollection);

        $this->assertEquals('tool_mulib_notification_user', $itemcollection[0]->get_name());
        $this->assertEquals('tool_mulib_muform_wizard', $itemcollection[1]->get_name());
        $this->assertEquals('tool_mulib_profilefield', $itemcollection[2]->get_name());
        $this->assertEquals('tool_mulib_mutask_queue', $itemcollection[3]->get_name());

        // Make sure lang strings exist.
        foreach ($itemcollection as $table) {
            get_string($table->get_summary(), 'tool_mulib');
            foreach ($table->get_privacy_fields() as $str) {
                get_string($str, 'tool_mulib');
            }
        }
    }

    public function test_wizard_rows(): void {
        global $DB;

        [$users, $notifications] = $this->set_up_data();
        $syscontext = \context_system::instance();
        foreach ([$users[0], $users[0], $users[1]] as $i => $user) {
            $DB->insert_record('tool_mulib_muform_wizard', [
                'userid' => $user->id, 'sessionhash' => sha1('x' . $i), 'jsondata' => '{"a": "b"}', 'timecreated' => time(),
            ]);
        }

        $subcontexts = [get_string('privacy:metadata:tool_mulib_muform_wizard:tableexplanation', 'tool_mulib')];
        $writer = writer::with_context($syscontext);
        $this->export_context_data_for_user($users[0]->id, $syscontext, 'tool_mulib');
        $data = $writer->get_related_data($subcontexts, 'data');
        $this->assertCount(2, $data);
        $this->assertSame('b', $data[0]->data->a);

        $userlist = new \core_privacy\local\request\userlist($syscontext, 'tool_mulib');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([$users[0]->id, $users[1]->id], $userlist->get_userids());

        $contextlist = new \core_privacy\local\request\approved_contextlist($users[0], 'tool_mulib', [$syscontext->id]);
        provider::delete_data_for_user($contextlist);
        $this->assertSame(1, $DB->count_records('tool_mulib_muform_wizard', []));

        $userlist = new \core_privacy\local\request\approved_userlist($syscontext, 'tool_mulib', [$users[1]->id]);
        provider::delete_data_for_users($userlist);
        $this->assertSame(0, $DB->count_records('tool_mulib_muform_wizard', []));

        $DB->insert_record('tool_mulib_muform_wizard', [
            'userid' => $users[1]->id, 'sessionhash' => sha1('y'), 'jsondata' => '{}', 'timecreated' => time(),
        ]);
        provider::delete_data_for_all_users_in_context($syscontext);
        $this->assertSame(0, $DB->count_records('tool_mulib_muform_wizard', []));
    }

    public function test_mutask_queue_rows(): void {
        global $DB;

        $generator = $this->getDataGenerator();
        $user1 = $generator->create_user();
        $user2 = $generator->create_user();
        $syscontext = \context_system::instance();
        $this->setUser($user1);
        \core\di::get(mutask_manager::class)->queue_job(\tool_mulib\tests\mutask\job_fixture::class, 1);
        \core\di::get(mutask_manager::class)->queue_job(\tool_mulib\tests\mutask\job_fixture::class, 2);
        $this->setUser($user2);
        \core\di::get(mutask_manager::class)->queue_job(\tool_mulib\tests\mutask\job_fixture::class, 3);
        $this->setUser(null);

        $subcontexts = [get_string('privacy:metadata:tool_mulib_mutask_queue:tableexplanation', 'tool_mulib')];
        $writer = writer::with_context($syscontext);
        $this->export_context_data_for_user($user1->id, $syscontext, 'tool_mulib');
        $data = $writer->get_related_data($subcontexts, 'data');
        $this->assertCount(2, $data);
        $this->assertSame(\tool_mulib\tests\mutask\job_fixture::class, $data[0]->classname);

        $userlist = new \core_privacy\local\request\userlist($syscontext, 'tool_mulib');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([$user1->id, $user2->id], $userlist->get_userids());

        // Queue entries are kept, only the user is removed.
        $contextlist = new \core_privacy\local\request\approved_contextlist($user1, 'tool_mulib', [$syscontext->id]);
        provider::delete_data_for_user($contextlist);
        $this->assertFalse($DB->record_exists('tool_mulib_mutask_queue', ['usercreated' => $user1->id]));
        $this->assertSame(3, $DB->count_records('tool_mulib_mutask_queue', []));

        $userlist = new \core_privacy\local\request\approved_userlist($syscontext, 'tool_mulib', [$user2->id]);
        provider::delete_data_for_users($userlist);
        $this->assertFalse($DB->record_exists('tool_mulib_mutask_queue', ['usercreated' => $user2->id]));

        $DB->set_field('tool_mulib_mutask_queue', 'usercreated', $user1->id, []);
        provider::delete_data_for_all_users_in_context($syscontext);
        $this->assertSame(0, $DB->count_records_select('tool_mulib_mutask_queue', 'usercreated IS NOT NULL'));
        $this->assertSame(3, $DB->count_records('tool_mulib_mutask_queue', []));
    }

    public function test_profilefield_rows(): void {
        global $DB;

        $generator = $this->getDataGenerator();
        $field = $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'dept', 'name' => 'Dept']);
        $user1 = $generator->create_user(['profile_field_dept' => 'Sales']);
        $user2 = $generator->create_user();
        \tool_mulib\local\profilefield_cache::add_field((int)$field->id);
        \tool_mulib\local\profilefield_cache::populate_field((int)$field->id, new \null_progress_trace());
        $syscontext = \context_system::instance();

        $subcontexts = [get_string('privacy:metadata:tool_mulib_profilefield:tableexplanation', 'tool_mulib')];
        $writer = writer::with_context($syscontext);
        $this->export_context_data_for_user($user1->id, $syscontext, 'tool_mulib');
        $data = $writer->get_related_data($subcontexts, 'data');
        $this->assertCount(1, $data);
        $this->assertSame('Sales', $data[0]->charvalue);

        $userlist = new \core_privacy\local\request\userlist($syscontext, 'tool_mulib');
        provider::get_users_in_context($userlist);
        $this->assertContains((int)$user1->id, array_map('intval', $userlist->get_userids()));

        $contextlist = new \core_privacy\local\request\approved_contextlist($user1, 'tool_mulib', [$syscontext->id]);
        provider::delete_data_for_user($contextlist);
        $this->assertFalse($DB->record_exists('tool_mulib_profilefield', ['userid' => $user1->id]));

        $userlist = new \core_privacy\local\request\approved_userlist($syscontext, 'tool_mulib', [$user2->id]);
        provider::delete_data_for_users($userlist);
        $this->assertFalse($DB->record_exists('tool_mulib_profilefield', ['userid' => $user2->id]));

        \tool_mulib\local\profilefield_cache::populate_field((int)$field->id, new \null_progress_trace());
        provider::delete_data_for_all_users_in_context($syscontext);
        $this->assertSame(0, $DB->count_records('tool_mulib_profilefield', []));
    }

    public function test_get_contexts_for_userid(): void {
        $admin = get_admin();

        $syscontext = \context_system::instance();

        $list = provider::get_contexts_for_userid($admin->id);
        $this->assertSame([(string)$syscontext->id], $list->get_contextids());
    }

    public function test_export_user_data(): void {
        [$users, $notifications] = $this->set_up_data();
        $syscontext = \context_system::instance();

        $subcontexts = [get_string('privacy:metadata:tool_mulib_notification_user:tableexplanation', 'tool_mulib')];

        $writer = writer::with_context($syscontext);
        $this->assertFalse($writer->has_any_data());
        $this->export_context_data_for_user($users[0]->id, $syscontext, 'tool_mulib');
        $data = $writer->get_related_data($subcontexts, 'data');
        $this->assertCount(3, $data);
    }

    public function test_delete_data_for_all_users_in_context(): void {
        global $DB;

        [$users, $notifications] = $this->set_up_data();
        $syscontext = \context_system::instance();
        $usercontext1 = \context_user::instance($users[0]->id);

        $this->assertSame(4, $DB->count_records('tool_mulib_notification_user', []));

        provider::delete_data_for_all_users_in_context($usercontext1);
        $this->assertSame(4, $DB->count_records('tool_mulib_notification_user', []));

        provider::delete_data_for_all_users_in_context($syscontext);
        $this->assertSame(0, $DB->count_records('tool_mulib_notification_user', []));
    }

    public function test_delete_data_for_user(): void {
        global $DB;

        [$users, $notifications] = $this->set_up_data();
        $syscontext = \context_system::instance();
        $usercontext1 = \context_user::instance($users[0]->id);

        $this->assertSame(4, $DB->count_records('tool_mulib_notification_user', []));

        $list = new \core_privacy\local\request\approved_contextlist($users[0], 'tool_mulib', [$usercontext1->id]);
        provider::delete_data_for_user($list);
        $this->assertSame(4, $DB->count_records('tool_mulib_notification_user', []));

        $list = new \core_privacy\local\request\approved_contextlist($users[0], 'tool_mulib', [$syscontext->id]);
        provider::delete_data_for_user($list);
        $this->assertSame(1, $DB->count_records('tool_mulib_notification_user', []));
    }

    public function test_get_users_in_context(): void {
        [$users, $notifications] = $this->set_up_data();
        $user3 = $this->getDataGenerator()->create_user();

        $syscontext = \context_system::instance();
        $usercontext1 = \context_user::instance($users[0]->id);

        $userlist = new \core_privacy\local\request\userlist($syscontext, 'tool_mulib');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([$users[0]->id, $users[1]->id], $userlist->get_userids());

        $userlist = new \core_privacy\local\request\userlist($usercontext1, 'tool_mulib');
        provider::get_users_in_context($userlist);
        $this->assertSame([], $userlist->get_userids());
    }

    public function test_delete_data_for_users(): void {
        global $DB;

        [$users, $notifications] = $this->set_up_data();

        $syscontext = \context_system::instance();
        $usercontext1 = \context_user::instance($users[0]->id);

        $this->assertSame(4, $DB->count_records('tool_mulib_notification_user', []));

        $userlist = new \core_privacy\local\request\approved_userlist($usercontext1, 'tool_mulib', [$users[0]->id]);
        provider::delete_data_for_users($userlist);
        $this->assertSame(4, $DB->count_records('tool_mulib_notification_user', []));

        $userlist = new \core_privacy\local\request\approved_userlist($syscontext, 'tool_mulib', [$users[0]->id]);
        provider::delete_data_for_users($userlist);
        $this->assertSame(1, $DB->count_records('tool_mulib_notification_user', []));
    }
}
