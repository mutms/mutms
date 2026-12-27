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
use tool_mureport\mureport\row;
use tool_mureport\mureport\system_report;
use tool_mucohort\local\compare as compare_util;
use tool_mucohort\local\type\base;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Users missing in a cohort, shared with or extra to other cohorts, for viewers of cohort members.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class compare extends system_report {
    /**
     * Make report instance.
     *
     * @param int $cohortid
     * @param string $with comma separated ids of other cohorts
     * @param string $mode compare mode
     * @return self
     */
    public static function make_instance(int $cohortid, string $with, string $mode): self {
        return self::from_constraints(['cohortid' => $cohortid, 'with' => $with, 'mode' => $mode]);
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('compare_cohorts', 'tool_mucohort');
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
        return base::from_record($record);
    }

    /**
     * Returns compare helper with other cohorts the user may view.
     *
     * @return compare_util
     */
    public function get_compare(): compare_util {
        $withids = compare_util::parse_withids((string)$this->get_constraint('with'));
        foreach ($withids as $withid) {
            $other = base::fetch($withid, IGNORE_MISSING);
            if (!$other || !$other->can_view_members()) {
                throw new invalid_parameter_exception('Invalid cohort');
            }
        }
        return new compare_util($this->get_cohort(), $withids);
    }

    /**
     * Returns compare mode.
     *
     * @return string
     */
    public function get_mode(): string {
        $mode = (string)$this->get_constraint('mode');
        if (!array_key_exists($mode, compare_util::get_modes())) {
            throw new invalid_parameter_exception('Invalid compare mode');
        }
        return $mode;
    }

    #[\Override]
    public function get_context(): \core\context {
        return $this->get_cohort()->get_context();
    }

    #[\Override]
    protected function check_access(): void {
        $this->get_mode();
        $this->get_compare();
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
        $this->set_main_entity(new user('auser'));
        $this->set_row_muted('auser.suspended = 1', ['auser']);

        $this->set_default_columns([
            'auser:fullname',
            'auser:identityfields',
            'auser:suspended',
            'auser:actions',
        ]);
        $this->set_default_filters([
            'auser:fullname' => ['multisearch' => true],
            'auser:email' => ['multisearch' => true],
            'auser:idnumber' => ['multisearch' => true],
            'auser:username',
            'auser:suspended',
            'auser:allprofilefields',
        ]);
        $this->set_multisearch_label(new lang_string('searchusers', 'tool_mureport'));
        $this->set_default_sorting(['auser:fullname' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $where = $this->get_compare()->get_mode_sql($this->get_mode());
        $this->add_restriction(new sql(preg_replace('/\bu\./', 'auser.', $where->sql), $where->params), ['auser']);
    }

    #[\Override]
    public function get_column_names(): array {
        return array_merge(parent::get_column_names(), ['auser:identityfields']);
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        if ($selector === 'auser:identityfields') {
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
        $columns = parent::define_columns($selector);
        if ($selector !== 'auser:actions' || $this->is_definition_only()) {
            return $columns;
        }
        $column = $columns['auser:actions'];
        $column->remove_all_actions();
        $cohort = $this->get_cohort();
        if (!$cohort->can_manage_members()) {
            return $columns;
        }
        $mode = $this->get_mode();
        $params = ['id' => $cohort->get_id(), 'with' => implode(',', $this->get_compare()->get_withids())];
        $url = fn(string $action): \Closure => fn(stdClass $fields): url => new url(
            '/admin/tool/mucohort/management/compare_member.php',
            $params + ['userid' => $fields->id, 'action' => $action]
        );
        if ($mode === compare_util::MODE_MISSING && $cohort->get_member_add_form_class()) {
            $condition = $cohort->get_new_member_sql();
            $column->add_action(new action('add', new lang_string('compare_addmember', 'tool_mucohort'), 'i/enrolusers'))
                ->set_available(fn(stdClass $fields, row $row): bool => compare_util::is_user_allowed($condition, (int)$fields->id))
                ->set_url($url('add'))
                ->set_dialog('sm');
        } else if ($mode === compare_util::MODE_EXTRA && $cohort->get_member_remove_form_class()) {
            $column->add_action(new action('remove', new lang_string('compare_removemember', 'tool_mucohort'), 'i/delete'))
                ->set_url($url('remove'))
                ->set_dialog('sm')
                ->set_destructive();
        }
        return $columns;
    }
}
