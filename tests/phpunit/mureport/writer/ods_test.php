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
use tool_mureport\mureport\writer\ods;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use ZipArchive;

/**
 * ODS writer tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(ods::class)]
#[CoversClass(writer::class)]
#[Group('MuTMS')]
final class ods_test extends \advanced_testcase {
    /** @var string office namespace */
    private const NS_OFFICE = 'urn:oasis:names:tc:opendocument:xmlns:office:1.0';
    /** @var string table namespace */
    private const NS_TABLE = 'urn:oasis:names:tc:opendocument:xmlns:table:1.0';
    /** @var string style namespace */
    private const NS_STYLE = 'urn:oasis:names:tc:opendocument:xmlns:style:1.0';

    /**
     * Returns parsed XML part of the file.
     *
     * @param ZipArchive $zip
     * @param string $name
     * @return \SimpleXMLElement
     */
    private function get_xml(ZipArchive $zip, string $name): \SimpleXMLElement {
        $content = $zip->getFromName($name);
        $this->assertNotFalse($content, $name);
        $xml = simplexml_load_string($content);
        $this->assertNotFalse($xml, $name);
        return $xml;
    }

    public function test_write(): void {
        $writer = writer::create('ods', new \DateTimeZone('Europe/Prague'));
        $this->assertInstanceOf(ods::class, $writer);
        $this->assertSame('ods', $writer->get_extension());
        $this->assertTrue($writer->supports_sheets());

        $file = make_request_directory() . '/test.ods';
        $writer->open($file);
        $writer->start_sheet('Users');
        $writer->write_row([export_value::text('Name'), export_value::text('Value')], true);
        $writer->write_row([export_value::text('text'), export_value::text("Žluťoučký <kůň> &  \x01úpěl\tend")]);
        $writer->write_row([export_value::text('empty'), export_value::empty()]);
        $writer->write_row([export_value::text('integer'), export_value::number(-12)]);
        $writer->write_row([export_value::text('float'), export_value::number(1.23456, 2)]);
        $writer->write_row([export_value::text('datetime'), export_value::datetime(1782900000)]);
        $writer->write_row([export_value::text('date'), export_value::date(1782900000)]);
        $writer->write_row([export_value::text('boolean'), export_value::boolean(false)]);
        $writer->write_row([export_value::text('duration'), export_value::duration(90061)]);
        $writer->write_row([export_value::text('percent'), export_value::percent(0.12345, 1)]);
        $writer->write_row([export_value::text('link'), export_value::link('https://example.com/?a=1&b=2', 'Example')]);
        $writer->write_row([export_value::text('list'), export_value::list(['a', 'b'])]);
        $writer->start_sheet('Users');
        $writer->start_sheet('Second');
        $writer->write_row([export_value::text('second')]);
        $writer->close();

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file));
        $this->assertSame('mimetype', $zip->getNameIndex(0));
        $this->assertSame(ZipArchive::CM_STORE, $zip->statIndex(0)['comp_method']);
        $this->assertSame('application/vnd.oasis.opendocument.spreadsheet', $zip->getFromName('mimetype'));
        $this->get_xml($zip, 'META-INF/manifest.xml');
        $styles = $this->get_xml($zip, 'styles.xml');
        $stylenames = [];
        foreach ($styles->children(self::NS_OFFICE)->styles->children(self::NS_STYLE)->style as $style) {
            $stylenames[] = (string)$style->attributes(self::NS_STYLE)['name'];
        }

        $content = $this->get_xml($zip, 'content.xml');
        $tables = $content->children(self::NS_OFFICE)->body->spreadsheet->children(self::NS_TABLE)->table;
        $names = [];
        foreach ($tables as $table) {
            $names[] = (string)$table->attributes(self::NS_TABLE)['name'];
        }
        $this->assertSame(['Users', 'Users (2)', 'Second'], $names);

        $cells = [];
        foreach ($tables[0]->children(self::NS_TABLE)->{'table-row'} as $row) {
            $rowcells = [];
            foreach ($row->children(self::NS_TABLE)->{'table-cell'} as $cell) {
                $attributes = [];
                foreach ($cell->attributes(self::NS_OFFICE) as $name => $value) {
                    $attributes[$name] = (string)$value;
                }
                $style = (string)$cell->attributes(self::NS_TABLE)['style-name'];
                if ($style !== '') {
                    $this->assertContains($style, $stylenames);
                    $attributes['style'] = $style;
                }
                $rowcells[] = $attributes;
            }
            $cells[] = $rowcells[1] ?? [];
        }
        $this->assertSame(['value-type' => 'string', 'style' => 'ce-general-bold'], $cells[0]);
        $this->assertSame(['value-type' => 'string'], $cells[1]);
        $this->assertSame([], $cells[2]);
        $this->assertSame(['value-type' => 'float', 'value' => '-12'], $cells[3]);
        $this->assertSame(['value-type' => 'float', 'value' => '1.23456', 'style' => 'ce-N2'], $cells[4]);
        $this->assertSame(['value-type' => 'date', 'date-value' => '2026-07-01T12:00:00', 'style' => 'ce-DT'], $cells[5]);
        $this->assertSame(['value-type' => 'date', 'date-value' => '2026-07-01', 'style' => 'ce-D'], $cells[6]);
        $this->assertSame(['value-type' => 'boolean', 'boolean-value' => 'false'], $cells[7]);
        $this->assertSame(['value-type' => 'time', 'time-value' => 'PT25H01M01S', 'style' => 'ce-T'], $cells[8]);
        $this->assertSame(['value-type' => 'percentage', 'value' => '0.12345', 'style' => 'ce-P1'], $cells[9]);

        $xml = $zip->getFromName('content.xml');
        $text = '<text:p>Žluťoučký &lt;kůň&gt; &amp; <text:s text:c="1"/>úpěl<text:tab/>end</text:p>';
        $this->assertStringContainsString($text, $xml);
        $link = '<text:a xlink:type="simple" xlink:href="https://example.com/?a=1&amp;b=2">Example</text:a>';
        $this->assertStringContainsString($link, $xml);
        $this->assertStringContainsString('<text:p>a</text:p><text:p>b</text:p>', $xml);
        $zip->close();
    }
}
