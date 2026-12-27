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
 * Yes/No filter, the expression must be 1 or 0.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class boolean extends filter {
    #[\Override]
    public static function get_type_name(): string {
        return 'boolean';
    }

    #[\Override]
    protected function clean_operands(array $value): ?array {
        if (!array_key_exists('value', $value)) {
            return null;
        }
        $bool = $value['value'];
        if ($bool === true || $bool === 1 || $bool === '1') {
            return ['value' => 1];
        }
        if ($bool === false || $bool === 0 || $bool === '0') {
            return ['value' => 0];
        }
        return null;
    }

    #[\Override]
    public function get_sql(array $value): sql {
        if ($value['value']) {
            $sql = '/* expression */ = 1';
        } else {
            $sql = '(/* expression */ = 0 OR /* expression2 */ IS NULL)';
        }
        $sql = (new sql($sql))->replace_comment('expression', $this->get_expression());
        if (!$value['value']) {
            $sql = $sql->replace_comment('expression2', $this->get_expression());
        }
        return $sql;
    }
}
