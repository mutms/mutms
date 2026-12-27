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
// phpcs:disable moodle.Files.LineLength.TooLong

namespace tool_murelation\picker\user;

use stdClass;
use tool_mulib\local\sql;
use tool_murelation\local\uimode_supervisors;
use tool_murelation\muform\util\autocomplete\framework_users_trait;

/**
 * New subordinates of a supervisor, supervisors UI.
 *
 * @package     tool_murelation
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class subordinates_create_subuserids extends \tool_mulib\picker\user\base {
    use framework_users_trait;

    /** @var stdClass framework record */
    private stdClass $framework;
    /** @var \context context for identity fields and tenant rules */
    private \context $context;
    /** @var array candidate options, see framework_users_trait */
    private array $options;

    /**
     * Constructor.
     *
     * @param int $frameworkid framework id
     * @param int $tenantid tenant id, 0 if none
     * @param int $supuserid supervisor user id
     */
    public function __construct(
        /** @var int framework id */
        private readonly int $frameworkid,
        /** @var int tenant id, 0 if none */
        private readonly int $tenantid,
        /** @var int supervisor user id */
        private readonly int $supuserid
    ) {
        global $DB;
        $this->framework = $DB->get_record('tool_murelation_framework', ['id' => $frameworkid], '*', MUST_EXIST);
        if (\tool_mulib\local\mulib::is_mutenancy_active() && $tenantid) {
            $this->context = \context_tenant::instance($tenantid);
        } else {
            $this->context = \context_system::instance();
        }
        if (!uimode_supervisors::can_bulk_create($this->framework, $this->context)) {
            throw new \core\exception\invalid_parameter_exception('Cannot bulk create subordinates');
        }
        $this->options = ['notsubordinate' => true, 'notuserid' => $supuserid, 'allowedtenants' => true];
    }

    #[\Override]
    public function get_args(): array {
        return [$this->frameworkid, $this->tenantid, $this->supuserid];
    }

    #[\Override]
    protected function get_context(): \core\context {
        return $this->context;
    }

    #[\Override]
    protected function get_candidates_sql(): ?sql {
        return $this->get_framework_where($this->framework, 'subordinate', $this->options);
    }
}
