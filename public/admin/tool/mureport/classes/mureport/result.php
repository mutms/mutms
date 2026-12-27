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
 * Query result with raw values, formatting is done only on export.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class result {
    /**
     * Constructor.
     *
     * @param base $report report with definition
     * @param row[] $rows key => row
     * @param int|null $count total number of rows, null if not counted
     * @param int $page page number
     * @param int $pagesize page size
     * @param string[] $missing requested keys of rows that do not match any more
     */
    public function __construct(
        /** @var base report */
        private readonly base $report,
        /** @var row[] rows */
        public readonly array $rows,
        /** @var int|null total count */
        public readonly ?int $count,
        /** @var int page number */
        public readonly int $page,
        /** @var int page size */
        public readonly int $pagesize,
        /** @var string[] missing keys */
        public readonly array $missing = [],
    ) {
    }

    /**
     * Render rows for UI, $PAGE context must be set.
     *
     * @return array list of ['key' => string, 'cells' => [column id => HTML], 'actions' => [column id => [...]],
     *      'html' => rows of the row template or null, ...]
     */
    public function export_rows(): array {
        global $OUTPUT;
        $formatters = $this->prepare_formatters();
        $hiddenhtml = \html_writer::span(get_string('cellhidden', 'tool_mureport'), 'tool_mureport-muted');

        $result = [];
        foreach ($this->rows as $row) {
            $cells = [];
            foreach ($formatters as $id => $formatter) {
                $cell = $row->get_cell($id);
                $cells[$id] = $cell->is_hidden() ? $hiddenhtml : $formatter->display($cell);
            }
            $rowactions = [];
            foreach ($this->report->get_columns() as $id => $column) {
                if (!$column->is_actions()) {
                    continue;
                }
                $rowactions[$id] = [];
                if ($row->get_entity_key($column->get_alias()) === null) {
                    continue;
                }
                $fields = $row->get_fields($id);
                foreach ($column->get_actions() as $name => $action) {
                    if (!$action->is_available($fields, $row)) {
                        continue;
                    }
                    $rowactions[$id][] = [
                        'name' => $name,
                        'title' => clean_string($action->get_title()),
                        'iconhtml' => $action->get_icon() === null ? null : $OUTPUT->pix_icon($action->get_icon(), ''),
                        'destructive' => $action->is_destructive(),
                        'url' => $action->get_url($fields, $row)->out(false),
                        'dialog' => $action->get_dialog(),
                    ];
                }
            }
            $result[] = [
                'key' => $row->get_key(),
                'cells' => $cells,
                'actions' => $rowactions,
                'bulk' => $row->export_bulk(),
                'muted' => $row->is_muted(),
                'html' => $this->report->render_row_template($row, $cells),
            ];
        }
        return $result;
    }

    /**
     * Format rows for export.
     *
     * @return array list of [column id => export_value]
     */
    public function export_values(): array {
        $formatters = $this->prepare_formatters();
        $hidden = export_value::text(get_string('cellhidden', 'tool_mureport'));
        $result = [];
        foreach ($this->rows as $row) {
            $values = [];
            foreach ($formatters as $id => $formatter) {
                $cell = $row->get_cell($id);
                $values[$id] = $cell->is_hidden() ? $hidden : $formatter->export($cell);
            }
            $result[] = $values;
        }
        return $result;
    }

    /**
     * Returns default formatters of columns prepared for rows, actions columns have none.
     *
     * @return formatter[] column id => formatter
     */
    private function prepare_formatters(): array {
        $formatters = [];
        foreach ($this->report->get_columns() as $id => $column) {
            if ($column->is_actions()) {
                continue;
            }
            $formatters[$id] = $column->get_formatter();
            $formatters[$id]->prepare($this->rows);
        }
        return $formatters;
    }
}
