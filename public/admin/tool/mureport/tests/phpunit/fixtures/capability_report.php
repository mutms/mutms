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

/**
 * Test report of users the viewer may update in their user context.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class capability_report extends system_report {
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
        return 'Capability';
    }

    #[\Override]
    protected function check_access(): void {
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new user('auser'));
        $this->add_restriction('auser.deleted = 0', ['auser']);
        $this->add_capability_restriction('auser', 'moodle/user:update');
        $this->set_default_columns(['auser:fullname']);
    }
}
