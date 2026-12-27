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
// phpcs:disable moodle.Files.LineLength.TooLong
// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace tool_mucohort\phpunit\local;

use tool_mucohort\local\conversion;
use tool_mucohort\local\rule\base as rule;
use tool_mucohort\local\rule_reference;
use tool_mucohort\local\ruleset;
use tool_mucohort\local\type\base;
use tool_mucohort\local\type\rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * References of records used in active rules tests.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mucohort\local\rule_reference::class)]
#[CoversClass(\tool_mucohort\local\rule\base::class)]
#[Group('MuTMS')]
final class rule_reference_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Returns references of cohort as sorted strings.
     *
     * @param rules $cohort
     * @return string[]
     */
    private function get_references(rules $cohort): array {
        global $DB;
        $records = $DB->get_records('tool_mucohort_rule_ref', ['mucohortid' => $cohort->get_mucohort()->id]);
        $result = array_map(fn($r) => $r->component . '/' . $r->type . '/' . $r->itemid, $records);
        sort($result);
        return array_values($result);
    }

    /**
     * Approve rules.
     *
     * @param rules $cohort
     * @param ruleset $ruleset
     * @return rules
     */
    private function approve(rules $cohort, ruleset $ruleset): rules {
        $cohort->set_pending_ruleset($ruleset);
        $cohort->approve_draft(sha1($cohort->get_rules_record()->pendingrulesjson));
        /** @var rules $cohort */
        $cohort = base::fetch($cohort->get_id());
        return $cohort;
    }

    public function test_update(): void {
        global $DB;

        $this->setAdminUser();
        $cohort1 = $this->getDataGenerator()->create_cohort();
        $cohort2 = $this->getDataGenerator()->create_cohort();
        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();
        $cohort = rules::create((object)['contextid' => \core\context\system::instance()->id, 'name' => 'Rules']);
        $this->assertSame([], $this->get_references($cohort));

        $ruleset = new ruleset();
        $ruleset->add_rule(rule::KIND_INCLUDE, 'tool_mucohort:cohort', ['cohortids' => [(int)$cohort1->id, (int)$cohort2->id]]);
        $ruleset->add_rule(rule::KIND_INCLUDE, 'tool_mucohort:courseenrolment', ['courseids' => [(int)$course1->id], 'activeonly' => 1]);
        $ruleset->add_rule(rule::KIND_EXCLUDE, 'tool_mucohort:cohort', ['cohortid' => (int)$cohort1->id]);
        $ruleset->add_rule(rule::KIND_EXCLUDE, 'tool_mucohort:coursecompletion', ['courseid' => (int)$course2->id]);
        $ruleset->add_rule(rule::KIND_EXCLUDE, 'tool_mucohort:suspended', []);

        // Draft rules are not tracked.
        $cohort->set_pending_ruleset($ruleset);
        $this->assertSame([], $this->get_references($cohort));

        $cohort = $this->approve($cohort, $ruleset);
        $expected = [
            'core_cohort/cohort/' . $cohort1->id,
            'core_cohort/cohort/' . $cohort2->id,
            'core_course/course/' . $course1->id,
            'core_course/course/' . $course2->id,
        ];
        sort($expected);
        $this->assertSame($expected, $this->get_references($cohort));
        $this->assertSame([$cohort->get_id()], rule_reference::get_cohortids('core_cohort', 'cohort', (int)$cohort1->id));
        $this->assertSame([$cohort->get_id()], rule_reference::get_cohortids('core_course', 'course', (int)$course2->id));
        $this->assertSame([], rule_reference::get_cohortids('core_course', 'cohort', (int)$course2->id));

        // Unchanged references are kept, removed ones deleted.
        $kept = $DB->get_field('tool_mucohort_rule_ref', 'id', ['component' => 'core_cohort', 'itemid' => $cohort2->id]);
        $ruleset = new ruleset();
        $ruleset->add_rule(rule::KIND_INCLUDE, 'tool_mucohort:cohort', ['cohortids' => [(int)$cohort2->id]]);
        $cohort = $this->approve($cohort, $ruleset);
        $this->assertSame(['core_cohort/cohort/' . $cohort2->id], $this->get_references($cohort));
        $this->assertTrue($DB->record_exists('tool_mucohort_rule_ref', ['id' => $kept]));

        // Missing records stay referenced, unknown rule types and invalid JSON have no references.
        cohort_delete_cohort($cohort2);
        $cohort = base::fetch($cohort->get_id());
        $this->assertSame(['core_cohort/cohort/' . $cohort2->id], $this->get_references($cohort));
        $ruleset = new ruleset();
        $ruleset->add_rule(rule::KIND_INCLUDE, 'tool_mucohort:xyz', ['cohortids' => [(int)$cohort1->id]]);
        $DB->set_field('tool_mucohort_rules', 'rulesjson', $ruleset->to_json(), ['mucohortid' => $cohort->get_mucohort()->id]);
        rule_reference::update((int)$cohort->get_mucohort()->id);
        $this->assertSame([], $this->get_references($cohort));
        $ruleset = new ruleset();
        $ruleset->add_rule(rule::KIND_INCLUDE, 'tool_mucohort:cohort', ['cohortids' => [(int)$cohort1->id]]);
        $DB->set_field('tool_mucohort_rules', 'rulesjson', $ruleset->to_json(), ['mucohortid' => $cohort->get_mucohort()->id]);
        rule_reference::update((int)$cohort->get_mucohort()->id);
        $this->assertSame(['core_cohort/cohort/' . $cohort1->id], $this->get_references($cohort));
        $DB->set_field('tool_mucohort_rules', 'rulesjson', 'xyz', ['mucohortid' => $cohort->get_mucohort()->id]);
        rule_reference::update((int)$cohort->get_mucohort()->id);
        $this->assertSame([], $this->get_references($cohort));
    }

    public function test_delete(): void {
        global $DB;

        $this->setAdminUser();
        $other = $this->getDataGenerator()->create_cohort();
        $ruleset = new ruleset();
        $ruleset->add_rule(rule::KIND_INCLUDE, 'tool_mucohort:cohort', ['cohortids' => [(int)$other->id]]);

        // Conversion to other type.
        $cohort = rules::create((object)['contextid' => \core\context\system::instance()->id, 'name' => 'Rules 1']);
        $cohort = $this->approve($cohort, $ruleset);
        $this->assertCount(1, $this->get_references($cohort));
        conversion::convert($cohort, 'curated');
        $this->assertFalse($DB->record_exists('tool_mucohort_rule_ref', ['mucohortid' => $cohort->get_mucohort()->id]));

        // Deleted cohort.
        $cohort = rules::create((object)['contextid' => \core\context\system::instance()->id, 'name' => 'Rules 2']);
        $cohort = $this->approve($cohort, $ruleset);
        $this->assertCount(1, $this->get_references($cohort));
        $cohort->delete();
        $this->assertSame(0, $DB->count_records('tool_mucohort_rule_ref'));
    }

    public function test_rule_types(): void {
        $types = rules::create_rule_types((object)['id' => null, 'contextid' => 1], (object)['id' => null]);
        $expected = [
            'tool_mucohort:cohort' => ['cohortids', 'cohortid', 'core_cohort', 'cohort'],
            'tool_mucohort:coursecompletion' => ['courseids', 'courseid', 'core_course', 'course'],
            'tool_mucohort:courseenrolment' => ['courseids', 'courseid', 'core_course', 'course'],
            'tool_mucohort:programcompletion' => ['programids', 'programid', 'tool_muprog', 'program'],
            'tool_mucohort:certification' => ['certificationids', 'certificationid', 'tool_mucertify', 'certification'],
            'tool_mucohort:extdb' => ['queryid', 'queryid', 'tool_mulib', 'extdb_query'],
            'tool_mucohort:profilefield' => ['fieldid', 'fieldid', 'core_user', 'profilefield'],
        ];
        foreach ($expected as $type => [$includekey, $excludekey, $component, $reftype]) {
            foreach ([rule::KIND_INCLUDE => $includekey, rule::KIND_EXCLUDE => $excludekey] as $kind => $key) {
                $classname = $types->get_class($kind, $type);
                if (!$classname) {
                    // Optional plugins.
                    continue;
                }
                $instance = new $classname((object)['id' => null], (object)['id' => null]);
                $value = str_ends_with($key, 'ids') ? [7, 7, 'x', -1] : 7;
                $this->assertSame(
                    [['component' => $component, 'type' => $reftype, 'itemid' => 7]],
                    $instance->get_references([$key => $value]),
                    "$kind $type"
                );
                $this->assertSame([], $instance->get_references([]));
            }
        }
        $classname = $types->get_class(rule::KIND_INCLUDE, 'tool_mucohort:allusers');
        $this->assertSame([], (new $classname((object)['id' => null], (object)['id' => null]))->get_references([]));
    }
}
