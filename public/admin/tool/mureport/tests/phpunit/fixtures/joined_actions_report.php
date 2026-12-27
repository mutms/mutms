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
 * Test report with row actions and bulk actions of a joined entity, removed columns, filters and actions.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class joined_actions_report extends system_report {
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
        return 'Joined actions';
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('moodle/user:update');
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new user('learner'));
        $creator = $this->add_entity(
            (new user('creator'))->set_title('Creator'),
            new join('learner', "creator.id = learner.id AND creator.auth = 'manual'")
        );
        $this->add_bulk_actions($creator->get_bulk_actions(), ['suspend']);
        $this->remove_columns(['creator:email', 'creator:allprofilefields', 'learner:profilefield:secret']);
        $this->remove_filters(['creator:email']);
        $this->set_default_columns(['learner:fullname', 'creator:email', 'creator:actions']);
        $this->set_default_filters(['learner:fullname', 'creator:email']);
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $columns = parent::define_columns($selector);
        if ($selector === 'creator:actions') {
            $columns['creator:actions']->remove_actions(['delete']);
        }
        return $columns;
    }
}
