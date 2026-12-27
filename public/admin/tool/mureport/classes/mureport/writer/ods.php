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
 * OpenDocument spreadsheet writer.
 *
 * Content XML is written row by row into a temporary file, styles and the package are written when closing.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class ods extends writer {
    /** @var int maximum number of rows in one sheet */
    public const MAX_ROWS = 1048576;

    /** @var string mime type */
    private const MIMETYPE = 'application/vnd.oasis.opendocument.spreadsheet';
    /** @var string XML declaration */
    private const XML = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    /** @var string namespaces of document elements */
    private const NAMESPACES = 'xmlns:office="urn:oasis:names:tc:opendocument:xmlns:office:1.0"'
        . ' xmlns:style="urn:oasis:names:tc:opendocument:xmlns:style:1.0"'
        . ' xmlns:text="urn:oasis:names:tc:opendocument:xmlns:text:1.0"'
        . ' xmlns:table="urn:oasis:names:tc:opendocument:xmlns:table:1.0"'
        . ' xmlns:number="urn:oasis:names:tc:opendocument:xmlns:datastyle:1.0"'
        . ' xmlns:fo="urn:oasis:names:tc:opendocument:xmlns:xsl-fo-compatible:1.0"'
        . ' xmlns:xlink="http://www.w3.org/1999/xlink"'
        . ' office:version="1.2"';

    /** @var string|null target file */
    private ?string $filepath = null;
    /** @var string|null content XML file */
    private ?string $contentfile = null;
    /** @var resource|null content XML handle */
    private $handle = null;
    /** @var string[] names of sheets */
    private array $sheetnames = [];
    /** @var bool is table element open */
    private bool $tableopen = false;
    /** @var string|null name of started sheet without rows yet */
    private ?string $pendingsheet = null;
    /** @var int rows in current sheet */
    private int $rows = 0;
    /** @var array used cell styles: name => [data style name or null, bold, wrap] */
    private array $cellstyles = [];
    /** @var array used data styles: name => XML */
    private array $datastyles = [];

    #[\Override]
    public static function get_name(): string {
        return get_string('export_ods', 'tool_mureport');
    }

    #[\Override]
    public function get_extension(): string {
        return 'ods';
    }

    #[\Override]
    public function get_mimetype(): string {
        return self::MIMETYPE;
    }

    #[\Override]
    public function supports_sheets(): bool {
        return true;
    }

    #[\Override]
    public function open(string $filepath): void {
        $this->filepath = $filepath;
        $this->contentfile = make_request_directory() . '/content.xml';
        $this->handle = fopen($this->contentfile, 'wb');
        fwrite($this->handle, self::XML . '<office:document-content ' . self::NAMESPACES . '>'
            . '<office:automatic-styles><style:style style:name="co1" style:family="table-column">'
            . '<style:table-column-properties style:column-width="4cm"/></style:style></office:automatic-styles>'
            . "<office:body><office:spreadsheet>\n");
    }

    #[\Override]
    public function start_sheet(string $name): void {
        $this->finish_table();
        $this->pendingsheet = self::get_unique_sheet_name($name, $this->sheetnames);
        $this->sheetnames[] = $this->pendingsheet;
    }

    #[\Override]
    public function write_row(array $values, bool $heading = false): void {
        if (!$this->tableopen) {
            if ($this->pendingsheet === null) {
                $this->start_sheet(get_string('export_sheet', 'tool_mureport'));
            }
            $this->start_table(max(1, count($values)));
        }
        if ($this->rows >= self::MAX_ROWS) {
            throw new moodle_exception('error_exportrows', 'tool_mureport', '', self::MAX_ROWS);
        }
        $this->rows++;
        $xml = '<table:table-row>';
        foreach ($values as $value) {
            $xml .= $this->get_cell_xml($value, $heading);
        }
        fwrite($this->handle, $xml . "</table:table-row>\n");
    }

    #[\Override]
    public function close(): void {
        if (!$this->tableopen && $this->pendingsheet === null && !$this->sheetnames) {
            $this->start_sheet(get_string('export_sheet', 'tool_mureport'));
        }
        $this->finish_table();
        fwrite($this->handle, '</office:spreadsheet></office:body></office:document-content>');
        fclose($this->handle);
        $this->handle = null;

        $zip = new ZipArchive();
        if ($zip->open($this->filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new moodle_exception('error_exportfile', 'tool_mureport');
        }
        $zip->addFromString('mimetype', self::MIMETYPE);
        $zip->setCompressionName('mimetype', ZipArchive::CM_STORE);
        $zip->addFromString('META-INF/manifest.xml', self::XML
            . '<manifest:manifest xmlns:manifest="urn:oasis:names:tc:opendocument:xmlns:manifest:1.0" manifest:version="1.2">'
            . '<manifest:file-entry manifest:full-path="/" manifest:version="1.2" manifest:media-type="' . self::MIMETYPE . '"/>'
            . '<manifest:file-entry manifest:full-path="content.xml" manifest:media-type="text/xml"/>'
            . '<manifest:file-entry manifest:full-path="styles.xml" manifest:media-type="text/xml"/>'
            . '</manifest:manifest>');
        $zip->addFile($this->contentfile, 'content.xml');
        $zip->addFromString('styles.xml', $this->get_styles_xml());
        $zip->close();
    }

    /**
     * Start table of the pending sheet.
     *
     * @param int $columns
     */
    private function start_table(int $columns): void {
        if ($this->pendingsheet === null) {
            $this->pendingsheet = self::get_unique_sheet_name('', $this->sheetnames);
            $this->sheetnames[] = $this->pendingsheet;
        }
        fwrite($this->handle, '<table:table table:name="' . self::clean_xml_text($this->pendingsheet) . '">'
            . '<table:table-column table:style-name="co1" table:number-columns-repeated="' . $columns . '"/>' . "\n");
        $this->pendingsheet = null;
        $this->tableopen = true;
        $this->rows = 0;
    }

    /**
     * Finish current table, a started sheet without rows gets an empty table.
     */
    private function finish_table(): void {
        if (!$this->tableopen && $this->pendingsheet !== null) {
            $this->start_table(1);
        }
        if ($this->tableopen) {
            fwrite($this->handle, "</table:table>\n");
            $this->tableopen = false;
        }
    }

    /**
     * Returns cell XML.
     *
     * @param export_value $value
     * @param bool $heading
     * @return string
     */
    private function get_cell_xml(export_value $value, bool $heading): string {
        switch ($value->type) {
            case export_value::TYPE_EMPTY:
                return '<table:table-cell/>';
            case export_value::TYPE_NUMBER:
                $style = $value->decimals > 0 ? $this->get_number_style($value->decimals) : null;
                $attribute = 'office:value="' . self::format_number($value->value) . '"';
                return $this->get_value_xml('float', $attribute, $style, $heading);
            case export_value::TYPE_DATETIME:
            case export_value::TYPE_DATE:
                $time = $this->get_local_time($value->value);
                if ($value->type === export_value::TYPE_DATE) {
                    $attribute = 'office:date-value="' . $time->format('Y-m-d') . '"';
                    return $this->get_value_xml('date', $attribute, $this->get_date_style(false), $heading);
                }
                $attribute = 'office:date-value="' . $time->format('Y-m-d\TH:i:s') . '"';
                return $this->get_value_xml('date', $attribute, $this->get_date_style(true), $heading);
            case export_value::TYPE_BOOLEAN:
                $attribute = 'office:boolean-value="' . ($value->value ? 'true' : 'false') . '"';
                return $this->get_value_xml('boolean', $attribute, null, $heading);
            case export_value::TYPE_DURATION:
                $seconds = abs($value->value);
                $attribute = 'office:time-value="' . ($value->value < 0 ? '-' : '') . 'PT' . intdiv($seconds, 3600) . 'H'
                    . sprintf('%02d', intdiv($seconds % 3600, 60)) . 'M' . sprintf('%02d', $seconds % 60) . 'S"';
                return $this->get_value_xml('time', $attribute, $this->get_duration_style(), $heading);
            case export_value::TYPE_PERCENT:
                $attribute = 'office:value="' . self::format_number($value->value) . '"';
                return $this->get_value_xml('percentage', $attribute, $this->get_percent_style($value->decimals), $heading);
            case export_value::TYPE_LIST:
                $paragraphs = '';
                foreach ($value->value as $item) {
                    $paragraphs .= '<text:p>' . self::get_text_xml($item) . '</text:p>';
                }
                return '<table:table-cell' . $this->get_style_attribute(null, $heading, true)
                    . ' office:value-type="string">' . $paragraphs . '</table:table-cell>';
            case export_value::TYPE_LINK:
                $text = self::get_text_xml((string)$value->value);
                if ($value->url !== null && $value->url !== '') {
                    $text = '<text:a xlink:type="simple" xlink:href="' . self::clean_xml_text($value->url) . '">'
                        . $text . '</text:a>';
                }
                return '<table:table-cell' . $this->get_style_attribute(null, $heading)
                    . ' office:value-type="string"><text:p>' . $text . '</text:p></table:table-cell>';
            default:
                $paragraphs = '';
                foreach (explode("\n", str_replace(["\r\n", "\r"], "\n", (string)$value->value)) as $line) {
                    $paragraphs .= '<text:p>' . self::get_text_xml($line) . '</text:p>';
                }
                return '<table:table-cell' . $this->get_style_attribute(null, $heading)
                    . ' office:value-type="string">' . $paragraphs . '</table:table-cell>';
        }
    }

    /**
     * Returns XML of a cell with typed value.
     *
     * @param string $type value type
     * @param string $attribute value attribute
     * @param string|null $datastyle
     * @param bool $heading
     * @return string
     */
    private function get_value_xml(string $type, string $attribute, ?string $datastyle, bool $heading): string {
        return '<table:table-cell' . $this->get_style_attribute($datastyle, $heading) . ' office:value-type="' . $type . '" '
            . $attribute . '/>';
    }

    /**
     * Returns style attribute of a cell.
     *
     * @param string|null $datastyle
     * @param bool $bold
     * @param bool $wrap
     * @return string
     */
    private function get_style_attribute(?string $datastyle, bool $bold, bool $wrap = false): string {
        if ($datastyle === null && !$bold && !$wrap) {
            return '';
        }
        $name = 'ce-' . ($datastyle ?? 'general') . ($bold ? '-bold' : '') . ($wrap ? '-wrap' : '');
        $this->cellstyles[$name] = [$datastyle, $bold, $wrap];
        return ' table:style-name="' . $name . '"';
    }

    /**
     * Returns text XML with preserved spaces and tabs.
     *
     * @param string $text
     * @return string
     */
    private static function get_text_xml(string $text): string {
        $xml = str_replace("\t", '<text:tab/>', self::clean_xml_text($text));
        $spaces = fn(array $match): string => ' <text:s text:c="' . (strlen($match[0]) - 1) . '"/>';
        $xml = (string)preg_replace_callback('/ {2,}/', $spaces, $xml);
        if (str_starts_with($xml, ' ')) {
            $xml = '<text:s/>' . substr($xml, 1);
        }
        return $xml;
    }

    /**
     * Returns name of number data style.
     *
     * @param int $decimals
     * @return string
     */
    private function get_number_style(int $decimals): string {
        $name = 'N' . $decimals;
        $this->datastyles[$name] = '<number:number-style style:name="' . $name . '"><number:number number:decimal-places="'
            . $decimals . '" number:min-decimal-places="' . $decimals . '" number:min-integer-digits="1"/>'
            . '</number:number-style>';
        return $name;
    }

    /**
     * Returns name of percent data style.
     *
     * @param int $decimals
     * @return string
     */
    private function get_percent_style(int $decimals): string {
        $name = 'P' . $decimals;
        $this->datastyles[$name] = '<number:percentage-style style:name="' . $name . '"><number:number number:decimal-places="'
            . $decimals . '" number:min-decimal-places="' . $decimals . '" number:min-integer-digits="1"/>'
            . '<number:text>%</number:text></number:percentage-style>';
        return $name;
    }

    /**
     * Returns name of date data style, ISO format.
     *
     * @param bool $withtime
     * @return string
     */
    private function get_date_style(bool $withtime): string {
        $name = $withtime ? 'DT' : 'D';
        $xml = '<number:date-style style:name="' . $name . '"><number:year number:style="long"/><number:text>-</number:text>'
            . '<number:month number:style="long"/><number:text>-</number:text><number:day number:style="long"/>';
        if ($withtime) {
            $xml .= '<number:text> </number:text><number:hours number:style="long"/><number:text>:</number:text>'
                . '<number:minutes number:style="long"/>';
        }
        $this->datastyles[$name] = $xml . '</number:date-style>';
        return $name;
    }

    /**
     * Returns name of duration data style, hours may exceed 24.
     *
     * @return string
     */
    private function get_duration_style(): string {
        $this->datastyles['T'] = '<number:time-style style:name="T" number:truncate-on-overflow="false"><number:hours/>'
            . '<number:text>:</number:text><number:minutes number:style="long"/><number:text>:</number:text>'
            . '<number:seconds number:style="long"/></number:time-style>';
        return 'T';
    }

    /**
     * Returns styles XML.
     *
     * @return string
     */
    private function get_styles_xml(): string {
        $xml = self::XML . '<office:document-styles ' . self::NAMESPACES . '><office:styles>'
            . '<style:style style:name="Default" style:family="table-cell"/>';
        $xml .= implode('', $this->datastyles);
        foreach ($this->cellstyles as $name => [$datastyle, $bold, $wrap]) {
            $xml .= '<style:style style:name="' . $name . '" style:family="table-cell" style:parent-style-name="Default"'
                . ($datastyle ? ' style:data-style-name="' . $datastyle . '"' : '') . '>';
            if ($wrap) {
                $xml .= '<style:table-cell-properties fo:wrap-option="wrap" style:vertical-align="top"/>';
            }
            if ($bold) {
                $xml .= '<style:text-properties fo:font-weight="bold"/>';
            }
            $xml .= '</style:style>';
        }
        return $xml . '</office:styles></office:document-styles>';
    }
}
