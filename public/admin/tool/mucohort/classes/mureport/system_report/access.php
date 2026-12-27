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

namespace tool_mucohort\mureport\system_report;

use tool_mureport\mureport\action;
use tool_mureport\mureport\column;
use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\join;
use tool_mureport\mureport\row;
use tool_mureport\mureport\system_report;
use tool_mucohort\local\type\advanced;
use tool_mucohort\local\type\base;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Users with access to an advanced cohort, for viewers of the cohort.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class access extends system_report {
    /**
     * Make report instance.
     *
     * @param int $cohortid
     * @return self
     */
    public static function make_instance(int $cohortid): self {
        return self::from_constraints(['cohortid' => $cohortid]);
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('cohortaccess', 'tool_mucohort');
    }

    /**
     * Returns cohort of the report.
     *
     * @return advanced
     */
    public function get_cohort(): advanced {
        $record = $this->get_constraint_record('cohort', 'cohortid');
        if (!$record) {
            throw new invalid_parameter_exception('Invalid cohort');
        }
        $cohort = base::from_record($record);
        if (!$cohort instanceof advanced) {
            throw new invalid_parameter_exception('Invalid cohort');
        }
        return $cohort;
    }

    #[\Override]
    public function get_context(): \core\context {
        return $this->get_cohort()->get_context();
    }

    #[\Override]
    protected function check_access(): void {
        if (!$this->get_cohort()->can_view_access()) {
            throw new \core\exception\required_capability_exception(
                $this->get_context(),
                'tool/mucohort:manageaccess',
                'nopermissions',
                ''
            );
        }
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new \tool_mucohort\mureport\entity\access('access'));
        $this->add_entity(new user('auser'), new join('access', 'auser.id = access.userid', inner: true));

        $this->set_default_columns([
            'auser:fullname',
            'access:iscurator',
            'access:usecohort',
            'access:viewmembers',
            'access:managemembers',
            'access:manageexceptions',
            'access:timemodified',
            'access:actions',
        ]);
        $this->set_default_filters([
            'auser:fullname' => ['multisearch' => true],
            'auser:email' => ['multisearch' => true],
            'auser:idnumber' => ['multisearch' => true],
            'auser:username',
            'access:iscurator',
            'access:usecohort',
            'access:viewmembers',
            'access:managemembers',
            'access:manageexceptions',
            'auser:suspended',
        ]);
        $this->set_multisearch_label(new lang_string('searchusers', 'tool_mureport'));
        $this->set_default_sorting(['auser:fullname' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $mucohort = $this->get_cohort()->get_mucohort();
        $this->add_restriction(new sql('access.mucohortid = :accessmucohortid', ['accessmucohortid' => $mucohort->id]), ['access']);
    }

    #[\Override]
    public function get_column_names(): array {
        return array_merge(parent::get_column_names(), ['auser:identityfields']);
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
        $columns = [];
        foreach ($this->get_entity('auser')->get_identity_column_ids($this->get_context()) as $id) {
            $columns += parent::define_columns($id);
        }
        return $columns;
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        if ($selector === 'auser:identityfields') {
            return $this->define_identity_columns();
        }
        $columns = parent::define_columns($selector);
        if ($this->is_definition_only()) {
            return $columns;
        }
        $cohort = $this->get_cohort();
        $flag = substr($selector, strlen('access:'));
        if (str_starts_with($selector, 'access:') && in_array($flag, \tool_mucohort\mureport\entity\access::FLAGS, true)) {
            $columns[$selector]->set_allowed(fn(): bool => array_key_exists($flag, $cohort->get_access_flags()));
        } else if ($selector === 'access:actions') {
            $manage = $cohort->can_manage_access();
            $url = fn(string $script): \Closure => fn(stdClass $fields): url
                => new url("/admin/tool/mucohort/management/$script.php", ['id' => $fields->id]);
            $columns['access:actions']->add_action(new action(
                'update',
                new lang_string('access_update', 'tool_mucohort'),
                'i/settings'
            ))
                ->set_available(fn(stdClass $fields, row $row): bool => $manage)
                ->set_url($url('access_edit'))
                ->set_dialog('lg');
            $columns['access:actions']->add_action(new action(
                'remove',
                new lang_string('access_remove', 'tool_mucohort'),
                'i/delete'
            ))
                ->set_available(fn(stdClass $fields, row $row): bool => $manage)
                ->set_url($url('access_remove'))
                ->set_dialog('sm')
                ->set_destructive();
        }
        return $columns;
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $filters = parent::define_filters($selector);
        if ($this->is_definition_only()) {
            return $filters;
        }
        $flag = substr($selector, strlen('access:'));
        if (str_starts_with($selector, 'access:') && in_array($flag, \tool_mucohort\mureport\entity\access::FLAGS, true)) {
            $cohort = $this->get_cohort();
            $filters[$selector]->set_allowed(fn(): bool => array_key_exists($flag, $cohort->get_access_flags()));
        }
        return $filters;
    }
}
