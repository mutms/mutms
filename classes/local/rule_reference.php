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

namespace tool_mucohort\local;

use tool_mucohort\local\type\rules;

/**
 * References of records used in active rules of rule-based cohorts.
 *
 * Allows fast lookup of cohorts using a cohort, course, program or other record,
 * for example to show where things are used. Draft rules are not tracked.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class rule_reference {
    /**
     * Rebuild references of active rules of one cohort.
     *
     * Rules of unknown types and invalid rules JSON do not have any references.
     *
     * @param int $mucohortid
     */
    public static function update(int $mucohortid): void {
        global $DB;

        $wanted = [];
        foreach (self::get_rules_references($mucohortid) as $reference) {
            $key = $reference['component'] . '/' . $reference['type'] . '/' . $reference['itemid'];
            $wanted[$key] = $reference;
        }

        $existing = $DB->get_records('tool_mucohort_rule_ref', ['mucohortid' => $mucohortid]);
        foreach ($existing as $record) {
            $key = $record->component . '/' . $record->type . '/' . $record->itemid;
            if (isset($wanted[$key])) {
                unset($wanted[$key]);
            } else {
                $DB->delete_records('tool_mucohort_rule_ref', ['id' => $record->id]);
            }
        }
        foreach ($wanted as $reference) {
            $reference['mucohortid'] = $mucohortid;
            $DB->insert_record('tool_mucohort_rule_ref', (object)$reference);
        }
    }

    /**
     * Delete all references of cohort.
     *
     * @param int $mucohortid
     */
    public static function delete(int $mucohortid): void {
        global $DB;
        $DB->delete_records('tool_mucohort_rule_ref', ['mucohortid' => $mucohortid]);
    }

    /**
     * Returns cohorts with active rules referencing the record.
     *
     * @param string $component for example core_cohort
     * @param string $type for example cohort
     * @param int $itemid
     * @return int[] cohort ids
     */
    public static function get_cohortids(string $component, string $type, int $itemid): array {
        global $DB;

        $sql = "SELECT m.cohortid
                  FROM {tool_mucohort_rule_ref} rr
                  JOIN {tool_mucohort} m ON m.id = rr.mucohortid
                 WHERE rr.component = :component AND rr.type = :type AND rr.itemid = :itemid
              ORDER BY m.cohortid ASC";
        $params = ['component' => $component, 'type' => $type, 'itemid' => $itemid];
        return array_map('intval', $DB->get_fieldset_sql($sql, $params));
    }

    /**
     * Returns references of active rules of cohort.
     *
     * @param int $mucohortid
     * @return array list of ['component' => string, 'type' => string, 'itemid' => int]
     */
    private static function get_rules_references(int $mucohortid): array {
        global $DB;

        $mucohort = $DB->get_record('tool_mucohort', ['id' => $mucohortid]);
        if (!$mucohort || $mucohort->type !== rules::TYPE) {
            return [];
        }
        $json = $DB->get_field('tool_mucohort_rules', 'rulesjson', ['mucohortid' => $mucohortid]);
        if ($json === false || $json === null) {
            return [];
        }
        try {
            $ruleset = ruleset::from_json($json);
        } catch (broken_rules_exception $ex) {
            return [];
        }
        $cohort = $DB->get_record('cohort', ['id' => $mucohort->cohortid], '*', MUST_EXIST);
        $ruletypes = rules::create_rule_types($cohort, $mucohort);

        $result = [];
        foreach ($ruleset->get_rules() as $rule) {
            $classname = $ruletypes->get_class($rule['kind'], $rule['type']);
            if (!$classname) {
                continue;
            }
            $instance = new $classname($cohort, $mucohort);
            $result = array_merge($result, $instance->get_references($rule['config']));
        }
        return $result;
    }
}
