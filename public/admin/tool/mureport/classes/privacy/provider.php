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

namespace tool_mureport\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use tool_mureport\mureport\system_report;
use tool_mureport\mureport\util\preferences;

/**
 * Report builder privacy provider.
 *
 * Saved filters and per-report preferences belong to the context of their report.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider,
    \core_privacy\local\request\user_preference_provider {
    #[\Override]
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('tool_mureport_saved_filter', [
            'userid' => 'privacy:metadata:field:userid',
            'name' => 'privacy:metadata:field:name',
            'filtersjson' => 'privacy:metadata:field:filtersjson',
            'timecreated' => 'privacy:metadata:field:timecreated',
            'timemodified' => 'privacy:metadata:field:timemodified',
        ], 'privacy:metadata:table:tool_mureport_saved_filter');

        $collection->add_user_preference(preferences::PAGESIZE, 'privacy:metadata:preference:pagesize');

        return $collection;
    }

    #[\Override]
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = "SELECT r.contextid
                  FROM {tool_mureport_report} r
                 WHERE EXISTS (SELECT 'x' FROM {tool_mureport_saved_filter} sf WHERE sf.reportid = r.id AND sf.userid = :userid)";
        $contextlist->add_from_sql($sql, ['userid' => $userid]);
        return $contextlist;
    }

    #[\Override]
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        $sql = "SELECT sf.userid
                  FROM {tool_mureport_saved_filter} sf
                  JOIN {tool_mureport_report} r ON r.id = sf.reportid
                 WHERE r.contextid = :contextid";
        $userlist->add_from_sql('userid', $sql, ['contextid' => $context->id]);
    }

    #[\Override]
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            $reports = $DB->get_records_sql(
                "SELECT r.id, t.classname
                   FROM {tool_mureport_report} r
                   JOIN {tool_mureport_type} t ON t.id = r.typeid
                  WHERE r.contextid = :contextid
               ORDER BY r.id ASC",
                ['contextid' => $context->id]
            );
            foreach ($reports as $report) {
                $data = [];
                $conditions = ['reportid' => $report->id, 'userid' => $userid];
                $savedfilters = $DB->get_records('tool_mureport_saved_filter', $conditions, 'id ASC');
                foreach ($savedfilters as $savedfilter) {
                    $data['savedfilters'][] = [
                        'name' => $savedfilter->name,
                        'filters' => json_decode($savedfilter->filtersjson, true),
                        'timecreated' => transform::datetime($savedfilter->timecreated),
                        'timemodified' => transform::datetime($savedfilter->timemodified),
                    ];
                }
                if (!$data) {
                    continue;
                }
                $data = ['report' => self::get_report_title($report->classname)] + $data;
                writer::with_context($context)->export_data(
                    [get_string('privacy:report', 'tool_mureport', $report->id)],
                    (object)$data
                );
            }
        }
    }

    #[\Override]
    public static function export_user_preferences(int $userid) {
        $pagesize = get_user_preferences(preferences::PAGESIZE, null, $userid);
        if ($pagesize !== null) {
            $description = get_string('privacy:metadata:preference:pagesize', 'tool_mureport');
            writer::export_user_preference('tool_mureport', preferences::PAGESIZE, $pagesize, $description);
        }
    }

    /**
     * Returns report title for export, class name if the class is not a system report any more.
     *
     * @param string $classname
     * @return string
     */
    private static function get_report_title(string $classname): string {
        if (class_exists($classname) && is_subclass_of($classname, system_report::class)) {
            return format_string($classname::get_title());
        }
        return $classname;
    }

    /**
     * Delete user data of reports in a context.
     *
     * @param \context $context
     * @param array|null $userids null means all users
     */
    private static function delete_report_data(\context $context, ?array $userids): void {
        global $DB;

        if ($userids !== null && !$userids) {
            return;
        }
        $params = ['contextid' => $context->id];
        $usersql = '';
        if ($userids !== null) {
            [$insql, $userparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'u');
            $usersql = "AND userid $insql";
            $params += $userparams;
        }
        $DB->delete_records_select(
            'tool_mureport_saved_filter',
            "reportid IN (SELECT id FROM {tool_mureport_report} WHERE contextid = :contextid) $usersql",
            $params
        );
    }

    #[\Override]
    public static function delete_data_for_all_users_in_context(\context $context) {
        self::delete_report_data($context, null);
    }

    #[\Override]
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            self::delete_report_data($context, [$userid]);
        }
    }

    #[\Override]
    public static function delete_data_for_users(approved_userlist $userlist) {
        self::delete_report_data($userlist->get_context(), $userlist->get_userids());
    }
}
