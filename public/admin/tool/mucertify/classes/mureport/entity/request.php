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

namespace tool_mucertify\mureport\entity;

use tool_mureport\mureport\action;
use tool_mureport\mureport\column;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\filter;
use tool_mureport\mureport\row;
use tool_mulib\local\sql;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Certification assignment request entity, requests of users in tool_mucertify_request waiting for approval.
 *
 * Helper join alias_certification for the certification of the approval source.
 *
 * @package     tool_mucertify
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class request extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mucertify_request}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('source_approval_request', 'tool_mucertify');
    }

    #[\Override]
    public function get_column_names(): array {
        return ['timerequested', 'timerejected', 'status', 'actions'];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $column = match ($selector) {
            'timerequested', 'timerejected' => $this->create_column(
                $selector,
                self::get_date_title($selector),
                column::TYPE_TIMESTAMP
            )
                ->add_field($selector, "$alias.$selector")
                ->set_sortable(true),
            'status' => $this->create_column('status', new lang_string('status'), column::TYPE_ENUMERATION)
                ->add_field('status', $this->get_status_sql())
                ->set_options(fn(): array => self::get_status_options())
                ->set_sortable(true),
            'actions' => $this->define_actions_column(),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['status', 'timerequested', 'timerejected'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $filter = match ($selector) {
            'status' => (new filter\select($alias, 'status', new lang_string('status'), $this->get_status_sql()))
                ->set_options(fn(): array => self::get_status_options()),
            'timerequested', 'timerejected' => new filter\date(
                $alias,
                $selector,
                self::get_date_title($selector),
                "$alias.$selector"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    #[\Override]
    public function get_helper_join(string $helperalias): sql {
        if ($helperalias === "{$this->alias}_certification") {
            return new sql("JOIN (SELECT {$helperalias}s.id AS sourceid, {$helperalias}c.id, {$helperalias}c.archived,
                                         {$helperalias}c.programid1
                                    FROM {tool_mucertify_source} {$helperalias}s
                                    JOIN {tool_mucertify_certification} {$helperalias}c
                                         ON {$helperalias}c.id = {$helperalias}s.certificationid
                                 ) $helperalias ON $helperalias.sourceid = {$this->alias}.sourceid");
        }
        return parent::get_helper_join($helperalias);
    }

    #[\Override]
    public function get_context_sql(): ?sql {
        $source = "{$this->alias}_ctxs";
        $certification = "{$this->alias}_ctxc";
        return new sql("(SELECT $certification.contextid
                           FROM {tool_mucertify_source} $source
                           JOIN {tool_mucertify_certification} $certification ON $certification.id = $source.certificationid
                          WHERE $source.id = {$this->alias}.sourceid)");
    }

    #[\Override]
    public function get_context_for_key(int|string $key): ?\core\context {
        global $DB;
        $sql = "SELECT p.contextid
                  FROM {tool_mucertify_request} r
                  JOIN {tool_mucertify_source} s ON s.id = r.sourceid
                  JOIN {tool_mucertify_certification} p ON p.id = s.certificationid
                 WHERE r.id = :id";
        $contextid = $DB->get_field_sql($sql, ['id' => $key]);
        return $contextid ? (\core\context::instance_by_id($contextid, IGNORE_MISSING) ?: null) : null;
    }

    /**
     * Define request actions.
     *
     * @return column
     */
    private function define_actions_column(): column {
        $alias = $this->alias;
        $column = $this->create_actions_column('actions', new lang_string('actions'))
            ->add_helper_join("{$alias}_certification")
            ->add_field('id', "$alias.id")
            ->add_field('timerejected', "$alias.timerejected")
            ->add_field('certificationarchived', "{$alias}_certification.archived")
            ->add_field('programid1', "{$alias}_certification.programid1")
            ->add_field('assigned', "CASE
                                          WHEN EXISTS (SELECT 'x'
                                                         FROM {tool_mucertify_assignment} {$alias}_a
                                                        WHERE {$alias}_a.certificationid = {$alias}_certification.id
                                                              AND {$alias}_a.userid = $alias.userid)
                                          THEN 1 ELSE 0
                                      END");

        $allowed = function (row $row) use ($alias): bool {
            $context = $row->get_context($alias);
            return $context && has_capability('tool/mucertify:assign', $context);
        };
        $url = fn(string $script): \Closure => fn(stdClass $fields): url
            => new url("/admin/tool/mucertify/management/$script.php", ['id' => $fields->id]);

        $column->add_action(new action('approve', new lang_string('source_approval_requestapprove', 'tool_mucertify'), 't/approve'))
            ->set_available(fn(stdClass $fields, row $row): bool => !$fields->timerejected && !$fields->certificationarchived
                && $fields->programid1 && !$fields->assigned && $allowed($row))
            ->set_url($url('source_approval_approve'))
            ->set_dialog('sm');
        $column->add_action(new action('reject', new lang_string('source_approval_requestreject', 'tool_mucertify'), 't/block'))
            ->set_available(fn(stdClass $fields, row $row): bool => !$fields->timerejected && $allowed($row))
            ->set_url($url('source_approval_reject'))
            ->set_dialog('sm');
        $column->add_action(new action('delete', new lang_string('source_approval_requestdelete', 'tool_mucertify'), 't/delete'))
            ->set_available(fn(stdClass $fields, row $row): bool => ($fields->timerejected || $fields->assigned)
                && $allowed($row))
            ->set_url($url('source_approval_delete'))
            ->set_dialog('sm')
            ->set_destructive();

        return $column;
    }

    /**
     * Returns status of requests in SQL.
     *
     * @return string
     */
    private function get_status_sql(): string {
        return "CASE WHEN {$this->alias}.timerejected IS NULL THEN 'pending' ELSE 'rejected' END";
    }

    /**
     * Returns request statuses.
     *
     * @return array status => label
     */
    public static function get_status_options(): array {
        return [
            'pending' => get_string('source_approval_requestpending', 'tool_mucertify'),
            'rejected' => get_string('source_approval_requestrejected', 'tool_mucertify'),
        ];
    }

    /**
     * Returns title of a request date.
     *
     * @param string $name
     * @return lang_string
     */
    private static function get_date_title(string $name): lang_string {
        return match ($name) {
            'timerequested' => new lang_string('source_approval_daterequested', 'tool_mucertify'),
            'timerejected' => new lang_string('source_approval_daterejected', 'tool_mucertify'),
        };
    }
}
