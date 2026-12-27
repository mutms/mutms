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

namespace tool_mureport\mureport\formatter;

use tool_mureport\mureport\formatter;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\export_value;

/**
 * Date and time formatter, zero means not set.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class timestamp extends formatter {
    /**
     * Constructor.
     *
     * @param string $format strftime format string identifier in core_langconfig
     * @param bool $withtime false exports date only
     */
    public function __construct(
        /** @var string format string identifier */
        private readonly string $format = 'strftimedatetimeshort',
        /** @var bool export with time */
        private readonly bool $withtime = true,
    ) {
    }

    /** @var string[] date formats from core_langconfig offered to administrators */
    public const DATE_FORMATS = ['strftimedatefullshort', 'strftimedate', 'strftimedatemonthabbr', 'strftimedaydate'];
    /** @var string[] date and time formats from core_langconfig offered to administrators */
    public const DATETIME_FORMATS = ['strftimedatetimeshort', 'strftimedatetime', 'strftimedaydatetime', 'strftimerecentfull'];

    #[\Override]
    public function get_options(): array {
        $sample = self::get_sample_time();
        $choices = [];
        $formats = $this->withtime ? self::DATETIME_FORMATS : self::DATE_FORMATS;
        if (!in_array($this->format, $formats, true)) {
            $formats[] = $this->format;
        }
        foreach ($formats as $format) {
            $choices[$format] = userdate($sample, get_string($format, 'core_langconfig'));
        }
        return ['format' => [
            'title' => get_string('formatter_format', 'tool_mureport'),
            'default' => $this->format,
            'choices' => $choices,
        ]];
    }

    #[\Override]
    public function with_options(array $values): formatter {
        if (!isset($values['format']) || $values['format'] === $this->format) {
            return $this;
        }
        return new self($values['format'], $this->withtime);
    }

    /**
     * Returns sample time showing differences of formats: 23 March 16:05 of this year in the user timezone,
     * the day is above 12, the month and minutes need padding, the hour differs in 12 and 24 hour clock.
     *
     * @return int
     */
    public static function get_sample_time(): int {
        return make_timestamp((int)date('Y'), 3, 23, 16, 5);
    }

    #[\Override]
    public function display(cell $cell): string {
        $value = $cell->get_value();
        if (!$value) {
            return '';
        }
        return userdate((int)$value, get_string($this->format, 'core_langconfig'));
    }

    #[\Override]
    public function export(cell $cell): export_value {
        $value = $cell->get_value();
        if (!$value) {
            return export_value::empty();
        }
        return $this->withtime ? export_value::datetime((int)$value) : export_value::date((int)$value);
    }
}
