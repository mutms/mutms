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
use tool_mureport\mureport\util\query_parts;
use stdClass;
use Closure;

/**
 * Report query builder, restrictions and constraints are always applied.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class query {
    /** @var int maximum number of sort columns */
    public const MAX_SORTING = 5;
    /** @var int maximum number of rows fetched by keys */
    public const MAX_KEYS = 100;
    /** @var int maximum number of multi-search words */
    public const MAX_MULTISEARCH_WORDS = 10;
    /** @var int maximum number of present values offered by option filters */
    public const MAX_PRESENT_VALUES = 500;

    /**
     * Constructor.
     *
     * @param system_report $report report after access was checked
     */
    public function __construct(
        /** @var system_report report */
        private readonly system_report $report,
    ) {
    }

    /**
     * Returns valid filter values.
     *
     * @param request $request
     * @return array filter id => cleaned value
     */
    public function get_filter_values(request $request): array {
        $result = [];
        foreach ($this->report->get_filters() as $id => $filter) {
            if (!array_key_exists($id, $request->filters)) {
                continue;
            }
            $value = $filter->clean_value($request->filters[$id]);
            if ($value !== null) {
                $result[$id] = $value;
            }
        }
        return $result;
    }

    /**
     * Returns valid sorting.
     *
     * @param request $request
     * @return array list of ['column' => id, 'sort' => name, 'direction' => 'asc'|'desc']
     */
    public function get_sorting(request $request): array {
        if ($request->sorting === null) {
            return $this->report->get_default_sorting();
        }
        $columns = $this->report->get_columns();
        $result = [];
        foreach ($request->sorting as $sort) {
            $id = $sort['column'];
            if (!isset($columns[$id]) || !$columns[$id]->is_sortable() || isset($result[$id])) {
                continue;
            }
            $result[$id] = [
                'column' => $id,
                'sort' => $columns[$id]->resolve_sort($sort['sort'] ?? null),
                'direction' => ($sort['direction'] === 'desc') ? 'desc' : 'asc',
            ];
            if (count($result) >= self::MAX_SORTING) {
                break;
            }
        }
        return array_values($result);
    }

    /**
     * Returns valid page size.
     *
     * @param request $request
     * @return int
     */
    public function get_pagesize(request $request): int {
        if ($request->pagesize !== null && in_array($request->pagesize, $this->report->get_page_sizes(), true)) {
            return $request->pagesize;
        }
        return $this->report->get_default_page_size();
    }

    /**
     * Returns number of rows.
     *
     * @param request $request
     * @return int
     */
    public function get_count(request $request): int {
        global $DB;

        $sql = $this->build_count_sql($request);
        return $DB->count_records_sql($sql->sql, $sql->params);
    }

    /**
     * Returns SQL of count and page queries for debugging, nothing is executed.
     *
     * @param request $request
     * @return sql[] 'count' and 'rows' (without limits)
     */
    public function get_debug_sql(request $request): array {
        return [
            'count' => $this->build_count_sql($request),
            'rows' => $this->build_rows_sql($request, null)['sql'],
        ];
    }

    /**
     * Build count query.
     *
     * @param request $request
     * @return sql
     */
    private function build_count_sql(request $request): sql {
        $parts = new query_parts();
        $where = $this->build_where($request, $parts);
        $from = $this->build_from($parts);

        return (new sql("SELECT COUNT(1)\n  FROM /* from */\n WHERE {$where->sql}", $where->params))
            ->replace_comment('from', $from);
    }

    /**
     * Returns page of rows with count, the page number is lowered when there are fewer rows.
     *
     * @param request $request
     * @return result
     */
    public function get_page(request $request): result {
        $count = $this->get_count($request);
        $pagesize = $this->get_pagesize($request);
        $page = $request->page;
        if ($page * $pagesize >= $count) {
            $page = max(0, (int)ceil($count / $pagesize) - 1);
        }
        $rows = [];
        if ($count) {
            $rows = $this->fetch_rows($request, null, $page * $pagesize, $pagesize);
        }
        return new result($this->report, $rows, $count, $page, $pagesize);
    }

    /**
     * Returns rows by keys, keys of rows that do not match any more are returned as missing.
     *
     * @param request $request
     * @param string[] $keys
     * @return result
     */
    public function get_rows(request $request, array $keys): result {
        global $DB;

        $keys = array_map('strval', array_filter($keys, fn($key) => is_string($key) || is_int($key)));
        $keys = array_values(array_unique(array_filter($keys, fn($key) => self::is_valid_key($key))));
        $keys = array_slice($keys, 0, self::MAX_KEYS);
        if (!$keys) {
            return new result($this->report, [], null, $request->page, $this->get_pagesize($request), []);
        }
        $rowid = $this->report->get_rowid();
        [$insql, $inparams] = $DB->get_in_or_equal($keys, SQL_PARAMS_NAMED, 'rowkey');
        $keycondition = (new sql("/* rowid */ $insql", $inparams))->replace_comment('rowid', $rowid['sql']);

        $rows = $this->fetch_rows($request, $keycondition, 0, 0);
        $missing = array_values(array_diff($keys, array_keys($rows)));
        return new result($this->report, $rows, null, $request->page, $this->get_pagesize($request), $missing);
    }

    /**
     * Is row key valid?
     *
     * @param string $key
     * @return bool
     */
    public static function is_valid_key(string $key): bool {
        return (bool)preg_match('/^[0-9a-z_-]{1,100}$/D', $key);
    }

    /**
     * Fetch rows.
     *
     * @param request $request
     * @param sql|null $extracondition
     * @param int $offset
     * @param int $limit
     * @return row[] key => row
     */
    private function fetch_rows(request $request, ?sql $extracondition, int $offset, int $limit): array {
        global $DB;

        ['sql' => $sql, 'columns' => $columns, 'joinedaliases' => $joinedaliases, 'bulkaction' => $bulkaction]
            = $this->build_rows_sql($request, $extracondition);

        $rows = [];
        $records = $DB->get_recordset_sql($sql->sql, $sql->params, $offset, $limit);
        foreach ($records as $record) {
            $key = (string)$record->rowid;
            if (!self::is_valid_key($key)) {
                debugging('Invalid row key: ' . $key, DEBUG_DEVELOPER);
                continue;
            }
            if (isset($rows[$key])) {
                debugging('Duplicate row key: ' . $key, DEBUG_DEVELOPER);
                continue;
            }
            $columnfields = [];
            foreach ($columns as $i => $column) {
                $fields = new stdClass();
                foreach ($column->get_fields() as $name => $unused) {
                    $fields->$name = $record->{"c{$i}_{$name}"};
                }
                $columnfields[$column->get_id()] = $fields;
            }
            $entitykeys = [];
            foreach ($joinedaliases as $alias) {
                $entitykeys[$alias] = $record->{"k_$alias"};
            }
            $row = $this->report->create_row($key, $columnfields, $entitykeys);
            $row->set_muted(!empty($record->rowmuted));
            if ($bulkaction) {
                $fields = new stdClass();
                foreach ($bulkaction->get_fields() as $name => $unused) {
                    $fields->$name = $record->{"b_{$name}"};
                }
                $row->set_bulk_action($bulkaction, $fields);
            }
            $rows[$key] = $row;
        }
        $records->close();

        return $rows;
    }

    /**
     * Build rows query.
     *
     * @param request $request
     * @param sql|null $extracondition
     * @return array ['sql' => sql, 'columns' => column[], 'joinedaliases' => string[], 'bulkaction' => ?bulk_action]
     */
    private function build_rows_sql(request $request, ?sql $extracondition): array {
        $parts = new query_parts();
        $where = $this->build_where($request, $parts);
        if ($extracondition) {
            $where = sql::join(' AND ', [$where, $extracondition]);
        }

        $rowid = $this->report->get_rowid();
        $parts->add_aliases($rowid['aliases']);
        $selects = [$rowid['sql']->wrap('', ' AS rowid')];
        $rowmuted = $this->report->get_row_muted();
        if ($rowmuted) {
            $parts->add_aliases($rowmuted['aliases']);
            $selects[] = $rowmuted['sql']->wrap('CASE WHEN (', ') THEN 1 ELSE 0 END AS rowmuted');
        }

        $columns = array_values($this->report->get_columns());
        foreach ($columns as $i => $column) {
            $parts->add_aliases($column->get_aliases());
            $parts->add_helper_joins($column->get_helper_joins());
            foreach ($column->get_fields() as $name => $expression) {
                $selects[] = $expression->wrap('', " AS c{$i}_{$name}");
            }
        }

        $bulkaction = $request->bulkaction === null ? null : ($this->report->get_bulk_actions()[$request->bulkaction] ?? null);
        if ($bulkaction) {
            $parts->add_aliases([$bulkaction->get_alias()]);
            foreach ($bulkaction->get_fields() as $name => $expression) {
                $selects[] = $expression->wrap('', " AS b_{$name}");
            }
        }

        $orderby = $this->build_orderby($request, $parts);

        $joinedaliases = $this->get_joined_aliases($parts);
        foreach ($joinedaliases as $alias) {
            $selects[] = "$alias." . $this->report->get_entity($alias)->get_key() . " AS k_$alias";
        }

        $from = $this->build_from($parts);
        $select = sql::join(",\n       ", $selects);

        $sql = (new sql("SELECT /* select */\n  FROM /* from */\n WHERE {$where->sql}\n ORDER BY /* orderby */", $where->params))
            ->replace_comment('select', $select)
            ->replace_comment('from', $from)
            ->replace_comment('orderby', $orderby);

        return ['sql' => $sql, 'columns' => $columns, 'joinedaliases' => $joinedaliases, 'bulkaction' => $bulkaction];
    }

    /**
     * Returns options of filter for UI.
     *
     * Filters with present values only offer distinct values of rows allowed by restrictions and constraints,
     * other filters and search are ignored; selected values are always included.
     *
     * @param string $filterid
     * @param string[] $selected currently selected values
     * @return array|null list of ['value' => string, 'label' => HTML from clean_string()], null if filter has no options
     */
    public function get_filter_options(string $filterid, array $selected = []): ?array {
        $filter = $this->report->get_filters()[$filterid] ?? null;
        if (!$filter || !method_exists($filter, 'get_options')) {
            return null;
        }
        $labels = $filter->get_options();
        if (!$filter->is_present_values_only()) {
            $result = [];
            foreach ($labels as $value => $label) {
                $result[] = ['value' => (string)$value, 'label' => clean_string($label)];
            }
            return $result;
        }

        $present = $this->get_present_values($filter);
        $values = array_combine($present, $present);
        foreach ($selected as $value) {
            if (is_scalar($value) && (string)$value !== '') {
                $values[(string)$value] = (string)$value;
            }
        }

        $options = [];
        foreach ($values as $value) {
            $options[$value] = $labels[$value] ?? $value;
        }
        \core_collator::asort($options);
        $result = [];
        foreach ($options as $value => $label) {
            $result[] = ['value' => (string)$value, 'label' => clean_string($label)];
        }
        return $result;
    }

    /**
     * Returns distinct values of filter expression in rows allowed by restrictions and constraints.
     *
     * User filters and search are ignored, at most MAX_PRESENT_VALUES values are returned.
     *
     * @param filter $filter
     * @param string[]|null $only return only these values when present
     * @return string[] non-empty values
     */
    public function get_present_values(filter $filter, ?array $only = null): array {
        global $DB;

        if ($only === []) {
            return [];
        }
        $parts = new query_parts();
        $where = $this->build_where(new request(), $parts);
        $parts->add_aliases($filter->get_aliases());
        $parts->add_helper_joins($filter->get_helper_joins());
        $from = $this->build_from($parts);

        $sql = (new sql("SELECT DISTINCT /* expression */ AS value FROM /* from */ WHERE {$where->sql} /* only */", $where->params))
            ->replace_comment('expression', $filter->get_expression())
            ->replace_comment('from', $from);
        if ($only === null) {
            $sql = $sql->replace_comment('only', '');
        } else {
            [$insql, $params] = $DB->get_in_or_equal(array_values($only), SQL_PARAMS_NAMED, 'only');
            $sql = $sql->replace_comment('only', (new sql("AND /* expression */ $insql", $params))
                ->replace_comment('expression', $filter->get_expression()));
        }
        $values = [];
        $records = $DB->get_recordset_sql($sql->sql, $sql->params, 0, self::MAX_PRESENT_VALUES);
        foreach ($records as $record) {
            if ($record->value !== null && $record->value !== '') {
                $values[(string)$record->value] = (string)$record->value;
            }
        }
        $records->close();
        return array_values($values);
    }

    /**
     * Returns keys of all rows in sort order, for export in chunks.
     *
     * @param request $request
     * @return string[]
     */
    public function get_keys(request $request): array {
        global $DB;

        $parts = new query_parts();
        $where = $this->build_where($request, $parts);
        $rowid = $this->report->get_rowid();
        $parts->add_aliases($rowid['aliases']);
        $orderby = $this->build_orderby($request, $parts);
        $from = $this->build_from($parts);

        $sql = (new sql("SELECT /* rowid */ AS rowid FROM /* from */ WHERE {$where->sql} ORDER BY /* orderby */", $where->params))
            ->replace_comment('rowid', $rowid['sql'])
            ->replace_comment('from', $from)
            ->replace_comment('orderby', $orderby);

        $keys = [];
        $records = $DB->get_recordset_sql($sql->sql, $sql->params);
        foreach ($records as $record) {
            $key = (string)$record->rowid;
            if (self::is_valid_key($key)) {
                $keys[$key] = $key;
            }
        }
        $records->close();
        return array_values($keys);
    }

    /**
     * Process all rows in chunks of sorted rows, memory use does not depend on number of rows.
     *
     * Rows are fetched by keys, rows that do not match any more when their chunk is fetched are skipped.
     *
     * @param request $request
     * @param Closure $callback function(result $chunk): void
     * @param int $chunksize
     */
    public function export_chunks(request $request, Closure $callback, int $chunksize = self::MAX_KEYS): void {
        $chunksize = max(1, min($chunksize, self::MAX_KEYS));
        foreach (array_chunk($this->get_keys($request), $chunksize) as $keys) {
            $chunk = $this->get_rows($request, $keys);
            if ($chunk->rows) {
                $callback($chunk);
            }
        }
    }

    /**
     * Build ORDER BY from sorting with row key as final tie-breaker.
     *
     * @param request $request
     * @param query_parts $parts
     * @return sql
     */
    private function build_orderby(request $request, query_parts $parts): sql {
        $orderby = [];
        foreach ($this->get_sorting($request) as $sort) {
            $column = $this->report->get_column($sort['column']);
            $parts->add_aliases($column->get_aliases());
            $parts->add_helper_joins($column->get_helper_joins());
            $direction = ($sort['direction'] === 'desc') ? 'DESC' : 'ASC';
            foreach ($column->get_sort_expressions($sort['sort']) as $expression) {
                $orderby[] = $expression->wrap('CASE WHEN ', ' IS NULL THEN 1 ELSE 0 END');
                $orderby[] = $expression->wrap('', ' ' . $direction);
            }
        }
        $orderby[] = $this->report->get_rowid()['sql']->wrap('', ' ASC');
        return sql::join(', ', $orderby);
    }

    /**
     * Build WHERE condition from restrictions and filters.
     *
     * @param request $request
     * @param query_parts $parts
     * @return sql
     */
    private function build_where(request $request, query_parts $parts): sql {
        $conditions = [];
        foreach ($this->report->get_restrictions() as $restriction) {
            $parts->add_aliases($restriction['aliases']);
            $conditions[] = $restriction['sql']->wrap('(', ')');
        }
        $filters = $this->report->get_filters();
        foreach ($this->get_filter_values($request) as $id => $value) {
            $filter = $filters[$id];
            $parts->add_aliases($filter->get_aliases());
            $parts->add_helper_joins($filter->get_helper_joins());
            $conditions[] = $filter->get_sql($value);
        }
        $multisearch = $this->get_multisearch_sql($request, $parts);
        if ($multisearch) {
            $conditions[] = $multisearch;
        }
        if (!$conditions) {
            return new sql('1=1');
        }
        return sql::join(' AND ', $conditions);
    }

    /**
     * Returns multi-search condition.
     *
     * Every word must match one of the multi-search filters, for example text filters or integer id filters.
     * Characters that may be stored as HTML entities separate words, so values match in both forms;
     * single Latin letters are ignored ("it's", "R&D"), text without other words is matched as a whole
     * in plain, htmlspecialchars() and clean_string() forms.
     *
     * @param request $request
     * @param query_parts $parts
     * @return sql|null
     */
    private function get_multisearch_sql(request $request, query_parts $parts): ?sql {
        $filters = $this->report->get_multisearch_filters();
        $text = \core_text::substr(trim($request->multisearch), 0, 255);
        if (!$filters || $text === '') {
            return null;
        }
        $words = preg_split('/[\s&<>"\']+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $words = array_filter($words, fn(string $word) => !preg_match('/^\p{Latin}$/uD', $word));
        if ($words) {
            $words = array_map(fn(string $word) => [$word], array_slice(array_unique($words), 0, self::MAX_MULTISEARCH_WORDS));
        } else {
            $whole = preg_replace('/\s+/u', ' ', $text);
            $words = [array_unique([$whole, htmlspecialchars($whole, ENT_QUOTES), clean_string($whole)])];
        }

        $conditions = [];
        foreach ($words as $variants) {
            $matches = [];
            foreach ($filters as $filter) {
                foreach ($variants as $variant) {
                    $match = $filter->get_multisearch_sql($variant);
                    if ($match === null) {
                        continue;
                    }
                    $parts->add_aliases($filter->get_aliases());
                    $parts->add_helper_joins($filter->get_helper_joins());
                    $matches[] = $match;
                }
            }
            if (!$matches) {
                return new sql('1=0');
            }
            $conditions[] = sql::join(' OR ', $matches)->wrap('(', ')');
        }
        return sql::join(' AND ', $conditions)->wrap('(', ')');
    }

    /**
     * Build FROM part, lazy joins only when used.
     *
     * @param query_parts $parts
     * @return sql
     */
    private function build_from(query_parts $parts): sql {
        $main = $this->report->get_main_entity();
        $mainalias = $main->get_alias();

        $needed = array_flip($this->get_joined_aliases($parts));
        unset($needed[$mainalias]);
        $helperjoins = [];
        foreach ($parts->get_helper_joins() as $helperalias) {
            [$alias] = explode('_', $helperalias, 2);
            $this->report->get_entity($alias);
            if ($alias !== $mainalias && !isset($needed[$alias])) {
                throw new \core\exception\coding_exception('Helper join of entity that is not used: ' . $helperalias);
            }
            $helperjoins[$alias][$helperalias] = $helperalias;
        }

        $sqls = [$this->report->get_source($mainalias)->wrap('', " $mainalias")];
        $sqls = array_merge($sqls, $this->get_helper_joins($mainalias, $helperjoins));
        foreach ($this->report->get_entity_aliases() as $alias) {
            if (!isset($needed[$alias])) {
                continue;
            }
            $join = $this->report->get_join($alias);
            $type = $join->inner ? 'JOIN' : 'LEFT JOIN';
            $sqls[] = sql::join(' ', [$this->report->get_source($alias)->wrap("$type ", " $alias ON"), $join->on]);
            $sqls = array_merge($sqls, $this->get_helper_joins($alias, $helperjoins));
        }

        return sql::join("\n", $sqls);
    }

    /**
     * Returns aliases of all entities in query including main entity and parents of used entities.
     *
     * @param query_parts $parts
     * @return string[] in entity order
     */
    private function get_joined_aliases(query_parts $parts): array {
        $mainalias = $this->report->get_main_entity()->get_alias();
        $needed = [$mainalias => true];
        $aliases = $parts->get_aliases();
        foreach ($this->report->get_entity_aliases() as $alias) {
            if ($alias !== $mainalias && !$this->report->get_join($alias)->lazy) {
                $aliases[] = $alias;
            }
        }
        foreach ($aliases as $alias) {
            while (!isset($needed[$alias])) {
                $needed[$alias] = true;
                $alias = $this->report->get_join($alias)->parentalias;
            }
        }
        return array_values(array_filter($this->report->get_entity_aliases(), fn($alias) => isset($needed[$alias])));
    }

    /**
     * Returns helper joins of entity.
     *
     * @param string $alias
     * @param array $helperjoins
     * @return sql[]
     */
    private function get_helper_joins(string $alias, array $helperjoins): array {
        if (empty($helperjoins[$alias])) {
            return [];
        }
        $entity = $this->report->get_entity($alias);
        $names = $helperjoins[$alias];
        sort($names);
        $result = [];
        foreach ($names as $helperalias) {
            $result[] = $entity->get_helper_join($helperalias);
        }
        return $result;
    }
}
