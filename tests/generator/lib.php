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

use tool_mucohort\local\access;
use tool_mucohort\local\type\base;
use tool_mucohort\local\type\curated;
use tool_mucohort\local\type\rules;

/**
 * Advanced cohort test data generator.
 *
 * @package    tool_mucohort
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tool_mucohort_generator extends component_generator_base {
    /** @var int number of created cohorts */
    private int $cohortcount = 0;

    #[\Override]
    public function reset() {
        $this->cohortcount = 0;
        parent::reset();
    }

    /**
     * Create advanced cohort.
     *
     * Supported fields: type (curated or rules, default curated), name, idnumber, description,
     * visible, category (name or idnumber) or contextid, candidatecohort (idnumber or name)
     * or candidatecohortid, maxmembers (curated), synctype (rules).
     *
     * @param array|stdClass|null $record
     * @return stdClass cohort record
     */
    public function create_cohort($record = null): stdClass {
        global $DB;

        $record = (object)(array)$record;
        $this->cohortcount++;

        $type = $record->type ?? curated::TYPE;
        unset($record->type);
        $classes = [curated::TYPE => curated::class, rules::TYPE => rules::class];
        if (!isset($classes[$type])) {
            throw new coding_exception('Invalid advanced cohort type: ' . $type);
        }

        if (!isset($record->name)) {
            $record->name = 'Cohort ' . $this->cohortcount;
        }
        if (!isset($record->contextid)) {
            if (!empty($record->category)) {
                $category = $DB->get_record('course_categories', ['name' => $record->category]);
                if (!$category) {
                    $category = $DB->get_record('course_categories', ['idnumber' => $record->category], '*', MUST_EXIST);
                }
                $record->contextid = context_coursecat::instance($category->id)->id;
            } else {
                $record->contextid = context_system::instance()->id;
            }
        }
        unset($record->category);
        if (!empty($record->candidatecohort)) {
            $record->candidatecohortid = $this->get_cohortid($record->candidatecohort);
        }
        unset($record->candidatecohort);
        if (isset($record->maxmembers) && $record->maxmembers === '') {
            $record->maxmembers = null;
        }

        /** @var base $classname */
        $classname = $classes[$type];
        return $classname::create($record)->get_cohort();
    }

    /**
     * Create access record of advanced cohort.
     *
     * Supported fields: cohort (idnumber or name) or cohortid, user (username) or userid,
     * flags (comma separated list or array), iscurator.
     *
     * @param array|stdClass $record
     * @return stdClass access record
     */
    public function create_access($record): stdClass {
        global $DB;

        $record = (object)(array)$record;
        $cohortid = isset($record->cohortid) ? (int)$record->cohortid : $this->get_cohortid((string)$record->cohort);
        if (isset($record->userid)) {
            $userid = (int)$record->userid;
        } else {
            $userid = (int)$DB->get_field('user', 'id', ['username' => $record->user, 'deleted' => 0], MUST_EXIST);
        }
        $flags = $record->flags ?? [];
        if (is_string($flags)) {
            $flags = array_filter(array_map('trim', explode(',', $flags)));
        }
        $cohort = base::fetch($cohortid);
        return access::set($cohort, $userid, array_values($flags), !empty($record->iscurator));
    }

    /**
     * Returns cohort id.
     *
     * @param string|int $cohort idnumber, name or id
     * @return int
     */
    private function get_cohortid(string|int $cohort): int {
        global $DB;
        if (is_int($cohort)) {
            return $cohort;
        }
        $id = $DB->get_field('cohort', 'id', ['idnumber' => $cohort]);
        if (!$id) {
            $id = $DB->get_field('cohort', 'id', ['name' => $cohort], MUST_EXIST);
        }
        return (int)$id;
    }
}
