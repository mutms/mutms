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

namespace tool_mupwned\phpunit\check;

use tool_mupwned\check\api;
use core\check\result;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\Group;

/**
 * Have I Been Pwned API status check tests.
 *
 * @package     tool_mupwned
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(api::class)]
#[CoversFunction('tool_mupwned_status_checks')]
#[Group('MuTMS')]
final class api_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_status_checks(): void {
        $checks = \core\check\manager::get_status_checks();
        $refs = array_map(fn(\core\check\check $check): string => $check->get_ref(), $checks);
        $this->assertContains('tool_mupwned_api', $refs);
    }

    public function test_get_result(): void {
        $check = new api();
        $this->assertSame('Have I Been Pwned API access', $check->get_name());
        $this->assertNotNull($check->get_action_link());

        set_config('enabled', 0, 'tool_mupwned');
        $result = $check->get_result();
        $this->assertSame(result::NA, $result->get_status());

        set_config('enabled', 1, 'tool_mupwned');
        $result = $check->get_result();
        $this->assertSame(result::OK, $result->get_status());
        $this->assertSame('Have I Been Pwned API is accessible.', $result->get_summary());

        set_config('curlsecurityblockedhosts', 'api.pwnedpasswords.com');
        $result = $check->get_result();
        $this->assertDebuggingCalled();
        $this->assertSame(result::ERROR, $result->get_status());
        $this->assertSame(
            'Have I Been Pwned API is not accessible, compromised passwords are not detected.',
            $result->get_summary()
        );
        $this->assertStringContainsString('https://api.pwnedpasswords.com/range', $result->get_details());
    }
}
