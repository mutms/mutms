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

namespace tool_mureport\phpunit\mureport\writer;

use tool_mureport\mureport\export_value;
use tool_mureport\mureport\writer;
use tool_mureport\mureport\writer\csv;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * CSV writer tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(csv::class)]
#[CoversClass(writer::class)]
#[Group('MuTMS')]
final class csv_test extends \advanced_testcase {
    public function test_write(): void {
        $writer = writer::create('csv', new \DateTimeZone('Europe/Prague'));
        $this->assertInstanceOf(csv::class, $writer);
        $this->assertSame('csv', $writer->get_extension());
        $this->assertSame('text/csv', $writer->get_mimetype());
        $this->assertFalse($writer->supports_sheets());

        $file = make_request_directory() . '/test.csv';
        $writer->open($file);
        $writer->start_sheet('Ignored');
        $writer->write_row([export_value::text('Name'), export_value::text('Value')], true);
        $writer->write_row([export_value::text('text'), export_value::text('Žluťoučký "kůň", úpěl')]);
        $writer->write_row([export_value::text('formula'), export_value::text('=1+2')]);
        $writer->write_row([export_value::text('minus'), export_value::text('-1')]);
        $writer->write_row([export_value::text('empty'), export_value::empty()]);
        $writer->write_row([export_value::text('integer'), export_value::number(-12)]);
        $writer->write_row([export_value::text('float'), export_value::number(1.23456, 2)]);
        $writer->write_row([export_value::text('datetime'), export_value::datetime(1782900000)]);
        $writer->write_row([export_value::text('date'), export_value::date(1782900000)]);
        $writer->write_row([export_value::text('boolean'), export_value::boolean(true)]);
        $writer->write_row([export_value::text('duration'), export_value::duration(90061)]);
        $writer->write_row([export_value::text('percent'), export_value::percent(0.12345, 1)]);
        $writer->write_row([export_value::text('link'), export_value::link('https://example.com/?a=1', 'Example')]);
        $writer->write_row([export_value::text('list'), export_value::list(['a', 'b'])]);
        $writer->close();

        $expected = "\xEF\xBB\xBF" . 'Name,Value' . "\r\n"
            . 'text,"Žluťoučký ""kůň"", úpěl"' . "\r\n"
            . "formula,'=1+2\r\n"
            . "minus,'-1\r\n"
            . "empty,\r\n"
            . "integer,-12\r\n"
            . "float,1.23\r\n"
            . 'datetime,"2026-07-01 12:00"' . "\r\n"
            . "date,2026-07-01\r\n"
            . "boolean,Yes\r\n"
            . "duration,25:01:01\r\n"
            . "percent,12.3%\r\n"
            . "link,Example\r\n"
            . "list,\"a\nb\"\r\n";
        $this->assertSame($expected, file_get_contents($file));
    }
}
