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

namespace tool_mureport\phpunit\privacy;

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use tool_mureport\mureport\system_report\test_fixture_users;
use tool_mureport\mureport\util\preferences;
use tool_mureport\mureport\util\registry;
use tool_mureport\privacy\provider;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Privacy provider tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(provider::class)]
#[Group('MuTMS')]
final class provider_test extends \core_privacy\tests\provider_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Add saved filter.
     *
     * @param int $reportid
     * @param int $userid
     * @param string $name
     * @return int
     */
    private function add_saved_filter(int $reportid, int $userid, string $name): int {
        global $DB;
        return (int)$DB->insert_record('tool_mureport_saved_filter', [
            'reportid' => $reportid,
            'userid' => $userid,
            'name' => $name,
            'filtersjson' => '{"auser:city":{"value":"Prague"}}',
            'revision' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    public function test_get_metadata(): void {
        $collection = new \core_privacy\local\metadata\collection('tool_mureport');
        $collection = provider::get_metadata($collection);
        $this->assertCount(2, $collection->get_collection());
    }

    public function test_export_and_delete(): void {
        global $DB;

        $syscontext = \core\context\system::instance();
        $reportid = (int)registry::get_system_report(test_fixture_users::class)->id;
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();
        $this->add_saved_filter($reportid, $user1->id, 'Prague');
        $this->add_saved_filter($reportid, $user2->id, 'Brno');

        $contextlist = provider::get_contexts_for_userid($user1->id);
        $this->assertSame([(int)$syscontext->id], array_map('intval', $contextlist->get_contextids()));
        $this->assertCount(0, provider::get_contexts_for_userid($user3->id));

        $userlist = new userlist($syscontext, 'tool_mureport');
        provider::get_users_in_context($userlist);
        $userids = $userlist->get_userids();
        sort($userids);
        $this->assertSame([(int)$user1->id, (int)$user2->id], array_map('intval', $userids));

        provider::export_user_data(new approved_contextlist($user1, 'tool_mureport', [$syscontext->id]));
        $data = writer::with_context($syscontext)->get_data([get_string('privacy:report', 'tool_mureport', $reportid)]);
        $this->assertSame('Users test report', $data->report);
        $this->assertCount(1, $data->savedfilters);
        $this->assertSame('Prague', $data->savedfilters[0]['name']);
        $this->assertSame(['auser:city' => ['value' => 'Prague']], $data->savedfilters[0]['filters']);

        provider::delete_data_for_user(new approved_contextlist($user1, 'tool_mureport', [$syscontext->id]));
        $this->assertFalse($DB->record_exists('tool_mureport_saved_filter', ['userid' => $user1->id]));
        $this->assertTrue($DB->record_exists('tool_mureport_saved_filter', ['userid' => $user2->id]));

        $this->add_saved_filter($reportid, $user1->id, 'Prague');
        provider::delete_data_for_users(new approved_userlist($syscontext, 'tool_mureport', [$user2->id]));
        $this->assertFalse($DB->record_exists('tool_mureport_saved_filter', ['userid' => $user2->id]));
        $this->assertTrue($DB->record_exists('tool_mureport_saved_filter', ['userid' => $user1->id]));

        $this->add_saved_filter($reportid, $user2->id, 'Brno');
        provider::delete_data_for_all_users_in_context($syscontext);
        $this->assertSame(0, $DB->count_records('tool_mureport_saved_filter'));
    }

    public function test_export_user_preferences(): void {
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        set_user_preference(preferences::PAGESIZE, 50, $user1);

        provider::export_user_preferences($user1->id);
        $prefs = writer::with_context(\core\context\system::instance())->get_user_preferences('tool_mureport');
        $this->assertSame('50', $prefs->{preferences::PAGESIZE}->value);

        writer::reset();
        provider::export_user_preferences($user2->id);
        $prefs = writer::with_context(\core\context\system::instance())->get_user_preferences('tool_mureport');
        $this->assertEmpty((array)$prefs);
    }
}
