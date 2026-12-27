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
use tool_mulib\local\date_util;

/**
 * Date filter of timestamps, 0 means not set.
 *
 * Values are timestamps, 'from' is inclusive, 'to' includes its whole minute.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class date extends filter {
    #[\Override]
    public static function get_type_name(): string {
        return 'date';
    }

    #[\Override]
    public function export_for_ui(): array {
        return parent::export_for_ui() + ['datetime' => date_util::get_picker_settings()];
    }

    #[\Override]
    protected function clean_operands(array $value): ?array {
        $result = [];
        foreach (['from', 'to'] as $key) {
            if (!isset($value[$key]) || $value[$key] === '') {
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
        $conditions = ['/* expression */ > 0'];
        $params = [];
        if (isset($value['from'])) {
            $conditions[] = '/* expression2 */ >= :datefrom';
            $params['datefrom'] = $value['from'];
        }
        if (isset($value['to'])) {
            $conditions[] = '/* expression3 */ < :dateto';
            $params['dateto'] = $value['to'] + MINSECS;
        }
        $sql = new sql('(' . implode(' AND ', $conditions) . ')', $params);
        $sql = $sql->replace_comment('expression', $this->get_expression());
        if (isset($value['from'])) {
            $sql = $sql->replace_comment('expression2', $this->get_expression());
        }
        if (isset($value['to'])) {
            $sql = $sql->replace_comment('expression3', $this->get_expression());
        }
        return $sql;
    }
}
