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

namespace tool_muloginas\phpunit\local;

use tool_muloginas\local\loginas;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Log-in-as helper tests.
 *
 * @package     tool_muloginas
 * @copyright   2025 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_muloginas\local\loginas::class)]
#[Group('MuTMS')]
final class loginas_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Create user with log-in-as capability at system level.
     *
     * @param array $record
     * @return \stdClass
     */
    protected function create_system_loginas_user(array $record = []): \stdClass {
        $syscontext = \context_system::instance();
        $user = $this->getDataGenerator()->create_user($record);
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muloginas:loginas', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $user->id, $syscontext->id);
        return $user;
    }

    /**
     * Skip test if multi-tenancy is not available.
     */
    protected function require_mutenancy(): void {
        if (!\tool_mulib\local\mulib::is_mutenancy_available()) {
            $this->markTestSkipped('tool_mutenancy is not installed');
        }
    }

    public function test_can_loginas(): void {
        $syscontext = \context_system::instance();

        $manager = $this->getDataGenerator()->create_user();

        $managerroleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muloginas:loginas', CAP_ALLOW, $managerroleid, $syscontext);
        role_assign($managerroleid, $manager->id, $syscontext->id);

        $admin = get_admin();
        $guest = guest_user();
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user(['confirmed' => 0]);
        $user3 = $this->getDataGenerator()->create_user();
        $user4 = $this->getDataGenerator()->create_user();
        delete_user($user3);
        $user3->deleted = '1';

        $this->setUser($manager);
        $this->assertTrue(loginas::can_loginas($user1));
        $this->assertTrue(loginas::can_loginas($user4));
        $this->assertFalse(loginas::can_loginas($manager));
        $this->assertFalse(loginas::can_loginas($admin));
        $this->assertFalse(loginas::can_loginas($guest));
        $this->assertFalse(loginas::can_loginas($user2));
        $this->assertFalse(loginas::can_loginas($user3));

        $this->setUser($user1);
        $this->assertFalse(loginas::can_loginas($manager));

        \core\session\manager::loginas($manager->id, \context_system::instance());
        $this->assertFalse(loginas::can_loginas($user4));
        $this->assertFalse(loginas::can_loginas($user1));
    }

    public function test_can_loginas_user_context(): void {
        $syscontext = \context_system::instance();

        $manager = $this->getDataGenerator()->create_user();
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $usercontext1 = \context_user::instance($user1->id);

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muloginas:loginas', CAP_ALLOW, $roleid, $usercontext1);
        role_assign($roleid, $manager->id, $usercontext1->id);

        // Capability below system level is not enough for global users.
        $this->setUser($manager);
        $this->assertFalse(loginas::can_loginas($user1));
        $this->assertFalse(loginas::can_loginas($user2));

        // Prohibit in user context protects the user.
        $globalmanager = $this->create_system_loginas_user();
        $this->setUser($globalmanager);
        $this->assertTrue(loginas::can_loginas($user1));
        $this->assertTrue(loginas::can_loginas($user2));
        $managerroleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muloginas:loginas', CAP_PROHIBIT, $managerroleid, $usercontext1);
        role_assign($managerroleid, $globalmanager->id, $syscontext->id);
        $this->assertFalse(loginas::can_loginas($user1));
        $this->assertTrue(loginas::can_loginas($user2));
    }

    public function test_can_loginas_dangerous_capabilities(): void {
        $syscontext = \context_system::instance();

        $globalmanager = $this->create_system_loginas_user();
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $editorroleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $editorroleid, $syscontext);
        role_assign($editorroleid, $user1->id, $syscontext->id);

        $this->setUser($globalmanager);
        $this->assertFalse(loginas::can_loginas($user1));
        $this->assertTrue(loginas::can_loginas($user2));

        // The same capabilities are fine.
        role_assign($editorroleid, $globalmanager->id, $syscontext->id);
        $this->assertTrue(loginas::can_loginas($user1));

        // Site admins skip the checks.
        $this->setAdminUser();
        $this->assertTrue(loginas::can_loginas($user1));
    }

    public function test_can_loginas_tenant(): void {
        $this->require_mutenancy();

        /** @var \tool_mutenancy_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mutenancy');
        $syscontext = \context_system::instance();

        $tenant1 = $generator->create_tenant();
        $tenant2 = $generator->create_tenant();

        $user0 = $this->getDataGenerator()->create_user();
        $user1 = $this->getDataGenerator()->create_user(['tenantid' => $tenant1->id]);
        $user2 = $this->getDataGenerator()->create_user(['tenantid' => $tenant2->id]);
        $user3 = $this->getDataGenerator()->create_user(['tenantid' => $tenant1->id]);
        $manager1 = $this->getDataGenerator()->create_user(['tenantid' => $tenant1->id]);
        $generator->create_tenant_manager(['tenantid' => $tenant1->id, 'userid' => $manager1->id]);
        $manager0 = $this->getDataGenerator()->create_user();
        $generator->create_tenant_manager(['tenantid' => $tenant1->id, 'userid' => $manager0->id]);
        $globalmanager = $this->create_system_loginas_user();

        // Tenant managers do not have the capability by default.
        $this->setUser($manager1);
        $this->assertFalse(loginas::can_loginas($user1));

        $tenantmanagerrole = \tool_mutenancy\local\manager::get_role();
        assign_capability('tool/muloginas:loginas', CAP_ALLOW, $tenantmanagerrole->id, $syscontext);

        $this->setUser($manager1);
        $this->assertTrue(loginas::can_loginas($user1));
        $this->assertFalse(loginas::can_loginas($user2));
        $this->assertFalse(loginas::can_loginas($user0));
        $this->assertFalse(loginas::can_loginas($globalmanager));

        // Global user as tenant manager.
        $this->setUser($manager0);
        $this->assertTrue(loginas::can_loginas($user1));
        $this->assertFalse(loginas::can_loginas($user2));
        $this->assertFalse(loginas::can_loginas($user0));

        $this->setUser($globalmanager);
        $this->assertTrue(loginas::can_loginas($user0));
        $this->assertTrue(loginas::can_loginas($user1));
        $this->assertTrue(loginas::can_loginas($user2));
        $this->assertTrue(loginas::can_loginas($manager1));

        $this->setUser($user1);
        $this->assertFalse(loginas::can_loginas($user0));
        $this->assertFalse(loginas::can_loginas($manager1));

        // Tenant members cannot log in as members of other tenants.
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muloginas:loginas', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $user3->id, \context_user::instance($user2->id)->id);
        role_assign($roleid, $user3->id, \context_user::instance($user1->id)->id);
        $this->setUser($user3);
        $this->assertFalse(loginas::can_loginas($user2));
        $this->assertTrue(loginas::can_loginas($user1));

        // Tenant members with dangerous capabilities at system level are protected.
        $editorroleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $editorroleid, $syscontext);
        role_assign($editorroleid, $user1->id, $syscontext->id);
        $this->setUser($manager1);
        $this->assertFalse(loginas::can_loginas($user1));
    }

    public function test_callback_tenant_manager_capabilities(): void {
        $this->require_mutenancy();

        $capabilities = \tool_mutenancy\local\manager::get_default_capabilities();
        $this->assertArrayNotHasKey('tool/muloginas:loginas', $capabilities);
        $this->assertArrayHasKey('tool/mutenancy:memberupdate', $capabilities);
    }

    public function test_create_request(): void {
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);

        $this->setCurrentTimeStart();
        $request = loginas::create_request($user2->id);
        $this->assertSame($user1->id, $request->userid);
        $this->assertSame(40, strlen($request->token));
        $this->assertTimeCurrent($request->timecreated);
        $this->assertNotEmpty($request->sid);
        $this->assertSame($user2->id, $request->targetuserid);
        $this->assertNull($request->timeused);
        $this->assertNull($request->targetsid);
    }

    public function test_validate_request(): void {
        global $DB;

        $_SERVER['HTTP_USER_AGENT'] = 'some browser';

        $user1 = $this->create_system_loginas_user();
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);
        $request1 = loginas::create_request($user2->id);

        $this->setUser(null);

        $this->assertNull(loginas::validate_request('abc'));

        $this->setCurrentTimeStart();
        [$targetuser, $request, $user] = loginas::validate_request($request1->token);
        $this->assertEquals($user2, $targetuser);
        $this->assertEquals($user1, $user);
        $this->assertSame($request1->id, $request->id);
        $this->assertNull($request->timeused);
        $this->assertNull($request->targetsid);

        $this->assertNotNull(loginas::validate_request($request1->token));

        $_SERVER['HTTP_USER_AGENT'] = 'other browser';
        $this->assertNull(loginas::validate_request($request1->token));

        unset($_SERVER['HTTP_USER_AGENT']);
        $this->assertNull(loginas::validate_request($request1->token));

        $_SERVER['HTTP_USER_AGENT'] = 'some browser';
        $this->assertNotNull(loginas::validate_request($request1->token));

        // Permissions are checked again.
        $editorroleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $editorroleid, \context_system::instance());
        role_assign($editorroleid, $user2->id, \context_system::instance()->id);
        $this->assertNull(loginas::validate_request($request1->token));
        role_unassign($editorroleid, $user2->id, \context_system::instance()->id);
        $this->assertNotNull(loginas::validate_request($request1->token));

        $DB->set_field('user', 'suspended', 1, ['id' => $user1->id]);
        $this->assertNull(loginas::validate_request($request1->token));
        $DB->set_field('user', 'suspended', 0, ['id' => $user1->id]);
        $this->assertNotNull(loginas::validate_request($request1->token));

        $DB->set_field('tool_muloginas_request', 'timeused', time(), ['id' => $request->id]);
        $this->assertNull(loginas::validate_request($request1->token));
    }

    #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
    public function test_validate_request_unsafe_sso_sharing(): void {
        $_SERVER['HTTP_USER_AGENT'] = 'some browser';

        $user1 = $this->create_system_loginas_user();
        $user2 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);
        $request1 = loginas::create_request($user2->id);
        $this->setUser(null);

        $this->assertFalse(loginas::is_unsafe_sso_sharing_enabled());
        $_SERVER['HTTP_USER_AGENT'] = 'other browser';
        $this->assertNull(loginas::validate_request($request1->token));

        define('TOOL_MULOGINAS_UNSAFE_SSO_SHARING', true);
        $this->assertTrue(loginas::is_unsafe_sso_sharing_enabled());

        $this->assertNotNull(loginas::validate_request($request1->token));
        unset($_SERVER['HTTP_USER_AGENT']);
        $this->assertNotNull(loginas::validate_request($request1->token));
    }

    public function test_log_in_as(): void {
        global $USER;

        $_SERVER['HTTP_USER_AGENT'] = 'some browser';

        $user1 = $this->create_system_loginas_user();
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);
        $request1 = loginas::create_request($user2->id);
        $this->setUser(null);
        [$targetuser, $request, $user] = loginas::validate_request($request1->token);

        loginas::log_in_as($targetuser, $request, $user);

        $this->assertSame($user2->id, $USER->id);
        $this->assertTrue(\core\session\manager::is_loggedinas());
        $this->assertSame($user1->id, $USER->realuser);

        // Parallel request with the same token must fail.
        try {
            loginas::log_in_as($targetuser, $request, $user);
            $this->fail('exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('Log-in-as request was already used', $ex->getMessage());
        }
    }

    public function test_log_in_as_notification(): void {
        $_SERVER['HTTP_USER_AGENT'] = 'some browser';

        $user1 = $this->create_system_loginas_user(['firstname' => 'Real', 'lastname' => 'Manager']);
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();

        // Disabled by default.
        $this->setUser($user1);
        $request1 = loginas::create_request($user2->id);
        $this->setUser(null);
        [$targetuser, $request, $user] = loginas::validate_request($request1->token);
        $sink = $this->redirectMessages();
        loginas::log_in_as($targetuser, $request, $user);
        $this->assertCount(0, $sink->get_messages());
        $sink->close();

        set_config('notifytarget', 1, 'tool_muloginas');
        $this->setUser($user1);
        $request2 = loginas::create_request($user3->id);
        $this->setUser(null);
        [$targetuser, $request, $user] = loginas::validate_request($request2->token);
        $sink = $this->redirectMessages();
        loginas::log_in_as($targetuser, $request, $user);
        $messages = $sink->get_messages();
        $sink->close();

        $this->assertCount(1, $messages);
        $message = reset($messages);
        $this->assertSame('tool_muloginas', $message->component);
        $this->assertSame('loginas_notification', $message->eventtype);
        $this->assertSame($user3->id, $message->useridto);
        $this->assertSame('Real Manager logged in as you', $message->subject);
        $this->assertStringStartsWith('Real Manager logged in as you at ', $message->fullmessage);
    }

    public function test_notify_target_language(): void {
        \tool_mulib\tests\fake_langpack::install('cs');

        $realuser = $this->getDataGenerator()->create_user(['firstname' => 'Real', 'lastname' => 'Manager']);
        $targetuser = $this->getDataGenerator()->create_user(['lang' => 'cs']);

        $sink = $this->redirectMessages();
        loginas::notify_target($targetuser, $realuser);
        $messages = $sink->get_messages();
        $sink->close();

        $this->assertCount(1, $messages);
        $message = reset($messages);
        $this->assertSame('Uživatel Real Manager se přihlásil jako vy', $message->subject);
        $this->assertSame('en', current_language());
    }

    public function test_cron_cleanup(): void {
        global $DB;

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $this->setUser($user1);
        $request1 = loginas::create_request($user2->id);
        $request1->timecreated = time() - 60;
        $DB->update_record('tool_muloginas_request', $request1);

        $request2 = loginas::create_request($user2->id);
        $request2->timecreated = time() - WEEKSECS;
        $DB->update_record('tool_muloginas_request', $request2);

        $request3 = loginas::create_request($user2->id);
        $request3->timecreated = time() - HOURSECS;
        $request3->timeused = time() - HOURSECS + 3;
        $request3->targetsid = 'xyz';
        $DB->update_record('tool_muloginas_request', $request3);

        $request4 = loginas::create_request($user2->id);
        $request4->timecreated = time() - (DAYSECS * 2);
        $request4->timeused = time() - (DAYSECS * 2) + 3;
        $request4->targetsid = 'def';
        $DB->update_record('tool_muloginas_request', $request4);

        // Very old session must be terminated before deleting of the record.
        $request5 = loginas::create_request($user2->id);
        $request5->timecreated = time() - (DAYSECS * 4);
        $request5->timeused = time() - (DAYSECS * 4) + 3;
        $request5->targetsid = 'abc';
        $DB->update_record('tool_muloginas_request', $request5);
        $DB->insert_record('sessions', (object)[
            'state' => 0, 'sid' => 'abc', 'userid' => $user2->id, 'sessdata' => null,
            'timecreated' => $request5->timeused, 'timemodified' => time(),
            'firstip' => '10.0.0.1', 'lastip' => '10.0.0.1',
        ]);

        loginas::cron_cleanup();

        $this->assertFalse($DB->record_exists('tool_muloginas_request', ['id' => $request5->id]));
        $this->assertFalse($DB->record_exists('sessions', ['sid' => 'abc']));
        $this->assertTrue($DB->record_exists('tool_muloginas_request', ['id' => $request1->id]));
        $this->assertFalse($DB->record_exists('tool_muloginas_request', ['id' => $request2->id]));
        $this->assertTrue($DB->record_exists('tool_muloginas_request', ['id' => $request3->id]));
        $this->assertFalse($DB->record_exists('tool_muloginas_request', ['id' => $request4->id]));
    }
}
