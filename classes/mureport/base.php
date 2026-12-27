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

use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\preferences;
use tool_mulib\local\context_map;
use tool_mulib\local\sql;
use core\exception\coding_exception;
use core\lang_string;
use stdClass;

/**
 * Report definition shared by system reports and datasources.
 *
 * Instances are made by make_instance() of the report class with constraints, or by make_definition()
 * without constraints for listing what the report offers. The constructor calls define(), columns and
 * filters are created from selectors when the report is resolved for the current user and constraints.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base {
    /** @var int maximum length of names and aliases, SQL identifiers are composed from them */
    public const MAX_NAME_LENGTH = 50;
    /** @var string[] words that cannot be used as aliases */
    private const RESERVED_ALIASES = [
        'all', 'analyse', 'analyze', 'and', 'any', 'array', 'as', 'asc', 'authorization', 'between', 'binary', 'both', 'by',
        'case', 'cast', 'check', 'collate', 'column', 'constraint', 'create', 'cross', 'current', 'default', 'delete',
        'desc', 'distinct', 'do', 'else', 'end', 'except', 'exists', 'false', 'fetch', 'for', 'foreign', 'from', 'full',
        'grant', 'group', 'having', 'ilike', 'in', 'index', 'inner', 'insert', 'intersect', 'interval', 'into', 'is',
        'isnull', 'join', 'key', 'keys', 'lateral', 'leading', 'left', 'like', 'limit', 'localtime', 'localtimestamp',
        'natural', 'not', 'notnull', 'null', 'offset', 'on', 'only', 'or', 'order', 'outer', 'over', 'overlaps', 'primary',
        'range', 'rank', 'references', 'returning', 'right', 'row', 'rowid', 'rows', 'select', 'session', 'similar',
        'some', 'symmetric', 'system', 'table', 'then', 'to', 'trailing', 'true', 'union', 'unique', 'update', 'user',
        'using', 'values', 'variadic', 'verbose', 'when', 'where', 'window', 'with',
    ];

    /** @var bool definition-only mode, no constraints, no checks and no queries */
    private bool $definitiononly;
    /** @var array|null constraint values, name => scalar or null */
    private ?array $constraints = null;
    /** @var array records loaded by get_cached_record() and get_constraint_record(), table => id => record or null */
    private array $recordcache = [];
    /** @var bool definition resolved, ready for queries */
    private bool $resolved = false;
    /** @var bool restrictions resolved for the current user and constraints */
    private bool $restricted = false;
    /** @var bool restrictions leave no rows whatever the filters */
    private bool $alwaysempty = false;
    /** @var lang_string|string|null message shown instead of always empty report */
    private lang_string|string|null $alwaysemptymessage = null;
    /** @var array entities, alias => ['entity' => entity, 'join' => join|null, 'source' => sql] */
    private array $entities = [];
    /** @var string|null alias of main entity */
    private ?string $mainalias = null;
    /** @var array default column selectors, list of ['selector' => string, 'checkcolumn' => bool, 'checkcell' => bool, 'showtitle' => bool] */
    private array $defaultcolumns = [];
    /** @var array default filter selectors, list of ['selector' => string, 'checkfilter' => bool, 'multisearch' => bool] */
    private array $defaultfilters = [];
    /** @var array columns defined by selectors, selector => column[] */
    private array $selectorcolumns = [];
    /** @var array filters defined by selectors, selector => filter[] */
    private array $selectorfilters = [];
    /** @var array entity columns removed from report, id => true */
    private array $removedcolumns = [];
    /** @var array entity filters removed from report, id => true */
    private array $removedfilters = [];
    /** @var column[] report columns, id => column */
    private array $columns = [];
    /** @var filter[] report filters, id => filter */
    private array $filters = [];
    /** @var array ids of columns and filters not allowed for the current user, id => true */
    private array $disallowed = [];
    /** @var array restrictions, list of ['sql' => sql, 'aliases' => string[]] */
    private array $restrictions = [];
    /** @var array capability restrictions, list of ['alias' => string, 'capability' => string] */
    private array $capabilityrestrictions = [];
    /** @var array|null row id, ['sql' => sql, 'aliases' => string[]] */
    private ?array $rowid = null;
    /** @var array|null muted rows condition, ['sql' => sql, 'aliases' => string[]] */
    private ?array $rowmuted = null;
    /** @var array default sorting, list of ['column' => id, 'sort' => ?name, 'direction' => 'asc'|'desc'] */
    private array $defaultsorting = [];
    /** @var filter[] multi-search filters, id => filter */
    private array $multisearchfilters = [];
    /** @var lang_string|string|null label of the multi-search box from code */
    private lang_string|string|null $multisearchlabel = null;
    /** @var bool export allowed by code */
    private bool $exportallowed = true;
    /** @var array filters shown after Reset, id => preset value or null */
    private array $presetfilters = [];
    /** @var \Closure|null row factory */
    private ?\Closure $rowfactory = null;
    /** @var bulk_action[] bulk actions, name => bulk action */
    private array $bulkactions = [];
    /** @var string|null mustache template rendering the table rows of one report row */
    private ?string $rowtemplate = null;
    /** @var \Closure|null data of the row template, function(row $row, array $cells): array */
    private ?\Closure $rowtemplatedata = null;

    /**
     * Constructor, use make_instance() of the report class or make_definition().
     *
     * @param bool $definitiononly
     */
    final protected function __construct(bool $definitiononly) {
        $this->definitiononly = $definitiononly;
        $this->define();
        if ($this->mainalias === null) {
            throw new coding_exception('Report has no main entity');
        }
    }

    /**
     * Make report definition without constraints, it lists columns, filters and defaults only.
     *
     * @return static
     */
    final public static function make_definition(): static {
        return new static(true);
    }

    /**
     * Make report instance, no access checks or database queries.
     *
     * Report classes have their own public static make_instance() method, parameters are constraints:
     * names [a-z][a-z0-9]*, scalar types only, nullable or default value means optional.
     *
     * @param array $constraints constraint name => scalar value or null
     * @return static
     */
    final protected static function from_constraints(array $constraints = []): static {
        foreach ($constraints as $name => $value) {
            self::validate_name((string)$name);
            if ($value !== null && !is_scalar($value)) {
                throw new coding_exception('Invalid constraint value: ' . $name);
            }
        }
        $report = new static(false);
        $report->constraints = $constraints;
        return $report;
    }

    /**
     * Is this a report definition without constraints?
     *
     * @return bool
     */
    final public function is_definition_only(): bool {
        return $this->definitiononly;
    }

    /**
     * Returns constraint values.
     *
     * @return array name => scalar or null
     */
    final public function get_constraints(): array {
        if ($this->constraints === null) {
            throw new coding_exception('Constraints are not available in definition-only mode and in define()');
        }
        return $this->constraints;
    }

    /**
     * Returns constraint value.
     *
     * @param string $name
     * @return int|string|bool|float|null
     */
    final public function get_constraint(string $name): int|string|bool|float|null {
        return $this->get_constraints()[$name] ?? null;
    }

    /**
     * Returns database record, each record is fetched only once per report instance.
     *
     * @param string $table
     * @param int $id
     * @return stdClass clone of the record
     */
    final public function get_cached_record(string $table, int $id): stdClass {
        global $DB;

        if (!isset($this->recordcache[$table][$id])) {
            $this->recordcache[$table][$id] = $DB->get_record($table, ['id' => $id], '*', MUST_EXIST);
        }
        return clone($this->recordcache[$table][$id]);
    }

    /**
     * Returns database record named by constraint value, null when the value is missing or the record does not exist.
     *
     * @param string $table
     * @param string $name constraint name with record id
     * @return stdClass|null clone of the record
     */
    final public function get_constraint_record(string $table, string $name): ?stdClass {
        global $DB;

        $id = $this->get_constraint($name);
        if ($id === null || !is_int($id)) {
            return null;
        }
        if (!array_key_exists($id, $this->recordcache[$table] ?? [])) {
            $this->recordcache[$table][$id] = $DB->get_record($table, ['id' => $id]) ?: null;
        }
        return $this->recordcache[$table][$id] ? clone($this->recordcache[$table][$id]) : null;
    }

    /**
     * Returns context named by constraint value, null when the value is missing or the context does not exist.
     *
     * @param string $name constraint name with context id
     * @return \core\context|null
     */
    final public function get_constraint_context(string $name = 'contextid'): ?\core\context {
        $id = $this->get_constraint($name);
        if ($id === null || !is_int($id)) {
            return null;
        }
        return \core\context::instance_by_id($id, IGNORE_MISSING) ?: null;
    }

    /**
     * Validate name of column, filter, field or action.
     *
     * @param string $name
     * @param bool $allowfamilyitem allow name:item of column families, item length is not limited
     */
    public static function validate_name(string $name, bool $allowfamilyitem = false): void {
        if ($allowfamilyitem && preg_match('/^[a-z][a-z0-9]*:[a-zA-Z0-9_-]+$/D', $name)) {
            return;
        }
        if (!preg_match('/^[a-z][a-z0-9]*$/D', $name)) {
            throw new coding_exception('Invalid name: ' . $name);
        }
        if (strlen($name) > self::MAX_NAME_LENGTH) {
            throw new coding_exception('Name is too long: ' . $name);
        }
    }

    /**
     * Validate entity alias.
     *
     * @param string $alias
     */
    public static function validate_alias(string $alias): void {
        self::validate_name($alias);
        if (in_array($alias, self::RESERVED_ALIASES, true)) {
            throw new coding_exception('Reserved alias: ' . $alias);
        }
    }

    /**
     * Validate placeholder contract of columns and filters returned for a selector.
     *
     * @param bool $placeholder item is a placeholder
     * @param bool $named item name is the selector
     * @param bool $definitiononly
     * @param string $selector for error messages
     */
    public static function validate_placeholder(bool $placeholder, bool $named, bool $definitiononly, string $selector): void {
        if (!$placeholder) {
            return;
        }
        if (!$definitiononly) {
            throw new coding_exception('Placeholder outside of definition-only mode: ' . $selector);
        }
        if (!$named) {
            throw new coding_exception('Placeholder must be named as its selector: ' . $selector);
        }
    }

    /**
     * Define entities, default columns and filters, restrictions and bulk actions, never reads constraints.
     */
    abstract protected function define(): void;

    /**
     * Add restrictions based on constraints, called when the report is resolved.
     */
    protected function apply_constraints(): void {
    }

    /**
     * Resolve restrictions from constraints and capabilities, no queries of report rows.
     */
    private function ensure_restricted(): void {
        if ($this->restricted) {
            return;
        }
        if ($this->definitiononly) {
            throw new coding_exception('Report definition cannot be resolved');
        }
        $this->restricted = true;
        $this->apply_constraints();
        foreach ($this->capabilityrestrictions as $restriction) {
            $this->add_capability_restriction_sql($restriction['alias'], $restriction['capability']);
        }
    }

    /**
     * Mark the report as always empty for the current user and constraints, called from apply_constraints().
     *
     * For example a manager report of a user without subordinates: blocks and links are hidden
     * and the report page shows the message instead of an empty table.
     *
     * @param lang_string|string|null $message plain text explaining why there is nothing, null means default
     */
    final protected function set_always_empty(lang_string|string|null $message = null): void {
        $this->add_restriction('1=2', [$this->get_main_entity()->get_alias()]);
        $this->alwaysempty = true;
        $this->alwaysemptymessage ??= $message;
    }

    /**
     * Is the report empty for the current user whatever the filters, known without querying rows?
     *
     * Only restrictions are resolved and capability restrictions are checked for any context with the capability,
     * use it to hide blocks, links and navigation; access is checked separately.
     *
     * @return bool
     */
    final public function is_always_empty(): bool {
        global $DB, $USER;
        $this->ensure_restricted();
        if ($this->alwaysempty) {
            return true;
        }
        foreach ($this->capabilityrestrictions as $restriction) {
            $query = context_map::get_contexts_by_capability_query($restriction['capability'], (int)$USER->id, new sql('1=1'));
            if (!$DB->record_exists_sql($query->sql, $query->params)) {
                $this->set_always_empty();
                return true;
            }
        }
        return false;
    }

    /**
     * Returns plain text message shown instead of always empty report.
     *
     * @return string
     */
    final public function get_always_empty_message(): string {
        return (string)($this->alwaysemptymessage ?? get_string('ui_noresults', 'tool_mureport'));
    }

    /**
     * Resolve the report on first use: constraints, default selectors, column and filter checks,
     * multi-search, preset filters and sorting.
     *
     * Report access checks do not need resolving.
     */
    private function ensure_resolved(): void {
        if ($this->resolved) {
            return;
        }
        if ($this->definitiononly) {
            throw new coding_exception('Report definition cannot be resolved');
        }
        $this->resolved = true;
        $strict = !$this->is_configured();
        $this->ensure_restricted();
        foreach ($this->get_column_entries() as $entry) {
            foreach ($this->get_selector_columns($entry['selector']) as $id => $column) {
                if (isset($this->columns[$id]) || isset($this->disallowed['column:' . $id])) {
                    continue;
                }
                $column->set_checks($entry['checkcolumn'], $entry['checkcell']);
                $column->set_title_visible($entry['showtitle']);
                if (isset($entry['title'])) {
                    $column->set_custom_title($entry['title']);
                }
                if (
                    isset($entry['formatter']) && $id === $entry['selector']
                        && isset($column->get_formatter_choices()[$entry['formatter']])
                ) {
                    $column->set_default_formatter($entry['formatter']);
                }
                if (isset($entry['format']) && $id === $entry['selector']) {
                    $column->set_format_options($entry['format']);
                }
                if ($column->is_available() && $column->is_allowed()) {
                    $this->columns[$id] = $column;
                } else {
                    $this->disallowed['column:' . $id] = true;
                }
            }
        }
        foreach ($this->get_filter_entries() as $entry) {
            foreach ($this->get_selector_filters($entry['selector']) as $id => $filter) {
                if (isset($this->filters[$id]) || isset($this->disallowed['filter:' . $id])) {
                    continue;
                }
                $filter->set_checks($entry['checkfilter']);
                if (isset($entry['title'])) {
                    $filter->set_custom_title($entry['title']);
                }
                if ($filter->is_available() && $filter->is_allowed()) {
                    $this->filters[$id] = $filter;
                    if ($entry['multisearch'] && $filter->supports_multisearch()) {
                        $this->multisearchfilters[$id] = $filter;
                    }
                } else {
                    $this->disallowed['filter:' . $id] = true;
                }
            }
            if ($strict && $entry['multisearch']) {
                $filters = $this->get_selector_filters($entry['selector']);
                if (!array_filter($filters, fn(filter $filter) => $filter->supports_multisearch())) {
                    throw new coding_exception('Filter does not support multi-search: ' . $entry['selector']);
                }
            }
        }
        $configuredpresets = $this->get_configured_preset_filters();
        if ($configuredpresets !== null) {
            $this->presetfilters = $configuredpresets;
        }
        foreach ($this->presetfilters as $id => $value) {
            if (isset($this->disallowed['filter:' . $id])) {
                unset($this->presetfilters[$id]);
                continue;
            }
            if (!isset($this->filters[$id])) {
                if (!$strict) {
                    unset($this->presetfilters[$id]);
                    continue;
                }
                throw new coding_exception('Preset filter is not in report: ' . $id);
            }
            if ($value !== null) {
                $value = $this->filters[$id]->clean_value($value);
                if ($value === null && $configuredpresets === null) {
                    throw new coding_exception('Invalid preset filter value: ' . $id);
                }
                $this->presetfilters[$id] = $value;
            }
        }
        foreach ($this->defaultsorting as $i => $sort) {
            $missing = !$strict && !isset($this->columns[$sort['column']]);
            if ($missing || isset($this->disallowed['column:' . $sort['column']])) {
                unset($this->defaultsorting[$i]);
                continue;
            }
            $column = $this->get_column($sort['column']);
            if (!$column->is_sortable()) {
                throw new coding_exception('Default sorting column is not sortable: ' . $sort['column']);
            }
            if ($sort['sort'] !== null && $column->resolve_sort($sort['sort']) !== $sort['sort']) {
                throw new coding_exception('Unknown default sort: ' . $sort['column'] . ' ' . $sort['sort']);
            }
            $this->defaultsorting[$i]['sort'] = $column->resolve_sort($sort['sort']);
        }
        $this->defaultsorting = array_values($this->defaultsorting);
    }

    /**
     * Set main entity, its rows are the report rows.
     *
     * @param entity $entity
     * @param sql|null $source source of entity rows as in FROM clause, null means entity default source
     * @return entity
     */
    final protected function set_main_entity(entity $entity, ?sql $source = null): entity {
        if ($this->mainalias !== null) {
            throw new coding_exception('Main entity is already set');
        }
        $entity->set_definition_only($this->definitiononly);
        $this->mainalias = $entity->get_alias();
        $this->entities[$this->mainalias] = [
            'entity' => $entity,
            'join' => null,
            'source' => $source ?? $entity->get_default_source(),
        ];
        return $entity;
    }

    /**
     * Add joined entity.
     *
     * @param entity $entity
     * @param join $join
     * @return entity
     */
    final protected function add_entity(entity $entity, join $join): entity {
        $alias = $entity->get_alias();
        if (isset($this->entities[$alias])) {
            throw new coding_exception('Duplicate entity alias: ' . $alias);
        }
        if (!isset($this->entities[$join->parentalias])) {
            throw new coding_exception('Unknown parent alias: ' . $join->parentalias);
        }
        $entity->set_definition_only($this->definitiononly);
        $this->entities[$alias] = [
            'entity' => $entity,
            'join' => $join,
            'source' => $join->source ?? $entity->get_default_source(),
        ];
        return $entity;
    }

    /**
     * Returns entity.
     *
     * @param string $alias
     * @return entity
     */
    final public function get_entity(string $alias): entity {
        if (!isset($this->entities[$alias])) {
            throw new coding_exception('Unknown entity alias: ' . $alias);
        }
        return $this->entities[$alias]['entity'];
    }

    /**
     * Returns main entity.
     *
     * @return entity
     */
    final public function get_main_entity(): entity {
        return $this->get_entity($this->mainalias);
    }

    /**
     * Returns entity aliases, parents are always before their children.
     *
     * @return string[]
     */
    final public function get_entity_aliases(): array {
        return array_keys($this->entities);
    }

    /**
     * Returns source of entity rows as in FROM and JOIN clauses.
     *
     * @param string $alias
     * @return sql
     */
    final public function get_source(string $alias): sql {
        $this->get_entity($alias);
        return $this->entities[$alias]['source'];
    }

    /**
     * Returns join of entity.
     *
     * @param string $alias
     * @return join|null null for main entity
     */
    final public function get_join(string $alias): ?join {
        $this->get_entity($alias);
        return $this->entities[$alias]['join'];
    }

    /**
     * Parse default selector entries.
     *
     * @param array $entries selector, or selector => flags
     * @param array $flags flag name => default value
     * @return array list of ['selector' => string] + flags
     */
    private static function parse_selectors(array $entries, array $flags): array {
        $result = [];
        foreach ($entries as $key => $value) {
            if (is_int($key)) {
                $selector = $value;
                $options = [];
            } else {
                $selector = $key;
                $options = $value;
            }
            if (!is_string($selector) || $selector === '' || !is_array($options)) {
                throw new coding_exception('Invalid selector entry');
            }
            $unknown = array_diff_key($options, $flags);
            if ($unknown) {
                throw new coding_exception('Unknown selector flag: ' . implode(', ', array_keys($unknown)));
            }
            $entry = ['selector' => $selector];
            foreach ($flags as $flag => $default) {
                $entry[$flag] = (bool)($options[$flag] ?? $default);
            }
            $result[] = $entry;
        }
        return $result;
    }

    /**
     * Set default columns, administrators may change them in overlays.
     *
     * Entries are selectors, for example 'auser:email' or 'auser:allprofilefields', optionally with flags:
     * 'auser:email' => ['checkcolumn' => false, 'checkcell' => false] for integrations,
     * 'auser:actions' => ['showtitle' => true] when the report has several actions columns.
     *
     * @param array $columns selector, or selector => flags
     */
    final protected function set_default_columns(array $columns): void {
        $this->defaultcolumns = self::parse_selectors($columns, overlay::get_flags(overlay::TYPE_COLUMN));
    }

    /**
     * Returns default column selectors.
     *
     * @return array list of ['selector' => string, 'checkcolumn' => bool, 'checkcell' => bool, 'showtitle' => bool]
     */
    final public function get_default_column_selectors(): array {
        return $this->defaultcolumns;
    }

    /**
     * Set default filters offered in report, administrators may change them in overlays.
     *
     * Entries are selectors, optionally with flags: 'auser:email' => ['checkfilter' => false],
     * 'auser:username' => ['multisearch' => true] adds the filter to multi-search.
     *
     * @param array $filters selector, or selector => flags
     */
    final protected function set_default_filters(array $filters): void {
        $this->defaultfilters = self::parse_selectors($filters, overlay::get_flags(overlay::TYPE_FILTER));
    }

    /**
     * Returns default filter selectors.
     *
     * @return array list of ['selector' => string, 'checkfilter' => bool, 'multisearch' => bool]
     */
    final public function get_default_filter_selectors(): array {
        return $this->defaultfilters;
    }

    /**
     * Allow or disallow export, administrators may change it.
     *
     * @param bool $allowed
     */
    final protected function set_export_allowed(bool $allowed): void {
        $this->exportallowed = $allowed;
    }

    /**
     * Returns report settings changed by administrator.
     *
     * @return array name => value, missing means default from code
     */
    protected function get_settings(): array {
        return [];
    }

    /**
     * Is export allowed in this report?
     *
     * @return bool
     */
    final public function is_export_allowed(): bool {
        return $this->get_settings()['export'] ?? $this->exportallowed;
    }

    /**
     * Is export allowed by code?
     *
     * @return bool
     */
    final public function is_export_allowed_by_default(): bool {
        return $this->exportallowed;
    }

    /**
     * Is the column or filter list changed by administrator?
     *
     * @return bool
     */
    protected function is_configured(): bool {
        return false;
    }

    /**
     * May the current user see SQL of reports and database errors?
     *
     * Developer debugging and site configuration capability, never for normal users.
     *
     * @return bool
     */
    final public static function can_debug_sql(): bool {
        global $CFG;
        return !empty($CFG->debugdeveloper) && has_capability('moodle/site:config', \core\context\system::instance());
    }

    /**
     * Returns URL of the configuration page for the current user, null when not configurable.
     *
     * @return \core\url|null
     */
    public function get_configure_url(): ?\core\url {
        return null;
    }

    /**
     * May the current user configure the report?
     *
     * @return bool
     */
    public function is_configurable(): bool {
        return false;
    }

    /**
     * Returns preset filters changed by administrator, null means presets from code.
     *
     * Configured presets never break the report, unknown filters are skipped and invalid values ignored.
     *
     * @return array|null filter id => preset value or null
     */
    protected function get_configured_preset_filters(): ?array {
        return null;
    }

    /**
     * Returns column selector entries used in report, code defaults unless configured.
     *
     * @return array list of ['selector' => string, 'checkcolumn' => bool, 'checkcell' => bool, 'showtitle' => bool]
     */
    protected function get_column_entries(): array {
        return $this->defaultcolumns;
    }

    /**
     * Returns filter selector entries used in report, code defaults unless configured.
     *
     * @return array list of ['selector' => string, 'checkfilter' => bool]
     */
    protected function get_filter_entries(): array {
        return $this->defaultfilters;
    }

    /**
     * Remove entity columns from report, administrators cannot add them and stored selectors are skipped.
     *
     * Items of groups are removed from the groups too, removing a group removes only the group selector.
     *
     * @param string[] $ids alias:name of entity columns and placeholders
     */
    final protected function remove_columns(array $ids): void {
        foreach ($ids as $id) {
            $parts = explode(':', $id, 2);
            if (count($parts) !== 2 || !in_array($parts[1], $this->get_entity($parts[0])->get_column_names(), true)) {
                throw new coding_exception('Unknown column: ' . $id);
            }
            $this->removedcolumns[$id] = true;
        }
    }

    /**
     * Remove entity filters from report, administrators cannot add them and stored selectors are skipped.
     *
     * Items of groups are removed from the groups too, removing a group removes only the group selector.
     *
     * @param string[] $ids alias:name of entity filters and placeholders
     */
    final protected function remove_filters(array $ids): void {
        foreach ($ids as $id) {
            $parts = explode(':', $id, 2);
            if (count($parts) !== 2 || !in_array($parts[1], $this->get_entity($parts[0])->get_filter_names(), true)) {
                throw new coding_exception('Unknown filter: ' . $id);
            }
            $this->removedfilters[$id] = true;
        }
    }

    /**
     * Returns selectors of all columns and placeholders that may be added to report, nothing is defined.
     *
     * Reports override this to add their own selectors.
     *
     * @return string[]
     */
    public function get_column_names(): array {
        $names = [];
        foreach ($this->entities as $alias => $info) {
            foreach ($info['entity']->get_column_names() as $name) {
                if (!isset($this->removedcolumns[$alias . ':' . $name])) {
                    $names[] = $alias . ':' . $name;
                }
            }
        }
        return $names;
    }

    /**
     * Returns selectors of all filters and placeholders that may be added to report, nothing is defined.
     *
     * Reports override this to add their own selectors.
     *
     * @return string[]
     */
    public function get_filter_names(): array {
        $names = [];
        foreach ($this->entities as $alias => $info) {
            foreach ($info['entity']->get_filter_names() as $name) {
                if (!isset($this->removedfilters[$alias . ':' . $name])) {
                    $names[] = $alias . ':' . $name;
                }
            }
        }
        return $names;
    }

    /**
     * Define columns of selector, no checks.
     *
     * Selectors alias:name are passed to entities, reports override this for their own selectors
     * and for changes of entity columns, unknown selectors return no columns. Placeholders return one
     * placeholder column with id = selector in definition-only mode, zero or more real columns otherwise.
     *
     * @param string $selector
     * @return column[]
     */
    protected function define_columns(string $selector): array {
        $parts = explode(':', $selector, 2);
        if (count($parts) !== 2 || !isset($this->entities[$parts[0]])) {
            return [];
        }
        return $this->entities[$parts[0]]['entity']->get_selector_columns($parts[1]);
    }

    /**
     * Define filters of selector, no checks.
     *
     * Selectors alias:name are passed to entities, reports override this for their own selectors
     * and for changes of entity filters, unknown selectors return no filters.
     *
     * @param string $selector
     * @return filter[]
     */
    protected function define_filters(string $selector): array {
        $parts = explode(':', $selector, 2);
        if (count($parts) !== 2 || !isset($this->entities[$parts[0]])) {
            return [];
        }
        return $this->entities[$parts[0]]['entity']->get_selector_filters($parts[1]);
    }

    /**
     * Returns columns of selector without checks, each selector is defined once.
     *
     * @param string $selector
     * @return column[] id => column
     */
    final public function get_selector_columns(string $selector): array {
        if (!array_key_exists($selector, $this->selectorcolumns)) {
            $columns = [];
            $defined = isset($this->removedcolumns[$selector]) ? [] : $this->define_columns($selector);
            foreach ($defined as $column) {
                if (!$column instanceof column) {
                    throw new coding_exception('Invalid column of selector: ' . $selector);
                }
                $named = $column->get_id() === $selector;
                self::validate_placeholder($column->is_placeholder(), $named, $this->definitiononly, $selector);
                foreach ($column->get_aliases() as $alias) {
                    $this->get_entity($alias);
                }
                if (!isset($this->removedcolumns[$column->get_id()])) {
                    $columns[$column->get_id()] = $column;
                }
            }
            $this->selectorcolumns[$selector] = $columns;
        }
        return $this->selectorcolumns[$selector];
    }

    /**
     * Returns filters of selector without checks, each selector is defined once.
     *
     * @param string $selector
     * @return filter[] id => filter
     */
    final public function get_selector_filters(string $selector): array {
        if (!array_key_exists($selector, $this->selectorfilters)) {
            $filters = [];
            $defined = isset($this->removedfilters[$selector]) ? [] : $this->define_filters($selector);
            foreach ($defined as $filter) {
                if (!$filter instanceof filter) {
                    throw new coding_exception('Invalid filter of selector: ' . $selector);
                }
                $named = $filter->get_id() === $selector;
                self::validate_placeholder($filter->is_placeholder(), $named, $this->definitiononly, $selector);
                foreach ($filter->get_aliases() as $alias) {
                    $this->get_entity($alias);
                }
                if (!isset($this->removedfilters[$filter->get_id()])) {
                    $filters[$filter->get_id()] = $filter;
                }
            }
            $this->selectorfilters[$selector] = $filters;
        }
        return $this->selectorfilters[$selector];
    }

    /**
     * Returns report columns.
     *
     * @return column[] id => column
     */
    final public function get_columns(): array {
        $this->ensure_resolved();
        return $this->columns;
    }

    /**
     * Returns report column.
     *
     * @param string $id
     * @return column
     */
    final public function get_column(string $id): column {
        $this->ensure_resolved();
        if (!isset($this->columns[$id])) {
            throw new coding_exception('Unknown column: ' . $id);
        }
        return $this->columns[$id];
    }

    /**
     * Returns report filters.
     *
     * @return filter[] id => filter
     */
    final public function get_filters(): array {
        $this->ensure_resolved();
        return $this->filters;
    }

    /**
     * Add restriction.
     *
     * @param sql|string $condition
     * @param string[] $aliases aliases of entities used in condition
     */
    final protected function add_restriction(sql|string $condition, array $aliases): void {
        foreach ($aliases as $alias) {
            $this->get_entity($alias);
        }
        $this->restrictions[] = [
            'sql' => is_string($condition) ? new sql($condition) : $condition,
            'aliases' => array_values($aliases),
        ];
    }

    /**
     * Restrict rows to entity records with a field equal to constraint value, for example allocations of a user.
     *
     * Called from apply_constraints(), a missing constraint value means an always empty report.
     *
     * @param string $name constraint name
     * @param string $alias entity alias
     * @param string $field database field of the entity, for example 'userid'
     */
    final protected function add_constraint_restriction(string $name, string $alias, string $field): void {
        self::validate_name($field);
        $value = $this->get_constraint($name);
        if ($value === null) {
            $this->get_entity($alias);
            $this->set_always_empty();
            return;
        }
        $param = 'constraint' . $name;
        $this->add_restriction(new sql("$alias.$field = :$param", [$param => $value]), [$alias]);
    }

    /**
     * Restrict rows to entity records in context, by default also in its subcontexts, for example programs in a category.
     *
     * Called from apply_constraints(), a missing context means an always empty report.
     *
     * @param string $alias entity alias, the entity must have get_context_sql()
     * @param \core\context|null $context
     * @param bool $subcontexts include records in child contexts
     */
    final protected function add_context_restriction(string $alias, ?\core\context $context, bool $subcontexts = true): void {
        $contextsql = $this->get_entity($alias)->get_context_sql();
        if ($contextsql === null) {
            throw new coding_exception('Entity has no context: ' . $alias);
        }
        if ($context === null) {
            $this->set_always_empty();
            return;
        }
        $rctx = "{$alias}_rctx";
        $sql = new sql(
            "EXISTS (SELECT 'x'
                       FROM {context} $rctx
                      WHERE $rctx.id = /* context */ AND ($rctx.id = :rctxid /* subcontexts */))",
            ['rctxid' => $context->id]
        );
        $sql = $sql->replace_comment('context', $contextsql);
        $subsql = $subcontexts ? new sql("OR $rctx.path LIKE :rctxpath", ['rctxpath' => $context->path . '/%']) : '';
        $this->add_restriction($sql->replace_comment('subcontexts', $subsql), [$alias]);
    }

    /**
     * Add restriction to rows where the current user has the capability in the context of entity record.
     *
     * For example programs in categories: only programs the viewer may view in their own category are rows.
     * Evaluated in SQL for all rows, row actions keep checking their own capabilities.
     * Course is the finest context level, activity and block contexts are never checked.
     *
     * @param string $alias entity alias, the entity must have get_context_sql()
     * @param string $capability
     */
    final protected function add_capability_restriction(string $alias, string $capability): void {
        if ($this->get_entity($alias)->get_context_sql() === null) {
            throw new coding_exception('Entity has no context: ' . $alias);
        }
        if (!get_capability_info($capability)) {
            throw new coding_exception('Unknown capability: ' . $capability);
        }
        $this->capabilityrestrictions[] = ['alias' => $alias, 'capability' => $capability];
    }

    /**
     * Add capability restriction condition for the current user, always empty without the capability anywhere.
     *
     * @param string $alias
     * @param string $capability
     */
    private function add_capability_restriction_sql(string $alias, string $capability): void {
        global $USER;
        $join = context_map::get_contexts_by_capability_join($capability, (int)$USER->id, 'ctx');
        if ($join['where']->sql === '1=2') {
            $this->set_always_empty();
            return;
        }
        $where = (new sql('ctx.id = /* context */'))->replace_comment('context', $this->get_entity($alias)->get_context_sql());
        $query = context_map::get_contexts_by_capability_query($capability, (int)$USER->id, $where);
        $this->add_restriction((new sql('EXISTS (/* query */)'))->replace_comment('query', $query), [$alias]);
    }

    /**
     * Returns restrictions.
     *
     * @return array list of ['sql' => sql, 'aliases' => string[]]
     */
    final public function get_restrictions(): array {
        $this->ensure_resolved();
        return $this->restrictions;
    }

    /**
     * Set row id expression, values must contain only [0-9a-z_-] characters.
     *
     * @param sql|string $expression
     * @param string[] $aliases
     */
    final protected function set_rowid(sql|string $expression, array $aliases): void {
        foreach ($aliases as $alias) {
            $this->get_entity($alias);
        }
        $this->rowid = [
            'sql' => is_string($expression) ? new sql($expression) : $expression,
            'aliases' => array_values($aliases),
        ];
    }

    /**
     * Set condition of muted rows, for example archived or draft records shown in grey.
     *
     * The condition is evaluated in SQL for every row, independent of present columns, exports ignore it.
     *
     * @param sql|string $condition
     * @param string[] $aliases aliases of entities used in condition
     */
    final protected function set_row_muted(sql|string $condition, array $aliases): void {
        foreach ($aliases as $alias) {
            $this->get_entity($alias);
        }
        $this->rowmuted = [
            'sql' => is_string($condition) ? new sql($condition) : $condition,
            'aliases' => array_values($aliases),
        ];
    }

    /**
     * Returns condition of muted rows.
     *
     * @return array|null ['sql' => sql, 'aliases' => string[]], null means no muted rows
     */
    final public function get_row_muted(): ?array {
        $this->ensure_resolved();
        return $this->rowmuted;
    }

    /**
     * Returns row id expression, main entity key by default.
     *
     * @return array ['sql' => sql, 'aliases' => string[]]
     */
    final public function get_rowid(): array {
        $this->ensure_resolved();
        if ($this->rowid !== null) {
            return $this->rowid;
        }
        $main = $this->get_main_entity();
        return [
            'sql' => new sql($main->get_alias() . '.' . $main->get_key()),
            'aliases' => [$main->get_alias()],
        ];
    }

    /**
     * Set default label of the multi-search box, administrators may change it.
     *
     * Filters are added to multi-search with the 'multisearch' flag in set_default_filters().
     *
     * @param lang_string|string|null $label label saying what is searched, for example "Search users"
     */
    final protected function set_multisearch_label(lang_string|string|null $label): void {
        $this->multisearchlabel = $label;
    }

    /**
     * Is multi-search enabled?
     *
     * @return bool
     */
    final public function is_multisearch_enabled(): bool {
        return $this->get_settings()['multisearch'] ?? true;
    }

    /**
     * Returns default label of the multi-search box.
     *
     * @return string
     */
    final public function get_multisearch_default_label(): string {
        return (string)($this->multisearchlabel ?? get_string('ui_search', 'tool_mureport'));
    }

    /**
     * Returns label of the multi-search box.
     *
     * @return string
     */
    final public function get_multisearch_label(): string {
        return $this->get_settings()['multisearchlabel'] ?? $this->get_multisearch_default_label();
    }

    /**
     * Set filters shown with their preset values, the default state after Reset.
     *
     * Users may remove any of them, the preset values are applied by the client.
     *
     * @param array $filters filter id => preset value or null for filter shown without value
     */
    final protected function set_preset_filters(array $filters): void {
        $this->presetfilters = [];
        foreach ($filters as $id => $value) {
            if ($value !== null && !is_array($value)) {
                throw new coding_exception('Invalid preset filter value: ' . $id);
            }
            $this->presetfilters[(string)$id] = $value;
        }
    }

    /**
     * Returns preset filters from code, not resolved.
     *
     * @return array filter id => preset value or null
     */
    final public function get_default_preset_filters(): array {
        return $this->presetfilters;
    }

    /**
     * Returns filters shown with their preset values.
     *
     * @return array filter id => preset value or null
     */
    final public function get_preset_filters(): array {
        $this->ensure_resolved();
        return $this->presetfilters;
    }

    /**
     * Returns multi-search filters, offered filters with the multisearch flag; none when multi-search is disabled.
     *
     * @return filter[] id => filter
     */
    final public function get_multisearch_filters(): array {
        $this->ensure_resolved();
        return $this->is_multisearch_enabled() ? $this->multisearchfilters : [];
    }

    /**
     * Set default sorting.
     *
     * @param array $sorting column id => 'asc' or 'desc' for the default sort of column,
     *      or column id => [sort name, 'asc' or 'desc']
     */
    final protected function set_default_sorting(array $sorting): void {
        $this->defaultsorting = [];
        foreach ($sorting as $id => $direction) {
            $sort = null;
            if (is_array($direction)) {
                [$sort, $direction] = $direction;
            }
            if ($direction !== 'asc' && $direction !== 'desc') {
                throw new coding_exception('Invalid sort direction');
            }
            $this->defaultsorting[] = ['column' => $id, 'sort' => $sort, 'direction' => $direction];
        }
    }

    /**
     * Returns default sorting.
     *
     * @return array list of ['column' => id, 'sort' => name, 'direction' => 'asc'|'desc']
     */
    final public function get_default_sorting(): array {
        $this->ensure_resolved();
        return $this->defaultsorting;
    }

    /**
     * Add bulk actions picked from definitions of a row class.
     *
     * @param bulk_action[] $definitions name => bulk action, for example $user->get_bulk_actions() of user entity
     * @param string[] $names names of offered bulk actions in display order
     */
    final protected function add_bulk_actions(array $definitions, array $names): void {
        foreach ($names as $name) {
            if (!isset($definitions[$name])) {
                throw new coding_exception('Unknown bulk action: ' . $name);
            }
            if (isset($this->bulkactions[$name])) {
                throw new coding_exception('Duplicate bulk action: ' . $name);
            }
            $this->get_entity($definitions[$name]->get_alias());
            $this->bulkactions[$name] = $definitions[$name];
        }
    }

    /**
     * Returns bulk actions allowed in report.
     *
     * @return bulk_action[] name => bulk action
     */
    final public function get_bulk_actions(): array {
        $this->ensure_resolved();
        return array_filter($this->bulkactions, fn(bulk_action $action) => $action->is_allowed());
    }

    /**
     * Set row factory, used for rows with report specific helpers.
     *
     * @param \Closure $factory function(string $key, array $columns, array $entitykeys): row
     */
    final protected function set_row_factory(\Closure $factory): void {
        $this->rowfactory = $factory;
    }

    /**
     * Render each report row with a mustache template instead of one table cell per column.
     *
     * The template outputs the complete table rows (`<tr>` elements, one or more) of one report row, the table shows
     * them in a `<tbody>` of their own below the usual column headers, so the template should keep one cell per visible
     * column (or colspan) to stay aligned with them; sorting, filters, paging and exports work as usual, exports use
     * the column formatters. Reports with row templates render their own row menus, they cannot have actions columns
     * or bulk actions.
     *
     * @param string $template mustache template name
     * @param \Closure $data function(row $row, array $cells): array - mustache template data of one row,
     *      $cells are the formatted cell HTML of the visible columns indexed by column id
     */
    final protected function set_row_template(string $template, \Closure $data): void {
        $this->rowtemplate = $template;
        $this->rowtemplatedata = $data;
    }

    /**
     * Render the table rows of a report row with the row template.
     *
     * @param row $row
     * @param array $cells formatted cell HTML, column id => HTML
     * @return string|null HTML, null without a row template
     */
    final public function render_row_template(row $row, array $cells): ?string {
        global $OUTPUT;
        if ($this->rowtemplate === null) {
            return null;
        }
        return $OUTPUT->render_from_template($this->rowtemplate, ($this->rowtemplatedata)($row, $cells));
    }

    /**
     * Create row.
     *
     * @param string $key row key
     * @param \stdClass[] $columns column id => raw fields
     * @param array $entitykeys alias => entity key value
     * @return row
     */
    final public function create_row(string $key, array $columns, array $entitykeys): row {
        $this->ensure_resolved();
        if (!$this->rowfactory) {
            return new row($this, $key, $columns, $entitykeys);
        }
        $row = ($this->rowfactory)($key, $columns, $entitykeys);
        if (!$row instanceof row) {
            throw new coding_exception('Row factory must return row instance');
        }
        return $row;
    }

    /**
     * Returns allowed page sizes.
     *
     * @return int[]
     */
    public function get_page_sizes(): array {
        return [10, 20, 50, 100];
    }

    /**
     * Returns default page size.
     *
     * @return int
     */
    public function get_default_page_size(): int {
        return 20;
    }

    /**
     * Returns title prefixed with the entity title, for titles repeated by several entities of the report.
     *
     * @param string $alias entity alias
     * @param string $title
     * @return string
     */
    private function qualify_title(string $alias, string $title): string {
        $entity = $this->get_entity($alias)->get_title();
        return get_string('ui_qualifiedtitle', 'tool_mureport', (object)['entity' => $entity, 'title' => $title]);
    }

    /**
     * Returns column titles, titles repeated in several entities are qualified by the entity title.
     *
     * @return string[] column id => title
     */
    final public function get_column_titles(): array {
        $this->ensure_resolved();
        $columnaliases = array_unique(array_map(fn(column $column) => $column->get_alias(), $this->columns));
        $columntitles = array_count_values(array_map(fn(column $column) => $column->get_title(), $this->columns));
        $result = [];
        foreach ($this->columns as $id => $column) {
            $title = $column->get_title();
            if (count($columnaliases) > 1 && $columntitles[$title] > 1) {
                $title = $this->qualify_title($column->get_alias(), $title);
            }
            $result[$id] = $title;
        }
        return $result;
    }

    /**
     * Returns report structure for UI.
     *
     * @return array
     */
    final public function export_structure(): array {
        global $OUTPUT;
        $this->ensure_resolved();
        $multisearch = $this->get_multisearch_filters();
        $titles = $this->get_column_titles();
        if ($this->rowtemplate !== null) {
            foreach ($this->columns as $column) {
                if ($column->is_actions()) {
                    throw new coding_exception('Reports with row templates cannot have actions columns');
                }
            }
            if ($this->bulkactions) {
                throw new coding_exception('Reports with row templates cannot have bulk actions');
            }
        }
        $columns = [];
        foreach ($this->columns as $id => $column) {
            $sorts = [];
            foreach ($column->get_sorts() as $name => $title) {
                $sorts[] = ['name' => $name, 'title' => clean_string($title)];
            }
            $columns[] = [
                'id' => $column->get_id(),
                'title' => clean_string($titles[$id]),
                'type' => $column->get_type(),
                'titlevisible' => $column->is_title_visible(),
                'sorts' => $sorts,
                'defaultsort' => $column->get_default_sort(),
            ];
        }
        $filteraliases = array_unique(array_map(fn(filter $filter) => $filter->get_alias(), $this->filters));
        $filtertitles = array_count_values(array_map(fn(filter $filter) => $filter->get_title(), $this->filters));
        $multiple = count($filteraliases) > 1;
        $filters = [];
        foreach ($this->filters as $filter) {
            $entity = $this->get_entity($filter->get_alias())->get_title();
            $category = $filter->get_category();
            if ($category === null) {
                $group = $entity;
            } else if ($multiple) {
                $group = get_string('ui_filtergroup', 'tool_mureport', (object)['entity' => $entity, 'category' => $category]);
            } else {
                $group = $category;
            }
            $data = $filter->export_for_ui();
            if ($multiple && $filtertitles[$filter->get_title()] > 1) {
                $data['title'] = clean_string($this->qualify_title($filter->get_alias(), $filter->get_title()));
            }
            $filters[] = $data + [
                'group' => clean_string($group),
                'multisearch' => isset($multisearch[$filter->get_id()]),
            ];
        }
        return [
            'columns' => $columns,
            'rowtemplate' => $this->rowtemplate !== null,
            'filters' => $filters,
            'multisearch' => $multisearch ? clean_string($this->get_multisearch_label()) : null,
            'presetfilters' => array_map(
                fn(string $id, ?array $value): array => ['id' => $id, 'value' => $value],
                array_keys($this->presetfilters),
                array_values($this->presetfilters),
            ),
            'sorting' => $this->defaultsorting,
            'pagesizes' => $this->get_page_sizes(),
            'pagesize' => preferences::get_page_size($this),
            'defaultpagesize' => $this->get_default_page_size(),
            'pagesizepreference' => preferences::get_page_size_preference(),
            'exportformats' => !$this->is_export_allowed() ? [] : array_map(
                fn(string $format, string $name): array => ['format' => $format, 'name' => $name],
                array_keys(writer::get_formats()),
                array_values(writer::get_formats()),
            ),
            'bulkactions' => array_values(array_map(fn(bulk_action $action): array => [
                'name' => $action->get_name(),
                'title' => clean_string($action->get_title()),
                'iconhtml' => $action->get_icon() === null ? null : $OUTPUT->pix_icon($action->get_icon(), ''),
                'url' => $action->get_url()->out(false),
                'parameter' => $action->get_parameter(),
                'dialog' => $action->get_dialog(),
                'destructive' => $action->is_destructive(),
            ], $this->get_bulk_actions())),
            'maxselected' => bulk_action::MAX_SELECTED,
            'configurable' => $this->is_configurable(),
            'configureurl' => $this->is_configurable() ? $this->get_configure_url()?->out(false) : null,
            'debugsql' => self::can_debug_sql(),
        ];
    }
}
