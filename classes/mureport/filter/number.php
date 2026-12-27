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

namespace tool_mureport\mureport\filter;

use tool_mureport\mureport\filter;
use tool_mulib\local\sql;

/**
 * Number filter, inclusive range, 'from' or 'to' alone means at least or at most.
 *
 * Integer values only unless the expression is decimal.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class number extends filter {
    /** @var bool decimal expression */
    private bool $decimal = false;
    /** @var bool integer words of multi-search match exactly */
    private bool $multisearch = false;

    /**
     * Allow decimal values, for example grades or credits.
     *
     * @param bool $decimal
     * @return static
     */
    public function set_decimal(bool $decimal = true): static {
        $this->decimal = $decimal;
        return $this;
    }

    /**
     * Match integer words of multi-search exactly, for example user id.
     *
     * @param bool $multisearch
     * @return static
     */
    public function set_multisearch(bool $multisearch = true): static {
        $this->multisearch = $multisearch;
        return $this;
    }

    #[\Override]
    public function supports_multisearch(): bool {
        return $this->multisearch;
    }

    #[\Override]
    public function get_multisearch_sql(string $word): ?sql {
        if (!$this->multisearch || !preg_match('/^[1-9][0-9]{0,17}$/D', $word)) {
            return null;
        }
        return (new sql('/* expression */ = :numberword', ['numberword' => (int)$word]))
            ->replace_comment('expression', $this->get_expression());
    }

    #[\Override]
    public function export_for_ui(): array {
        return parent::export_for_ui() + ['decimal' => $this->decimal];
    }
    #[\Override]
    public static function get_type_name(): string {
        return 'number';
    }

    #[\Override]
    protected function clean_operands(array $value): ?array {
        $result = [];
        foreach (['from', 'to'] as $key) {
            if (!isset($value[$key]) || $value[$key] === '') {
                continue;
            }
            if (is_float($value[$key]) && $this->decimal && is_finite($value[$key])) {
                $result[$key] = $value[$key];
                continue;
            }
            if (!is_int($value[$key])) {
                return null;
            }
            $result[$key] = $value[$key];
        }
        if (!$result) {
            return null;
        }
        return $result;
    }

    #[\Override]
    public function get_sql(array $value): sql {
        $conditions = [];
        $params = [];
        if (isset($value['from'])) {
            $conditions[] = '/* expression */ >= :numberfrom';
            $params['numberfrom'] = $value['from'];
        }
        if (isset($value['to'])) {
            $conditions[] = '/* expression2 */ <= :numberto';
            $params['numberto'] = $value['to'];
        }
        $sql = new sql('(' . implode(' AND ', $conditions) . ')', $params);
        if (isset($value['from'])) {
            $sql = $sql->replace_comment('expression', $this->get_expression());
        }
        if (isset($value['to'])) {
            $sql = $sql->replace_comment('expression2', $this->get_expression());
        }
        return $sql;
    }
}
