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

namespace tool_mureport\phpunit\fixtures;

use tool_mureport\mureport\system_report;
use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\join;
use tool_mulib\local\sql;

/**
 * Test report with entities from derived tables, the users source is given by the report.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class derived_report extends system_report {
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
        return 'Derived';
    }

    #[\Override]
    protected function check_access(): void {
    }

    #[\Override]
    protected function define(): void {
        global $CFG;
        $this->set_main_entity(
            new user('auser'),
            new sql('(SELECT * FROM {user} WHERE id <> :auserguest)', ['auserguest' => $CFG->siteguest])
        );
        $this->add_entity(new enrolment_count('ec'), new join('auser', 'ec.userid = auser.id'));
        $this->set_default_columns(['auser:fullname', 'ec:enrolments']);
        $this->set_default_sorting(['ec:enrolments' => 'desc']);
    }
}
