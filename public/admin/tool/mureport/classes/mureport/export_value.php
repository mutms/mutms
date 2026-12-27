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

use core\url;

/**
 * Typed export value of one cell, independent of file format, writers map types natively.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class export_value {
    /** @var string no value */
    public const TYPE_EMPTY = 'empty';
    /** @var string plain text */
    public const TYPE_TEXT = 'text';
    /** @var string integer or float number */
    public const TYPE_NUMBER = 'number';
    /** @var string unix timestamp shown with time */
    public const TYPE_DATETIME = 'datetime';
    /** @var string unix timestamp shown as date */
    public const TYPE_DATE = 'date';
    /** @var string true or false */
    public const TYPE_BOOLEAN = 'boolean';
    /** @var string duration in seconds */
    public const TYPE_DURATION = 'duration';
    /** @var string fraction, 0.5 means 50% */
    public const TYPE_PERCENT = 'percent';
    /** @var string link text with url */
    public const TYPE_LINK = 'link';
    /** @var string list of texts */
    public const TYPE_LIST = 'list';

    /**
     * Constructor.
     *
     * @param string $type
     * @param string|int|float|bool|array|null $value
     * @param int $decimals
     * @param string|null $url
     */
    private function __construct(
        /** @var string one of TYPE_* constants */
        public readonly string $type,
        /** @var string|int|float|bool|array|null value of the type */
        public readonly string|int|float|bool|array|null $value,
        /** @var int decimals of number and percent */
        public readonly int $decimals = 0,
        /** @var string|null url of link */
        public readonly ?string $url = null,
    ) {
    }

    /**
     * Value of the column type, the first field is the column value.
     *
     * @param cell $cell
     * @return self
     */
    public static function from_cell(cell $cell): self {
        $value = $cell->get_value();
        if ($value === null) {
            return self::empty();
        }
        switch ($cell->get_column()->get_type()) {
            case column::TYPE_INTEGER:
                return ($value === '') ? self::empty() : self::number((int)$value);
            case column::TYPE_DECIMAL:
                return ($value === '') ? self::empty() : self::number((float)$value);
            case column::TYPE_TIMESTAMP:
                return $value ? self::datetime((int)$value) : self::empty();
            case column::TYPE_BOOLEAN:
                return self::boolean((bool)$value);
            case column::TYPE_ENUMERATION:
                return self::text_from_html($cell->get_column()->get_option_label($value));
            default:
                return self::text((string)$value);
        }
    }

    /**
     * No value.
     *
     * @return self
     */
    public static function empty(): self {
        return new self(self::TYPE_EMPTY, null);
    }

    /**
     * Plain text in UTF-8, never HTML entities.
     *
     * @param string $text
     * @return self
     */
    public static function text(string $text): self {
        return new self(self::TYPE_TEXT, $text);
    }

    /**
     * Plain text from HTML such as labels from format_string(), tags removed and entities decoded to UTF-8.
     *
     * @param string $html
     * @return self
     */
    public static function text_from_html(string $html): self {
        return self::text(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * Number.
     *
     * @param int|float $number
     * @param int $decimals
     * @return self
     */
    public static function number(int|float $number, int $decimals = 0): self {
        return new self(self::TYPE_NUMBER, $number, $decimals);
    }

    /**
     * Date and time.
     *
     * @param int $timestamp
     * @return self
     */
    public static function datetime(int $timestamp): self {
        return new self(self::TYPE_DATETIME, $timestamp);
    }

    /**
     * Date.
     *
     * @param int $timestamp
     * @return self
     */
    public static function date(int $timestamp): self {
        return new self(self::TYPE_DATE, $timestamp);
    }

    /**
     * Boolean.
     *
     * @param bool $value
     * @return self
     */
    public static function boolean(bool $value): self {
        return new self(self::TYPE_BOOLEAN, $value);
    }

    /**
     * Duration.
     *
     * @param int $seconds
     * @return self
     */
    public static function duration(int $seconds): self {
        return new self(self::TYPE_DURATION, $seconds);
    }

    /**
     * Percent.
     *
     * @param float $fraction 0.5 means 50%
     * @param int $decimals decimals of the percent number
     * @return self
     */
    public static function percent(float $fraction, int $decimals = 0): self {
        return new self(self::TYPE_PERCENT, $fraction, $decimals);
    }

    /**
     * Link.
     *
     * @param url|string $url
     * @param string $text
     * @return self
     */
    public static function link(url|string $url, string $text): self {
        return new self(self::TYPE_LINK, $text, 0, ($url instanceof url) ? $url->out(false) : $url);
    }

    /**
     * List of texts.
     *
     * @param string[] $items
     * @return self
     */
    public static function list(array $items): self {
        return new self(self::TYPE_LIST, array_values(array_map('strval', $items)));
    }
}
