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

namespace tool_mucertify\phpunit\local\source;

use tool_mucertify\local\certification;
use tool_mucertify\local\source\approval;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Approval assignment source test.
 *
 * @package    tool_mucertify
 * @copyright  2023 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mucertify\local\source\approval::class)]
#[Group('MuTMS')]
final class approval_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_get_type(): void {
        $this->assertSame('approval', approval::get_type());
    }

    public function test_is_new_alloved(): void {
        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        $certification = $generator->create_certification();

        $this->assertTrue(approval::is_new_allowed($certification));
    }

    public function test_is_new_allowed_in_new(): void {
        $this->assertFalse(approval::is_new_allowed_in_new());
    }

    public function test_can_user_request(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $program = $programgenerator->create_program();

        $certification1 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source1m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source1a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $item1 = $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);

        $certification2 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source2m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source2a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'approval'], '*', MUST_EXIST);

        $certification3 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []], 'archived' => 1]);
        $source3m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification3->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source3a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification3->id, 'type' => 'approval'], '*', MUST_EXIST);

        $guest = guest_user();
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $cohort1 = $this->getDataGenerator()->create_cohort();

        cohort_add_member($cohort1->id, $user1->id);

        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user1->id));

        // Must not be archived.

        $certification1 = certification::archive($certification1->id);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user1->id));
        $certification1 = certification::restore($certification1->id);

        // Real user required.

        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user1->id));

        $this->assertFalse(approval::can_user_request($certification1, $source1a, $guest->id));

        $this->assertFalse(approval::can_user_request($certification1, $source1a, 0));

        // Must be visible in catalogue.

        $section1 = \tool_mucatalog\local\section::update((object)['id' => $section1->id,
            'uservisible' => 0, 'cohortvisible' => [$cohort1->id]]);
        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user1->id));

        $section1 = \tool_mucatalog\local\section::update((object)['id' => $section1->id,
            'uservisible' => 0, 'cohortvisible' => []]);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user1->id));

        $section1 = \tool_mucatalog\local\section::update((object)['id' => $section1->id,
            'uservisible' => 1]);
        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user1->id));

        $item1 = \tool_mucatalog\local\item\certification::archive($item1->id);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user1->id));

        $item1 = \tool_mucatalog\local\item\certification::restore($item1->id);
        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user1->id));

        // Assigned already.

        \tool_mucertify\local\source\manual::assign_users($certification1->id, $source1m->id, [$user1->id]);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user1->id));

        // Not rejected or pending.

        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user2->id));
        $this->setUser($user2);

        $request = approval::request($certification1->id, $source1a->id);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user2->id));

        approval::reject_request($request->id, 'oh well');
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user2->id));

        approval::delete_request($request->id);
        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user2->id));

        // Disabled requests.

        $source1a = approval::update_source((object)[
            'certificationid' => $certification1->id,
            'type' => 'approval',
            'enable' => 1,
            'approval_allowrequest' => 0,
        ]);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user2->id));
    }

    public function test_request(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $program = $programgenerator->create_program();

        $certification1 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source1m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source1a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $item1 = $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);

        $certification2 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source2m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source2a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'approval'], '*', MUST_EXIST);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);
        $request = approval::request($certification1->id, $source1a->id);
        $this->assertSame($source1a->id, $request->sourceid);
        $this->assertSame($user1->id, $request->userid);

        $request = approval::request($certification1->id, $source1a->id);
        $this->assertNull($request);
    }

    public function test_approve_request(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $program = $programgenerator->create_program();

        $certification1 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source1m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source1a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $item1 = $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);

        $certification2 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source2m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source2a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'approval'], '*', MUST_EXIST);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $this->setUser($user1);
        $request = approval::request($certification1->id, $source1a->id);

        $this->setUser($user2);
        $assignment = approval::approve_request($request->id);
        $this->assertSame($certification1->id, $assignment->certificationid);
        $this->assertSame($source1a->id, $assignment->sourceid);
        $this->assertSame($user1->id, $assignment->userid);
        $this->assertFalse($DB->record_exists('tool_mucertify_request', ['sourceid' => $source1a->id, 'userid' => $user1->id]));
    }

    public function test_reject_request(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $program = $programgenerator->create_program();

        $certification1 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source1m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source1a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $item1 = $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);

        $certification2 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source2m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source2a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'approval'], '*', MUST_EXIST);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $this->setUser($user1);
        $request = approval::request($certification1->id, $source1a->id);

        $this->setUser($user2);
        $this->setCurrentTimeStart();
        approval::reject_request($request->id, 'sorry mate');
        $request = $DB->get_record('tool_mucertify_request', ['sourceid' => $source1a->id, 'userid' => $user1->id]);
        $this->assertSame($source1a->id, $request->sourceid);
        $this->assertSame($user1->id, $request->userid);
        $this->assertTimeCurrent($request->timerejected);
        $this->assertFalse(approval::can_user_request($certification1, $source1a, $user1->id));
    }

    public function test_notifications_markdown(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');

        $certification1 = $generator->create_certification(['sources' => ['approval' => []]]);
        $source1a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);

        $user1 = $this->getDataGenerator()->create_user(['firstname' => '[Evil](javascript:alert(1))']);
        $manager = $this->getDataGenerator()->create_user();
        $managerroleid = $DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST);
        role_assign($managerroleid, $manager->id, \context_system::instance()->id);

        $sink = $this->redirectMessages();
        $this->setUser($user1);
        $request = \tool_mucertify\local\source\approval::request($certification1->id, $source1a->id);
        $messages = $sink->get_messages_by_component_and_type('tool_mucertify', 'approval_request_notification');
        $this->assertCount(1, $messages);
        $message = reset($messages);
        $this->assertStringContainsString('Evil', $message->fullmessagehtml);
        $this->assertStringNotContainsString('javascript:', $message->fullmessagehtml);
        $sink->clear();

        $this->setUser($manager);
        \tool_mucertify\local\source\approval::reject_request($request->id, '[Reason](javascript:alert(1))');
        $messages = $sink->get_messages_by_component_and_type('tool_mucertify', 'approval_reject_notification');
        $this->assertCount(1, $messages);
        $message = reset($messages);
        $this->assertStringContainsString('Reason', $message->fullmessagehtml);
        $this->assertStringNotContainsString('javascript:', $message->fullmessagehtml);
        $sink->close();
    }

    public function test_delete_request(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        $program = $programgenerator->create_program();

        $certification1 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source1m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source1a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $item1 = $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);

        $certification2 = $generator->create_certification(['programid1' => $program->id, 'sources' => ['manual' => [], 'approval' => []]]);
        $source2m = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'manual'], '*', MUST_EXIST);
        $source2a = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification2->id, 'type' => 'approval'], '*', MUST_EXIST);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $this->setUser($user1);
        $request = approval::request($certification1->id, $source1a->id);

        $this->setUser($user2);
        approval::delete_request($request->id);
        $this->assertTrue(approval::can_user_request($certification1, $source1a, $user1->id));
    }

    public function test_is_new_allowed(): void {
        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        $certification = $generator->create_certification();

        $this->assertTrue(approval::is_new_allowed($certification));
        set_config('source_approval_allownew', 0, 'tool_mucertify');
        $this->assertFalse(approval::is_new_allowed($certification));
    }

    public function test_without_program(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        /** @var \tool_mucatalog_generator $cataloggenerator */
        $cataloggenerator = $this->getDataGenerator()->get_plugin_generator('tool_mucatalog');

        $program1 = $programgenerator->create_program();
        $certification1 = $generator->create_certification(['programid1' => $program1->id, 'sources' => ['approval' => []]]);
        $source1 = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        $section1 = $cataloggenerator->create_section(['uservisible' => 1, 'status' => \tool_mucatalog\local\util::STATUS_ACTIVE]);
        $cataloggenerator->create_item(['sectionid' => $section1->id, 'type' => 'certification', 'referenceid' => $certification1->id]);
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);
        $request = approval::request($certification1->id, $source1->id);
        $this->setUser($user2);
        $this->assertTrue(approval::can_user_request($certification1, $source1, $user2->id));

        // Program was removed from certification after the request.
        $DB->set_field('tool_mucertify_certification', 'programid1', null, ['id' => $certification1->id]);
        $certification1 = $DB->get_record('tool_mucertify_certification', ['id' => $certification1->id], '*', MUST_EXIST);
        $this->assertFalse(approval::can_user_request($certification1, $source1, $user2->id));

        $this->setAdminUser();
        $this->assertNull(approval::approve_request($request->id));
        $this->assertTrue($DB->record_exists('tool_mucertify_request', ['id' => $request->id]));
        $this->assertFalse($DB->record_exists('tool_mucertify_assignment', ['certificationid' => $certification1->id]));
    }

    public function test_get_assigner(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $program1 = $programgenerator->create_program();
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $admin = get_admin();

        $certification = $generator->create_certification(['programid1' => $program1->id, 'sources' => ['approval' => []]]);
        $source = $DB->get_record('tool_mucertify_source', ['type' => 'approval', 'certificationid' => $certification->id], '*', MUST_EXIST);
        $DB->insert_record('tool_mucertify_request', ['sourceid' => $source->id, 'userid' => $user1->id,
            'timerequested' => time(), 'datajson' => '[]']);
        $request = $DB->get_record('tool_mucertify_request', ['sourceid' => $source->id, 'userid' => $user1->id], '*', MUST_EXIST);
        $this->setAdminUser();
        $assignment = approval::approve_request($request->id);

        $this->setUser(null);
        $result = approval::get_assigner($certification, $source, $assignment);
        $this->assertSame($admin->id, $result->id);

        $this->setUser($user2);
        $result = approval::get_assigner($certification, $source, $assignment);
        $this->assertSame($user2->id, $result->id);

        $this->setGuestUser();
        $result = approval::get_assigner($certification, $source, $assignment);
        $this->assertSame($admin->id, $result->id);
    }

    public function test_is_request_approvable(): void {
        global $DB;

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $program1 = $programgenerator->create_program();
        $certification1 = $generator->create_certification(['programid1' => $program1->id, 'sources' => ['approval' => []]]);
        $source1 = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);
        $user1 = $this->getDataGenerator()->create_user();
        $requestid = $DB->insert_record('tool_mucertify_request', ['sourceid' => $source1->id, 'userid' => $user1->id,
            'timerequested' => time(), 'datajson' => '[]']);
        $request = $DB->get_record('tool_mucertify_request', ['id' => $requestid], '*', MUST_EXIST);

        $this->assertTrue(approval::is_request_approvable($request, $certification1, $source1, $user1));

        // Rejected request.
        $rejected = clone($request);
        $rejected->timerejected = time();
        $this->assertFalse(approval::is_request_approvable($rejected, $certification1, $source1, $user1));
        $DB->set_field('tool_mucertify_request', 'timerejected', time(), ['id' => $request->id]);
        $this->setAdminUser();
        $this->assertNull(approval::approve_request($request->id));
        $this->assertFalse($DB->record_exists('tool_mucertify_assignment', ['certificationid' => $certification1->id]));
        $DB->set_field('tool_mucertify_request', 'timerejected', null, ['id' => $request->id]);

        // Archived certification.
        $certification1 = certification::archive($certification1->id);
        $this->assertFalse(approval::is_request_approvable($request, $certification1, $source1, $user1));
        $this->assertNull(approval::approve_request($request->id));
        $this->assertFalse($DB->record_exists('tool_mucertify_assignment', ['certificationid' => $certification1->id]));
        $certification1 = certification::restore($certification1->id);

        // Invalid users.
        $user = clone($user1);
        $user->deleted = 1;
        $this->assertFalse(approval::is_request_approvable($request, $certification1, $source1, $user));
        $user = clone($user1);
        $user->confirmed = 0;
        $this->assertFalse(approval::is_request_approvable($request, $certification1, $source1, $user));

        // Already assigned.
        $this->assertNotNull(approval::approve_request($request->id));
        $this->assertFalse(approval::is_request_approvable($request, $certification1, $source1, $user1));

        // Parameter mismatch.
        $user2 = $this->getDataGenerator()->create_user();
        try {
            approval::is_request_approvable($request, $certification1, $source1, $user2);
            $this->fail('Exception expected');
        } catch (\moodle_exception $ex) {
            $this->assertInstanceOf(\coding_exception::class, $ex);
        }
    }

    public function test_is_request_approvable_tenant(): void {
        global $DB;
        if (!\tool_mulib\local\mulib::is_mutenancy_available()) {
            $this->markTestSkipped('tenant support not available');
        }

        /** @var \tool_mutenancy_generator $tenantgenerator */
        $tenantgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mutenancy');
        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        \tool_mutenancy\local\tenancy::activate();
        $tenant1 = $tenantgenerator->create_tenant();
        $tenantcontext1 = \context_coursecat::instance($tenant1->categoryid);
        $tenant2 = $tenantgenerator->create_tenant();

        $user0 = $this->getDataGenerator()->create_user(['tenantid' => null]);
        $user1 = $this->getDataGenerator()->create_user(['tenantid' => $tenant1->id]);
        $user2 = $this->getDataGenerator()->create_user(['tenantid' => $tenant2->id]);

        $program1 = $programgenerator->create_program();
        $certification1 = $generator->create_certification([
            'programid1' => $program1->id,
            'contextid' => $tenantcontext1->id,
            'sources' => ['approval' => []],
        ]);
        $source1 = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification1->id, 'type' => 'approval'], '*', MUST_EXIST);

        foreach ([$user0, $user1, $user2] as $user) {
            $requestid = $DB->insert_record('tool_mucertify_request', ['sourceid' => $source1->id, 'userid' => $user->id,
                'timerequested' => time(), 'datajson' => '[]']);
            $request = $DB->get_record('tool_mucertify_request', ['id' => $requestid], '*', MUST_EXIST);
            $expected = ($user->id != $user2->id);
            $this->assertSame($expected, approval::is_request_approvable($request, $certification1, $source1, $user));
        }
    }
}
