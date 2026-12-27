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
// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace mod_mubook\phpunit;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Interactive book backup tests.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\backup_mubook_activity_task::class)]
#[Group('MuTMS')]
final class backup_test extends \advanced_testcase {
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/moodle2/backup_stepslib.php');
        require_once($CFG->dirroot . '/backup/moodle2/backup_activity_task.class.php');
        require_once($CFG->dirroot . '/mod/mubook/backup/moodle2/backup_mubook_activity_task.class.php');
        parent::setUpBeforeClass();
    }

    public function test_encode_content_links(): void {
        global $CFG;

        $content = "$CFG->wwwroot/mod/mubook/index.php?id=1 "
            . "$CFG->wwwroot/mod/mubook/view.php?id=2 "
            . "$CFG->wwwroot/mod/mubook/view.php?m=3 "
            . "$CFG->wwwroot/mod/mubook/viewchapter.php?id=4 "
            . "$CFG->wwwroot/mod/mubook/viewall.php?id=5 "
            . "$CFG->wwwroot/mod/mubook/viewall.php?m=6";

        $this->assertSame(
            '$@MUBOOKINDEX*1@$ $@MUBOOKVIEWBYID*2@$ $@MUBOOKVIEWBYM*3@$ '
                . '$@MUBOOKVIEWCHAPTERBYID*4@$ $@MUBOOKVIEWALLBYID*5@$ $@MUBOOKVIEWALLBYM*6@$',
            \backup_mubook_activity_task::encode_content_links($content)
        );
    }
}
