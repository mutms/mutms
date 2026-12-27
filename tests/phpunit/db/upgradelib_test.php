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

namespace tool_muprog\phpunit\db;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\Group;

/**
 * Upgrade helpers tests.
 *
 * @package    tool_muprog
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversFunction('tool_muprog_upgrade_purge_orphaned_data')]
#[Group('MuTMS')]
final class upgradelib_test extends \advanced_testcase {
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/admin/tool/muprog/db/upgradelib.php');
        parent::setUpBeforeClass();
    }

    public function test_tool_muprog_upgrade_purge_orphaned_data(): void {
        global $DB;
        $this->resetAfterTest();

        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');
        /** @var \core_customfield_generator $cfgenerator */
        $cfgenerator = $this->getDataGenerator()->get_plugin_generator('core_customfield');

        $acategory = $cfgenerator->create_category(['component' => 'tool_muprog', 'area' => 'allocation']);
        $afield = $cfgenerator->create_field(['categoryid' => $acategory->get('id'), 'shortname' => 'af', 'type' => 'text']);
        $fieldid = $afield->get('id');
        $syscontext = \context_system::instance();

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $program1 = $generator->create_program(['sources' => ['manual' => []]]);
        $item1 = $generator->create_program_item(['programid' => $program1->id, 'type' => 'attendance']);
        $allocation1 = $generator->create_program_allocation(['programid' => $program1->id, 'userid' => $user1->id]);
        $cfgenerator->add_instance_data($afield, $allocation1->id, 'valid');

        // Data left behind before the fixes.
        $orphanid = $DB->insert_record('customfield_data', [
            'fieldid' => $fieldid, 'instanceid' => $allocation1->id + 100, 'value' => 'orphan', 'charvalue' => 'orphan',
            'valueformat' => 0, 'timecreated' => time(), 'timemodified' => time(), 'contextid' => $syscontext->id,
        ]);
        $DB->insert_record('tool_muprog_attendance', ['itemid' => $item1->get_id(), 'userid' => $user1->id, 'status' => 1]);
        $DB->insert_record('tool_muprog_attendance', ['itemid' => $item1->get_id(), 'userid' => $user2->id, 'status' => 1]);
        $DB->set_field('user', 'deleted', 1, ['id' => $user2->id]);
        $DB->insert_record('tool_muprog_attendance', ['itemid' => $item1->get_id(), 'userid' => $user2->id + 100, 'status' => 1]);

        tool_muprog_upgrade_purge_orphaned_data();

        $this->assertFalse($DB->record_exists('customfield_data', ['id' => $orphanid]));
        $this->assertTrue($DB->record_exists('customfield_data', ['fieldid' => $fieldid, 'instanceid' => $allocation1->id]));
        $this->assertSame([(string)$user1->id], array_values($DB->get_fieldset_select('tool_muprog_attendance', 'userid', '1=1')));
    }
}
