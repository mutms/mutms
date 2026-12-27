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

namespace tool_mucertify\phpunit\db;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\Group;

/**
 * Upgrade helpers tests.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversFunction('tool_mucertify_upgrade_purge_orphaned_data')]
#[Group('MuTMS')]
final class upgradelib_test extends \advanced_testcase {
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/admin/tool/mucertify/db/upgradelib.php');
        parent::setUpBeforeClass();
    }

    public function test_tool_mucertify_upgrade_purge_orphaned_data(): void {
        global $DB;
        $this->resetAfterTest();

        /** @var \tool_mucertify_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mucertify');
        /** @var \tool_muprog_generator $programgenerator */
        $programgenerator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        /** @var \core_customfield_generator $cfgenerator */
        $cfgenerator = $this->getDataGenerator()->get_plugin_generator('core_customfield');

        $acategory = $cfgenerator->create_category(['component' => 'tool_mucertify', 'area' => 'assignment']);
        $afield = $cfgenerator->create_field(['categoryid' => $acategory->get('id'), 'shortname' => 'af', 'type' => 'text']);
        $fieldid = $afield->get('id');

        $program1 = $programgenerator->create_program();
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $certification1 = $generator->create_certification(['sources' => ['manual' => [], 'approval' => []], 'programid1' => $program1->id]);
        $source1 = $DB->get_record('tool_mucertify_source', ['type' => 'manual', 'certificationid' => $certification1->id], '*', MUST_EXIST);
        $source2 = $DB->get_record('tool_mucertify_source', ['type' => 'approval', 'certificationid' => $certification1->id], '*', MUST_EXIST);
        \tool_mucertify\local\source\manual::assign_users($certification1->id, $source1->id, [$user1->id, $user2->id]);
        $assignment1 = $DB->get_record('tool_mucertify_assignment', ['certificationid' => $certification1->id, 'userid' => $user1->id]);
        $assignment2 = $DB->get_record('tool_mucertify_assignment', ['certificationid' => $certification1->id, 'userid' => $user2->id]);
        $cfgenerator->add_instance_data($afield, $assignment1->id, 'a1');
        $cfgenerator->add_instance_data($afield, $assignment2->id, 'a2');
        foreach ([$user1, $user2] as $user) {
            $DB->insert_record('tool_mucertify_request', ['sourceid' => $source2->id, 'userid' => $user->id,
                'timerequested' => time(), 'datajson' => '[]']);
        }
        $this->assertCount(2, $DB->get_records('tool_mucertify_period', ['certificationid' => $certification1->id]));

        // Deleted user data left behind before the fixes.
        $DB->set_field('user', 'deleted', 1, ['id' => $user2->id]);

        tool_mucertify_upgrade_purge_orphaned_data();

        $this->assertSame([(string)$user1->id], array_values($DB->get_fieldset_select('tool_mucertify_assignment', 'userid', '1=1')));
        $this->assertSame([(string)$user1->id], array_values($DB->get_fieldset_select('tool_mucertify_period', 'userid', '1=1')));
        $this->assertSame([(string)$user1->id], array_values($DB->get_fieldset_select('tool_mucertify_request', 'userid', '1=1')));
        $this->assertTrue($DB->record_exists('customfield_data', ['fieldid' => $fieldid, 'instanceid' => $assignment1->id]));
        $this->assertFalse($DB->record_exists('customfield_data', ['fieldid' => $fieldid, 'instanceid' => $assignment2->id]));
    }
}
