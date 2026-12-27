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

namespace tool_mureport\mureport\writer;

use core\exception\moodle_exception;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\writer;
use ZipArchive;

/**
 * Office Open XML spreadsheet writer (Excel).
 *
 * Sheet XML is written row by row into temporary files with inline strings,
 * styles and the package are written when closing.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class xlsx extends writer {
    /** @var int maximum number of rows in one sheet */
    public const MAX_ROWS = 1048576;
    /** @var int maximum number of characters in one cell */
    public const MAX_TEXT = 32767;
    /** @var int maximum number of hyperlinks in one sheet, more links are written as text */
    public const MAX_LINKS = 65530;

    /** @var string spreadsheet namespace */
    private const NS_MAIN = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    /** @var string relationships namespace */
    private const NS_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
    /** @var string package relationships namespace */
    private const NS_PACKAGE_REL = 'http://schemas.openxmlformats.org/package/2006/relationships';
    /** @var string XML declaration */
    private const XML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";

    /** @var string|null target file */
    private ?string $filepath = null;
    /** @var string|null directory with temporary files */
    private ?string $tempdir = null;
    /** @var array[] finished sheets: name, file, links file, rels file, link count */
    private array $sheets = [];
    /** @var array|null current sheet */
    private ?array $sheet = null;
    /** @var string[] custom number formats: format code => id */
    private array $numfmts = [];
    /** @var array cell styles: key => [index, numFmtId, fontId, wrap] */
    private array $styles = ['0-0-0' => [0, 0, 0, false]];

    #[\Override]
    public static function get_name(): string {
        return get_string('export_xlsx', 'tool_mureport');
    }

    #[\Override]
    public function get_extension(): string {
        return 'xlsx';
    }

    #[\Override]
    public function get_mimetype(): string {
        return 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    }

    #[\Override]
    public function supports_sheets(): bool {
        return true;
    }

    #[\Override]
    public function open(string $filepath): void {
        $this->filepath = $filepath;
        $this->tempdir = make_request_directory();
    }

    #[\Override]
    public function start_sheet(string $name): void {
        $this->finish_sheet();
        $index = count($this->sheets) + 1;
        $this->sheet = [
            'name' => self::get_unique_sheet_name($name, array_column($this->sheets, 'name')),
            'file' => "$this->tempdir/sheet$index.xml",
            'links' => "$this->tempdir/links$index.xml",
            'rels' => "$this->tempdir/rels$index.xml",
            'handle' => null,
            'linkhandle' => null,
            'relhandle' => null,
            'linkcount' => 0,
            'row' => 0,
        ];
    }

    #[\Override]
    public function write_row(array $values, bool $heading = false): void {
        if (!$this->sheet) {
            $this->start_sheet(get_string('export_sheet', 'tool_mureport'));
        }
        if (!$this->sheet['handle']) {
            $this->start_sheet_xml(array_values($values), $heading);
        }
        if ($this->sheet['row'] >= self::MAX_ROWS) {
            throw new moodle_exception('error_exportrows', 'tool_mureport', '', self::MAX_ROWS);
        }
        $row = ++$this->sheet['row'];
        $xml = '<row r="' . $row . '">';
        $column = 0;
        foreach ($values as $value) {
            $column++;
            $xml .= $this->get_cell_xml(self::get_column_letters($column) . $row, $value, $heading);
        }
        $xml .= "</row>\n";
        fwrite($this->sheet['handle'], $xml);
    }

    #[\Override]
    public function close(): void {
        if (!$this->sheet && !$this->sheets) {
            $this->start_sheet(get_string('export_sheet', 'tool_mureport'));
        }
        $this->finish_sheet();

        $zip = new ZipArchive();
        if ($zip->open($this->filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new moodle_exception('error_exportfile', 'tool_mureport');
        }
        $zip->addFromString('[Content_Types].xml', $this->get_content_types_xml());
        $zip->addFromString('_rels/.rels', self::XML . '<Relationships xmlns="' . self::NS_PACKAGE_REL . '">'
            . '<Relationship Id="rId1" Type="' . self::NS_REL . '/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/workbook.xml', $this->get_workbook_xml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->get_workbook_rels_xml());
        $zip->addFromString('xl/styles.xml', $this->get_styles_xml());
        foreach ($this->sheets as $i => $sheet) {
            $index = $i + 1;
            $zip->addFile($sheet['file'], "xl/worksheets/sheet$index.xml");
            if ($sheet['linkcount']) {
                $zip->addFile($sheet['rels'], "xl/worksheets/_rels/sheet$index.xml.rels");
            }
        }
        $zip->close();
        $this->sheets = [];
    }

    /**
     * Write start of sheet XML, column widths come from headings.
     *
     * @param export_value[] $values first row
     * @param bool $heading
     */
    private function start_sheet_xml(array $values, bool $heading): void {
        $this->sheet['handle'] = fopen($this->sheet['file'], 'wb');
        $selected = $this->sheets ? '' : ' tabSelected="1"';
        $xml = self::XML . '<worksheet xmlns="' . self::NS_MAIN . '" xmlns:r="' . self::NS_REL . '">';
        $xml .= '<sheetViews><sheetView workbookViewId="0"' . $selected . '>';
        if ($heading) {
            $xml .= '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
                . '<selection pane="bottomLeft"/>';
        }
        $xml .= '</sheetView></sheetViews>';
        if ($heading && $values) {
            $xml .= '<cols>';
            foreach ($values as $i => $value) {
                $length = \core_text::strlen(is_array($value->value) ? '' : (string)$value->value);
                $width = min(60, max(12, $length + 4));
                $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $width . '" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }
        $xml .= "<sheetData>\n";
        fwrite($this->sheet['handle'], $xml);
    }

    /**
     * Finish current sheet.
     */
    private function finish_sheet(): void {
        if (!$this->sheet) {
            return;
        }
        if (!$this->sheet['handle']) {
            $this->start_sheet_xml([], false);
        }
        fwrite($this->sheet['handle'], '</sheetData>');
        if ($this->sheet['linkcount']) {
            fclose($this->sheet['linkhandle']);
            fclose($this->sheet['relhandle']);
            fwrite($this->sheet['handle'], '<hyperlinks>');
            $links = fopen($this->sheet['links'], 'rb');
            stream_copy_to_stream($links, $this->sheet['handle']);
            fclose($links);
            fwrite($this->sheet['handle'], '</hyperlinks>');
            file_put_contents($this->sheet['rels'], '</Relationships>', FILE_APPEND);
        }
        fwrite($this->sheet['handle'], '</worksheet>');
        fclose($this->sheet['handle']);
        unset($this->sheet['handle'], $this->sheet['linkhandle'], $this->sheet['relhandle']);
        $this->sheets[] = $this->sheet;
        $this->sheet = null;
    }

    /**
     * Returns cell XML.
     *
     * @param string $ref cell reference
     * @param export_value $value
     * @param bool $heading
     * @return string
     */
    private function get_cell_xml(string $ref, export_value $value, bool $heading): string {
        $font = $heading ? 1 : 0;
        switch ($value->type) {
            case export_value::TYPE_EMPTY:
                return '';
            case export_value::TYPE_NUMBER:
                $format = $value->decimals > 0 ? '0.' . str_repeat('0', $value->decimals) : null;
                return $this->get_number_xml($ref, $value->value, $this->get_style($format, $font));
            case export_value::TYPE_DATETIME:
            case export_value::TYPE_DATE:
                $time = $this->get_local_time($value->value);
                $serial = ($value->value + $time->getOffset()) / 86400 + 25569;
                if ($serial < 1) {
                    return $this->get_text_xml($ref, $time->format('Y-m-d H:i'), $this->get_style(null, $font));
                }
                if ($value->type === export_value::TYPE_DATE) {
                    return $this->get_number_xml($ref, floor($serial), $this->get_style('yyyy-mm-dd', $font));
                }
                return $this->get_number_xml($ref, $serial, $this->get_style('yyyy-mm-dd hh:mm', $font));
            case export_value::TYPE_BOOLEAN:
                return '<c r="' . $ref . '" s="' . $this->get_style(null, $font) . '" t="b"><v>'
                    . ($value->value ? '1' : '0') . '</v></c>';
            case export_value::TYPE_DURATION:
                return $this->get_number_xml($ref, $value->value / 86400, $this->get_style('[h]:mm:ss', $font));
            case export_value::TYPE_PERCENT:
                $format = $value->decimals > 0 ? '0.' . str_repeat('0', $value->decimals) . '%' : '0%';
                return $this->get_number_xml($ref, $value->value, $this->get_style($format, $font));
            case export_value::TYPE_LIST:
                return $this->get_text_xml($ref, implode("\n", $value->value), $this->get_style(null, $font, true));
            case export_value::TYPE_LINK:
                if ($value->url !== null && $value->url !== '' && $this->sheet['linkcount'] < self::MAX_LINKS) {
                    $this->add_link($ref, $value->url);
                    return $this->get_text_xml($ref, (string)$value->value, $this->get_style(null, 2));
                }
                return $this->get_text_xml($ref, (string)$value->value, $this->get_style(null, $font));
            default:
                return $this->get_text_xml($ref, (string)$value->value, $this->get_style(null, $font));
        }
    }

    /**
     * Returns XML of number cell.
     *
     * @param string $ref
     * @param int|float $number
     * @param int $style
     * @return string
     */
    private function get_number_xml(string $ref, int|float $number, int $style): string {
        return '<c r="' . $ref . '" s="' . $style . '"><v>' . self::format_number($number) . '</v></c>';
    }

    /**
     * Returns XML of inline string cell.
     *
     * @param string $ref
     * @param string $text
     * @param int $style
     * @return string
     */
    private function get_text_xml(string $ref, string $text, int $style): string {
        if ($text === '') {
            return '';
        }
        if (\core_text::strlen($text) > self::MAX_TEXT) {
            $text = \core_text::substr($text, 0, self::MAX_TEXT);
        }
        return '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
            . self::clean_xml_text($text) . '</t></is></c>';
    }

    /**
     * Add hyperlink of a cell.
     *
     * @param string $ref
     * @param string $url
     */
    private function add_link(string $ref, string $url): void {
        if (!$this->sheet['linkcount']) {
            $this->sheet['linkhandle'] = fopen($this->sheet['links'], 'wb');
            $this->sheet['relhandle'] = fopen($this->sheet['rels'], 'wb');
            fwrite($this->sheet['relhandle'], self::XML . '<Relationships xmlns="' . self::NS_PACKAGE_REL . '">');
        }
        $id = 'rId' . (++$this->sheet['linkcount']);
        fwrite($this->sheet['linkhandle'], '<hyperlink ref="' . $ref . '" r:id="' . $id . '"/>');
        fwrite($this->sheet['relhandle'], '<Relationship Id="' . $id . '" Type="' . self::NS_REL . '/hyperlink" Target="'
            . self::clean_xml_text($url) . '" TargetMode="External"/>');
    }

    /**
     * Returns index of cell style.
     *
     * @param string|null $format number format code, null means general
     * @param int $font 0 normal, 1 bold, 2 hyperlink
     * @param bool $wrap
     * @return int
     */
    private function get_style(?string $format, int $font, bool $wrap = false): int {
        $numfmt = 0;
        if ($format !== null) {
            if (!isset($this->numfmts[$format])) {
                $this->numfmts[$format] = 164 + count($this->numfmts);
            }
            $numfmt = $this->numfmts[$format];
        }
        $key = $numfmt . '-' . $font . '-' . (int)$wrap;
        if (!isset($this->styles[$key])) {
            $this->styles[$key] = [count($this->styles), $numfmt, $font, $wrap];
        }
        return $this->styles[$key][0];
    }

    /**
     * Returns column letters.
     *
     * @param int $column 1 for A
     * @return string
     */
    private static function get_column_letters(int $column): string {
        $letters = '';
        while ($column > 0) {
            $mod = ($column - 1) % 26;
            $letters = chr(65 + $mod) . $letters;
            $column = intdiv($column - $mod - 1, 26);
        }
        return $letters;
    }

    /**
     * Returns content types XML.
     *
     * @return string
     */
    private function get_content_types_xml(): string {
        $xml = self::XML . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml"'
            . ' ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml"'
            . ' ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        foreach (array_keys($this->sheets) as $i) {
            $xml .= '<Override PartName="/xl/worksheets/sheet' . ($i + 1) . '.xml"'
                . ' ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return $xml . '</Types>';
    }

    /**
     * Returns workbook XML.
     *
     * @return string
     */
    private function get_workbook_xml(): string {
        $xml = self::XML . '<workbook xmlns="' . self::NS_MAIN . '" xmlns:r="' . self::NS_REL . '">'
            . '<bookViews><workbookView/></bookViews><sheets>';
        foreach ($this->sheets as $i => $sheet) {
            $xml .= '<sheet name="' . self::clean_xml_text($sheet['name']) . '" sheetId="' . ($i + 1)
                . '" r:id="rId' . ($i + 1) . '"/>';
        }
        return $xml . '</sheets></workbook>';
    }

    /**
     * Returns workbook relationships XML.
     *
     * @return string
     */
    private function get_workbook_rels_xml(): string {
        $xml = self::XML . '<Relationships xmlns="' . self::NS_PACKAGE_REL . '">';
        foreach (array_keys($this->sheets) as $i) {
            $xml .= '<Relationship Id="rId' . ($i + 1) . '" Type="' . self::NS_REL . '/worksheet"'
                . ' Target="worksheets/sheet' . ($i + 1) . '.xml"/>';
        }
        $xml .= '<Relationship Id="rId' . (count($this->sheets) + 1) . '" Type="' . self::NS_REL . '/styles"'
            . ' Target="styles.xml"/>';
        return $xml . '</Relationships>';
    }

    /**
     * Returns styles XML.
     *
     * @return string
     */
    private function get_styles_xml(): string {
        $xml = self::XML . '<styleSheet xmlns="' . self::NS_MAIN . '">';
        if ($this->numfmts) {
            $xml .= '<numFmts count="' . count($this->numfmts) . '">';
            foreach ($this->numfmts as $code => $id) {
                $xml .= '<numFmt numFmtId="' . $id . '" formatCode="' . self::clean_xml_text($code) . '"/>';
            }
            $xml .= '</numFmts>';
        }
        $xml .= '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><u/><sz val="11"/><color rgb="FF0563C1"/><name val="Calibri"/><family val="2"/></font>'
            . '</fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="' . count($this->styles) . '">';
        foreach ($this->styles as [, $numfmt, $font, $wrap]) {
            $xml .= '<xf numFmtId="' . $numfmt . '" fontId="' . $font . '" fillId="0" borderId="0" xfId="0"'
                . ($numfmt ? ' applyNumberFormat="1"' : '') . ($font ? ' applyFont="1"' : '');
            $xml .= $wrap ? ' applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>' : '/>';
        }
        return $xml . '</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }
}
