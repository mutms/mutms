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

use tool_mureport\mureport\system_report;
use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\column;
use tool_mulib\local\sql;
use core\lang_string;
use core\url;

/**
 * Test report: site users with filters, saved filters and row actions.
 *
 * Used by Behat and PHPUnit tests and as an example for report authors, test_fixture_* reports
 * are available only on Behat sites and in PHPUnit tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class test_fixture_users extends system_report {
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
        return 'Users test report';
    }

    #[\Override]
    public static function get_url(): url {
        return new url(
            '/admin/tool/mureport/tests/behat/fixtures/report.php',
            ['component' => 'tool_mureport', 'report' => 'test_fixture_users']
        );
    }

    #[\Override]
    protected function check_access(): void {
        if (!$this->has_capability('moodle/user:update')) {
            $this->require_capability('moodle/user:delete');
        }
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
        $this->set_row_muted('auser.suspended = 1', ['auser']);

        $this->set_default_columns([
            'auser:fullname',
            'auser:identityfields',
            'auser:lastaccess',
            'auser:suspended',
            'auser:actions',
        ]);
        $this->set_default_filters([
            'auser:fullname' => ['multisearch' => true],
            'auser:firstname',
            'auser:lastname',
            'auser:username' => ['multisearch' => true],
            'auser:idnumber' => ['multisearch' => true],
            'auser:email' => ['multisearch' => true],
            'auser:id' => ['multisearch' => true],
            'auser:department',
            'auser:institution',
            'auser:city',
            'auser:country',
            'auser:confirmed',
            'auser:suspended',
            'auser:timecreated',
            'auser:lastaccess',
            'auser:timemodified',
            'auser:auth',
            'auser:lastip',
            'auser:allprofilefields',
        ]);
        $this->set_preset_filters(['auser:suspended' => ['value' => 0]]);
        $this->set_multisearch_label(new lang_string('searchusers', 'tool_mureport'));
        $this->set_default_sorting(['auser:fullname' => 'asc']);

        $this->add_bulk_actions($user->get_bulk_actions(), ['suspend', 'unsuspend']);
    }

    #[\Override]
    public function get_column_names(): array {
        return array_merge(parent::get_column_names(), ['auser:identityfields']);
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        return match ($selector) {
            'auser:fullname' => $this->define_fullname_columns(),
            'auser:lastaccess' => $this->define_lastaccess_columns(),
            'auser:identityfields' => $this->define_identity_columns(),
            default => parent::define_columns($selector),
        };
    }

    /**
     * Full name with status badges.
     *
     * @return array id => column
     */
    private function define_fullname_columns(): array {
        $columns = parent::define_columns('auser:fullname');
        $columns['auser:fullname']->set_default_formatter('picturelinkstatus');
        return $columns;
    }

    /**
     * Last access as time ago.
     *
     * @return array id => column
     */
    private function define_lastaccess_columns(): array {
        $columns = parent::define_columns('auser:lastaccess');
        $columns['auser:lastaccess']
            ->add_formatter('ago', function (cell $cell): string {
                $value = $cell->get_value();
                if (!$value) {
                    return get_string('never');
                }
                return format_time(time() - (int)$value);
            })
            ->set_default_formatter('ago');
        return $columns;
    }

    /**
     * User identity fields from site settings.
     *
     * @return array id => column
     */
    private function define_identity_columns(): array {
        if ($this->is_definition_only()) {
            $title = new lang_string('identityfields', 'tool_mureport');
            return [new column('auser', 'identityfields', $title, column::TYPE_PLACEHOLDER)];
        }
        $user = $this->get_entity('auser');
        $columns = [];
        foreach ($user->get_identity_column_ids($this->get_context()) as $id) {
            $columns += parent::define_columns($id);
        }
        return $columns;
    }
}
