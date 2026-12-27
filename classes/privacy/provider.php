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

namespace tool_mucertify\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Certifications privacy info.
 *
 * @package    tool_mucertify
 * @copyright  2023 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Returns meta-data about this system.
     *
     * @param collection $collection The initialised collection to add items to.
     * @return collection A listing of user data stored through this system.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'tool_mucertify_request',
            [
                'sourceid' => 'privacy:metadata:field:sourceid',
                'userid' => 'privacy:metadata:field:userid',
                'datajson' => 'privacy:metadata:field:datajson',
                'timerequested' => 'privacy:metadata:field:timerequested',
                'timerejected' => 'privacy:metadata:field:timerejected',
                'rejectedby' => 'privacy:metadata:field:rejectedby',
            ],
            'privacy:metadata:table:tool_mucertify_request'
        );
        $collection->add_database_table(
            'tool_mucertify_assignment',
            [
                'certificationid' => 'privacy:metadata:field:certificationid',
                'userid' => 'privacy:metadata:field:userid',
                'sourceid' => 'privacy:metadata:field:sourceid',
                'sourcedatajson' => 'privacy:metadata:field:sourcedatajson',
                'archived' => 'privacy:metadata:field:archived',
                'timecertifiedtemp' => 'privacy:metadata:field:timecertifiedtemp',
                'evidencejson' => 'privacy:metadata:field:evidencejson',
                'timecertifiedfrom' => 'privacy:metadata:field:timecertifiedfrom',
                'timecertifieduntil' => 'privacy:metadata:field:timecertifieduntil',
                'timecreated' => 'privacy:metadata:field:timecreated',
            ],
            'privacy:metadata:table:tool_mucertify_assignment'
        );

        $collection->add_database_table(
            'tool_mucertify_period',
            [
                'certificationid' => 'privacy:metadata:field:certificationid',
                'userid' => 'privacy:metadata:field:userid',
                'programid' => 'privacy:metadata:field:programid',
                'timewindowstart' => 'privacy:metadata:field:timewindowstart',
                'timewindowdue' => 'privacy:metadata:field:timewindowdue',
                'timewindowend' => 'privacy:metadata:field:timewindowend',
                'allocationid' => 'privacy:metadata:field:allocationid',
                'timecertified' => 'privacy:metadata:field:timecertified',
                'timefrom' => 'privacy:metadata:field:timefrom',
                'timeuntil' => 'privacy:metadata:field:timeuntil',
                'timerevoked' => 'privacy:metadata:field:timerevoked',
                'evidencejson' => 'privacy:metadata:field:evidencejson',
                'first' => 'privacy:metadata:field:first',
                'certificateissueid' => 'privacy:metadata:field:certificateissueid',
            ],
            'privacy:metadata:table:tool_mucertify_period'
        );

        $collection->add_subsystem_link('core_customfield', [], 'privacy:metadata:core_customfield');

        return $collection;
    }

    /**
     * Get the list of contexts that contain user information for the specified user.
     *
     * @param int $userid The user to search.
     * @return contextlist The contextlist containing the list of contexts used in this plugin.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $sql = "SELECT ctx.id
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id
                  JOIN {context} ctx ON c.contextid = ctx.id
                  JOIN {user} u ON u.id = ca.userid AND u.deleted = 0
                 WHERE u.id = :userid";
        $params = ['userid' => $userid];

        $contextlist = new contextlist();
        $contextlist->add_from_sql($sql, $params);

        $sql = "SELECT ctx.id
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_source} s ON s.certificationid = c.id
                  JOIN {tool_mucertify_request} cr ON cr.sourceid = s.id
                  JOIN {context} ctx ON c.contextid = ctx.id
                  JOIN {user} u ON u.id = cr.userid AND u.deleted = 0
                 WHERE u.id = :userid";
        $contextlist->add_from_sql($sql, $params);

        return $contextlist;
    }

    /**
     * Get the list of users who have data within a context.
     *
     * @param userlist $userlist The userlist containing the list of users who have data in this context/plugin combination.
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();

        $sql = "SELECT u.id
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id
                  JOIN {context} ctx ON c.contextid = ctx.id
                  JOIN {user} u ON u.id = ca.userid AND u.deleted = 0
                 WHERE ctx.id = :contextid";
        $params = ['contextid' => $context->id];
        $userlist->add_from_sql('id', $sql, $params);

        $sql = "SELECT u.id
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_source} s ON s.certificationid = c.id
                  JOIN {tool_mucertify_request} cr ON cr.sourceid = s.id
                  JOIN {context} ctx ON c.contextid = ctx.id
                  JOIN {user} u ON u.id = cr.userid AND u.deleted = 0
                 WHERE ctx.id = :contextid";
        $userlist->add_from_sql('id', $sql, $params);
    }

    /**
     * Export all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts to export information for.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $user = $contextlist->get_user();

        [$contextsql, $contextparams] = $DB->get_in_or_equal($contextlist->get_contextids(), SQL_PARAMS_NAMED);

        $sql = "SELECT c.contextid, c.fullname, ca.id, ca.certificationid, ca.userid, ca.sourceid, ca.sourcedatajson,
                       ca.archived, ca.timecertifiedtemp, ca.evidencejson, ca.timecertifiedfrom, ca.timecertifieduntil,
                       ca.timecreated
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id
                  JOIN {context} ctx ON c.contextid = ctx.id
                  JOIN {user} u ON u.id = ca.userid AND u.deleted = 0
                 WHERE ctx.id {$contextsql} AND u.id = :userid
              ORDER BY ca.id ASC";
        $params = ['userid' => $user->id];
        $params += $contextparams;

        $strassignment = get_string('assignments', 'tool_mucertify');
        $strrequests = get_string('source_approval_requests', 'tool_mucertify');
        $handler = \tool_mucertify\customfield\assignment_handler::create();

        $rs = $DB->get_recordset_sql($sql, $params);
        foreach ($rs as $assignment) {
            // Format dates.
            $assignment->timecertifiedtemp = \core_privacy\local\request\transform::datetime($assignment->timecertifiedtemp);
            $assignment->timecertifiedfrom = \core_privacy\local\request\transform::datetime($assignment->timecertifiedfrom);
            $assignment->timecertifieduntil = \core_privacy\local\request\transform::datetime($assignment->timecertifieduntil);
            $assignment->timecreated = \core_privacy\local\request\transform::datetime($assignment->timecreated);

            // Add periods.
            $assignment->periods = [];
            $periods = $DB->get_records(
                'tool_mucertify_period',
                ['certificationid' => $assignment->certificationid, 'userid' => $assignment->userid],
                'timewindowstart ASC'
            );
            foreach ($periods as $p) {
                $period = new \stdClass();
                $period->programid = $p->programid;
                $period->allocationid = $p->allocationid;
                $period->timewindowstart = \core_privacy\local\request\transform::datetime($p->timewindowstart);
                $period->timewindowdue = \core_privacy\local\request\transform::datetime($p->timewindowdue);
                $period->timewindowend = \core_privacy\local\request\transform::datetime($p->timewindowend);
                $period->timecertified = \core_privacy\local\request\transform::datetime($p->timecertified);
                $period->timefrom = \core_privacy\local\request\transform::datetime($p->timefrom);
                $period->timeuntil = \core_privacy\local\request\transform::datetime($p->timeuntil);
                $period->timerevoked = \core_privacy\local\request\transform::datetime($p->timerevoked);
                $period->evidencejson = $p->evidencejson;
                $period->first = $p->first;
                $period->certificateissueid = $p->certificateissueid;
                $assignment->periods[] = $period;
            }

            // Add custom fields.
            $customfields = [];
            foreach ($handler->get_instance_data($assignment->id, true) as $data) {
                if ($data->get('id')) {
                    $customfields[$data->get_field()->get('shortname')] = $data->export_value();
                }
            }
            if ($customfields) {
                $assignment->customfields = $customfields;
            }

            $certificationcontext = \context::instance_by_id($assignment->contextid);
            unset($assignment->id, $assignment->contextid);
            writer::with_context($certificationcontext)->export_data(
                [$strassignment, $assignment->fullname],
                (object) ['assignment' => $assignment]
            );
        }
        $rs->close();

        // Add user request data.
        $sql = "SELECT c.contextid, c.fullname, cr.sourceid, cr.datajson, cr.timerequested, cr.timerejected, cr.rejectedby
                  FROM {tool_mucertify_request} cr
                  JOIN {user} u ON u.id = cr.userid AND u.deleted = 0
                  JOIN {tool_mucertify_source} s ON s.id = cr.sourceid
                  JOIN {tool_mucertify_certification} c ON c.id = s.certificationid
                 WHERE u.id = :userid AND c.contextid {$contextsql}
              ORDER BY cr.id ASC";
        $params = ['userid' => $user->id];
        $params += $contextparams;
        $requests = $DB->get_recordset_sql($sql, $params);
        foreach ($requests as $request) {
            $request->timerequested = \core_privacy\local\request\transform::datetime($request->timerequested);
            $request->timerejected = \core_privacy\local\request\transform::datetime($request->timerejected);
            $certificationcontext = \context::instance_by_id($request->contextid);
            unset($request->contextid);
            writer::with_context($certificationcontext)->export_data(
                [$strassignment, $request->fullname, $strrequests],
                (object) ['request' => $request]
            );
        }
        $requests->close();
    }

    /**
     * Delete all data for all users in the specified context.
     *
     * @param \context $context The specific context to delete data for.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        $sql = "SELECT ca.*
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id
                  JOIN {tool_mucertify_source} s ON s.id = ca.sourceid AND s.certificationid = c.id
                 WHERE c.contextid = :contextid
              ORDER BY ca.id ASC";
        $params = ['contextid' => $context->id];
        self::delete_assignments($sql, $params);

        $sql = "SELECT cr.id
                  FROM {tool_mucertify_request} cr
                  JOIN {tool_mucertify_source} s ON s.id = cr.sourceid
                  JOIN {tool_mucertify_certification} c ON c.id = s.certificationid
                 WHERE c.contextid = :contextid";
        self::delete_requests($sql, $params);
    }

    /**
     * Delete all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts and user information to delete information for.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $user = $contextlist->get_user();
        [$contextsql, $contextparams] = $DB->get_in_or_equal($contextlist->get_contextids(), SQL_PARAMS_NAMED);
        $params = ['userid' => $user->id];
        $params += $contextparams;

        $sql = "SELECT ca.*
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id
                  JOIN {tool_mucertify_source} s ON s.id = ca.sourceid AND s.certificationid = c.id
                 WHERE ca.userid = :userid AND c.contextid {$contextsql}
              ORDER BY ca.id ASC";
        self::delete_assignments($sql, $params);

        $sql = "SELECT cr.id
                  FROM {tool_mucertify_request} cr
                  JOIN {tool_mucertify_source} s ON s.id = cr.sourceid
                  JOIN {tool_mucertify_certification} c ON c.id = s.certificationid
                 WHERE cr.userid = :userid AND c.contextid {$contextsql}";
        self::delete_requests($sql, $params);
    }

    /**
     * Delete multiple users within a single context.
     *
     * @param approved_userlist $userlist The approved context and user information to delete information for.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;

        $context = $userlist->get_context();
        $userids = $userlist->get_userids();
        if (!$userids) {
            return;
        }
        [$usersql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $params = ['contextid' => $context->id];
        $params += $userparams;

        $sql = "SELECT ca.*
                  FROM {tool_mucertify_certification} c
                  JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id
                  JOIN {tool_mucertify_source} s ON s.id = ca.sourceid AND s.certificationid = c.id
                 WHERE c.contextid = :contextid AND ca.userid {$usersql}
              ORDER BY ca.id ASC";
        self::delete_assignments($sql, $params);

        $sql = "SELECT cr.id
                  FROM {tool_mucertify_request} cr
                  JOIN {tool_mucertify_source} s ON s.id = cr.sourceid
                  JOIN {tool_mucertify_certification} c ON c.id = s.certificationid
                 WHERE c.contextid = :contextid AND cr.userid {$usersql}";
        self::delete_requests($sql, $params);
    }

    /**
     * Delete assignments without sending notifications.
     *
     * @param string $sql query returning assignment records
     * @param array $params
     * @return void
     */
    private static function delete_assignments(string $sql, array $params): void {
        global $DB;

        $allclasses = \tool_mucertify\local\assignment::get_source_classes();
        $assignments = $DB->get_records_sql($sql, $params);
        foreach ($assignments as $assignment) {
            $certification = $DB->get_record('tool_mucertify_certification', ['id' => $assignment->certificationid]);
            $source = $DB->get_record('tool_mucertify_source', ['id' => $assignment->sourceid]);
            if (!$certification || !$source || !isset($allclasses[$source->type])) {
                continue;
            }
            /** @var \tool_mucertify\local\source\base $sourceclass */
            $sourceclass = $allclasses[$source->type];
            $sourceclass::assignment_delete($certification, $source, $assignment, true);
        }
    }

    /**
     * Delete requests.
     *
     * @param string $sql query returning request ids
     * @param array $params
     * @return void
     */
    private static function delete_requests(string $sql, array $params): void {
        global $DB;

        $ids = $DB->get_fieldset_sql($sql, $params);
        foreach (array_chunk($ids, 1000) as $chunk) {
            $DB->delete_records_list('tool_mucertify_request', 'id', $chunk);
        }
    }
}
