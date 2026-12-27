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

namespace tool_mureport\phpunit\mureport\formatter;

use tool_mureport\mureport\formatter;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\column;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\row;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Formatter tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(formatter::class)]
#[CoversClass(formatter\text::class)]
#[CoversClass(formatter\integer::class)]
#[CoversClass(formatter\boolean::class)]
#[CoversClass(formatter\timestamp::class)]
#[CoversClass(formatter\enumeration::class)]
#[CoversClass(formatter\callback::class)]
#[CoversClass(column::class)]
#[CoversClass(export_value::class)]
#[Group('MuTMS')]
final class formatter_test extends \advanced_testcase {
    /**
     * Export value with the column formatter.
     *
     * @param column $column
     * @param mixed $value
     * @return export_value
     */
    private function format(column $column, mixed $value): export_value {
        $row = new row(test_fixture_users::make_instance(), '1', [], []);
        $fields = (object)[array_key_first($column->get_fields()) => $value];
        return $column->get_formatter()->export(new cell($row, $column, $fields, $value));
    }

    /**
     * Display HTML of value with the column formatter.
     *
     * @param column $column
     * @param mixed $value
     * @return string
     */
    private function display(column $column, mixed $value): string {
        $row = new row(test_fixture_users::make_instance(), '1', [], []);
        $fields = (object)[array_key_first($column->get_fields()) => $value];
        return $column->get_formatter()->display(new cell($row, $column, $fields, $value));
    }

    public function test_export_value(): void {
        $this->assertSame(export_value::TYPE_EMPTY, export_value::empty()->type);
        $this->assertNull(export_value::empty()->value);
        $this->assertSame('abc', export_value::text('abc')->value);
        $value = export_value::number(1.5, 2);
        $this->assertSame([export_value::TYPE_NUMBER, 1.5, 2], [$value->type, $value->value, $value->decimals]);
        $this->assertSame(export_value::TYPE_DATETIME, export_value::datetime(10)->type);
        $this->assertSame(export_value::TYPE_DATE, export_value::date(10)->type);
        $this->assertTrue(export_value::boolean(true)->value);
        $this->assertSame(60, export_value::duration(60)->value);
        $this->assertSame(0.25, export_value::percent(0.25)->value);
        $value = export_value::link(new \core\url('/user/profile.php', ['id' => 2]), 'Admin');
        $this->assertSame(['Admin', 'https://www.example.com/moodle/user/profile.php?id=2'], [$value->value, $value->url]);
        $this->assertSame(['1', 'b'], export_value::list([3 => 1, 5 => 'b'])->value);
        $this->assertSame('Café & "x"', export_value::text_from_html('<b>Caf&eacute;</b> &amp; &#34;x&#34;')->value);
    }

    public function test_type_formatters(): void {
        $column = (new column('auser', 'city', 'City', column::TYPE_TEXT))->add_field('city', 'auser.city');
        $this->assertSame(['text'], array_keys($column->get_formatters()));
        $this->assertEquals(export_value::text('Prague'), $this->format($column, 'Prague'));
        $this->assertSame('a &#38; b &#60;i&#62;', $this->display($column, 'a & b <i>'));
        $this->assertEquals(export_value::text('a & b <i>'), $this->format($column, 'a & b <i>'));
        $this->assertEquals(export_value::text('0'), $this->format($column, '0'));
        $this->assertEquals(export_value::empty(), $this->format($column, null));

        $column = (new column('auser', 'count', 'Count', column::TYPE_INTEGER))->add_field('count', 'auser.id');
        $this->assertEquals(export_value::number(12), $this->format($column, '12'));
        $this->assertSame('1234', $this->display($column, '1234'));
        $this->assertEquals(export_value::empty(), $this->format($column, null));

        $column = (new column('auser', 'credits', 'Credits', column::TYPE_DECIMAL))->add_field('credits', 'auser.credits');
        $this->assertSame(['decimal'], array_keys($column->get_formatters()));
        $this->assertSame('12.5', $this->display($column, '12.50000'));
        $this->assertSame('1234.33', $this->display($column, '1234.33333'));
        $this->assertSame('0', $this->display($column, '0.00000'));
        $this->assertSame('', $this->display($column, null));
        $this->assertEquals(export_value::number(12.5), $this->format($column, '12.50000'));
        $this->assertEquals(export_value::number(1234.33), $this->format($column, '1234.33333'));
        $this->assertEquals(export_value::empty(), $this->format($column, null));
        $column->add_formatter('decimal', new formatter\decimal(1, false));
        $this->assertSame('12.0', $this->display($column, '12.00000'));
        $this->assertEquals(export_value::number(12.0, 1), $this->format($column, '12.00000'));

        $column = (new column('auser', 'suspended', 'Suspended', column::TYPE_BOOLEAN))->add_field('suspended', 'auser.suspended');
        $this->assertEquals(export_value::boolean(true), $this->format($column, '1'));
        $this->assertSame('Yes', $this->display($column, '1'));
        $this->assertEquals(export_value::boolean(false), $this->format($column, '0'));
        $this->assertEquals(export_value::empty(), $this->format($column, null));

        $column = (new column('auser', 'lastaccess', 'Last access', column::TYPE_TIMESTAMP))->add_field('lastaccess', 'auser.lastaccess');
        $this->assertSame(['datetime', 'date'], array_keys($column->get_formatters()));
        $this->assertEquals(export_value::datetime(100), $this->format($column, '100'));
        $this->assertEquals(export_value::empty(), $this->format($column, '0'));
        $this->assertSame('', $this->display($column, '0'));
        $column->set_default_formatter('date');
        $this->assertEquals(export_value::date(100), $this->format($column, '100'));
        $column->add_formatter('ago', fn(cell $cell) => 'ago');
        $column->set_default_formatter('ago');
        $this->assertEquals(export_value::datetime(100), $this->format($column, '100'));
        $this->assertSame('ago', $this->display($column, '100'));

        $column = (new column('auser', 'auth', 'Auth', column::TYPE_ENUMERATION))->add_field('auth', 'auser.auth')
            ->set_options(fn() => ['manual' => 'Manual accounts']);
        $this->assertEquals(export_value::text('Manual accounts'), $this->format($column, 'manual'));
        $this->assertSame('Manual accounts', $this->display($column, 'manual'));
        $this->assertSame('Manual accounts', $column->get_option_label('manual'));
        $column->set_options(fn() => ['rd' => 'R&amp;D <b>', 'x' => 'A & B']);
        $this->assertSame('R&#38;D &#60;b&#62;', $this->display($column, 'rd'));
        $this->assertEquals(export_value::text('R&D <b>'), $this->format($column, 'rd'));
        $this->assertSame('A &#38; B', $this->display($column, 'x'));
        $this->assertEquals(export_value::text('A & B'), $this->format($column, 'x'));
        $this->assertEquals(export_value::text('<new>'), $this->format($column, '<new>'));
        $this->assertEquals(export_value::text('other'), $this->format($column, 'other'));
        $this->assertEquals(export_value::empty(), $this->format($column, null));
    }

    public function test_column_formatters(): void {
        $column = (new column('auser', 'fullname', 'Full name', column::TYPE_TEXT))->add_field('id', 'auser.id')
            ->add_formatter('name', fn(cell $cell) => '<b>x</b>')
            ->set_default_formatter('name');
        $this->assertSame('<b>x</b>', $this->display($column, '5'));
        $this->assertEquals(export_value::text('5'), $this->format($column, '5'));

        $column->add_formatter('name', fn(cell $cell) => '<b>x</b>', fn(cell $cell) => export_value::text('Name ' . $cell->get_value()));
        $this->assertEquals(export_value::text('Name 5'), $this->format($column, '5'));
        $this->assertSame(['text', 'name'], array_keys($column->get_formatters()));

        try {
            $column->add_formatter('x', new formatter\text(), fn(cell $cell) => export_value::empty());
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
        try {
            $column->set_default_formatter('unknown');
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
    }
}
