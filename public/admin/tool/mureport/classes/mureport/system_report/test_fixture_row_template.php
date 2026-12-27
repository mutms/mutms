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

namespace tool_mureport\mureport\system_report;

use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\row;
use tool_mureport\mureport\system_report;
use tool_mulib\local\sql;
use core\url;

/**
 * Test report: site users rendered by a row template (tool_mureport/test_fixture_row), for tests of row templates
 * and of the changed event of row content; available only on Behat sites and in PHPUnit tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class test_fixture_row_template extends system_report {
    /**
     * Make report instance.
     *
     * @return self
     */
    public static function make_instance(): self {
        return self::from_constraints();
    }

    #[\Override]
    public static function get_title(): string {
        return 'Row template test report';
    }

    #[\Override]
    public static function get_url(): url {
        return new url(
            '/admin/tool/mureport/tests/behat/fixtures/report.php',
            ['component' => 'tool_mureport', 'report' => 'test_fixture_row_template']
        );
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('moodle/user:update');
    }

    #[\Override]
    protected function define(): void {
        global $CFG;

        $user = new user('auser');
        $this->set_main_entity($user);
        $this->add_restriction(
            new sql("auser.deleted = 0 AND auser.id <> :guestid", ['guestid' => $CFG->siteguest]),
            ['auser']
        );
        $this->set_default_columns(['auser:fullname', 'auser:city']);
        $this->set_default_sorting(['auser:fullname' => 'asc']);
        $this->set_row_template(
            'tool_mureport/test_fixture_row',
            fn(row $row, array $cells): array => [
                'fullname' => $cells['auser:fullname'] ?? '',
                'city' => $cells['auser:city'] ?? '',
            ]
        );
    }
}
