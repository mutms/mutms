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
use core\url;
use stdClass;
use Closure;

/**
 * Bulk action UI: which rows can be selected and where the selected ids are posted.
 *
 * Definitions live in row classes, reports pick the ones they offer. Selected ids are entity keys
 * of the alias, they are posted with sesskey to the URL as the first request of a muform dialog,
 * the script reads them with tool_mulib\muform\util\initial_values::get_ids() and validates them again.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class bulk_action {
    /** @var int maximum number of selected rows, the largest page size */
    public const MAX_SELECTED = 100;

    /** @var sql[] fields, name => expression */
    private array $fields = [];
    /** @var Closure|null selectable check of each row */
    private ?Closure $selectable = null;
    /** @var bool allowed for the whole report */
    private bool $allowed = true;
    /** @var string name of posted parameter with comma separated ids */
    private string $parameter = 'ids';
    /** @var string dialog size */
    private string $dialogsize = 'xl';
    /** @var bool data is lost or hard to restore */
    private bool $destructive = false;

    /**
     * Constructor.
     *
     * @param string $name action name
     * @param lang_string|string $title
     * @param string $alias alias of entity whose keys are selected
     * @param url $url script receiving the selected ids
     * @param string|null $icon pix icon identifier in core, for example 't/delete'
     */
    public function __construct(
        /** @var string action name */
        private readonly string $name,
        /** @var lang_string|string action title */
        private readonly lang_string|string $title,
        /** @var string entity alias */
        private readonly string $alias,
        /** @var url script URL */
        private readonly url $url,
        /** @var string|null pix icon */
        private readonly ?string $icon = null,
    ) {
        base::validate_name($name);
        base::validate_name($alias);
    }

    /**
     * Returns name.
     *
     * @return string
     */
    public function get_name(): string {
        return $this->name;
    }

    /**
     * Returns title.
     *
     * @return string
     */
    public function get_title(): string {
        return (string)$this->title;
    }

    /**
     * Returns alias of entity whose keys are selected.
     *
     * @return string
     */
    public function get_alias(): string {
        return $this->alias;
    }

    /**
     * Returns script URL.
     *
     * @return url
     */
    public function get_url(): url {
        return $this->url;
    }

    /**
     * Returns icon.
     *
     * @return string|null
     */
    public function get_icon(): ?string {
        return $this->icon;
    }

    /**
     * Add field needed for selectable check, fetched only while the bulk action is active.
     *
     * @param string $name
     * @param sql|string $expression
     * @return self
     */
    public function add_field(string $name, sql|string $expression): self {
        base::validate_name($name);
        $this->fields[$name] = is_string($expression) ? new sql($expression) : $expression;
        return $this;
    }

    /**
     * Returns fields.
     *
     * @return sql[]
     */
    public function get_fields(): array {
        return $this->fields;
    }

    /**
     * Set selectable check, called in PHP only for rows of the requested page.
     *
     * @param Closure $selectable function(stdClass $fields, row $row): bool
     * @return self
     */
    public function set_selectable(Closure $selectable): self {
        $this->selectable = $selectable;
        return $this;
    }

    /**
     * Can the row be selected?
     *
     * @param stdClass $fields
     * @param row $row
     * @return bool
     */
    public function is_selectable(stdClass $fields, row $row): bool {
        if ($row->get_entity_key($this->alias) === null) {
            return false;
        }
        if (!$this->selectable) {
            return true;
        }
        return (bool)($this->selectable)(clone($fields), $row);
    }

    /**
     * Allow or disallow bulk action in the whole report, usually from capability.
     *
     * @param bool $allowed
     * @return self
     */
    public function set_allowed(bool $allowed): self {
        $this->allowed = $allowed;
        return $this;
    }

    /**
     * Is bulk action allowed in report?
     *
     * @return bool
     */
    public function is_allowed(): bool {
        return $this->allowed;
    }

    /**
     * Set name of posted parameter, for example name of existing multi-value form element.
     *
     * @param string $parameter
     * @return self
     */
    public function set_parameter(string $parameter): self {
        if (!preg_match('/^[a-z][a-z0-9_]*$/D', $parameter) || $parameter === 'sesskey') {
            throw new coding_exception('Invalid parameter name: ' . $parameter);
        }
        $this->parameter = $parameter;
        return $this;
    }

    /**
     * Returns name of posted parameter.
     *
     * @return string
     */
    public function get_parameter(): string {
        return $this->parameter;
    }

    /**
     * Set dialog size.
     *
     * @param string $size sm, lg, xl or xxl
     * @return self
     */
    public function set_dialog(string $size): self {
        if (!in_array($size, ['sm', 'lg', 'xl', 'xxl'], true)) {
            throw new coding_exception('Invalid dialog size: ' . $size);
        }
        $this->dialogsize = $size;
        return $this;
    }

    /**
     * Returns dialog size.
     *
     * @return string
     */
    public function get_dialog(): string {
        return $this->dialogsize;
    }

    /**
     * Mark action that deletes data or makes it hard to restore; it is shown red and must ask for confirmation.
     *
     * @param bool $destructive
     * @return self
     */
    public function set_destructive(bool $destructive = true): self {
        $this->destructive = $destructive;
        return $this;
    }

    /**
     * Is the bulk action destructive?
     *
     * @return bool
     */
    public function is_destructive(): bool {
        return $this->destructive;
    }
}
