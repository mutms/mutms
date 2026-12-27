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

namespace tool_muprog\phpunit\muform\autocomplete;

use tool_muprog\muform\autocomplete\notification_import_frominstance;
use tool_mulib\local\mulib;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * External API for form import program notification
 *
 * @package    tool_muprog
 * @copyright  2024 Open LMS (https://www.openlms.net/)
 * @author     Farhan Karmali
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_muprog\muform\autocomplete\notification_import_frominstance::class)]
#[Group('MuTMS')]
final class notification_import_frominstance_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_source(): void {
        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $syscontext = \context_system::instance();
        $category1 = $this->getDataGenerator()->create_category([]);
        $catcontext1 = \context_coursecat::instance($category1->id);

        $program1 = $generator->create_program([
            'fullname' => 'Hokus',
            'idnumber' => 'p1',
            'description' => 'some desc 1',
            'descriptionformat' => \FORMAT_MARKDOWN,
            'archived' => 0,
            'contextid' => $syscontext->id,
            'sources' => ['manual' => []],
        ]);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program1->id]);
        $generator->create_program_notification(['notificationtype' => 'endsoon', 'programid' => $program1->id]);

        $program2 = $generator->create_program([
            'fullname' => 'Pokus',
            'idnumber' => 'p2',
            'description' => '<b>some desc 2</b>',
            'descriptionformat' => \FORMAT_HTML,
            'archived' => 0,
            'contextid' => $catcontext1->id,
            'sources' => ['manual' => [], 'cohort' => []],
        ]);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program2->id]);
        $program3 = $generator->create_program([
            'fullname' => 'Prog3',
            'idnumber' => 'p3',
            'archived' => 1,
            'contextid' => $syscontext->id,
            'sources' => ['manual' => []],
        ]);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program3->id]);
        $program4 = $generator->create_program([
            'fullname' => 'Prog4',
            'idnumber' => 'p4',
            'archived' => 0,
            'contextid' => $syscontext->id,
            'sources' => ['manual' => []],
        ]);

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();
        $user4 = $this->getDataGenerator()->create_user();

        $editroleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muprog:edit', CAP_ALLOW, $editroleid, $syscontext);
        $cloneroleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muprog:clone', CAP_ALLOW, $cloneroleid, $syscontext);

        role_assign($editroleid, $user1->id, $syscontext->id);
        role_assign($cloneroleid, $user1->id, $syscontext->id);
        $this->setUser($user1);
        $source = new notification_import_frominstance($program1->id);
        $this->assertSame([(int)$program1->id], $source->get_args());
        $this->assertSame([(string)$program2->id => 'Pokus', (string)$program3->id => 'Prog3'], $source->search('', 50, []));
        $this->assertSame([(string)$program3->id => 'Prog3'], $source->search('Prog3', 50, []));
        $this->assertNull($source->search('', 1, []));
        $value = (string)$program2->id;
        $this->assertSame('Pokus', $source->labels([$value])[$value] ?? null);
        $value = (string)$program1->id;
        $this->assertNull($source->labels([$value])[$value] ?? null);
        $this->assertNull($source->labels(['999999'])['999999'] ?? null);
        $this->assertTrue(\tool_muprog\local\notification_manager::validate_import_frominstance($program1->id, $program2->id));
        $this->assertFalse(\tool_muprog\local\notification_manager::validate_import_frominstance($program1->id, $program1->id));
        $this->assertFalse(\tool_muprog\local\notification_manager::validate_import_frominstance($program1->id, 0));

        role_assign($editroleid, $user2->id, $syscontext->id);
        role_assign($cloneroleid, $user2->id, $catcontext1->id);
        $this->setUser($user2);
        $source = new notification_import_frominstance($program1->id);
        $this->assertSame([(string)$program2->id => 'Pokus'], $source->search('', 50, []));
        $value = (string)$program3->id;
        $this->assertNull($source->labels([$value])[$value] ?? null);
        $this->assertFalse(\tool_muprog\local\notification_manager::validate_import_frominstance($program1->id, $program3->id));

        $this->setUser($user3);
        $this->expectException(\core\exception\required_capability_exception::class);
        new notification_import_frominstance($program1->id);
    }

    public function test_labels_tenant(): void {
        if (!mulib::is_mutenancy_available()) {
            $this->markTestSkipped('tenant support not available');
        }

        \tool_mutenancy\local\tenancy::activate();

        /** @var \tool_mutenancy_generator $tenantgenerator */
        $tenantgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mutenancy');
        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $tenant1 = $tenantgenerator->create_tenant();
        $tenant1catcontext = \context_coursecat::instance($tenant1->categoryid);
        $tenant2 = $tenantgenerator->create_tenant();
        $tenant2catcontext = \context_coursecat::instance($tenant2->categoryid);

        $program0 = $generator->create_program(['fullname' => 'prg0']);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program0->id]);
        $program1 = $generator->create_program(['fullname' => 'prg1', 'contextid' => $tenant1catcontext->id]);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program1->id]);
        $program2 = $generator->create_program(['fullname' => 'prg2', 'contextid' => $tenant2catcontext->id]);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program2->id]);
        $program3 = $generator->create_program(['fullname' => 'prg3', 'contextid' => $tenant1catcontext->id]);
        $generator->create_program_notification(['notificationtype' => 'allocation', 'programid' => $program3->id]);

        $this->setAdminUser();

        $source = new notification_import_frominstance((int)$program0->id);
        $value = (string)$program2->id;
        $this->assertSame('prg2', $source->labels([$value])[$value] ?? null);

        $source = new notification_import_frominstance((int)$program1->id);
        $this->assertSame([(string)$program0->id => 'prg0', (string)$program3->id => 'prg3'], $source->search('', 50, []));
        $value = (string)$program0->id;
        $this->assertSame('prg0', $source->labels([$value])[$value] ?? null);
        $value = (string)$program3->id;
        $this->assertSame('prg3', $source->labels([$value])[$value] ?? null);
        $value = (string)$program2->id;
        $this->assertNull($source->labels([$value])[$value] ?? null);
        $this->assertFalse(\tool_muprog\local\notification_manager::validate_import_frominstance($program1->id, $program2->id));
    }
}
