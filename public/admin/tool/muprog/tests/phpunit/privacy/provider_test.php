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

namespace tool_muprog\phpunit\privacy;

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\writer;
use stdClass;
use tool_muprog\local\allocation;
use tool_muprog\local\certificate;
use tool_muprog\local\content\attendance;
use tool_muprog\privacy\provider;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Privacy provider tests for tool_muprog.
 *
 * @package    tool_muprog
 * @copyright  2022 Open LMS (https://www.openlms.net/)
 * @author     Chris Tranel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_muprog\privacy\provider::class)]
#[Group('MuTMS')]
final class provider_test extends \core_privacy\tests\provider_testcase {
    /** @var stdClass A user who is not enrolled in any program. */
    protected $user0;

    /** @var stdClass A user who is only enrolled in program1. */
    protected $user1;

    /** @var stdClass A user who is only enrolled in program2. */
    protected $user2;

    /** @var stdClass A user who is enrolled in programs 1 and 2. */
    protected $user3;

    /** @var stdClass A test program. */
    protected $program1;

    /** @var stdClass A test program. */
    protected $program2;

    public function tearDown(): void {
        $this->user0 = null;
        $this->user1 = null;
        $this->user2 = null;
        $this->user3 = null;
        $this->program1 = null;
        $this->program2 = null;
        parent::tearDown();
    }

    /**
     * Init tests.
     */
    protected function set_instance_vars(): void {
        global $DB;

        $this->resetAfterTest();

        $syscontext = \context_system::instance();
        $coursecategorycontext = \context_coursecat::instance(1);
        $generator = $this->getDataGenerator();

        // Create users.
        $this->user0 = $generator->create_user();
        $this->user1 = $generator->create_user();
        $this->user2 = $generator->create_user();
        $this->user3 = $generator->create_user();

        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $generator->get_plugin_generator('tool_muprog');

        // Set up and allocate users to programs.
        $data = (object)[
            'fullname' => 'Some program',
            'idnumber' => 'SP1',
            'contextid' => $syscontext->id,
            'sources' => ['manual' => []],
        ];
        $this->program1 = $programgenerator->create_program($data);
        $source = $DB->get_record('tool_muprog_source', ['programid' => $this->program1->id, 'type' => 'manual']);
        \tool_muprog\local\source\manual::allocate_users($this->program1->id, $source->id, [$this->user1->id, $this->user3->id]);
        certificate::update_program_certificate([
            'id' => $this->program1->id,
            'programid' => $this->program1->id,
            'templateid' => 0,
            'expirydatetype' => 0,
        ]);
        certificate::issue($this->program1->id, $this->user1->id);

        $data = (object)[
            'fullname' => 'Another program',
            'idnumber' => 'AP1',
            'contextid' => $coursecategorycontext->id,
            'sources' => ['manual' => []],
        ];
        $this->program2 = $programgenerator->create_program($data);
        $source = $DB->get_record('tool_muprog_source', ['programid' => $this->program2->id, 'type' => 'manual']);
        \tool_muprog\local\source\manual::allocate_users($this->program2->id, $source->id, [$this->user2->id, $this->user3->id]);
    }

    /**
     * Check that a program context is returned if there is any user data for this user.
     */
    public function test_get_contexts_for_userid(): void {
        $this->set_instance_vars();
        $this->assertEmpty(provider::get_contexts_for_userid($this->user0->id));
        // Check that we only get back one context for user1.
        $contextlist = provider::get_contexts_for_userid($this->user1->id);
        $this->assertCount(1, $contextlist);
        // Check that the context is returned is the expected.
        $programcontext = \context::instance_by_id($this->program1->contextid);
        $this->assertEquals($programcontext->id, $contextlist->get_contextids()[0]);

        // Check that we get 2 contexts for user3.
        $contextlist = provider::get_contexts_for_userid($this->user3->id);
        $this->assertCount(2, $contextlist);
    }
    /**
     * Test that user data is exported correctly.
     */
    public function test_export_user_data(): void {
        $this->set_instance_vars();
        $program1context = \context::instance_by_id($this->program1->contextid);
        $program2context = \context::instance_by_id($this->program2->contextid);

        // Get contexts containing user data.
        $contextlist1 = provider::get_contexts_for_userid($this->user1->id);
        $this->assertEquals(1, $contextlist1->count());

        $approvedcontextlist1 = new approved_contextlist(
            $this->user1,
            'tool_muprog',
            $contextlist1->get_contextids()
        );

        // Export for the approved contexts.
        provider::export_user_data($approvedcontextlist1);

        $strallocation = get_string('programallocations', 'tool_muprog');

        // Verify we have content in program 1 for user1.
        $writer = writer::with_context($program1context);
        $programdata = $writer->get_data([$strallocation, $this->program1->fullname]);
        $this->assertNotEmpty($programdata);

        // Verify we have nothing in program 2 for user1.
        $writer = writer::with_context($program2context);
        $this->assertEmpty($writer->get_data([$strallocation, $this->program2->fullname]));
    }

    /**
     * Test that attendance and evidence of other users is not exported.
     */
    public function test_export_user_data_attendance_evidence(): void {
        $this->set_instance_vars();
        $program1context = \context::instance_by_id($this->program1->contextid);

        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $item1 = $programgenerator->create_program_item(
            ['programid' => $this->program1->id, 'type' => 'attendance', 'fullname' => 'Session 1']
        );
        $item2 = $programgenerator->create_program_item(
            ['programid' => $this->program1->id, 'type' => 'attendance', 'fullname' => 'Session 2']
        );
        $this->assertInstanceOf(\tool_muprog\local\content\attendance::class, $item1);

        $this->setAdminUser();
        attendance::take_attendance((object)[
            'itemid' => $item1->get_id(),
            'userid' => $this->user1->id,
            'status' => attendance::STATUS_COMPLETED,
        ]);
        attendance::take_attendance((object)[
            'itemid' => $item1->get_id(),
            'userid' => $this->user3->id,
            'status' => attendance::STATUS_NOSHOW,
        ]);
        foreach ([$this->user1, $this->user3] as $user) {
            $allocation = \core\di::get(\moodle_database::class)->get_record(
                'tool_muprog_allocation',
                ['programid' => $this->program1->id, 'userid' => $user->id],
                '*',
                MUST_EXIST
            );
            allocation::update_item_evidence((object)[
                'allocationid' => $allocation->id,
                'itemid' => $item2->get_id(),
                'evidencetimecompleted' => time(),
                'evidencedetails' => 'Evidence ' . $user->id,
                'itemrecalculate' => 0,
            ]);
        }
        $this->setUser(null);

        $contextlist = provider::get_contexts_for_userid($this->user1->id);
        provider::export_user_data(new approved_contextlist($this->user1, 'tool_muprog', $contextlist->get_contextids()));

        $strallocation = get_string('programallocations', 'tool_muprog');
        $writer = writer::with_context($program1context);
        $allocation = $writer->get_data([$strallocation, $this->program1->fullname])->allocation;

        $this->assertCount(1, $allocation->attendances);
        $this->assertSame((string)$item1->get_id(), (string)$allocation->attendances[0]->itemid);
        $statuses = attendance::get_statuses();
        $this->assertSame($statuses[attendance::STATUS_COMPLETED], $allocation->attendances[0]->status);

        $this->assertCount(1, $allocation->evidences);
        $this->assertStringContainsString('Evidence ' . $this->user1->id, $allocation->evidences[0]->evidencejson);
    }

    /**
     * Test deleting all user data for a specific context.
     */
    public function test_delete_data_for_all_users_in_context(): void {
        global $DB;
        $this->set_instance_vars();

        $program1context = \context::instance_by_id($this->program1->contextid);

        // Get all user allocations.
        $userallocations = $DB->get_records('tool_muprog_allocation', []);
        $this->assertCount(4, $userallocations);
        // Get all user enrolments match with program1.
        $sql = "SELECT pa.id, pa.userid
                  FROM {tool_muprog_program} p
                  JOIN {tool_muprog_allocation} pa ON pa.programid = p.id AND p.id = :programid";
        $userallocations = $DB->get_records_sql($sql, ['programid' => $this->program1->id]);
        $this->assertCount(2, $userallocations);
        $allocationids = [current($userallocations)->id, next($userallocations)->id];
        // Delete everything for the first program context.
        provider::delete_data_for_all_users_in_context($program1context);
        // Get all user allocations match with this context.
        $userallocations = $DB->get_records_sql($sql, ['programid' => $this->program1->id]);
        $this->assertCount(0, $userallocations);
        $certs = $DB->get_records_sql(
            "SELECT 1
                FROM {tool_muprog_cert_issue}
                WHERE allocationid IN(?, ?)",
            $allocationids
        );
        $this->assertCount(0, $certs);

        // Get all user allocations match with this context, check count of allocations from other contexts.
        $userallocations = $DB->get_records('tool_muprog_allocation', []);
        $this->assertCount(2, $userallocations);
    }
    /**
     * This should work identical to the above test.
     */
    public function test_delete_data_for_user(): void {
        global $DB;
        $this->set_instance_vars();

        $program1context = \context::instance_by_id($this->program1->contextid);
        $program2context = \context::instance_by_id($this->program2->contextid);
        // Get all user enrolments.
        $userenrolments = $DB->get_records('tool_muprog_allocation', []);
        $this->assertCount(4, $userenrolments);
        // Get all user enrolments match with user1.
        $userenrolments = $DB->get_records('tool_muprog_allocation', ['userid' => $this->user3->id]);
        $this->assertCount(2, $userenrolments);

        // Delete everything for the user3 in the context.
        $approvedlist = new approved_contextlist($this->user3, 'tool_muprog', [$program1context->id, $program2context->id]);
        provider::delete_data_for_user($approvedlist);
        // Get all user enrolments match with user3.
        $userenrolments = $DB->get_records('tool_muprog_allocation', ['userid' => $this->user3->id]);
        $this->assertCount(0, $userenrolments);
        // Check for tool_muprog_request with user3.
        $requests = $DB->get_records('tool_muprog_request', ['userid' => $this->user3->id]);
        $this->assertCount(0, $requests);

        // Get all user enrolments accounts.
        $userenrolments = $DB->get_records('tool_muprog_allocation', []);
        $this->assertCount(2, $userenrolments);
    }

    /**
     * Test that only users within a program context are fetched.
     */
    public function test_get_users_in_context(): void {
        global $DB;
        $component = 'tool_muprog';
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user();
        $usercontext = \context_user::instance($user->id);

        $data = (object)[
                'fullname' => 'Get User program',
                'idnumber' => 'GU1',
                'contextid' => \context_system::instance()->id,
                'sources' => ['manual' => []],
            ];
        $program = $this->getDataGenerator()->get_plugin_generator('tool_muprog')->create_program($data);

        $programcontext = \context::instance_by_id($program->contextid);

        $userlist1 = new \core_privacy\local\request\userlist($programcontext, $component);
        provider::get_users_in_context($userlist1);
        $this->assertCount(0, $userlist1);

        // Allocate user to program.
        $source = $DB->get_record('tool_muprog_source', ['programid' => $program->id, 'type' => 'manual']);
        \tool_muprog\local\source\manual::allocate_users($program->id, $source->id, [$user->id]);

        // The list of users within the program context should contain user.
        provider::get_users_in_context($userlist1);
        $this->assertCount(1, $userlist1);

        $userids = $userlist1->get_userids();
        $this->assertContains((int)$user->id, $userids);

        // The list of users within the user context should be empty.
        $userlist2 = new \core_privacy\local\request\userlist($usercontext, $component);
        provider::get_users_in_context($userlist2);
        $this->assertCount(0, $userlist2);
    }

    /**
     * Test that data for users in approved userlist is deleted.
     */
    public function test_delete_data_for_users(): void {
        global $DB;
        $this->set_instance_vars();

        $component = 'tool_muprog';
        $program1context = \context::instance_by_id($this->program1->contextid);
        $program2context = \context::instance_by_id($this->program2->contextid);

        $userlist1 = new \core_privacy\local\request\userlist($program1context, $component);
        provider::get_users_in_context($userlist1);
        $this->assertCount(2, $userlist1);

        $userlist2 = new \core_privacy\local\request\userlist($program2context, $component);
        provider::get_users_in_context($userlist2);
        $this->assertCount(2, $userlist2);

        // Convert $userlist1 into an approved_contextlist.
        $approvedlist1 = new approved_userlist($program1context, $component, $userlist1->get_userids());
        // Delete using delete_data_for_user.
        provider::delete_data_for_users($approvedlist1);
        // Re-fetch users in $program1context.
        $userlist1 = new \core_privacy\local\request\userlist($program1context, $component);
        provider::get_users_in_context($userlist1);
        // The user data in $program1context should be deleted.
        $this->assertCount(0, $userlist1);
        // Check for tool_muprog_request with user3.
        $requests = $DB->get_records('tool_muprog_request', ['userid' => $this->user3->id]);
        $this->assertCount(0, $requests);

        // Re-fetch users in $program2context.
        $userlist2 = new \core_privacy\local\request\userlist($program2context, $component);
        provider::get_users_in_context($userlist2);
        // The user data in $program2context should be still present.
        $this->assertCount(2, $userlist2);

        // Convert $userlist2 into an approved_contextlist in the system context.
        $approvedlist2 = new approved_userlist($program2context, $component, $userlist2->get_userids());
        // Delete using delete_data_for_user.
        provider::delete_data_for_users($approvedlist2);
        // Re-fetch users in $program1context.
        $userlist2 = new \core_privacy\local\request\userlist($program2context, $component);
        provider::get_users_in_context($userlist2);
        // The user data in systemcontext should not be deleted.
        $this->assertCount(0, $userlist2);
    }

    /**
     * Test requests, custom fields and favourites.
     */
    public function test_requests_customfields_favourites(): void {
        global $DB;
        $this->resetAfterTest();

        $syscontext = \context_system::instance();
        $category = $this->getDataGenerator()->create_category();
        $catcontext = \context_coursecat::instance($category->id);
        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        /** @var \core_customfield_generator $cfgenerator */
        $cfgenerator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $acategory = $cfgenerator->create_category(['component' => 'tool_muprog', 'area' => 'allocation']);
        $afield = $cfgenerator->create_field(['categoryid' => $acategory->get('id'), 'shortname' => 'af', 'type' => 'text']);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $program1 = $generator->create_program(['contextid' => $syscontext->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $program2 = $generator->create_program(['contextid' => $catcontext->id, 'sources' => ['approval' => []]]);
        $allocation1 = $generator->create_program_allocation(['programid' => $program1->id, 'userid' => $user1->id]);
        $cfgenerator->add_instance_data($afield, $allocation1->id, 'some value');
        $source2 = $DB->get_record('tool_muprog_source', ['programid' => $program2->id, 'type' => 'approval'], '*', MUST_EXIST);
        foreach ([$user1, $user2] as $user) {
            $DB->insert_record('tool_muprog_request', ['sourceid' => $source2->id, 'userid' => $user->id,
                'timerequested' => time(), 'datajson' => '[]']);
        }
        $ufservice = \core_favourites\service_factory::get_service_for_user_context(\context_user::instance($user1->id));
        $ufservice->create_favourite('tool_muprog', 'programs', $program2->id, $syscontext);

        // User with request only is found.
        $contextids = provider::get_contexts_for_userid($user2->id)->get_contextids();
        $this->assertEquals([$catcontext->id], array_values($contextids));
        $contextids = provider::get_contexts_for_userid($user1->id)->get_contextids();
        sort($contextids);
        $this->assertEquals([$syscontext->id, $catcontext->id], $contextids);
        $userlist = new \core_privacy\local\request\userlist($catcontext, 'tool_muprog');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([$user1->id, $user2->id], $userlist->get_userids());
        $userlist = new \core_privacy\local\request\userlist($syscontext, 'tool_muprog');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([$user1->id], $userlist->get_userids());

        // Export.
        provider::export_user_data(new approved_contextlist($user1, 'tool_muprog', [$syscontext->id, $catcontext->id]));
        $strallocation = get_string('programallocations', 'tool_muprog');
        $writer = writer::with_context($syscontext);
        $data = $writer->get_data([$strallocation, $program1->fullname]);
        $this->assertSame('some value', $data->allocation->customfields['af']);
        $data = $writer->get_data([get_string('programs', 'tool_muprog'), get_string('privacy:favourites', 'tool_muprog')]);
        $this->assertSame($program2->fullname, $data->favourites[0]->program);
        $writer = writer::with_context($catcontext);
        $data = $writer->get_data([$strallocation, $program2->fullname, get_string('source_approval_requests', 'tool_muprog')]);
        $this->assertNotEmpty($data->request);

        // Requests are exported only from approved contexts.
        writer::reset();
        provider::export_user_data(new approved_contextlist($user1, 'tool_muprog', [$syscontext->id]));
        $writer = writer::with_context($catcontext);
        $this->assertFalse($writer->has_any_data());

        // Delete user data without notifications.
        $sink = $this->redirectMessages();
        provider::delete_data_for_user(new approved_contextlist($user1, 'tool_muprog', [$syscontext->id]));
        $this->assertCount(0, $sink->get_messages());
        $sink->close();
        $this->assertFalse($DB->record_exists('tool_muprog_allocation', ['userid' => $user1->id]));
        $this->assertFalse($DB->record_exists('customfield_data', ['fieldid' => $afield->get('id')]));
        $this->assertFalse($DB->record_exists('favourite', ['userid' => $user1->id, 'component' => 'tool_muprog']));
        $this->assertTrue($DB->record_exists('tool_muprog_request', ['userid' => $user1->id]));

        provider::delete_data_for_user(new approved_contextlist($user1, 'tool_muprog', [$catcontext->id]));
        $this->assertFalse($DB->record_exists('tool_muprog_request', ['userid' => $user1->id]));
        $this->assertTrue($DB->record_exists('tool_muprog_request', ['userid' => $user2->id]));

        // Delete users in context.
        provider::delete_data_for_users(new approved_userlist($catcontext, 'tool_muprog', [$user2->id]));
        $this->assertFalse($DB->record_exists('tool_muprog_request', ['userid' => $user2->id]));
    }

    /**
     * Test deleting of all requests and favourites in context.
     */
    public function test_delete_data_for_all_users_in_context_requests_favourites(): void {
        global $DB;
        $this->resetAfterTest();

        $syscontext = \context_system::instance();
        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $user1 = $this->getDataGenerator()->create_user();
        $program1 = $generator->create_program(['contextid' => $syscontext->id, 'sources' => ['approval' => []]]);
        $source1 = $DB->get_record('tool_muprog_source', ['programid' => $program1->id, 'type' => 'approval'], '*', MUST_EXIST);
        $DB->insert_record('tool_muprog_request', ['sourceid' => $source1->id, 'userid' => $user1->id,
            'timerequested' => time(), 'datajson' => '[]']);
        $ufservice = \core_favourites\service_factory::get_service_for_user_context(\context_user::instance($user1->id));
        $ufservice->create_favourite('tool_muprog', 'programs', $program1->id, $syscontext);

        provider::delete_data_for_all_users_in_context($syscontext);
        $this->assertFalse($DB->record_exists('tool_muprog_request', []));
        $this->assertFalse($DB->record_exists('favourite', ['component' => 'tool_muprog']));
    }
}
