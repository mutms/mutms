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

namespace tool_mureport\picker\filtervalue;

use tool_mureport\mureport\filter\picker;
use tool_mureport\mureport\query;
use tool_mureport\mureport\system_report;
use tool_mureport\mureport\util\registry;
use core\exception\invalid_parameter_exception;

/**
 * Values of a picker filter present in rows of a system report the current user may see.
 *
 * The report is made from its address and access is required, restrictions of the report decide
 * which values are offered and labelled.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class report_filter extends base {
    /** @var system_report */
    private system_report $report;
    /** @var picker */
    private picker $filter;

    /**
     * Constructor.
     *
     * @param int $reportid
     * @param string $constraints constraint values as JSON object
     * @param string $filterid
     */
    public function __construct(
        /** @var int report id */
        private readonly int $reportid,
        /** @var string constraints JSON */
        private readonly string $constraints,
        /** @var string filter id */
        private readonly string $filterid,
    ) {
        $values = json_decode($constraints, true);
        $this->report = registry::make_report($reportid, is_array($values) ? $values : []);
        $this->report->require_access();
        $filter = $this->report->get_filters()[$filterid] ?? null;
        if (!$filter instanceof picker) {
            throw new invalid_parameter_exception('Invalid picker filter');
        }
        $this->filter = $filter;
    }

    #[\Override]
    public function get_args(): array {
        return [$this->reportid, $this->constraints, $this->filterid];
    }

    #[\Override]
    public function get_panel_strings(bool $multiple): array {
        return ['title' => clean_string($this->filter->get_title())] + parent::get_panel_strings($multiple);
    }

    #[\Override]
    public function labels(array $values): array {
        $values = array_filter(array_map('strval', $values), fn(string $value) => $this->filter->is_valid_value($value));
        $values = array_values($values);
        $present = $this->report->get_query()->get_present_values($this->filter, $values);
        $result = [];
        foreach ($this->filter->get_labels($present) as $value => $label) {
            $result[$value] = s($label);
        }
        return $result;
    }

    #[\Override]
    public function search(string $query, array $exclude, int $page): array {
        $present = $this->report->get_query()->get_present_values($this->filter);
        $overflow = count($present) >= query::MAX_PRESENT_VALUES;
        $present = array_values(array_diff($present, array_map('strval', $exclude)));
        $labels = $this->filter->get_labels($present);
        $words = preg_split('/\s+/u', \core_text::strtolower(trim($query)), -1, PREG_SPLIT_NO_EMPTY);
        if ($words) {
            $labels = array_filter($labels, function (string $label) use ($words): bool {
                $label = \core_text::strtolower($label);
                foreach ($words as $word) {
                    if (!str_contains($label, $word)) {
                        return false;
                    }
                }
                return true;
            });
        }
        \core_collator::asort($labels);
        $total = count($labels);
        $page = max(0, min($page, intdiv(max(0, $total - 1), self::PERPAGE)));
        $rows = [];
        foreach (array_slice($labels, $page * self::PERPAGE, self::PERPAGE, true) as $value => $label) {
            $rows[] = ['value' => (string)$value, 'label' => s($label)];
        }
        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'perpage' => self::PERPAGE, 'overflow' => $overflow];
    }
}
