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
 * Picker filter, the expression equals any of the values picked in a panel of present values.
 *
 * The panel offers values present in rows the viewer may see, labels are resolved only for the listed values,
 * for example categories of programs or countries of users.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class picker extends filter {
    /** @var bool values are record ids */
    private bool $integervalues = false;
    /** @var \Closure|null labels of values */
    private ?\Closure $labels = null;

    #[\Override]
    public static function get_type_name(): string {
        return 'picker';
    }

    /**
     * Accept only positive integers, for expressions with record ids.
     *
     * @param bool $integervalues
     * @return static
     */
    public function set_integer_values(bool $integervalues = true): static {
        $this->integervalues = $integervalues;
        return $this;
    }

    /**
     * Set labels of values.
     *
     * @param \Closure $labels function(string[] $values): array value => plain text label, called only with listed values
     * @return static
     */
    public function set_labels(\Closure $labels): static {
        $this->labels = $labels;
        return $this;
    }

    /**
     * Returns plain text labels of values, values without label are labelled by themselves.
     *
     * @param string[] $values
     * @return array value => plain text label
     */
    public function get_labels(array $values): array {
        $labels = ($values && $this->labels) ? ($this->labels)(array_values($values)) : [];
        $result = [];
        foreach ($values as $value) {
            $result[(string)$value] = (string)($labels[$value] ?? $value);
        }
        return $result;
    }

    /**
     * Is the value acceptable?
     *
     * @param string $value
     * @return bool
     */
    public function is_valid_value(string $value): bool {
        if ($this->integervalues) {
            return (bool)preg_match('/^[1-9][0-9]{0,17}$/D', $value);
        }
        return (bool)preg_match(\tool_mulib\picker\base::VALUE_REGEX, $value) && strlen($value) <= 255;
    }

    #[\Override]
    protected function clean_operands(array $value): ?array {
        if (!isset($value['values']) && isset($value['value']) && is_scalar($value['value'])) {
            $value['values'] = [$value['value']];
        }
        if (!isset($value['values']) || !is_array($value['values'])) {
            return null;
        }
        $result = [];
        foreach ($value['values'] as $item) {
            if (!is_scalar($item)) {
                continue;
            }
            $item = (string)$item;
            if ($this->is_valid_value($item)) {
                $result[$item] = $item;
            }
        }
        return $result ? ['values' => array_values($result)] : null;
    }

    #[\Override]
    public function get_sql(array $value): sql {
        global $DB;
        $values = $this->integervalues ? array_map('intval', $value['values']) : $value['values'];
        [$insql, $params] = $DB->get_in_or_equal($values, SQL_PARAMS_NAMED, 'picked');
        return (new sql("/* expression */ $insql", $params))->replace_comment('expression', $this->get_expression());
    }

    #[\Override]
    public function export_for_ui(): array {
        return parent::export_for_ui() + ['options' => null];
    }
}
