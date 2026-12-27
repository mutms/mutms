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

namespace tool_mupwned\phpunit\local;

use tool_mupwned\local\blocker;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Compromised passwords blocking tests.
 *
 * @package     tool_mupwned
 * @copyright   2025 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mupwned\local\blocker::class)]
#[Group('MuTMS')]
final class blocker_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_is_password_compromised(): void {
        $this->assertTrue(blocker::is_password_compromised('123456'));
        $this->assertFalse(blocker::is_password_compromised('jh&*^gghgJHGJHG875598JKLJGDSdjsagds=-=;./'));
    }

    public function test_fetch_range(): void {
        $error = 'xx';
        $result = blocker::fetch_range('5BAA6', $error);
        $this->assertNull($error);
        $this->assertStringContainsString('1E4C9B93F3F0682250B6CF8331B7EE68FD8:', $result);

        set_config('curlsecurityblockedhosts', 'api.pwnedpasswords.com');
        $this->assertNull(blocker::fetch_range('5BAA6', $error));
        $this->assertDebuggingCalled();
        $this->assertNotEmpty($error);

        try {
            blocker::is_password_compromised('123456');
            $this->fail('Exception expected');
        } catch (\Exception $ex) {
            $this->assertDebuggingCalled();
            $this->assertStringStartsWith('Cannot access https://api.pwnedpasswords.com/range', $ex->getMessage());
        }
    }
}
