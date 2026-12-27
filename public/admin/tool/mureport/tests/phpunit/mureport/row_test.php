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

namespace tool_mureport\phpunit\mureport;

use tool_mureport\mureport\row;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Report row tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(row::class)]
#[CoversClass(\tool_mureport\mureport\cell::class)]
#[Group('MuTMS')]
final class row_test extends \advanced_testcase {
    public function test_row(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $user = $this->getDataGenerator()->create_user();
        $report = \tool_mureport\mureport\system_report\test_fixture_users::make_instance();

        $row = new row(
            $report,
            '5',
            [
                'auser:email' => (object)['email' => 'a@example.com', 'suspended' => '1'],
                'auser:city' => (object)['city' => null],
            ],
            ['auser' => $user->id]
        );
        $this->assertSame('5', $row->get_key());
        $this->assertSame(['auser:email', 'auser:city'], $row->get_column_ids());
        $this->assertTrue($row->has_column('auser:email'));
        $this->assertFalse($row->has_column('auser:lastname'));
        $this->assertSame('a@example.com', $row->get_value('auser:email'));
        $this->assertNull($row->get_value('auser:city'));
        $this->assertEquals((object)['email' => 'a@example.com', 'suspended' => '1'], $row->get_fields('auser:email'));

        $this->assertSame($user->id, $row->get_entity_key('auser'));
        $this->assertSame(\context_user::instance($user->id), $row->get_context('auser'));

        $row2 = new row($report, '6', [], ['auser' => null]);
        $this->assertNull($row2->get_entity_key('auser'));
        $this->assertNull($row2->get_context('auser'));
        $row3 = new row($report, '7', [], ['auser' => '-10']);
        $this->assertNull($row3->get_context('auser'));

        $cell = $row->get_cell('auser:email');
        $this->assertSame($cell, $row->get_cell('auser:email'));
        $this->assertSame($row, $cell->get_row());
        $this->assertSame('auser:email', $cell->get_column()->get_id());
        $this->assertSame('a@example.com', $cell->get_value());
        $this->assertEquals((object)['email' => 'a@example.com', 'suspended' => '1'], $cell->get_fields());

        $fields = $row->get_fields('auser:email');
        $fields->email = 'changed';
        $this->assertSame('a@example.com', $row->get_value('auser:email'));

        try {
            $row->get_fields('auser:lastname');
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
        try {
            $row->get_entity_key('tenant');
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
    }
}
