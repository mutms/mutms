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

namespace tool_muprog\external;

use tool_muprog\local\source\manual;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use tool_mulib\local\cohort_util;
use tool_mulib\local\mulib;
use core\exception\invalid_parameter_exception;

/**
 * Allocates the given users to the program.
 *
 * @package     tool_muprog
 * @copyright   2023 Open LMS (https://www.openlms.net/)
 * @copyright   2025 Petr Skoda
 * @author      Farhan Karmali
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class source_manual_allocate_users extends external_api {
    /**
     * Describes the external function arguments.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'programid' => new external_value(PARAM_INT, 'Program id', VALUE_REQUIRED, null, NULL_NOT_ALLOWED),
            'userids' => new external_multiple_structure(
                new external_value(PARAM_INT, 'User id'),
                'User ids to be allocated the program',
                VALUE_DEFAULT,
                null,
                NULL_ALLOWED
            ),
            'cohortids' => new external_multiple_structure(
                new external_value(PARAM_INT, 'Cohort id'),
                'Cohort ids to be allocated to the program',
                VALUE_DEFAULT,
                null,
                NULL_ALLOWED
            ),
            'dateoverrides' => new external_single_structure([
                'timestart' => new external_value(PARAM_INT, 'time start', VALUE_OPTIONAL),
                'timedue' => new external_value(PARAM_INT, 'time due', VALUE_OPTIONAL),
                'timeend' => new external_value(PARAM_INT, 'time start', VALUE_OPTIONAL),
            ], 'Array of date overrides can be passed as unix timestamps', VALUE_DEFAULT, []),
        ]);
    }

    /**
     * Allocates the users to the program.
     *
     * @param int $programid Program id.
     * @param array|null $userids Users list to whom the program should be allocated.
     * @param array|null $cohortids Cohort list to whom the program should be allocated.
     * @param array $dateoverrides Date overrides.
     * @return array
     */
    public static function execute(int $programid, ?array $userids = null, ?array $cohortids = null, array $dateoverrides = []): array {
        global $DB, $CFG;
        [
            'programid' => $programid,
            'userids' => $userids,
            'cohortids' => $cohortids,
            'dateoverrides' => $dateoverrides,
        ] = self::validate_parameters(self::execute_parameters(), [
            'programid' => $programid,
            'userids' => $userids,
            'cohortids' => $cohortids,
            'dateoverrides' => $dateoverrides,
        ]);

        $program = $DB->get_record('tool_muprog_program', ['id' => $programid], '*', MUST_EXIST);
        $source = $DB->get_record(
            'tool_muprog_source',
            ['type' => 'manual', 'programid' => $program->id],
            '*',
            MUST_EXIST
        );

        // Validate context.
        $context = \context::instance_by_id($program->contextid);
        self::validate_context($context);
        require_capability('tool/muprog:allocate', $context);

        if ($program->archived) {
            throw new invalid_parameter_exception('Program is archived');
        }
        if ($program->draft) {
            throw new invalid_parameter_exception('Program is draft');
        }
        if (!manual::is_allocation_possible($program, $source)) {
            throw new invalid_parameter_exception('Program allocation is not possible');
        }

        if (!manual::is_valid_dateoverrides($program, $dateoverrides)) {
            throw new invalid_parameter_exception('Invalid program allocation dates');
        }

        $useridstoallocate = [];
        if ($userids) {
            foreach ($userids as $userid) {
                $user = $DB->get_record('user', ['id' => $userid, 'deleted' => 0, 'confirmed' => 1]);
                if (!$user || isguestuser($user)) {
                    throw new invalid_parameter_exception('Invalid user id: ' . $userid);
                }
                if ($DB->record_exists('tool_muprog_allocation', ['userid' => $userid, 'programid' => $program->id])) {
                    continue;
                }
                $useridstoallocate[$userid] = $userid;
            }
        }
        if ($cohortids) {
            foreach ($cohortids as $cohortid) {
                $cohort = $DB->get_record('cohort', ['id' => $cohortid], '*', MUST_EXIST);
                if (!cohort_util::can_use($cohort)) {
                    throw new \core\exception\required_capability_exception(
                        \context::instance_by_id($cohort->contextid),
                        'moodle/cohort:view',
                        'nopermissions',
                        ''
                    );
                }
                $sql = "SELECT u.id
                          FROM {user} u
                          JOIN {cohort_members} cm ON cm.userid = u.id
                         WHERE cm.cohortid = :cohortid AND u.deleted = 0 AND u.confirmed = 1 AND u.id <> :guestid";
                $cohrotuserids = $DB->get_fieldset_sql($sql, ['cohortid' => $cohort->id, 'guestid' => $CFG->siteguest]);
                foreach ($cohrotuserids as $userid) {
                    if ($DB->record_exists('tool_muprog_allocation', ['userid' => $userid, 'programid' => $program->id])) {
                        continue;
                    }
                    $useridstoallocate[$userid] = $userid;
                }
            }
        }

        $programtenantid = \tool_muprog\local\program::get_restricted_tenantid($program);
        if ($programtenantid) {
            foreach ($useridstoallocate as $userid) {
                $usertenantid = \tool_mutenancy\local\tenancy::get_user_tenantid($userid);
                if ($usertenantid && $usertenantid != $programtenantid) {
                    throw new invalid_parameter_exception('Tenant mismatch');
                }
            }
        }

        if ($useridstoallocate) {
            $useridstoallocate = array_values($useridstoallocate);
            manual::allocate_users($program->id, $source->id, $useridstoallocate, $dateoverrides);
        }

        return $useridstoallocate;
    }
    /**
     * Describes the external function result.
     *
     * @return external_multiple_structure
     */
    public static function execute_returns(): external_multiple_structure {
        return new external_multiple_structure(
            new external_value(PARAM_INT, 'User id'),
            'List of users who were allocated'
        );
    }
}
