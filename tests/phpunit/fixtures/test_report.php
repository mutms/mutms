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

/**
 * Test report with constraints and repeated entities.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class test_report extends system_report {
    /**
     * Make report instance.
     *
     * @param int $userid
     * @param bool $guests
     * @return self
     */
    public static function make_instance(int $userid, bool $guests = false): self {
        return self::from_constraints(['userid' => $userid, 'guests' => $guests]);
    }

    #[\Override]
    public static function get_title(): string {
        return 'Allocations';
    }

    #[\Override]
    public function get_context(): \core\context {
        return \core\context\user::instance($this->get_cached_record('user', (int)$this->get_constraint('userid'))->id);
    }

    #[\Override]
    protected function is_guest_allowed(): bool {
        return (bool)$this->get_constraint('guests');
    }

    #[\Override]
    protected function check_access(): void {
        if (!$this->get_constraint('guests')) {
            $this->require_capability('moodle/user:viewdetails');
        }
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity((new user('learner'))->set_title('Learner'));
        $this->add_entity(
            (new user('allocator'))->set_title('Allocated by'),
            new join('learner', "allocator.id = learner.id AND allocator.auth = 'nologin'", inner: true, lazy: true)
        );
        $this->add_entity(
            (new user('manual'))->set_title('Manual'),
            new join('learner', "manual.id = learner.id AND manual.auth = 'manual'", inner: true)
        );
        $this->set_default_columns(['learner:fullname', 'learner:email', 'allocator:fullname']);
        $this->set_default_filters(['learner:fullname', 'learner:suspended', 'allocator:fullname', 'allocator:city']);
    }
}
