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

use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\system_report;

/**
 * Test report rendering rows with a template; subclasses add an actions column or bulk actions, which are not
 * allowed with row templates.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class row_template_report extends system_report {
    /**
     * Make report instance.
     *
     * @return static
     */
    public static function make_instance(): static {
        return static::from_constraints();
    }

    #[\Override]
    public static function get_title(): string {
        return 'Row template';
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('moodle/user:viewdetails');
    }

    /**
     * Columns of the report.
     *
     * @return string[]
     */
    protected function get_report_columns(): array {
        return ['learner:fullname', 'learner:email'];
    }

    #[\Override]
    protected function define(): void {
        $user = new user('learner');
        $this->set_main_entity($user);
        $this->set_default_columns($this->get_report_columns());
        $this->set_default_sorting(['learner:email' => 'asc']);
        // Any template works, the data are the formatted cells and the row key.
        $this->set_row_template(
            'core/notification_info',
            fn(\tool_mureport\mureport\row $row, array $cells): array => [
                'message' => 'ROW ' . $row->get_key() . ': ' . implode(' / ', $cells),
                'closebutton' => false,
            ]
        );
    }
}
