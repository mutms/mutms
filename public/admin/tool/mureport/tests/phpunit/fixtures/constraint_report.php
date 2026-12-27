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
 * Test report of one user in a context.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class constraint_report extends system_report {
    /**
     * Make report instance.
     *
     * @param int|null $userid
     * @param int|null $contextid
     * @param bool $subcontexts
     * @return self
     */
    public static function make_instance(?int $userid = null, ?int $contextid = null, bool $subcontexts = true): self {
        return self::from_constraints(['userid' => $userid, 'contextid' => $contextid, 'subcontexts' => $subcontexts]);
    }

    #[\Override]
    public static function get_title(): string {
        return 'Constraint';
    }

    #[\Override]
    protected function check_access(): void {
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new user('auser'));
        $this->set_default_columns(['auser:fullname']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        if ($this->get_constraint('userid') === 0) {
            $this->set_always_empty('No user selected');
        }
        $this->add_constraint_restriction('userid', 'auser', 'id');
        $this->add_context_restriction('auser', $this->get_constraint_context(), (bool)$this->get_constraint('subcontexts'));
    }
}
