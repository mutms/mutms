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
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\mureport\util;

use tool_mureport\mureport\util\saved_filters;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Saved filters tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(saved_filters::class)]
#[Group('MuTMS')]
final class saved_filters_test extends \advanced_testcase {
    public function test_save_list_rename_delete(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $report = test_fixture_users::make_instance();
        $report->require_access();

        $this->assertTrue(saved_filters::can_save());
        $this->assertSame([], saved_filters::get_list($report));

        $id = saved_filters::save($report, null, ' Prague <b>staff</b> ', [
            'auser:city' => ['value' => 'Prague'],
            'auser:suspended' => ['value' => '0'],
            'auser:unknown' => ['value' => 'x'],
            'auser:email' => ['nonsense' => 1],
        ]);
        $list = saved_filters::get_list($report);
        $this->assertCount(1, $list);
        $this->assertSame($id, $list[0]['id']);
        $this->assertSame('Prague staff', $list[0]['name']);
        $this->assertEquals((object)['auser:city' => ['value' => 'Prague'], 'auser:suspended' => ['value' => 0]], $list[0]['filters']);
        $this->assertSame([], $list[0]['problems']);
        $this->assertTrue($list[0]['own']);

        saved_filters::save($report, null, 'All', []);
        $this->assertSame(['All', 'Prague staff'], array_column(saved_filters::get_list($report), 'name'));

        saved_filters::rename($report, $id, 'Prague & Brno');
        $list = array_column(saved_filters::get_list($report), null, 'id');
        $this->assertSame('Prague &#38; Brno', $list[$id]['name']);
        $this->assertSame(2, (int)$DB->get_field('tool_mureport_saved_filter', 'revision', ['id' => $id]));

        saved_filters::save($report, $id, 'Brno', ['auser:city' => ['value' => 'Brno']]);
        $list = array_column(saved_filters::get_list($report), null, 'id');
        $this->assertEquals((object)['auser:city' => ['value' => 'Brno']], $list[$id]['filters']);

        $json = '{"auser:city":{"value":"Brno"},"auser:gone":{"value":1}}';
        $DB->set_field('tool_mureport_saved_filter', 'filtersjson', $json, ['id' => $id]);
        $list = array_column(saved_filters::get_list($report), null, 'id');
        $this->assertSame(['auser:gone'], $list[$id]['problems']);
        $DB->set_field('tool_mureport_saved_filter', 'filtersjson', 'broken', ['id' => $id]);
        $list = array_column(saved_filters::get_list($report), null, 'id');
        $this->assertSame([''], $list[$id]['problems']);

        saved_filters::delete($report, $id);
        $this->assertSame(['All'], array_column(saved_filters::get_list($report), 'name'));
    }

    public function test_other_users(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $report = test_fixture_users::make_instance();
        $report->require_access();
        $id = saved_filters::save($report, null, 'Mine', []);

        $admin2 = $this->getDataGenerator()->create_user();
        set_config('siteadmins', get_config('core', 'siteadmins') . ',' . $admin2->id);
        $this->setUser($admin2);
        $report = test_fixture_users::make_instance();
        $report->require_access();
        $this->assertSame([], saved_filters::get_list($report));
        $callbacks = [
            fn() => saved_filters::delete($report, $id),
            fn() => saved_filters::rename($report, $id, 'X'),
            fn() => saved_filters::save($report, $id, 'X', []),
        ];
        foreach ($callbacks as $callback) {
            try {
                $callback();
                $this->fail('Exception expected');
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertInstanceOf(\core\exception\invalid_parameter_exception::class, $ex);
            }
        }
        try {
            saved_filters::save($report, null, '  ', []);
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\invalid_parameter_exception::class, $ex);
        }
    }
}
