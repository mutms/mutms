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

namespace tool_muprog\phpunit\output\management;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Program management renderer tests.
 *
 * @package    tool_muprog
 * @copyright  2026 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_muprog\output\management\renderer::class)]
#[Group('MuTMS')]
final class renderer_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_render_content(): void {
        global $PAGE;

        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $course1 = $this->getDataGenerator()->create_course(['fullname' => 'Course 1']);
        $course2 = $this->getDataGenerator()->create_course(['fullname' => 'Course 2']);
        $course3 = $this->getDataGenerator()->create_course(['fullname' => 'Secret course']);

        $program1 = $generator->create_program();
        $item1 = $generator->create_program_item(['programid' => $program1->id, 'courseid' => $course1->id]);
        $generator->create_program_item(['programid' => $program1->id, 'courseid' => $course2->id]);
        $program2 = $generator->create_program();
        $item2 = $generator->create_program_item(['programid' => $program2->id, 'courseid' => $course3->id]);

        $this->setAdminUser();
        $PAGE->set_url(new \core\url('/admin/tool/muprog/management/program_content.php', ['id' => $program1->id]));
        $PAGE->set_context(\context_system::instance());
        /** @var \tool_muprog\output\management\renderer $renderer */
        $renderer = $PAGE->get_renderer('tool_muprog', 'management');

        $html = $renderer->render_content($program1->id, null);
        $this->assertStringContainsString('Course 1', $html);
        $this->assertStringNotContainsString('movehere', $html);

        $html = $renderer->render_content($program1->id, $item1->get_id());
        $this->assertStringContainsString('movehere', $html);

        $html = $renderer->render_content($program1->id, $item2->get_id());
        $this->assertStringNotContainsString('Secret course', $html);
        $this->assertStringNotContainsString('movehere', $html);
    }
}
