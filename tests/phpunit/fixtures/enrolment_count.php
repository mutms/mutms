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

use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mulib\local\sql;

/**
 * Test entity with derived table: enrolment counts of users.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class enrolment_count extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql(
            "(SELECT userid, COUNT(id) AS enrolments
                FROM {user_enrolments}
               WHERE status = :ecstatus
            GROUP BY userid)",
            ['ecstatus' => ENROL_USER_ACTIVE]
        );
    }

    #[\Override]
    public function get_key(): string {
        return 'userid';
    }

    #[\Override]
    protected function get_default_title(): string {
        return 'Enrolments';
    }

    #[\Override]
    public function get_column_names(): array {
        return ['enrolments'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        if ($selector !== 'enrolments') {
            return [];
        }
        return [
            $this->create_column('enrolments', 'Enrolments', column::TYPE_INTEGER)
                ->add_field('enrolments', "COALESCE({$this->alias}.enrolments, 0)")
                ->set_sortable(true),
        ];
    }

    #[\Override]
    public function get_filter_names(): array {
        return [];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        return [];
    }
}
