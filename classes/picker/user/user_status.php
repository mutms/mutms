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

namespace tool_mureport\picker\user;

use tool_mulib\local\sql;

/**
 * Users whose accounts the current user may suspend or unsuspend.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class user_status extends \tool_mulib\picker\user\base {
    /**
     * Constructor.
     *
     * @param string $status suspend or unsuspend
     */
    public function __construct(
        /** @var string suspend or unsuspend */
        private readonly string $status
    ) {
        if ($status !== 'suspend' && $status !== 'unsuspend') {
            throw new \core\exception\invalid_parameter_exception('Invalid status');
        }
        require_capability('moodle/user:update', \core\context\system::instance());
    }

    #[\Override]
    public function get_args(): array {
        return [$this->status];
    }

    #[\Override]
    protected function get_context(): \core\context {
        return \core\context\system::instance();
    }

    #[\Override]
    protected function allow_suspended_users(): bool {
        return $this->status === 'unsuspend';
    }

    #[\Override]
    protected function get_candidates_sql(): ?sql {
        global $CFG, $DB, $USER;
        $admins = array_filter(array_map('intval', explode(',', $CFG->siteadmins)));
        [$adminsql, $params] = $DB->get_in_or_equal($admins ?: [0], SQL_PARAMS_NAMED, 'admin', false);
        $params['statuslocal'] = $CFG->mnet_localhost_id;
        $params['statusme'] = $USER->id;
        $params['statussuspended'] = ($this->status === 'suspend') ? 0 : 1;
        return new sql(
            "(u.suspended = :statussuspended AND u.mnethostid = :statuslocal AND u.id <> :statusme AND u.id $adminsql)",
            $params
        );
    }

    #[\Override]
    public function validate(array $values): array {
        $result = parent::validate($values);
        foreach ($values as $value) {
            if (!isset($result[$value]) && !has_capability('moodle/user:update', \context_user::instance((int)$value))) {
                $result[$value] = get_string('bulknopermission', 'tool_mureport');
            }
        }
        return $result;
    }
}
