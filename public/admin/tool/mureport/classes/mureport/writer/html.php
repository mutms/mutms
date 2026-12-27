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

use tool_mureport\mureport\export_value;
use tool_mureport\mureport\writer;

/**
 * HTML writer: standalone page with one table per sheet.
 *
 * All values are escaped, links are allowed only with http and https urls,
 * the page forbids scripts and any external resources.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class html extends writer {
    /** @var string page styles */
    private const STYLE = 'body{font-family:system-ui,sans-serif;font-size:14px;margin:1rem}'
        . 'h1{font-size:1.25rem}table{border-collapse:collapse;margin-bottom:2rem}'
        . 'th,td{border:1px solid #ccc;padding:.25rem .5rem;text-align:left;vertical-align:top}'
        . 'th{background:#f0f0f0}td.number{text-align:right;white-space:nowrap}';

    /** @var resource|null file handle */
    private $handle = null;
    /** @var bool is the page head written */
    private bool $started = false;
    /** @var bool is a table open */
    private bool $tableopen = false;
    /** @var bool is the table body open */
    private bool $bodyopen = false;

    #[\Override]
    public static function get_name(): string {
        return get_string('export_html', 'tool_mureport');
    }

    #[\Override]
    public function get_extension(): string {
        return 'html';
    }

    #[\Override]
    public function get_mimetype(): string {
        return 'text/html';
    }

    #[\Override]
    public function supports_sheets(): bool {
        return true;
    }

    #[\Override]
    public function open(string $filepath): void {
        $this->handle = fopen($filepath, 'wb');
        $this->started = false;
        $this->tableopen = false;
        $this->bodyopen = false;
    }

    #[\Override]
    public function start_sheet(string $name): void {
        $name = trim($name);
        if ($name === '') {
            $name = get_string('export_sheet', 'tool_mureport');
        }
        $this->start_page($name);
        $this->close_table();
        fwrite($this->handle, '<h1>' . self::escape($name) . "</h1>\n");
    }

    #[\Override]
    public function write_row(array $values, bool $heading = false): void {
        $this->start_page(get_string('export_sheet', 'tool_mureport'));
        if (!$this->tableopen) {
            fwrite($this->handle, "<table>\n");
            $this->tableopen = true;
        }
        if ($heading) {
            $html = '';
            foreach ($values as $value) {
                $html .= '<th scope="col">' . $this->format_value($value) . '</th>';
            }
            fwrite($this->handle, '<thead><tr>' . $html . "</tr></thead>\n");
            return;
        }
        if (!$this->bodyopen) {
            fwrite($this->handle, "<tbody>\n");
            $this->bodyopen = true;
        }
        $html = '';
        foreach ($values as $value) {
            $class = self::is_numeric_value($value) ? ' class="number"' : '';
            $html .= '<td' . $class . '>' . $this->format_value($value) . '</td>';
        }
        fwrite($this->handle, '<tr>' . $html . "</tr>\n");
    }

    #[\Override]
    public function close(): void {
        $this->start_page(get_string('export_sheet', 'tool_mureport'));
        $this->close_table();
        fwrite($this->handle, "</body>\n</html>\n");
        fclose($this->handle);
        $this->handle = null;
    }

    /**
     * Write page head before the first content.
     *
     * @param string $title
     */
    private function start_page(string $title): void {
        if ($this->started) {
            return;
        }
        $this->started = true;
        $lang = self::escape(str_replace('_', '-', current_language()));
        fwrite($this->handle, "<!DOCTYPE html>\n<html lang=\"$lang\">\n<head>\n<meta charset=\"utf-8\">\n"
            . "<meta http-equiv=\"Content-Security-Policy\" content=\"default-src 'none'; style-src 'unsafe-inline'\">\n"
            . "<meta name=\"referrer\" content=\"no-referrer\">\n"
            . '<title>' . self::escape($title) . "</title>\n"
            . '<style>' . self::STYLE . "</style>\n</head>\n<body>\n");
    }

    /**
     * Close open table.
     */
    private function close_table(): void {
        if ($this->bodyopen) {
            fwrite($this->handle, "</tbody>\n");
            $this->bodyopen = false;
        }
        if ($this->tableopen) {
            fwrite($this->handle, "</table>\n");
            $this->tableopen = false;
        }
    }

    /**
     * Value as HTML.
     *
     * @param export_value $value
     * @return string
     */
    private function format_value(export_value $value): string {
        switch ($value->type) {
            case export_value::TYPE_LIST:
                return implode('<br>', array_map(fn(string $item): string => self::escape($item), $value->value));
            case export_value::TYPE_LINK:
                $text = self::escape((string)$value->value);
                if ($value->url === null || !self::is_safe_url($value->url)) {
                    return $text;
                }
                return '<a href="' . self::escape($value->url) . '" rel="noopener noreferrer">' . $text . '</a>';
            default:
                return self::escape($this->format_text($value));
        }
    }

    /**
     * Escape plain text for HTML element content and attribute values.
     *
     * @param string $text
     * @return string
     */
    private static function escape(string $text): string {
        $text = (string)preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text);
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
