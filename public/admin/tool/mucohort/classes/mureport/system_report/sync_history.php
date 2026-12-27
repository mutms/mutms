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

use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\join;
use tool_mureport\mureport\system_report;
use tool_mucohort\local\type\base;
use tool_mucohort\local\type\rules;
use tool_mucohort\mureport\entity\sync;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;

/**
 * Sync history of a rule-based cohort, for viewers of the cohort.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class sync_history extends system_report {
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
        return get_string('tab_sync', 'tool_mucohort');
    }

    /**
     * Returns cohort of the report.
     *
     * @return rules
     */
    public function get_cohort(): rules {
        $record = $this->get_constraint_record('cohort', 'cohortid');
        $cohort = $record ? base::from_record($record) : null;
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
        if (!$this->get_cohort()->can_view()) {
            throw new \core\exception\required_capability_exception(
                $this->get_context(),
                'moodle/cohort:view',
                'nopermissions',
                ''
            );
        }
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new sync('sync'));
        $this->add_entity(
            (new user('suser'))->set_title(new lang_string('sync_user', 'tool_mucohort')),
            new join('sync', 'suser.id = sync.userid')
        );
        $this->set_default_columns([
            'sync:timestarted',
            'suser:fullname',
            'sync:duration',
            'sync:status',
            'sync:added',
            'sync:removed',
            'sync:message',
        ]);
        $this->set_default_filters([
            'sync:status',
            'sync:timestarted',
        ]);
        $this->set_default_sorting(['sync:timestarted' => 'desc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $mucohort = $this->get_cohort()->get_mucohort();
        $this->add_restriction(new sql('sync.mucohortid = :syncmucohortid', ['syncmucohortid' => $mucohort->id]), ['sync']);
    }
}
