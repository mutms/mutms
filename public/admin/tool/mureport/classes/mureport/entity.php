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

use tool_mulib\local\sql;
use core\exception\coding_exception;
use core\lang_string;

/**
 * Report entity: one table with its columns and filters.
 *
 * The alias is the real SQL table alias, helper tables of the entity use alias_suffix.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class entity {
    /** @var array defined columns, selector => column[] */
    private array $columns = [];
    /** @var array defined filters, selector => filter[] */
    private array $filters = [];
    /** @var bool|null definition-only mode of the report, null before the entity is added to a report */
    private ?bool $definitiononly = null;
    /** @var lang_string|string|null title of this entity in the report, null means default title */
    private lang_string|string|null $title = null;

    /**
     * Constructor.
     *
     * @param string $alias entity alias naming its role in the report
     */
    public function __construct(
        /** @var string entity alias */
        protected readonly string $alias
    ) {
        base::validate_alias($alias);
    }

    /**
     * Returns entity alias.
     *
     * @return string
     */
    final public function get_alias(): string {
        return $this->alias;
    }

    /**
     * Set definition-only mode of the report, called when the entity is added to a report.
     *
     * @param bool $definitiononly
     */
    final public function set_definition_only(bool $definitiononly): void {
        if ($this->definitiononly !== null) {
            throw new coding_exception('Entity is already in a report: ' . $this->alias);
        }
        $this->definitiononly = $definitiononly;
    }

    /**
     * Is the report a definition without constraints?
     *
     * @return bool
     */
    final public function is_definition_only(): bool {
        if ($this->definitiononly === null) {
            throw new coding_exception('Entity is not in a report: ' . $this->alias);
        }
        return $this->definitiononly;
    }

    /**
     * Returns default source of entity rows, written as it appears in FROM and JOIN clauses.
     *
     * Usually a table, for example new sql('{user}'), or a derived table in parentheses, for example enrolment
     * counts "(SELECT userid, COUNT(id) AS enrolments FROM {user_enrolments} GROUP BY userid)" with get_key()
     * returning 'userid'. Reports may use another source with the same fields in set_main_entity() and join.
     *
     * @return sql
     */
    abstract public function get_default_source(): sql;

    /**
     * Returns entity key field.
     *
     * @return string
     */
    public function get_key(): string {
        return 'id';
    }

    /**
     * Returns context of entity record, used by rows.
     *
     * @param int|string $key entity key value
     * @return \core\context|null null if entity has no context or it does not exist
     */
    public function get_context_for_key(int|string $key): ?\core\context {
        return null;
    }

    /**
     * Returns SQL expression with context id of entity record, for example "program.contextid".
     *
     * Used by capability restrictions checking each row in its own context.
     *
     * @return sql|null null if entity has no context
     */
    public function get_context_sql(): ?sql {
        return null;
    }

    /**
     * Returns default entity title.
     *
     * @return string
     */
    abstract protected function get_default_title(): string;

    /**
     * Set title naming the role of this entity in the report, for example "Allocated by" for a second user entity.
     *
     * @param lang_string|string $title
     * @return static
     */
    final public function set_title(lang_string|string $title): static {
        $this->title = $title;
        return $this;
    }

    /**
     * Returns entity title.
     *
     * @return string
     */
    final public function get_title(): string {
        return isset($this->title) ? (string)$this->title : $this->get_default_title();
    }

    /**
     * Returns names of all columns and placeholders, no definitions are built and nothing is checked.
     *
     * @return string[]
     */
    abstract public function get_column_names(): array;

    /**
     * Define columns of selector, without any availability or access checks.
     *
     * Selector is usually a column name; groups return all their columns, old names of renamed columns
     * return the new column (reuse other selectors through get_selector_columns()). Placeholders return
     * one placeholder column named as the selector in definition-only mode and zero or more real columns otherwise.
     *
     * @param string $selector
     * @return column[] empty for unknown selectors
     */
    abstract protected function define_columns(string $selector): array;

    /**
     * Returns names of all filters and placeholders, no definitions are built and nothing is checked.
     *
     * @return string[]
     */
    abstract public function get_filter_names(): array;

    /**
     * Define filters of selector, without any availability or access checks.
     *
     * Same rules as define_columns().
     *
     * @param string $selector
     * @return filter[] empty for unknown selectors
     */
    abstract protected function define_filters(string $selector): array;

    /**
     * Returns helper join.
     *
     * @param string $helperalias alias_suffix
     * @return sql complete JOIN clause
     */
    public function get_helper_join(string $helperalias): sql {
        throw new coding_exception('Unknown helper join: ' . $helperalias);
    }

    /**
     * Create column of this entity.
     *
     * @param string $name
     * @param lang_string|string $title
     * @param string $type
     * @return column
     */
    final protected function create_column(string $name, lang_string|string $title, string $type): column {
        return new column($this->alias, $name, $title, $type);
    }

    /**
     * Create integer column "id" of the entity record id, titled for example "Tenant ID".
     *
     * @return column
     */
    final protected function create_id_column(): column {
        return $this->create_column('id', new lang_string('entityid', 'tool_mureport', $this->get_title()), column::TYPE_INTEGER)
            ->add_field('id', "{$this->alias}.id")
            ->set_sortable(true);
    }

    /**
     * Create number filter "id" of the entity record id supporting multi-search, titled for example "Tenant ID".
     *
     * @return filter
     */
    final protected function create_id_filter(): filter {
        $title = new lang_string('entityid', 'tool_mureport', $this->get_title());
        return (new filter\number($this->alias, 'id', $title, "{$this->alias}.id"))->set_multisearch();
    }

    /**
     * Create actions column, a menu of row actions.
     *
     * @param string $name
     * @param lang_string|string $title
     * @return column
     */
    final protected function create_actions_column(string $name, lang_string|string $title): column {
        return new column($this->alias, $name, $title, column::TYPE_ACTIONS);
    }

    /**
     * Create placeholder column, returned for placeholder selectors in definition-only mode only.
     *
     * @param string $name
     * @param lang_string|string $title
     * @return column
     */
    final protected function create_placeholder_column(string $name, lang_string|string $title): column {
        return new column($this->alias, $name, $title, column::TYPE_PLACEHOLDER);
    }

    /**
     * Create placeholder filter, returned for placeholder selectors in definition-only mode only.
     *
     * @param string $name
     * @param lang_string|string $title
     * @return filter
     */
    final protected function create_placeholder_filter(string $name, lang_string|string $title): filter {
        return new filter\placeholder($this->alias, $name, $title, '');
    }

    /**
     * Returns columns of selector, each selector is defined once.
     *
     * @param string $selector
     * @return column[] id => column
     */
    final public function get_selector_columns(string $selector): array {
        if (!array_key_exists($selector, $this->columns)) {
            $columns = [];
            foreach ($this->define_columns($selector) as $column) {
                if (!$column instanceof column || $column->get_alias() !== $this->alias) {
                    throw new coding_exception('Invalid column of selector: ' . $this->alias . ':' . $selector);
                }
                base::validate_placeholder(
                    $column->is_placeholder(),
                    $column->get_name() === $selector,
                    $this->is_definition_only(),
                    $this->alias . ':' . $selector
                );
                $columns[$column->get_id()] = $column;
            }
            $this->columns[$selector] = $columns;
        }
        return $this->columns[$selector];
    }

    /**
     * Returns filters of selector, each selector is defined once.
     *
     * @param string $selector
     * @return filter[] id => filter
     */
    final public function get_selector_filters(string $selector): array {
        if (!array_key_exists($selector, $this->filters)) {
            $filters = [];
            foreach ($this->define_filters($selector) as $filter) {
                if (!$filter instanceof filter || $filter->get_alias() !== $this->alias) {
                    throw new coding_exception('Invalid filter of selector: ' . $this->alias . ':' . $selector);
                }
                base::validate_placeholder(
                    $filter->is_placeholder(),
                    $filter->get_name() === $selector,
                    $this->is_definition_only(),
                    $this->alias . ':' . $selector
                );
                $filters[$filter->get_id()] = $filter;
            }
            $this->filters[$selector] = $filters;
        }
        return $this->filters[$selector];
    }

    /**
     * Returns column by name.
     *
     * @param string $name
     * @return column
     */
    final public function get_column(string $name): column {
        $id = $this->alias . ':' . $name;
        $columns = $this->get_selector_columns($name);
        if (!isset($columns[$id])) {
            throw new coding_exception('Unknown column: ' . $id);
        }
        return $columns[$id];
    }

    /**
     * Returns filter by name.
     *
     * @param string $name
     * @return filter
     */
    final public function get_filter(string $name): filter {
        $id = $this->alias . ':' . $name;
        $filters = $this->get_selector_filters($name);
        if (!isset($filters[$id])) {
            throw new coding_exception('Unknown filter: ' . $id);
        }
        return $filters[$id];
    }
}
