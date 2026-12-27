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

namespace tool_mutrain\phpunit\mutask;

use tool_mulib\mutask_manager;
use tool_mutrain\mutask\completions;
use tool_mutrain\mutask\credits;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Credits recalculation requests and tasks tests.
 *
 * @package    tool_mutrain
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(credits::class)]
#[CoversClass(completions::class)]
#[CoversClass(\tool_mutrain\local\area\base::class)]
#[CoversClass(\tool_mutrain\local\area\core_course_course::class)]
#[CoversClass(\tool_mutrain\local\area\tool_muprog_program::class)]
#[Group('MuTMS')]
final class credits_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->preventResetByRollback();
    }

    public function test_course_requests(): void {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/course/lib.php');

        /** @var \tool_mutrain_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mutrain');

        $category = $this->getDataGenerator()->create_custom_field_category(['component' => 'core_course', 'area' => 'course']);
        $field1 = $this->getDataGenerator()->create_custom_field(
            ['categoryid' => $category->get('id'), 'type' => 'mutrain', 'shortname' => 'field1']
        );
        $field2 = $this->getDataGenerator()->create_custom_field(
            ['categoryid' => $category->get('id'), 'type' => 'mutrain', 'shortname' => 'field2']
        );
        $course1 = $this->getDataGenerator()->create_course(['customfield_field1' => 10, 'enablecompletion' => 1]);
        $course2 = $this->getDataGenerator()->create_course(['customfield_field2' => 5, 'enablecompletion' => 1]);
        $course3 = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        foreach ([$course1, $course2] as $course) {
            $this->getDataGenerator()->enrol_user($user1->id, $course->id);
            $this->getDataGenerator()->enrol_user($user2->id, $course->id);
        }

        $framework1 = $generator->create_framework(['fields' => [$field1->get('id')]]);
        $framework2 = $generator->create_framework(['fields' => [$field1->get('id'), $field2->get('id')]]);
        $this->assertSame(
            ["$framework1->id/", "$framework2->id/"],
            array_values(array_unique($this->get_requests(credits::class)))
        );
        $this->dequeue();

        // Completions request credits of the user.
        (new \completion_completion(['course' => $course1->id, 'userid' => $user1->id]))->mark_complete();
        (new \completion_completion(['course' => $course2->id, 'userid' => $user1->id]))->mark_complete();
        (new \completion_completion(['course' => $course1->id, 'userid' => $user2->id]))->mark_complete();
        $this->assertSame(
            ["$framework1->id/$user1->id", "$framework2->id/$user1->id",
                "$framework1->id/$user2->id", "$framework2->id/$user2->id"],
            $this->get_requests(credits::class)
        );
        $this->assertSame([], $this->get_requests(completions::class));
        $this->dequeue();
        $this->assertSame(['10.00000', '10.00000'], $this->get_credits($framework1->id, [$user1->id, $user2->id]));
        $this->assertSame(['15.00000', '10.00000'], $this->get_credits($framework2->id, [$user1->id, $user2->id]));

        // Courses without training data are ignored.
        update_course((object)['id' => $course3->id, 'fullname' => 'Other course']);
        $this->assertSame([], $this->get_requests(completions::class));

        // Changed value of training field.
        update_course((object)['id' => $course1->id, 'customfield_field1' => 20]);
        $this->assertSame(['0/'], $this->get_requests(completions::class));
        $this->dequeue();
        $this->assertSame(['20.00000', '20.00000'], $this->get_credits($framework1->id, [$user1->id, $user2->id]));
        $this->assertSame(['25.00000', '20.00000'], $this->get_credits($framework2->id, [$user1->id, $user2->id]));

        // Course reset.
        $DB->delete_records('course_completions', ['course' => $course1->id, 'userid' => $user2->id]);
        \core\event\course_reset_ended::create([
            'context' => \context_course::instance($course1->id),
            'courseid' => $course1->id,
            'other' => ['reset_options' => []],
        ])->trigger();
        $this->assertSame(['0/'], $this->get_requests(completions::class));
        $this->dequeue();
        $this->assertSame(['20.00000', null], $this->get_credits($framework1->id, [$user1->id, $user2->id]));

        // Course deletion.
        delete_course($course2, false);
        $this->assertSame(["$framework2->id/"], $this->get_requests(credits::class));
        $this->dequeue();
        $this->assertSame(['20.00000', null], $this->get_credits($framework2->id, [$user1->id, $user2->id]));

        // Field deletion.
        \core_customfield\api::delete_field_configuration($field1);
        $this->assertSame(["$framework1->id/", "$framework2->id/"], $this->get_requests(credits::class));
        $this->dequeue();
        $this->assertSame(0, $DB->count_records('tool_mutrain_credit'));
    }

    public function test_program_requests(): void {
        global $DB;
        if (!\tool_mulib\local\mulib::is_muprog_available()) {
            $this->markTestSkipped('tool_muprog not installed');
        }
        /** @var \tool_mutrain_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mutrain');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $this->setAdminUser();

        $category = $this->getDataGenerator()->create_custom_field_category(['component' => 'tool_muprog', 'area' => 'program']);
        $field1 = $this->getDataGenerator()->create_custom_field(
            ['categoryid' => $category->get('id'), 'type' => 'mutrain', 'shortname' => 'field1']
        );
        $program1 = $programgenerator->create_program(['customfield_field1' => 10]);
        $program2 = $programgenerator->create_program();
        $user1 = $this->getDataGenerator()->create_user();
        $framework = $generator->create_framework(['fields' => [$field1->get('id')]]);
        $allocation = $programgenerator->create_program_allocation(['userid' => $user1->id, 'programid' => $program1->id]);
        $this->dequeue();

        $source = $DB->get_record('tool_muprog_source', ['id' => $allocation->sourceid], '*', MUST_EXIST);
        $allocation->timecompleted = time();
        $allocation = \tool_muprog\local\source\manual::allocation_update($allocation);
        $this->assertSame(["$framework->id/$user1->id"], $this->get_requests(credits::class));
        $this->dequeue();
        $this->assertSame(['10.00000'], $this->get_credits($framework->id, [$user1->id]));

        \tool_muprog\local\program::update_general((object)['id' => $program2->id, 'fullname' => 'Other program']);
        $this->assertSame([], $this->get_requests(completions::class));

        \tool_muprog\local\program::update_general((object)['id' => $program1->id, 'fullname' => 'Program with credits']);
        $this->assertSame(['0/'], $this->get_requests(completions::class));
        $this->dequeue();

        \tool_muprog\local\source\manual::allocation_delete($program1, $source, $allocation, true);
        $this->assertSame(["$framework->id/$user1->id"], $this->get_requests(credits::class));
        $this->dequeue();
        $this->assertSame([null], $this->get_credits($framework->id, [$user1->id]));
    }

    /**
     * Returns queued requests as "itemid/subitemid".
     *
     * @param string $classname
     * @return string[]
     */
    private function get_requests(string $classname): array {
        global $DB;
        $sql = "SELECT q.id, m.itemid, q.subitemid
                  FROM {tool_mulib_mutask_queue} q
                  JOIN {tool_mulib_mutask} m ON m.id = q.mutaskid
                 WHERE m.classname = :classname AND q.timedequeued IS NULL
              ORDER BY q.id ASC";
        $records = $DB->get_records_sql($sql, ['classname' => $classname]);
        return array_values(array_map(fn($r) => "$r->itemid/$r->subitemid", $records));
    }

    /**
     * Process all requests.
     */
    private function dequeue(): void {
        \core\di::get(mutask_manager::class)->dequeue(completions::class);
        \core\di::get(mutask_manager::class)->dequeue(credits::class);
        $this->assertSame([], $this->get_requests(completions::class));
        $this->assertSame([], $this->get_requests(credits::class));
    }

    /**
     * Returns credits of users.
     *
     * @param int $frameworkid
     * @param array $userids
     * @return array
     */
    private function get_credits(int $frameworkid, array $userids): array {
        global $DB;
        $result = [];
        foreach ($userids as $userid) {
            $params = ['frameworkid' => $frameworkid, 'userid' => $userid];
            $result[] = $DB->get_field('tool_mutrain_credit', 'credits', $params) ?: null;
        }
        return $result;
    }
}
