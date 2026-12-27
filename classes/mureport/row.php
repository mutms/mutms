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

use core\exception\coding_exception;
use stdClass;

/**
 * Report row: key, raw fields of each column, cells of columns.
 *
 * Reports may create subclasses from row\ namespace with helpers shared by formatters and actions
 * via base::set_row_factory(), one row instance is created for each fetched row.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class row {
    /** @var array entity contexts, alias => context or null */
    private array $contexts = [];
    /** @var cell[] cells, column id => cell */
    private array $cells = [];
    /** @var bulk_action|null active bulk action */
    private ?bulk_action $bulkaction = null;
    /** @var stdClass|null fields of active bulk action */
    private ?stdClass $bulkfields = null;
    /** @var bool row is muted */
    private bool $muted = false;

    /**
     * Constructor.
     *
     * @param base $report report definition
     * @param string $key row key
     * @param stdClass[] $columns column id => raw fields
     * @param array $entitykeys alias => key value of each entity in query, null when join found nothing
     */
    public function __construct(
        /** @var base report definition */
        private readonly base $report,
        /** @var string row key */
        private readonly string $key,
        /** @var stdClass[] column fields */
        private readonly array $columns,
        /** @var array entity keys */
        private readonly array $entitykeys = [],
    ) {
    }

    /**
     * Set muted flag from the report condition, called by the query only.
     *
     * @param bool $muted
     */
    final public function set_muted(bool $muted): void {
        $this->muted = $muted;
    }

    /**
     * Is the row muted, for example an archived record?
     *
     * @return bool
     */
    final public function is_muted(): bool {
        return $this->muted;
    }

    /**
     * Set active bulk action and its fields, called by the query only.
     *
     * @param bulk_action $bulkaction
     * @param stdClass $fields
     */
    final public function set_bulk_action(bulk_action $bulkaction, stdClass $fields): void {
        $this->bulkaction = $bulkaction;
        $this->bulkfields = $fields;
    }

    /**
     * Returns selection info of active bulk action for UI.
     *
     * @return array|null ['id' => string|null, 'selectable' => bool], null when no bulk action is active
     */
    final public function export_bulk(): ?array {
        if (!$this->bulkaction) {
            return null;
        }
        $id = $this->get_entity_key($this->bulkaction->get_alias());
        return [
            'id' => $id === null ? null : (string)$id,
            'selectable' => $this->bulkaction->is_selectable($this->bulkfields, $this),
        ];
    }

    /**
     * Returns report definition, for report specific helpers of row subclasses only.
     *
     * @return base
     */
    final protected function get_report(): base {
        return $this->report;
    }

    /**
     * Returns database record cached by the report, for records shared by many rows such as the program of allocations.
     *
     * @param string $table
     * @param int $id
     * @return stdClass clone of the record
     */
    final public function get_cached_record(string $table, int $id): stdClass {
        return $this->report->get_cached_record($table, $id);
    }

    /**
     * Returns row key.
     *
     * @return string
     */
    final public function get_key(): string {
        return $this->key;
    }

    /**
     * Returns ids of columns present in row.
     *
     * @return string[]
     */
    final public function get_column_ids(): array {
        return array_keys($this->columns);
    }

    /**
     * Is the column present in row?
     *
     * @param string $columnid
     * @return bool
     */
    final public function has_column(string $columnid): bool {
        return isset($this->columns[$columnid]);
    }

    /**
     * Returns raw fields of column.
     *
     * @param string $columnid
     * @return stdClass
     */
    final public function get_fields(string $columnid): stdClass {
        if (!isset($this->columns[$columnid])) {
            throw new coding_exception('Column not present in row: ' . $columnid);
        }
        return clone($this->columns[$columnid]);
    }

    /**
     * Returns raw column value, that is the first field.
     *
     * @param string $columnid
     * @return mixed
     */
    final public function get_value(string $columnid): mixed {
        $values = array_values((array)$this->get_fields($columnid));
        return $values[0] ?? null;
    }

    /**
     * Returns key value of entity in row.
     *
     * @param string $alias
     * @return int|string|null null when the entity record is missing
     */
    final public function get_entity_key(string $alias): int|string|null {
        if (!array_key_exists($alias, $this->entitykeys)) {
            throw new coding_exception('Entity not present in row: ' . $alias);
        }
        return $this->entitykeys[$alias];
    }

    /**
     * Returns context of entity record in row, looked up once per row.
     *
     * @param string $alias
     * @return \core\context|null
     */
    final public function get_context(string $alias): ?\core\context {
        if (!array_key_exists($alias, $this->contexts)) {
            $key = $this->get_entity_key($alias);
            $this->contexts[$alias] = ($key === null) ? null : $this->report->get_entity($alias)->get_context_for_key($key);
        }
        return $this->contexts[$alias];
    }

    /**
     * Returns context of the report the row belongs to.
     *
     * @return \core\context
     */
    final public function get_report_context(): \core\context {
        if ($this->report instanceof system_report) {
            return $this->report->get_context();
        }
        return \core\context\system::instance();
    }

    /**
     * Returns cell of column.
     *
     * @param string $columnid
     * @return cell
     */
    final public function get_cell(string $columnid): cell {
        if (!isset($this->cells[$columnid])) {
            if (!isset($this->columns[$columnid])) {
                throw new coding_exception('Column not present in row: ' . $columnid);
            }
            $column = $this->report->get_column($columnid);
            if ($column->is_cell_visible($this->get_fields($columnid), $this)) {
                $this->cells[$columnid] = $this->create_cell($column);
            } else {
                $this->cells[$columnid] = new cell($this, $column, new stdClass(), null, true);
            }
        }
        return $this->cells[$columnid];
    }

    /**
     * Create cell, custom rows may expose derived values or fields for standard formatters.
     *
     * @param column $column
     * @return cell
     */
    protected function create_cell(column $column): cell {
        $columnid = $column->get_id();
        return new cell($this, $column, $this->get_fields($columnid), $this->get_value($columnid));
    }
}
