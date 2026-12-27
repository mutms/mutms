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
 * Test report with columns and filters not allowed for the current user.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class presence_report extends system_report {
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
        return 'Presence';
    }

    #[\Override]
    protected function check_access(): void {
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new user('auser'));
        $this->set_default_columns([
            'auser:fullname',
            'auser:email',
            'auser:username' => ['checkcolumn' => false],
            'auser:unknown',
        ]);
        $this->set_default_filters([
            'auser:email' => ['multisearch' => true],
            'auser:suspended',
            'auser:fullname' => ['multisearch' => true],
            'auser:suspended',
        ]);
        $this->set_preset_filters(['auser:email' => null, 'auser:suspended' => ['value' => 0]]);
        $this->set_default_sorting(['auser:email' => 'asc', 'auser:fullname' => 'asc']);
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $columns = parent::define_columns($selector);
        if ($selector === 'auser:email' || $selector === 'auser:username') {
            reset($columns)->set_allowed(fn() => false);
        }
        return $columns;
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $filters = parent::define_filters($selector);
        if ($selector === 'auser:email') {
            $filters['auser:email']->set_allowed(fn() => false);
        }
        return $filters;
    }
}
