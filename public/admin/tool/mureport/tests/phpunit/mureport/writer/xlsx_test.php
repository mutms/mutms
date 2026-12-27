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
use tool_mureport\mureport\writer\xlsx;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use ZipArchive;

/**
 * XLSX writer tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(xlsx::class)]
#[CoversClass(writer::class)]
#[Group('MuTMS')]
final class xlsx_test extends \advanced_testcase {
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
        $writer = writer::create('xlsx', new \DateTimeZone('Europe/Prague'));
        $this->assertInstanceOf(xlsx::class, $writer);
        $this->assertSame('xlsx', $writer->get_extension());
        $this->assertTrue($writer->supports_sheets());

        $file = make_request_directory() . '/test.xlsx';
        $writer->open($file);
        $writer->start_sheet('Users: [all]');
        $writer->write_row([export_value::text('Name'), export_value::text('Value')], true);
        $writer->write_row([export_value::text('text'), export_value::text("Žluťoučký <kůň> & \x01úpěl")]);
        $writer->write_row([export_value::text('formula'), export_value::text('=1+2')]);
        $writer->write_row([export_value::text('empty'), export_value::empty()]);
        $writer->write_row([export_value::text('integer'), export_value::number(-12)]);
        $writer->write_row([export_value::text('float'), export_value::number(1.23456, 2)]);
        $writer->write_row([export_value::text('datetime'), export_value::datetime(1782900000)]);
        $writer->write_row([export_value::text('date'), export_value::date(1782900000)]);
        $writer->write_row([export_value::text('boolean'), export_value::boolean(true)]);
        $writer->write_row([export_value::text('duration'), export_value::duration(90061)]);
        $writer->write_row([export_value::text('percent'), export_value::percent(0.12345, 1)]);
        $writer->write_row([export_value::text('link'), export_value::link('https://example.com/?a=1&b=2', 'Example')]);
        $writer->write_row([export_value::text('list'), export_value::list(['a', 'b'])]);
        $writer->start_sheet('Users: [all]');
        $writer->write_row([export_value::text('second')]);
        $writer->start_sheet('Empty');
        $writer->close();

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file));
        $types = $this->get_xml($zip, '[Content_Types].xml');
        $this->assertCount(5, $types->Override);
        $this->get_xml($zip, '_rels/.rels');
        $this->get_xml($zip, 'xl/_rels/workbook.xml.rels');

        $workbook = $this->get_xml($zip, 'xl/workbook.xml');
        $names = [];
        foreach ($workbook->sheets->sheet as $sheet) {
            $names[] = (string)$sheet['name'];
        }
        $this->assertSame(['Users   all', 'Users   all (2)', 'Empty'], $names);

        $styles = $this->get_xml($zip, 'xl/styles.xml');
        $formats = [];
        foreach ($styles->numFmts->numFmt as $numfmt) {
            $formats[(int)$numfmt['numFmtId']] = (string)$numfmt['formatCode'];
        }
        $xfs = [];
        foreach ($styles->cellXfs->xf as $xf) {
            $xfs[] = $xf;
        }

        $sheet = $this->get_xml($zip, 'xl/worksheets/sheet1.xml');
        $this->assertSame('frozen', (string)$sheet->sheetViews->sheetView->pane['state']);
        $cells = [];
        foreach ($sheet->sheetData->row as $row) {
            foreach ($row->c as $c) {
                $style = $xfs[(int)$c['s']];
                $cells[(string)$c['r']] = [
                    'type' => (string)$c['t'],
                    'value' => isset($c->is) ? (string)$c->is->t : (string)$c->v,
                    'format' => $formats[(int)$style['numFmtId']] ?? null,
                    'font' => (int)$style['fontId'],
                ];
            }
        }
        $this->assertSame(['type' => 'inlineStr', 'value' => 'Name', 'format' => null, 'font' => 1], $cells['A1']);
        $this->assertSame('Žluťoučký <kůň> & úpěl', $cells['B2']['value']);
        $this->assertSame(['type' => 'inlineStr', 'value' => '=1+2', 'format' => null, 'font' => 0], $cells['B3']);
        $this->assertArrayNotHasKey('B4', $cells);
        $this->assertSame(['type' => '', 'value' => '-12', 'format' => null, 'font' => 0], $cells['B5']);
        $this->assertSame(['type' => '', 'value' => '1.23456', 'format' => '0.00', 'font' => 0], $cells['B6']);
        $this->assertSame('yyyy-mm-dd hh:mm', $cells['B7']['format']);
        $this->assertEqualsWithDelta(46204.5, (float)$cells['B7']['value'], 0.000001);
        $this->assertSame(['type' => '', 'value' => '46204', 'format' => 'yyyy-mm-dd', 'font' => 0], $cells['B8']);
        $this->assertSame(['type' => 'b', 'value' => '1', 'format' => null, 'font' => 0], $cells['B9']);
        $this->assertSame('[h]:mm:ss', $cells['B10']['format']);
        $this->assertEqualsWithDelta(90061 / 86400, (float)$cells['B10']['value'], 0.000001);
        $this->assertSame(['type' => '', 'value' => '0.12345', 'format' => '0.0%', 'font' => 0], $cells['B11']);
        $this->assertSame(['type' => 'inlineStr', 'value' => 'Example', 'format' => null, 'font' => 2], $cells['B12']);
        $this->assertSame("a\nb", $cells['B13']['value']);

        $this->assertSame('B12', (string)$sheet->hyperlinks->hyperlink['ref']);
        $namespace = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $rid = (string)$sheet->hyperlinks->hyperlink->attributes($namespace)['id'];
        $rels = $this->get_xml($zip, 'xl/worksheets/_rels/sheet1.xml.rels');
        $this->assertSame($rid, (string)$rels->Relationship['Id']);
        $this->assertSame('https://example.com/?a=1&b=2', (string)$rels->Relationship['Target']);
        $this->assertSame('External', (string)$rels->Relationship['TargetMode']);

        $sheet = $this->get_xml($zip, 'xl/worksheets/sheet2.xml');
        $this->assertSame('second', (string)$sheet->sheetData->row->c->is->t);
        $this->assertFalse(isset($sheet->sheetViews->sheetView->pane));
        $this->assertFalse($zip->getFromName('xl/worksheets/_rels/sheet2.xml.rels'));
        $sheet = $this->get_xml($zip, 'xl/worksheets/sheet3.xml');
        $this->assertCount(0, $sheet->sheetData->row);
        $zip->close();
    }

    public function test_empty(): void {
        $file = make_request_directory() . '/test.xlsx';
        $writer = writer::create('xlsx');
        $writer->open($file);
        $writer->close();

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file));
        $workbook = $this->get_xml($zip, 'xl/workbook.xml');
        $this->assertSame('Sheet', (string)$workbook->sheets->sheet['name']);
        $this->get_xml($zip, 'xl/worksheets/sheet1.xml');
        $zip->close();
    }
}
