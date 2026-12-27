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
use core\lang_string;

/**
 * Report filter, subclasses implement filter types.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class filter {
    /** @var string|null custom title template from configured report */
    private ?string $customtitle = null;
    /** @var sql filtered expression */
    private sql $expression;
    /** @var string[] aliases of entities used in expressions */
    private array $aliases = [];
    /** @var string[] helper join aliases */
    private array $helperjoins = [];
    /** @var lang_string|string|null category within the entity in filter menus */
    private lang_string|string|null $category = null;
    /** @var lang_string|string|null short explanation shown in filter menus */
    private lang_string|string|null $description = null;
    /** @var \Closure|null site availability check */
    private ?\Closure $available = null;
    /** @var \Closure|null access check of the current user */
    private ?\Closure $allowed = null;
    /** @var bool apply access check */
    private bool $checkfilter = true;
    /** @var array results of checks, name => bool */
    private array $checked = [];

    /**
     * Constructor.
     *
     * @param string $alias alias of the entity owning the filter
     * @param string $name filter name
     * @param lang_string|string $title
     * @param sql|string $expression filtered SQL expression
     */
    final public function __construct(
        /** @var string alias of entity */
        private readonly string $alias,
        /** @var string filter name */
        private readonly string $name,
        /** @var lang_string|string title */
        private readonly lang_string|string $title,
        sql|string $expression,
    ) {
        base::validate_name($alias);
        base::validate_name($name, true);
        $this->expression = is_string($expression) ? new sql($expression) : $expression;
        $this->aliases[$alias] = $alias;
    }

    /**
     * Returns filter type name used in UI.
     *
     * @return string
     */
    abstract public static function get_type_name(): string;

    /**
     * Is this a placeholder of a group or dynamic filters?
     *
     * @return bool
     */
    public function is_placeholder(): bool {
        return false;
    }

    /**
     * Validate filter value received from client or stored in saved filter.
     *
     * Values have operands 'value', 'values', 'from' and 'to' with the same meaning in all filter types
     * and optional 'mode', missing mode means the default mode. Filters do not have other modes yet.
     *
     * @param mixed $value
     * @return array|null cleaned value, null means inactive or invalid filter
     */
    final public function clean_value(mixed $value): ?array {
        if (!is_array($value) || isset($value['mode'])) {
            return null;
        }
        return $this->clean_operands($value);
    }

    /**
     * Validate operands of the default mode.
     *
     * @param array $value
     * @return array|null cleaned value, null means inactive or invalid filter
     */
    abstract protected function clean_operands(array $value): ?array;

    /**
     * Returns filter condition.
     *
     * @param array $value cleaned value
     * @return sql
     */
    abstract public function get_sql(array $value): sql;

    /**
     * Can the filter match words of multi-search?
     *
     * @return bool
     */
    public function supports_multisearch(): bool {
        return false;
    }

    /**
     * Returns multi-search condition of one word.
     *
     * @param string $word
     * @return sql|null null when the word cannot match
     */
    public function get_multisearch_sql(string $word): ?sql {
        return null;
    }

    /**
     * Returns filter descriptor for UI.
     *
     * @return array
     */
    public function export_for_ui(): array {
        return [
            'id' => $this->get_id(),
            'type' => static::get_type_name(),
            'title' => clean_string($this->get_title()),
            'description' => $this->description === null ? null : clean_string($this->get_description()),
        ];
    }

    /**
     * Returns filter id.
     *
     * @return string alias:name
     */
    final public function get_id(): string {
        return $this->alias . ':' . $this->name;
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
     * Returns filter name.
     *
     * @return string
     */
    final public function get_name(): string {
        return $this->name;
    }

    /**
     * Set custom title from configured report, {$a->title} is replaced by the original title.
     *
     * @param string|null $template null means original title
     * @return static
     */
    final public function set_custom_title(?string $template): static {
        $this->customtitle = ($template === null || trim($template) === '') ? null : $template;
        return $this;
    }

    /**
     * Returns title.
     *
     * @return string
     */
    final public function get_title(): string {
        if ($this->customtitle === null) {
            return (string)$this->title;
        }
        $template = format_string($this->customtitle, true, ['context' => \core\context\system::instance(), 'escape' => false]);
        return str_replace('{$a->title}', (string)$this->title, $template);
    }

    /**
     * Returns filtered expression.
     *
     * @return sql
     */
    final public function get_expression(): sql {
        return $this->expression;
    }

    /**
     * Declare use of another entity alias in expression.
     *
     * @param string $alias
     * @return static
     */
    final public function add_alias(string $alias): static {
        base::validate_name($alias);
        $this->aliases[$alias] = $alias;
        return $this;
    }

    /**
     * Returns aliases of entities used in expression.
     *
     * @return string[]
     */
    final public function get_aliases(): array {
        return array_values($this->aliases);
    }

    /**
     * Declare use of entity helper join.
     *
     * @param string $helperalias
     * @return static
     */
    final public function add_helper_join(string $helperalias): static {
        $this->helperjoins[$helperalias] = $helperalias;
        return $this;
    }

    /**
     * Returns used helper joins.
     *
     * @return string[]
     */
    final public function get_helper_joins(): array {
        return array_values($this->helperjoins);
    }

    /**
     * Set category within the entity in filter menus, for example "Account" or profile fields.
     *
     * Menus group filters by category, prefixed with the entity title when filters of several entities are present.
     *
     * @param lang_string|string|null $category null means no category
     * @return static
     */
    final public function set_category(lang_string|string|null $category): static {
        $this->category = $category;
        return $this;
    }

    /**
     * Returns category within the entity in filter menus.
     *
     * @return string|null
     */
    final public function get_category(): ?string {
        return $this->category === null ? null : (string)$this->category;
    }

    /**
     * Set short explanation shown in filter menus, only where the title is not enough.
     *
     * @param lang_string|string|null $description
     * @return static
     */
    final public function set_description(lang_string|string|null $description): static {
        $this->description = $description;
        return $this;
    }

    /**
     * Returns short explanation.
     *
     * @return string|null
     */
    final public function get_description(): ?string {
        return $this->description === null ? null : (string)$this->description;
    }

    /**
     * Set site availability check, unavailable filters are not added to reports.
     *
     * @param \Closure $available fn(): bool
     * @return static
     */
    final public function set_available(\Closure $available): static {
        $this->available = $available;
        return $this;
    }

    /**
     * Is the filter available on this site?
     *
     * @return bool
     */
    final public function is_available(): bool {
        return $this->check('available');
    }

    /**
     * Set access check of the current user, disallowed filters are not added to reports.
     *
     * @param \Closure $allowed fn(): bool
     * @return static
     */
    final public function set_allowed(\Closure $allowed): static {
        $this->allowed = $allowed;
        return $this;
    }

    /**
     * Is the filter allowed for the current user?
     *
     * @return bool
     */
    final public function is_allowed(): bool {
        return !$this->checkfilter || $this->check('allowed');
    }

    /**
     * Set whether the access check applies, reports decide when adding the filter.
     *
     * @param bool $checkfilter
     * @return static
     */
    final public function set_checks(bool $checkfilter): static {
        $this->checkfilter = $checkfilter;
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
}
