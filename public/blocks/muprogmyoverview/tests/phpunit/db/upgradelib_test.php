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

namespace block_muprogmyoverview\phpunit\db;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\Group;

/**
 * Upgrade helpers tests.
 *
 * @package    block_muprogmyoverview
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversFunction('block_muprogmyoverview_upgrade_favourites')]
#[Group('MuTMS')]
final class upgradelib_test extends \advanced_testcase {
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/muprogmyoverview/db/upgradelib.php');
        parent::setUpBeforeClass();
    }

    public function test_block_muprogmyoverview_upgrade_favourites(): void {
        global $DB;
        $this->resetAfterTest();

        $syscontext = \context_system::instance();
        $catcontext = \context_coursecat::instance($this->getDataGenerator()->create_category()->id);
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();

        $base = ['component' => 'tool_muprog', 'itemtype' => 'programs', 'timecreated' => time(), 'timemodified' => time()];
        // Old favourite only.
        $DB->insert_record('favourite', $base + ['userid' => $user1->id, 'itemid' => 11, 'contextid' => $catcontext->id]);
        // Old favourite with a new duplicate.
        $DB->insert_record('favourite', $base + ['userid' => $user1->id, 'itemid' => 12, 'contextid' => $catcontext->id]);
        $DB->insert_record('favourite', $base + ['userid' => $user1->id, 'itemid' => 12, 'contextid' => $syscontext->id]);
        // New favourite only.
        $DB->insert_record('favourite', $base + ['userid' => $user2->id, 'itemid' => 11, 'contextid' => $syscontext->id]);
        // Unrelated favourite.
        $other = $DB->insert_record('favourite', ['component' => 'core_course', 'itemtype' => 'courses', 'itemid' => 11,
            'contextid' => $catcontext->id, 'userid' => $user1->id] + $base);

        block_muprogmyoverview_upgrade_favourites();

        $favourites = $DB->get_records('favourite', ['component' => 'tool_muprog', 'itemtype' => 'programs'], 'userid, itemid');
        $this->assertCount(3, $favourites);
        $result = [];
        foreach ($favourites as $favourite) {
            $this->assertSame((string)$syscontext->id, (string)$favourite->contextid);
            $result[] = [$favourite->userid, $favourite->itemid];
        }
        $this->assertEquals([[$user1->id, 11], [$user1->id, 12], [$user2->id, 11]], $result);
        $this->assertSame((string)$catcontext->id, (string)$DB->get_field('favourite', 'contextid', ['id' => $other]));
    }
}
