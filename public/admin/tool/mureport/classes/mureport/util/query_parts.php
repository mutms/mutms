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

namespace tool_mureport\mureport\util;

/**
 * Aliases and helper joins collected while building a query.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class query_parts {
    /** @var string[] aliases */
    private array $aliases = [];
    /** @var string[] helper join aliases */
    private array $helperjoins = [];

    /**
     * Add aliases.
     *
     * @param string[] $aliases
     */
    public function add_aliases(array $aliases): void {
        foreach ($aliases as $alias) {
            $this->aliases[$alias] = $alias;
        }
    }

    /**
     * Add helper joins.
     *
     * @param string[] $helperjoins
     */
    public function add_helper_joins(array $helperjoins): void {
        foreach ($helperjoins as $helperjoin) {
            $this->helperjoins[$helperjoin] = $helperjoin;
        }
    }

    /**
     * Returns aliases.
     *
     * @return string[]
     */
    public function get_aliases(): array {
        return array_values($this->aliases);
    }

    /**
     * Returns helper joins.
     *
     * @return string[]
     */
    public function get_helper_joins(): array {
        return array_values($this->helperjoins);
    }
}
