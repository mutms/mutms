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
 * Text filter, case insensitive "contains".
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class text extends filter {
    #[\Override]
    public static function get_type_name(): string {
        return 'text';
    }

    #[\Override]
    protected function clean_operands(array $value): ?array {
        if (!isset($value['value']) || !is_string($value['value'])) {
            return null;
        }
        $text = trim(clean_param($value['value'], PARAM_RAW_TRIMMED));
        if ($text === '') {
            return null;
        }
        return ['value' => \core_text::substr($text, 0, 255)];
    }

    #[\Override]
    public function get_sql(array $value): sql {
        global $DB;
        $like = $DB->sql_like('/* expression */', ':text', false, false);
        $params = ['text' => '%' . $DB->sql_like_escape($value['value']) . '%'];
        return (new sql($like, $params))->replace_comment('expression', $this->get_expression());
    }

    #[\Override]
    public function supports_multisearch(): bool {
        return true;
    }

    #[\Override]
    public function get_multisearch_sql(string $word): ?sql {
        $value = $this->clean_value(['value' => $word]);
        return $value === null ? null : $this->get_sql($value);
    }
}
