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

namespace tool_mureport\phpunit\picker\user;

use tool_mureport\picker\user\user_status;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * User status picker source tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(user_status::class)]
#[Group('MuTMS')]
final class user_status_test extends \advanced_testcase {
    public function test_candidates_and_validation(): void {
        global $USER;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $active = $generator->create_user();
        $suspended = $generator->create_user(['suspended' => 1]);
        $remote = $generator->create_user(['mnethostid' => 123]);
        $manager = $generator->create_user();
        $roleid = $generator->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $manager->id, \context_system::instance());
        role_change_permission($roleid, \context_user::instance($active->id), 'moodle/user:update', CAP_PROHIBIT);
        $other = $generator->create_user();

        $this->setAdminUser();
        $ids = array_map('strval', [$active->id, $suspended->id, $remote->id, $USER->id, $other->id]);
        $suspend = new user_status('suspend');
        $this->assertSame(['suspend'], $suspend->get_args());
        $this->assertEquals([$active->id, $other->id], array_keys($suspend->labels($ids)));
        $this->assertSame([], $suspend->validate([(string)$active->id, (string)$other->id]));
        $unsuspend = new user_status('unsuspend');
        $this->assertEquals([$suspended->id], array_keys($unsuspend->labels($ids)));

        $this->setUser($manager);
        $suspend = new user_status('suspend');
        $this->assertEquals([$active->id], array_keys($suspend->validate([(string)$active->id, (string)$other->id])));

        $this->setUser($other);
        $this->expectException(\core\exception\required_capability_exception::class);
        new user_status('suspend');
    }
}
