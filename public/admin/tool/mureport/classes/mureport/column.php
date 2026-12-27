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
use Closure;
use stdClass;

/**
 * Report column: typed value with fields, sorts and formatters.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class column {
    /** @var string plain text */
    public const TYPE_TEXT = 'text';
    /** @var string integer number */
    public const TYPE_INTEGER = 'integer';
    /** @var string decimal number from XMLDB number field, kept as string from database */
    public const TYPE_DECIMAL = 'decimal';
    /** @var string unix timestamp, 0 means not set */
    public const TYPE_TIMESTAMP = 'timestamp';
    /** @var string 1 or 0 */
    public const TYPE_BOOLEAN = 'boolean';
    /** @var string value from a fixed list of options */
    public const TYPE_ENUMERATION = 'enumeration';
    /** @var string placeholder of a group or dynamic columns, definition-only mode only, no fields */
    public const TYPE_PLACEHOLDER = 'placeholder';
    /** @var string menu of row actions, not sortable and not exported */
    public const TYPE_ACTIONS = 'actions';
    /** @var string name of the sort added by set_sortable() */
    public const SORT_VALUE = 'value';

    /** @var string|null custom title template from configured report */
    private ?string $customtitle = null;
    /** @var sql[] fields, name => expression, the first one is the column value */
    private array $fields = [];
    /** @var string[] aliases of entities used in expressions */
    private array $aliases = [];
    /** @var string[] helper join aliases */
    private array $helperjoins = [];
    /** @var array sorts, name => ['title' => lang_string|string, 'expressions' => sql[]|null], null means column value */
    private array $sorts = [];
    /** @var string|null default sort name */
    private ?string $defaultsort = null;
    /** @var Closure|null options of enumeration */
    private ?Closure $options = null;
    /** @var array|null resolved options of enumeration */
    private ?array $resolvedoptions = null;
    /** @var formatter[] formatters, id => formatter */
    private array $formatters = [];
    /** @var array titles of formatters offered to administrators, id => lang_string|string */
    private array $formattertitles = [];
    /** @var array option values of formatters from configuration, name => value, invalid values are ignored */
    private array $formatoptions = [];
    /** @var string|null default formatter id */
    private ?string $defaultformatter = null;
    /** @var Closure|null site availability check */
    private ?Closure $available = null;
    /** @var Closure|null access check of the current user */
    private ?Closure $allowed = null;
    /** @var Closure|null check if the current user may sort by values of all rows */
    private ?Closure $sortallowed = null;
    /** @var Closure|null cell visibility check */
    private ?Closure $cellvisibility = null;
    /** @var bool apply access check */
    private bool $checkcolumn = true;
    /** @var bool apply cell visibility check */
    private bool $checkcell = true;
    /** @var array results of checks, name => bool */
    private array $checked = [];
    /** @var action[] row actions of actions column, name => action */
    private array $actions = [];
    /** @var bool show title of actions column, otherwise for screen readers only */
    private bool $titlevisible = false;

    /**
     * Constructor.
     *
     * @param string $alias alias of the entity owning the column
     * @param string $name column name
     * @param lang_string|string $title
     * @param string $type one of TYPE_* constants
     */
    public function __construct(
        /** @var string alias of entity */
        private readonly string $alias,
        /** @var string column name */
        private readonly string $name,
        /** @var lang_string|string title */
        private readonly lang_string|string $title,
        /** @var string column type */
        private readonly string $type,
    ) {
        base::validate_name($alias);
        base::validate_name($name, true);
        if (!in_array($type, self::get_types(), true)) {
            throw new coding_exception('Invalid column type: ' . $type);
        }
        $this->aliases[$alias] = $alias;
    }

    /**
     * Returns all column types.
     *
     * @return string[]
     */
    public static function get_types(): array {
        return [
            self::TYPE_TEXT,
            self::TYPE_INTEGER,
            self::TYPE_DECIMAL,
            self::TYPE_TIMESTAMP,
            self::TYPE_BOOLEAN,
            self::TYPE_ENUMERATION,
            self::TYPE_PLACEHOLDER,
            self::TYPE_ACTIONS,
        ];
    }

    /**
     * Is this a placeholder of a group or dynamic columns?
     *
     * @return bool
     */
    public function is_placeholder(): bool {
        return $this->type === self::TYPE_PLACEHOLDER;
    }

    /**
     * Is this a menu of row actions?
     *
     * @return bool
     */
    public function is_actions(): bool {
        return $this->type === self::TYPE_ACTIONS;
    }

    /**
     * Add row action to actions column.
     *
     * @param action $action
     * @return action
     */
    public function add_action(action $action): action {
        if (!$this->is_actions()) {
            throw new coding_exception('Actions can be added only to actions column: ' . $this->get_id());
        }
        $name = $action->get_name();
        if (isset($this->actions[$name])) {
            throw new coding_exception('Duplicate action: ' . $name);
        }
        $this->actions[$name] = $action;
        return $action;
    }

    /**
     * Remove actions, for example entity actions a report does not offer.
     *
     * @param string[] $names
     * @return self
     */
    public function remove_actions(array $names): self {
        foreach ($names as $name) {
            if (!isset($this->actions[$name])) {
                throw new coding_exception('Unknown action: ' . $name);
            }
            unset($this->actions[$name]);
        }
        return $this;
    }

    /**
     * Remove all actions, including actions not allowed for the current user, for reports that replace entity actions.
     *
     * @return self
     */
    public function remove_all_actions(): self {
        $this->actions = [];
        return $this;
    }

    /**
     * Returns row actions allowed for the current user.
     *
     * @return action[] name => action
     */
    public function get_actions(): array {
        return array_filter($this->actions, fn(action $action) => $action->is_allowed());
    }

    /**
     * Show title of actions column, by default it is for screen readers only.
     *
     * @param bool $visible
     * @return self
     */
    public function set_title_visible(bool $visible): self {
        $this->titlevisible = $visible;
        return $this;
    }

    /**
     * Is the column title shown in table header?
     *
     * @return bool
     */
    public function is_title_visible(): bool {
        return !$this->is_actions() || $this->titlevisible;
    }

    /**
     * Returns column id.
     *
     * @return string alias:name
     */
    public function get_id(): string {
        return $this->alias . ':' . $this->name;
    }

    /**
     * Returns entity alias.
     *
     * @return string
     */
    public function get_alias(): string {
        return $this->alias;
    }

    /**
     * Returns column name.
     *
     * @return string
     */
    public function get_name(): string {
        return $this->name;
    }

    /**
     * Set custom title from configured report, {$a->title} is replaced by the original title.
     *
     * @param string|null $template null means original title
     * @return self
     */
    public function set_custom_title(?string $template): self {
        $this->customtitle = ($template === null || trim($template) === '') ? null : $template;
        return $this;
    }

    /**
     * Returns title.
     *
     * @return string
     */
    public function get_title(): string {
        if ($this->customtitle === null) {
            return (string)$this->title;
        }
        $template = format_string($this->customtitle, true, ['context' => \core\context\system::instance(), 'escape' => false]);
        return str_replace('{$a->title}', (string)$this->title, $template);
    }

    /**
     * Returns column type.
     *
     * @return string
     */
    public function get_type(): string {
        return $this->type;
    }

    /**
     * Add field, the first field is the column value.
     *
     * @param string $name field name
     * @param sql|string $expression
     * @return self
     */
    public function add_field(string $name, sql|string $expression): self {
        base::validate_name($name);
        if (array_key_exists($name, $this->fields)) {
            throw new coding_exception('Duplicate column field: ' . $name);
        }
        $this->fields[$name] = is_string($expression) ? new sql($expression) : $expression;
        return $this;
    }

    /**
     * Returns fields.
     *
     * @return sql[] name => expression
     */
    public function get_fields(): array {
        if (!$this->fields) {
            throw new coding_exception('Column without fields: ' . $this->get_id());
        }
        return $this->fields;
    }

    /**
     * Declare use of another entity alias in expressions.
     *
     * @param string $alias
     * @return self
     */
    public function add_alias(string $alias): self {
        base::validate_name($alias);
        $this->aliases[$alias] = $alias;
        return $this;
    }

    /**
     * Returns aliases of entities used in expressions.
     *
     * @return string[]
     */
    public function get_aliases(): array {
        return array_values($this->aliases);
    }

    /**
     * Declare use of entity helper join.
     *
     * @param string $helperalias alias_suffix
     * @return self
     */
    public function add_helper_join(string $helperalias): self {
        $this->helperjoins[$helperalias] = $helperalias;
        return $this;
    }

    /**
     * Returns used helper joins.
     *
     * @return string[]
     */
    public function get_helper_joins(): array {
        return array_values($this->helperjoins);
    }

    /**
     * Set site availability check, unavailable columns are not added to reports.
     *
     * @param Closure $available fn(): bool
     * @return self
     */
    public function set_available(Closure $available): self {
        $this->available = $available;
        return $this;
    }

    /**
     * Is the column available on this site?
     *
     * @return bool
     */
    public function is_available(): bool {
        return $this->check('available');
    }

    /**
     * Set access check of the current user, disallowed columns are not added to reports.
     *
     * @param Closure $allowed fn(): bool
     * @return self
     */
    public function set_allowed(Closure $allowed): self {
        $this->allowed = $allowed;
        return $this;
    }

    /**
     * Is the column allowed for the current user?
     *
     * @return bool
     */
    public function is_allowed(): bool {
        return !$this->checkcolumn || $this->check('allowed');
    }

    /**
     * Set check if the current user may sort by values of all rows, used only with cell visibility checks.
     *
     * @param Closure $allowed fn(): bool
     * @return self
     */
    public function set_sort_allowed(Closure $allowed): self {
        $this->sortallowed = $allowed;
        return $this;
    }

    /**
     * Set which checks of the current user apply, reports decide when adding the column.
     *
     * @param bool $checkcolumn apply access check
     * @param bool $checkcell apply cell visibility check
     * @return self
     */
    public function set_checks(bool $checkcolumn, bool $checkcell): self {
        $this->checkcolumn = $checkcolumn;
        $this->checkcell = $checkcell;
        return $this;
    }

    /**
     * Evaluate check once.
     *
     * @param string $name
     * @return bool
     */
    private function check(string $name): bool {
        if (!array_key_exists($name, $this->checked)) {
            $this->checked[$name] = $this->$name === null || (bool)($this->$name)();
        }
        return $this->checked[$name];
    }

    /**
     * Set visibility check of individual cells, hidden cells are never formatted or exported.
     *
     * @param Closure $visible fn(stdClass $fields, row $row): bool
     * @return self
     */
    public function set_cell_visibility(Closure $visible): self {
        $this->cellvisibility = $visible;
        return $this;
    }

    /**
     * Is the cell of row visible to the current user?
     *
     * @param stdClass $fields column fields
     * @param row $row
     * @return bool
     */
    public function is_cell_visible(stdClass $fields, row $row): bool {
        if (!$this->checkcell || $this->cellvisibility === null) {
            return true;
        }
        return ($this->cellvisibility)($fields, $row);
    }

    /**
     * Make column sortable with one sort named "value".
     *
     * @param bool $sortable false removes all sorts
     * @param array|null $expressions sort expressions, null means the column value
     * @return self
     */
    public function set_sortable(bool $sortable, ?array $expressions = null): self {
        if (!$sortable) {
            $this->sorts = [];
            $this->defaultsort = null;
            return $this;
        }
        return $this->add_sort(self::SORT_VALUE, $this->title, $expressions);
    }

    /**
     * Add named sort, the first sort is the default one.
     *
     * Stored sorting references column id and sort name, keep names stable.
     *
     * @param string $name
     * @param lang_string|string $title
     * @param array|null $expressions sql or string expressions, null means the column value
     * @return self
     */
    public function add_sort(string $name, lang_string|string $title, ?array $expressions = null): self {
        base::validate_name($name);
        if ($this->is_actions()) {
            throw new coding_exception('Actions column cannot be sorted: ' . $this->get_id());
        }
        if ($expressions !== null) {
            if (!$expressions) {
                throw new coding_exception('Sort expressions are missing');
            }
            $expressions = array_map(fn($expression) => is_string($expression) ? new sql($expression) : $expression, $expressions);
        }
        $this->sorts[$name] = ['title' => $title, 'expressions' => $expressions];
        $this->defaultsort ??= $name;
        return $this;
    }

    /**
     * Set default sort.
     *
     * @param string $name
     * @return self
     */
    public function set_default_sort(string $name): self {
        if (!isset($this->sorts[$name])) {
            throw new coding_exception('Unknown sort: ' . $name);
        }
        $this->defaultsort = $name;
        return $this;
    }

    /**
     * Is the column sortable?
     *
     * @return bool
     */
    public function is_sortable(): bool {
        if (!$this->sorts) {
            return false;
        }
        return !$this->checkcell || $this->cellvisibility === null || $this->check('sortallowed');
    }

    /**
     * Returns sort titles.
     *
     * @return string[] name => title
     */
    public function get_sorts(): array {
        if (!$this->is_sortable()) {
            return [];
        }
        $result = [];
        foreach ($this->sorts as $name => $sort) {
            $result[$name] = (string)$sort['title'];
        }
        return $result;
    }

    /**
     * Returns default sort name.
     *
     * @return string|null null if not sortable
     */
    public function get_default_sort(): ?string {
        return $this->is_sortable() ? $this->defaultsort : null;
    }

    /**
     * Returns valid sort name.
     *
     * @param string|null $name
     * @return string|null default for unknown or missing name, null if not sortable
     */
    public function resolve_sort(?string $name): ?string {
        if (!$this->is_sortable()) {
            return null;
        }
        if ($name !== null && isset($this->sorts[$name])) {
            return $name;
        }
        return $this->defaultsort;
    }

    /**
     * Returns sort expressions.
     *
     * @param string|null $name sort name, null means default
     * @return sql[]
     */
    public function get_sort_expressions(?string $name = null): array {
        $name = $this->resolve_sort($name);
        if ($name === null) {
            return [];
        }
        if ($this->sorts[$name]['expressions'] === null) {
            $fields = $this->get_fields();
            return [reset($fields)];
        }
        return $this->sorts[$name]['expressions'];
    }

    /**
     * Set options of enumeration column.
     *
     * @param Closure $options function(): array value => label
     * @return self
     */
    public function set_options(Closure $options): self {
        $this->options = $options;
        $this->resolvedoptions = null;
        return $this;
    }

    /**
     * Returns label of enumeration value as HTML, unknown values are labelled by the stored value.
     *
     * @param string|int $value
     * @return string HTML from clean_string()
     */
    public function get_option_label(string|int $value): string {
        if ($this->resolvedoptions === null) {
            $this->resolvedoptions = $this->options ? ($this->options)() : [];
        }
        if (array_key_exists($value, $this->resolvedoptions)) {
            return clean_string((string)$this->resolvedoptions[$value]);
        }
        return clean_string((string)$value);
    }

    /**
     * Add or replace formatter.
     *
     * @param string $id stable id, stored in overlays and preferences
     * @param formatter|Closure $formatter formatter or display function(cell $cell): string returning HTML
     * @param Closure|null $export function(cell $cell): export_value, null means column type value
     * @param lang_string|string|null $title formatters with title are offered in the configuration editor
     * @return self
     */
    public function add_formatter(
        string $id,
        formatter|Closure $formatter,
        ?Closure $export = null,
        lang_string|string|null $title = null
    ): self {
        base::validate_name($id);
        if ($formatter instanceof Closure) {
            $formatter = new formatter\callback($formatter, $export);
        } else if ($export !== null) {
            throw new coding_exception('Export closure is allowed only with display closure');
        }
        $this->formatters[$id] = $formatter;
        if ($title === null) {
            unset($this->formattertitles[$id]);
        } else {
            $this->formattertitles[$id] = $title;
        }
        return $this;
    }

    /**
     * Returns formatters administrators may choose from, only when there is a choice.
     *
     * @return string[] id => plain text title, empty unless the default and at least one more formatter have titles
     */
    public function get_formatter_choices(): array {
        $titles = $this->formattertitles;
        if ($this->type === self::TYPE_TIMESTAMP) {
            $titles += [
                'datetime' => new lang_string('formatter_datetime', 'tool_mureport'),
                'date' => new lang_string('formatter_date', 'tool_mureport'),
            ];
        }
        $formatters = $this->get_formatters();
        $result = [];
        foreach ($formatters as $id => $unused) {
            if (isset($titles[$id])) {
                $result[$id] = (string)$titles[$id];
            }
        }
        if (count($result) < 2 || !isset($result[$this->get_default_formatter_id()])) {
            return [];
        }
        return $result;
    }

    /**
     * Returns id of default formatter.
     *
     * @return string
     */
    public function get_default_formatter_id(): string {
        return $this->defaultformatter ?? (string)array_key_first($this->get_formatters());
    }

    /**
     * Set default formatter.
     *
     * @param string $id
     * @return self
     */
    public function set_default_formatter(string $id): self {
        if (!isset($this->get_formatters()[$id])) {
            throw new coding_exception('Unknown formatter: ' . $id);
        }
        $this->defaultformatter = $id;
        return $this;
    }

    /**
     * Returns formatters including type defaults.
     *
     * @return formatter[] id => formatter
     */
    public function get_formatters(): array {
        $formatters = [];
        switch ($this->type) {
            case self::TYPE_TEXT:
                $formatters['text'] = new formatter\text();
                break;
            case self::TYPE_INTEGER:
                $formatters['integer'] = new formatter\integer();
                break;
            case self::TYPE_DECIMAL:
                $formatters['decimal'] = new formatter\decimal();
                break;
            case self::TYPE_TIMESTAMP:
                $formatters['datetime'] = new formatter\timestamp();
                $formatters['date'] = new formatter\timestamp('strftimedate', false);
                break;
            case self::TYPE_BOOLEAN:
                $formatters['boolean'] = new formatter\boolean();
                break;
            case self::TYPE_ENUMERATION:
                $formatters['enumeration'] = new formatter\enumeration();
                break;
        }
        return array_merge($formatters, $this->formatters);
    }

    /**
     * Returns default formatter.
     *
     * @return formatter
     */
    public function get_formatter(): formatter {
        $formatters = $this->get_formatters();
        $formatter = ($this->defaultformatter !== null) ? $formatters[$this->defaultformatter] : reset($formatters);
        $values = $formatter->clean_options($this->formatoptions);
        return $values ? $formatter->with_options($values) : $formatter;
    }

    /**
     * Set option values of the default formatter from configuration, invalid values are ignored.
     *
     * @param array $values name => value
     * @return self
     */
    public function set_format_options(array $values): self {
        $this->formatoptions = $values;
        return $this;
    }

    /**
     * Returns options of formatter for the configuration editor.
     *
     * @param string|null $id formatter id, null means the default formatter
     * @return array name => ['title' => string, 'default' => string, 'choices' => [value => label]]
     */
    public function get_format_options(?string $id = null): array {
        $formatters = $this->get_formatters();
        $formatter = $formatters[$id ?? $this->get_default_formatter_id()] ?? null;
        return $formatter ? $formatter->get_options() : [];
    }
}
