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
 * CSV writer: UTF-8 with byte order mark, comma separated, one sheet.
 *
 * Texts starting with formula characters are prefixed with an apostrophe,
 * spreadsheets would evaluate them otherwise.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class csv extends writer {
    /** @var resource|null file handle */
    private $handle = null;

    #[\Override]
    public static function get_name(): string {
        return get_string('export_csv', 'tool_mureport');
    }

    #[\Override]
    public function get_extension(): string {
        return 'csv';
    }

    #[\Override]
    public function get_mimetype(): string {
        return 'text/csv';
    }

    #[\Override]
    public function supports_sheets(): bool {
        return false;
    }

    #[\Override]
    public function open(string $filepath): void {
        $this->handle = fopen($filepath, 'wb');
        fwrite($this->handle, "\xEF\xBB\xBF");
    }

    #[\Override]
    public function start_sheet(string $name): void {
    }

    #[\Override]
    public function write_row(array $values, bool $heading = false): void {
        $row = [];
        foreach ($values as $value) {
            $row[] = $this->format_value($value);
        }
        fputcsv($this->handle, $row, ',', '"', '', "\r\n");
    }

    #[\Override]
    public function close(): void {
        fclose($this->handle);
        $this->handle = null;
    }

    /**
     * Value as text.
     *
     * @param export_value $value
     * @return string
     */
    private function format_value(export_value $value): string {
        switch ($value->type) {
            case export_value::TYPE_EMPTY:
                return '';
            case export_value::TYPE_NUMBER:
                if ($value->decimals) {
                    return number_format($value->value, $value->decimals, '.', '');
                }
                return self::format_number($value->value);
            case export_value::TYPE_DATETIME:
                return $this->get_local_time($value->value)->format('Y-m-d H:i');
            case export_value::TYPE_DATE:
                return $this->get_local_time($value->value)->format('Y-m-d');
            case export_value::TYPE_BOOLEAN:
                return get_string($value->value ? 'yes' : 'no');
            case export_value::TYPE_DURATION:
                $seconds = abs($value->value);
                $time = sprintf('%d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
                return ($value->value < 0 ? '-' : '') . $time;
            case export_value::TYPE_PERCENT:
                return number_format($value->value * 100, $value->decimals, '.', '') . '%';
            case export_value::TYPE_LIST:
                return self::escape_formula(implode("\n", $value->value));
            default:
                return self::escape_formula((string)$value->value);
        }
    }

    /**
     * Prefix text that spreadsheets would evaluate as formula.
     *
     * @param string $text
     * @return string
     */
    private static function escape_formula(string $text): string {
        if ($text !== '' && str_contains("=+-@\t\r", $text[0])) {
            return "'" . $text;
        }
        return $text;
    }
}
