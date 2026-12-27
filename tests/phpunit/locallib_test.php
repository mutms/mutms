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

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\Group;

/**
 * Interactive book locallib tests.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversFunction('mod_mubook_get_tagged_chapters')]
#[Group('MuTMS')]
final class locallib_test extends \advanced_testcase {
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/mubook/locallib.php');
        parent::setUpBeforeClass();
    }

    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_mod_mubook_get_tagged_chapters(): void {
        global $OUTPUT;

        /** @var \mod_mubook_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_mubook');

        $course = $this->getDataGenerator()->create_course();
        $mubook = $this->getDataGenerator()->create_module('mubook', ['course' => $course->id]);
        $generator->create_chapter(['mubookid' => $mubook->id, 'title' => 'Tagged chapter', 'tags' => ['Cats']]);
        $generator->create_chapter(['mubookid' => $mubook->id, 'title' => 'Other chapter', 'tags' => ['Dogs']]);

        $this->setAdminUser();
        $tag = \core_tag_tag::get_by_name(0, 'Cats', '*', MUST_EXIST);
        $result = mod_mubook_get_tagged_chapters($tag);
        $this->assertNotNull($result);
        $content = $result->export_for_template($OUTPUT)->content;
        $this->assertStringContainsString('Tagged chapter', $content);
        $this->assertStringNotContainsString('Other chapter', $content);

        $tag = \core_tag_tag::create_if_missing(\core_tag_collection::get_default(), ['Birds'])['birds'];
        $this->assertNull(mod_mubook_get_tagged_chapters($tag));
    }
}
