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
use core\lang_string;
use core\url;
use stdClass;
use Closure;

/**
 * Row action UI: menu item of an actions column, availability and how the action is invoked.
 *
 * Callbacks receive the fields of the actions column.
 *
 * The action itself is a separate script, usually a muform dialog, which reports
 * the result as handler data: ['changed' => 'rows'] or ['changed' => 'page'].
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class action {
    /** @var Closure|null availability check of each row */
    private ?Closure $available = null;
    /** @var bool allowed for the whole report */
    private bool $allowed = true;
    /** @var Closure|null URL callback */
    private ?Closure $url = null;
    /** @var string|null dialog size, null means link */
    private ?string $dialogsize = null;
    /** @var bool data is lost or hard to restore */
    private bool $destructive = false;

    /**
     * Constructor.
     *
     * @param string $name action name
     * @param lang_string|string $title
     * @param string|null $icon pix icon identifier in core, for example 't/edit', actions without icon get a spacer
     */
    public function __construct(
        /** @var string action name */
        private readonly string $name,
        /** @var lang_string|string action title */
        private readonly lang_string|string $title,
        /** @var string|null pix icon */
        private readonly ?string $icon = null,
    ) {
        base::validate_name($name);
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
     * Returns icon.
     *
     * @return string|null
     */
    public function get_icon(): ?string {
        return $this->icon;
    }

    /**
     * Set availability check, called in PHP only for rows of the requested page.
     *
     * @param Closure $available function(stdClass $fields, row $row): bool, $fields are the actions column fields
     * @return self
     */
    public function set_available(Closure $available): self {
        $this->available = $available;
        return $this;
    }

    /**
     * Is the action available in row?
     *
     * @param stdClass $fields actions column fields
     * @param row $row
     * @return bool
     */
    public function is_available(stdClass $fields, row $row): bool {
        if (!$this->allowed) {
            return false;
        }
        if (!$this->available) {
            return true;
        }
        return (bool)($this->available)(clone($fields), $row);
    }

    /**
     * Allow or disallow action in the whole report, usually from capability.
     *
     * @param bool $allowed
     * @return self
     */
    public function set_allowed(bool $allowed): self {
        $this->allowed = $allowed;
        return $this;
    }

    /**
     * Is action allowed in report?
     *
     * @return bool
     */
    public function is_allowed(): bool {
        return $this->allowed;
    }

    /**
     * Set URL callback.
     *
     * @param Closure $url function(stdClass $fields, row $row): url, $fields are the actions column fields
     * @return self
     */
    public function set_url(Closure $url): self {
        $this->url = $url;
        return $this;
    }

    /**
     * Returns action URL.
     *
     * @param stdClass $fields actions column fields
     * @param row $row
     * @return url
     */
    public function get_url(stdClass $fields, row $row): url {
        if (!$this->url) {
            throw new coding_exception('Action URL not set: ' . $this->name);
        }
        return ($this->url)(clone($fields), $row);
    }

    /**
     * Open the action in muform dialog.
     *
     * @param string|null $size dialog size, null means normal link
     * @return self
     */
    public function set_dialog(?string $size = 'sm'): self {
        $this->dialogsize = $size;
        return $this;
    }

    /**
     * Mark action that deletes data or makes it hard to restore, for example user deletion;
     * it is shown red at the end of the menu and must ask for confirmation.
     *
     * @param bool $destructive
     * @return self
     */
    public function set_destructive(bool $destructive = true): self {
        $this->destructive = $destructive;
        return $this;
    }

    /**
     * Is the action destructive?
     *
     * @return bool
     */
    public function is_destructive(): bool {
        return $this->destructive;
    }

    /**
     * Returns dialog size.
     *
     * @return string|null null means normal link
     */
    public function get_dialog(): ?string {
        return $this->dialogsize;
    }
}
