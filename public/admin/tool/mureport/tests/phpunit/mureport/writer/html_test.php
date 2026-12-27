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
use tool_mureport\mureport\writer\html;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * HTML writer tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(html::class)]
#[Group('MuTMS')]
final class html_test extends \advanced_testcase {
    public function test_write(): void {
        $writer = writer::create('html', new \DateTimeZone('Europe/Prague'));
        $this->assertInstanceOf(html::class, $writer);
        $this->assertSame('html', $writer->get_extension());
        $this->assertSame('text/html', $writer->get_mimetype());
        $this->assertTrue($writer->supports_sheets());

        $file = make_request_directory() . '/test.html';
        $writer->open($file);
        $writer->start_sheet('Users <b>&</b>');
        $writer->write_row([export_value::text('Name'), export_value::text('<i>Value</i>')], true);
        $writer->write_row([export_value::text('text'), export_value::text('Žluťoučký "kůň" <script>alert(1)</script>')]);
        $writer->write_row([export_value::text('control'), export_value::text("a\x00b\x1Bc")]);
        $writer->write_row([export_value::text('invalid'), export_value::text("a\xC3b")]);
        $writer->write_row([export_value::text('empty'), export_value::empty()]);
        $writer->write_row([export_value::text('integer'), export_value::number(-12)]);
        $writer->write_row([export_value::text('float'), export_value::number(1.23456, 2)]);
        $writer->write_row([export_value::text('datetime'), export_value::datetime(1782900000)]);
        $writer->write_row([export_value::text('date'), export_value::date(1782900000)]);
        $writer->write_row([export_value::text('boolean'), export_value::boolean(true)]);
        $writer->write_row([export_value::text('duration'), export_value::duration(90061)]);
        $writer->write_row([export_value::text('percent'), export_value::percent(0.12345, 1)]);
        $writer->write_row([export_value::text('link'), export_value::link('https://example.com/?a=1&b="2"', 'Ex<am>ple')]);
        $writer->write_row([export_value::text('script'), export_value::link('javascript:alert(1)', 'Script')]);
        $writer->write_row([export_value::text('data'), export_value::link('data:text/html,<b>x</b>', 'Data')]);
        $writer->write_row([export_value::text('relative'), export_value::link('/user/profile.php?id=2', 'Relative')]);
        $writer->write_row([export_value::text('spaced'), export_value::link(" java\tscript:alert(1)", 'Spaced')]);
        $writer->write_row([export_value::text('list'), export_value::list(['a<b', 'c'])]);
        $writer->start_sheet('');
        $writer->write_row([export_value::text('second')]);
        $writer->close();

        $html = file_get_contents($file);
        $this->assertStringStartsWith("<!DOCTYPE html>\n<html lang=\"en\">", $html);
        $this->assertStringContainsString(
            "<meta http-equiv=\"Content-Security-Policy\" content=\"default-src 'none'; style-src 'unsafe-inline'\">",
            $html
        );
        $this->assertStringContainsString('<title>Users &lt;b&gt;&amp;&lt;/b&gt;</title>', $html);
        $this->assertStringContainsString('<h1>Users &lt;b&gt;&amp;&lt;/b&gt;</h1>', $html);
        $this->assertStringContainsString(
            '<thead><tr><th scope="col">Name</th><th scope="col">&lt;i&gt;Value&lt;/i&gt;</th></tr></thead>',
            $html
        );
        $this->assertStringContainsString(
            '<td>Žluťoučký &quot;kůň&quot; &lt;script&gt;alert(1)&lt;/script&gt;</td>',
            $html
        );
        $this->assertStringContainsString('<td>control</td><td>abc</td>', $html);
        $this->assertStringContainsString("<td>invalid</td><td>a\u{FFFD}b</td>", $html);
        $this->assertStringContainsString('<td>empty</td><td></td>', $html);
        $this->assertStringContainsString('<td class="number">-12</td>', $html);
        $this->assertStringContainsString('<td class="number">1.23</td>', $html);
        $this->assertStringContainsString('<td>datetime</td><td>1/07/26, 12:00</td>', $html);
        $this->assertStringContainsString('<td>date</td><td>1 July 2026</td>', $html);
        $this->assertStringContainsString('<td>boolean</td><td>Yes</td>', $html);
        $this->assertStringContainsString('<td class="number">25:01:01</td>', $html);
        $this->assertStringContainsString('<td class="number">12.3%</td>', $html);
        $this->assertStringContainsString(
            '<td><a href="https://example.com/?a=1&amp;b=&quot;2&quot;" rel="noopener noreferrer">Ex&lt;am&gt;ple</a></td>',
            $html
        );
        $this->assertStringContainsString('<td>script</td><td>Script</td>', $html);
        $this->assertStringContainsString('<td>data</td><td>Data</td>', $html);
        $this->assertStringContainsString('<td>relative</td><td>Relative</td>', $html);
        $this->assertStringContainsString('<td>spaced</td><td>Spaced</td>', $html);
        $this->assertStringContainsString('<td>a&lt;b<br>c</td>', $html);
        $this->assertStringContainsString("</tbody>\n</table>\n<h1>Sheet</h1>\n<table>\n<tbody>\n<tr><td>second</td></tr>", $html);
        $this->assertStringEndsWith("</tbody>\n</table>\n</body>\n</html>\n", $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_write_without_sheet(): void {
        $writer = writer::create('html');
        $file = make_request_directory() . '/test.html';
        $writer->open($file);
        $writer->close();
        $html = file_get_contents($file);
        $this->assertStringContainsString('<title>Sheet</title>', $html);
        $this->assertStringEndsWith("<body>\n</body>\n</html>\n", $html);
    }
}
