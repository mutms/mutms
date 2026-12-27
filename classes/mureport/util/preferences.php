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

namespace tool_mureport\mureport\util;

use tool_mureport\mureport\base;

/**
 * Report preferences of the current user, used in report UI only, never in exports or blocks.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class preferences {
    /** @var string user preference with page size of all reports */
    public const PAGESIZE = 'tool_mureport_pagesize';

    /**
     * Returns page size preference of the current user.
     *
     * @return int|null null means report default
     */
    public static function get_page_size_preference(): ?int {
        $value = get_user_preferences(self::PAGESIZE);
        if ($value === null || !is_numeric($value) || (int)$value <= 0) {
            return null;
        }
        return (int)$value;
    }

    /**
     * Returns page size for the current user, report default when the preference is not allowed in the report.
     *
     * @param base $report
     * @return int
     */
    public static function get_page_size(base $report): int {
        $value = self::get_page_size_preference();
        if ($value !== null && in_array($value, $report->get_page_sizes(), true)) {
            return $value;
        }
        return $report->get_default_page_size();
    }

    /**
     * Set page size preference of the current user.
     *
     * @param base $report report where the preference was changed
     * @param int|null $pagesize null or a size not allowed in the report means report default
     */
    public static function set_page_size(base $report, ?int $pagesize): void {
        if ($pagesize === null || !in_array($pagesize, $report->get_page_sizes(), true)) {
            unset_user_preference(self::PAGESIZE);
            return;
        }
        set_user_preference(self::PAGESIZE, $pagesize);
    }
}
