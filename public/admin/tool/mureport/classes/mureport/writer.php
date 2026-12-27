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

namespace tool_mureport\mureport;

/**
 * Streaming export writer of one file format.
 *
 * Writers know the target format and map export value types natively, rows are written
 * one by one and never kept in memory. A file has one or more named sheets, rows before
 * the column headings (title, exported by, applied filters) are allowed.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class writer {
    /** @var array format => writer class */
    private const FORMATS = [
        'xlsx' => writer\xlsx::class,
        'ods' => writer\ods::class,
        'csv' => writer\csv::class,
        'html' => writer\html::class,
        'pdf' => writer\pdf::class,
    ];

    /** @var \DateTimeZone timezone of dates and times */
    protected readonly \DateTimeZone $timezone;

    /**
     * Constructor.
     *
     * @param \DateTimeZone|null $timezone timezone of dates and times, current user timezone by default
     */
    public function __construct(?\DateTimeZone $timezone = null) {
        $this->timezone = $timezone ?? \core_date::get_user_timezone_object();
    }

    /**
     * Returns available export formats.
     *
     * @return string[] format => name of the file type
     */
    public static function get_formats(): array {
        $result = [];
        foreach (self::FORMATS as $format => $classname) {
            $result[$format] = $classname::get_name();
        }
        return $result;
    }

    /**
     * Create writer of a format.
     *
     * @param string $format
     * @param \DateTimeZone|null $timezone
     * @return self
     */
    public static function create(string $format, ?\DateTimeZone $timezone = null): self {
        if (!isset(self::FORMATS[$format])) {
            throw new \core\exception\invalid_parameter_exception('Unknown export format: ' . $format);
        }
        $classname = self::FORMATS[$format];
        return new $classname($timezone);
    }

    /**
     * Returns name of the file type.
     *
     * @return string
     */
    abstract public static function get_name(): string;

    /**
     * Returns file extension without dot.
     *
     * @return string
     */
    abstract public function get_extension(): string;

    /**
     * Returns mime type.
     *
     * @return string
     */
    abstract public function get_mimetype(): string;

    /**
     * Does the format support several sheets?
     *
     * @return bool
     */
    abstract public function supports_sheets(): bool;

    /**
     * Start writing into file.
     *
     * @param string $filepath
     */
    abstract public function open(string $filepath): void;

    /**
     * Start sheet, the first one is started automatically if not called.
     *
     * @param string $name
     */
    abstract public function start_sheet(string $name): void;

    /**
     * Write one row.
     *
     * @param export_value[] $values
     * @param bool $heading true for column headings
     */
    abstract public function write_row(array $values, bool $heading = false): void;

    /**
     * Finish file.
     */
    abstract public function close(): void;

    /**
     * Local date and time of a timestamp in the writer timezone.
     *
     * @param int $timestamp
     * @return \DateTimeImmutable
     */
    protected function get_local_time(int $timestamp): \DateTimeImmutable {
        return (new \DateTimeImmutable('@' . $timestamp))->setTimezone($this->timezone);
    }

    /**
     * Returns sheet name valid in spreadsheets and unique in the file.
     *
     * @param string $name
     * @param string[] $existing names of other sheets
     * @return string
     */
    protected static function get_unique_sheet_name(string $name, array $existing): string {
        $name = trim(str_replace(['[', ']', ':', '*', '?', '/', '\\'], ' ', $name), " '");
        $name = \core_text::substr($name === '' ? get_string('export_sheet', 'tool_mureport') : $name, 0, 31);
        $existing = array_map(fn(string $item): string => \core_text::strtolower($item), $existing);
        $unique = $name;
        for ($i = 2; in_array(\core_text::strtolower($unique), $existing, true); $i++) {
            $suffix = " ($i)";
            $unique = \core_text::substr($name, 0, 31 - strlen($suffix)) . $suffix;
        }
        return $unique;
    }

    /**
     * Text without characters that are not allowed in XML.
     *
     * @param string $text
     * @return string
     */
    protected static function clean_xml_text(string $text): string {
        $text = (string)preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text);
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Value as localised plain text for documents read by people.
     *
     * @param export_value $value
     * @return string
     */
    protected function format_text(export_value $value): string {
        switch ($value->type) {
            case export_value::TYPE_EMPTY:
                return '';
            case export_value::TYPE_NUMBER:
                if (!is_finite((float)$value->value)) {
                    return '';
                }
                return format_float($value->value, $value->decimals, true, false);
            case export_value::TYPE_DATETIME:
                return $this->format_time($value->value, 'strftimedatetimeshort');
            case export_value::TYPE_DATE:
                return $this->format_time($value->value, 'strftimedate');
            case export_value::TYPE_BOOLEAN:
                return get_string($value->value ? 'yes' : 'no');
            case export_value::TYPE_DURATION:
                $seconds = abs($value->value);
                $time = sprintf('%d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
                return ($value->value < 0 ? '-' : '') . $time;
            case export_value::TYPE_PERCENT:
                return format_float($value->value * 100, $value->decimals, true, false) . '%';
            case export_value::TYPE_LIST:
                return implode("\n", $value->value);
            default:
                return (string)$value->value;
        }
    }

    /**
     * Localised date and time in the writer timezone.
     *
     * @param int $timestamp
     * @param string $format langconfig format string
     * @return string
     */
    protected function format_time(int $timestamp, string $format): string {
        return userdate($timestamp, get_string($format, 'langconfig'), $this->timezone->getName());
    }

    /**
     * Is the url absolute http or https url that can be linked in documents?
     *
     * @param string $url
     * @return bool
     */
    protected static function is_safe_url(string $url): bool {
        if (preg_match('/[\x00-\x20\x7F]/', $url)) {
            return false;
        }
        return (bool)preg_match('~^https?://[^/?#]+~i', $url);
    }

    /**
     * Is the value right aligned in documents?
     *
     * @param export_value $value
     * @return bool
     */
    protected static function is_numeric_value(export_value $value): bool {
        return in_array($value->type, [export_value::TYPE_NUMBER, export_value::TYPE_PERCENT, export_value::TYPE_DURATION], true);
    }

    /**
     * Number as text with dot as decimal separator and no exponent.
     *
     * @param int|float $number
     * @return string
     */
    protected static function format_number(int|float $number): string {
        if (is_int($number)) {
            return (string)$number;
        }
        if (!is_finite($number)) {
            return '0';
        }
        $text = rtrim(rtrim(sprintf('%.15F', $number), '0'), '.');
        return ($text === '-0') ? '0' : $text;
    }
}
