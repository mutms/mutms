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
use tool_mureport\mureport\writer\pdf;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * PDF writer tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(pdf::class)]
#[CoversClass(writer::class)]
#[Group('MuTMS')]
final class pdf_test extends \advanced_testcase {
    /**
     * Returns number of pages of PDF file.
     *
     * @param string $content
     * @return int
     */
    private function count_pages(string $content): int {
        return preg_match_all('~/Type\s*/Page[^s]~', $content);
    }

    public function test_write(): void {
        $writer = writer::create('pdf', new \DateTimeZone('Europe/Prague'));
        $this->assertInstanceOf(pdf::class, $writer);
        $this->assertSame('pdf', $writer->get_extension());
        $this->assertSame('application/pdf', $writer->get_mimetype());
        $this->assertTrue($writer->supports_sheets());

        $file = make_request_directory() . '/test.pdf';
        $writer->open($file);
        $writer->start_sheet('Users');
        $writer->write_row([export_value::text('Name'), export_value::text('Value')], true);
        $writer->write_row([export_value::text('text'), export_value::text('Žluťoučký kůň <b>úpěl</b>')]);
        $writer->write_row([export_value::text('empty'), export_value::empty()]);
        $writer->write_row([export_value::text('float'), export_value::number(1.23456, 2)]);
        $writer->write_row([export_value::text('datetime'), export_value::datetime(1782900000)]);
        $writer->write_row([export_value::text('boolean'), export_value::boolean(true)]);
        $writer->write_row([export_value::text('duration'), export_value::duration(90061)]);
        $writer->write_row([export_value::text('percent'), export_value::percent(0.12345, 1)]);
        $writer->write_row([export_value::text('link'), export_value::link('https://example.com/?a=1', 'Example')]);
        $writer->write_row([export_value::text('script'), export_value::link('javascript:alert(1)', 'Script')]);
        $writer->write_row([export_value::text('list'), export_value::list(['a', 'b'])]);
        $writer->write_row([export_value::text('long'), export_value::text(str_repeat('Long text ', 2000))]);
        for ($i = 0; $i < 100; $i++) {
            $writer->write_row([export_value::text('row ' . $i), export_value::number($i)]);
        }
        $writer->start_sheet('Second');
        $writer->write_row([export_value::text('second')]);
        $writer->close();

        $content = file_get_contents($file);
        $this->assertStringStartsWith('%PDF-', $content);
        $this->assertStringContainsString('/URI (https://example.com/?a=1)', $content);
        $this->assertStringNotContainsString('javascript:', $content);
        $this->assertSame(6, $this->count_pages($content));
    }

    public function test_write_without_sheet(): void {
        $writer = writer::create('pdf');
        $file = make_request_directory() . '/test.pdf';
        $writer->open($file);
        $writer->close();
        $content = file_get_contents($file);
        $this->assertStringStartsWith('%PDF-', $content);
        $this->assertSame(1, $this->count_pages($content));
    }

    public function test_max_rows(): void {
        $writer = writer::create('pdf');
        $file = make_request_directory() . '/test.pdf';
        $writer->open($file);
        $writer->write_row([export_value::text('Name')], true);
        for ($i = 0; $i < pdf::MAX_ROWS; $i++) {
            $writer->write_row([export_value::text('row ' . $i)]);
        }
        try {
            $writer->write_row([export_value::text('too many')]);
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertSame('error_exportrowsformat', $ex->errorcode);
        }
    }
}
