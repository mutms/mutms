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

use tool_mureport\mureport\export_value;
use tool_mureport\mureport\request;
use tool_mureport\mureport\system_report;
use tool_mureport\mureport\result;
use tool_mureport\mureport\writer;

/**
 * Export of all report rows matching filters, multi-search and sorting into a file.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class export {
    /** @var int time limit of interactive export in seconds */
    public const TIME_LIMIT = 300;

    /**
     * Write report rows into a file, one sheet with column headings.
     *
     * @param system_report $report
     * @param request $request filters, multi-search and sorting, page is ignored
     * @param writer $writer
     * @param string $filepath
     * @return int number of exported rows
     */
    public static function write(system_report $report, request $request, writer $writer, string $filepath): int {
        $writer->open($filepath);
        $writer->start_sheet(self::get_title($report));

        $headings = [];
        $columns = $report->get_columns();
        foreach ($report->get_column_titles() as $id => $title) {
            if (!$columns[$id]->is_actions()) {
                $headings[] = export_value::text_from_html($title);
            }
        }
        $writer->write_row($headings, true);

        $count = 0;
        $report->get_query()->export_chunks($request, function (result $chunk) use ($writer, &$count): void {
            foreach ($chunk->export_values() as $values) {
                $writer->write_row(array_values($values));
                $count++;
            }
        });
        $writer->close();
        return $count;
    }

    /**
     * Returns file name of the export: report title and current date.
     *
     * @param system_report $report
     * @param writer $writer
     * @return string
     */
    public static function get_filename(system_report $report, writer $writer): string {
        $date = (new \DateTimeImmutable('now', \core_date::get_user_timezone_object()))->format('Y-m-d');
        return clean_filename(self::get_title($report) . ' ' . $date) . '.' . $writer->get_extension();
    }

    /**
     * Returns plain report title.
     *
     * @param system_report $report
     * @return string
     */
    private static function get_title(system_report $report): string {
        return export_value::text_from_html(format_string($report::get_title()))->value;
    }
}
