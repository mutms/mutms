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

namespace tool_mucohort\local\form;

use tool_mulib\muform\element\autocomplete;
use tool_mulib\muform\element\buttons;
use tool_mulib\muform\element\cancel;
use tool_mulib\muform\element\customfields;
use tool_mulib\muform\element\submit;
use tool_mulib\muform\form;
use tool_mucohort\local\type\rules;
use tool_mucohort\muform\autocomplete\cohort_contextid;

/**
 * Create rule-based cohort.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class rules_cohort_create extends form {
    use cohort_trait;
    use rules_trait;

    #[\Override]
    protected function definition(): void {
        $contextid = (int)$this->get_current_data()['contextid'];

        $this->add_name_elements();
        $this->add_settings_elements();

        $context = new autocomplete('contextid', get_string('category'), new cohort_contextid($contextid, rules::TYPE));
        $context->set_required(true);
        $this->add($context);
        $this->add_candidate_element($contextid, 0, 0);
        $this->add_rules_elements();

        $this->add(new customfields('customfields', \core_cohort\customfield\cohort_handler::create(), null));

        $this->add(new buttons('buttons'));
        $this->add(new submit('submit', get_string('cohort_create', 'tool_mucohort')), 'buttons');
        $this->add(new cancel(), 'buttons');
    }

    #[\Override]
    protected function validation(array $data, array &$allerrors): void {
        $this->validate_idnumber($data, $allerrors, null);
        $this->validate_rules_elements($data, $allerrors);
    }
}
