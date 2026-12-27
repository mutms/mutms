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
use tool_mucohort\local\type\base;
use tool_mucohort\local\type\rules;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Forced and blocked users of a rule-based cohort, for viewers of cohort members.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class exceptions extends system_report {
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
        return get_string('cohortexceptions', 'tool_mucohort');
    }

    /**
     * Returns cohort of the report.
     *
     * @return base
     */
    public function get_cohort(): base {
        $record = $this->get_constraint_record('cohort', 'cohortid');
        if (!$record) {
            throw new invalid_parameter_exception('Invalid cohort');
        }
        $cohort = base::from_record($record);
        if (!$cohort instanceof rules) {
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
        if (!$this->get_cohort()->can_view_members()) {
            throw new \core\exception\required_capability_exception(
                $this->get_context(),
                'tool/mucohort:viewmembers',
                'nopermissions',
                ''
            );
        }
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new \tool_mucohort\mureport\entity\exception('exception'));
        $this->add_entity(new user('auser'), new join('exception', 'auser.id = exception.userid', inner: true));

        $this->set_default_columns([
            'auser:fullname',
            'exception:type',
            'exception:member',
            'exception:reason',
            'exception:timemodified',
            'exception:actions',
        ]);
        $this->set_default_filters([
            'auser:fullname' => ['multisearch' => true],
            'auser:email' => ['multisearch' => true],
            'auser:idnumber' => ['multisearch' => true],
            'auser:username',
            'exception:type',
            'exception:member',
        ]);
        $this->set_multisearch_label(new lang_string('searchusers', 'tool_mureport'));
        $this->set_default_sorting(['auser:fullname' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $mucohort = $this->get_cohort()->get_mucohort();
        $this->add_restriction(
            new sql('exception.mucohortid = :exceptionmucohortid', ['exceptionmucohortid' => $mucohort->id]),
            ['exception']
        );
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
        if ($selector === 'exception:reason') {
            $columns['exception:reason']->set_allowed(fn(): bool => $cohort->can_manage_exceptions());
        } else if ($selector === 'exception:actions') {
            $manage = $cohort->can_manage_exceptions();
            $url = fn(string $script): \Closure => fn(stdClass $fields): url
                => new url("/admin/tool/mucohort/management/$script.php", ['id' => $fields->id]);
            $columns['exception:actions']
                ->add_action(new action('update', new lang_string('exception_update', 'tool_mucohort'), 'i/settings'))
                ->set_available(fn(stdClass $fields, row $row): bool => $manage)
                ->set_url($url('exception_edit'))
                ->set_dialog('lg');
            $columns['exception:actions']
                ->add_action(new action('remove', new lang_string('exception_remove', 'tool_mucohort'), 'i/delete'))
                ->set_available(fn(stdClass $fields, row $row): bool => $manage)
                ->set_url($url('exception_remove'))
                ->set_dialog('sm')
                ->set_destructive();
        }
        return $columns;
    }
}
