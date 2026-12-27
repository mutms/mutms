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

/**
 * Join of an entity to its parent entity.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class join {
    /** @var sql join condition */
    public readonly sql $on;

    /**
     * Constructor.
     *
     * @param string $parentalias alias of the parent entity
     * @param sql|string $on join condition using both aliases
     * @param bool $inner true means INNER JOIN, the parent row is removed when the entity row is missing
     * @param bool $lazy true means the join is left out when no column, filter or sorting uses the entity
     * @param sql|null $source source of entity rows as in JOIN clause, null means entity default source
     */
    public function __construct(
        /** @var string alias of the parent entity */
        public readonly string $parentalias,
        sql|string $on,
        /** @var bool INNER JOIN */
        public readonly bool $inner = false,
        /** @var bool join is added only when used */
        public readonly bool $lazy = false,
        /** @var sql|null source of entity rows, null means entity default source */
        public readonly ?sql $source = null,
    ) {
        base::validate_name($parentalias);
        $this->on = is_string($on) ? new sql($on) : $on;
    }
}
