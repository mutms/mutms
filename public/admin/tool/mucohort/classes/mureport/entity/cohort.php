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

namespace tool_mucohort\mureport\entity;

use tool_mureport\mureport\cell;
use tool_mureport\mureport\column;
use tool_mureport\mureport\customfields;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\filter;
use tool_mureport\mureport\row;
use tool_mucohort\local\management;
use tool_mucohort\local\type;
use tool_mulib\local\sql;
use core\lang_string;
use core_customfield\field_controller;
use core\url;
use stdClass;

/**
 * Cohort entity, standard, MuTMS and plugin cohorts in cohort table.
 *
 * Helper joins: alias_mc for the tool_mucohort record of MuTMS cohorts.
 *
 * @package     tool_mucohort
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cohort extends entity {
    /** @var customfields|null */
    private ?customfields $customfields = null;

    /** @var bool rows are restricted to cohorts the user may view */
    private bool $customfieldsmanaged = false;

    /** @var string cohort without members */
    public const MEMBERS_NONE = 'none';
    /** @var string cohort with suspended members only */
    public const MEMBERS_SUSPENDED = 'suspended';
    /** @var string cohort with active members */
    public const MEMBERS_ACTIVE = 'active';

    #[\Override]
    public function get_default_source(): sql {
        return new sql('{cohort}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('cohort', 'core_cohort');
    }

    #[\Override]
    public function get_context_sql(): ?sql {
        return new sql("{$this->alias}.contextid");
    }

    #[\Override]
    public function get_context_for_key(int|string $key): ?\core\context {
        global $DB;
        $contextid = $DB->get_field('cohort', 'contextid', ['id' => $key]);
        return $contextid ? (\core\context::instance_by_id($contextid, IGNORE_MISSING) ?: null) : null;
    }

    #[\Override]
    public function get_helper_join(string $helperalias): sql {
        if ($helperalias === "{$this->alias}_mc") {
            return new sql("LEFT JOIN {tool_mucohort} $helperalias ON $helperalias.cohortid = {$this->alias}.id");
        }
        return $this->get_customfields()->get_helper_join($helperalias) ?? parent::get_helper_join($helperalias);
    }

    #[\Override]
    public function get_column_names(): array {
        return [
            'name', 'idnumber', 'id', 'category', 'type', 'visible', 'memberscount', 'timecreated', 'actions',
            ...$this->get_customfields()->get_column_names(),
        ];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $customfields = $this->get_customfields()->define_columns($selector);
        if ($customfields !== null) {
            return $customfields;
        }
        $alias = $this->alias;
        $column = match ($selector) {
            'id' => $this->create_id_column(),
            'name' => $this->define_name_column(),
            'idnumber' => $this->create_column('idnumber', new lang_string('idnumber', 'core_cohort'), column::TYPE_TEXT)
                ->add_field('idnumber', "$alias.idnumber")
                ->set_sortable(true),
            'category' => $this->define_category_column(),
            'type' => $this->create_column('type', new lang_string('type', 'tool_mucohort'), column::TYPE_TEXT)
                ->add_helper_join("{$alias}_mc")
                ->add_field('type', $this->get_type_sql())
                ->add_field('component', "$alias.component")
                ->set_sortable(true)
                ->add_formatter(
                    'name',
                    fn(cell $cell): string => s(self::get_type_name($cell->get_fields())),
                    fn(cell $cell): export_value => export_value::text(self::get_type_name($cell->get_fields()))
                )
                ->set_default_formatter('name'),
            'visible' => $this->create_column('visible', new lang_string('visible', 'core_cohort'), column::TYPE_BOOLEAN)
                ->add_field('visible', "$alias.visible")
                ->set_sortable(true),
            'memberscount' => $this->create_column(
                'memberscount',
                new lang_string('memberscount', 'core_cohort'),
                column::TYPE_INTEGER
            )
                ->add_field('memberscount', "(SELECT COUNT('x') FROM {cohort_members} cmc WHERE cmc.cohortid = $alias.id)")
                ->set_sortable(true),
            'timecreated' => $this->create_column(
                'timecreated',
                new lang_string('timecreated', 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field('timecreated', "$alias.timecreated")
                ->set_sortable(true),
            'actions' => $this->define_actions_column(),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return [
            'name', 'idnumber', 'id', 'category', 'type', 'visible', 'members',
            ...$this->get_customfields()->get_filter_names(),
        ];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $customfields = $this->get_customfields()->define_filters($selector);
        if ($customfields !== null) {
            return $customfields;
        }
        $alias = $this->alias;
        $filter = match ($selector) {
            'id' => $this->create_id_filter(),
            'name' => new filter\text($alias, 'name', new lang_string('name', 'core_cohort'), "$alias.name"),
            'idnumber' => new filter\text($alias, 'idnumber', new lang_string('idnumber', 'core_cohort'), "$alias.idnumber"),
            'category' => (new filter\picker($alias, 'category', new lang_string('category'), "$alias.contextid"))
                ->set_integer_values()
                ->set_labels(fn(array $values): array => self::get_category_labels($values)),
            'type' => (new filter\checkboxes($alias, 'type', new lang_string('type', 'tool_mucohort'), $this->get_type_sql()))
                ->add_helper_join("{$alias}_mc")
                ->set_options(fn(): array => self::get_type_options()),
            'visible' => new filter\boolean($alias, 'visible', new lang_string('visible', 'core_cohort'), "$alias.visible"),
            'members' => (new filter\select(
                $alias,
                'members',
                new lang_string('tab_members', 'tool_mucohort'),
                $this->get_members_sql()
            ))
                ->set_options(fn(): array => [
                    self::MEMBERS_NONE => get_string('members_none', 'tool_mucohort'),
                    self::MEMBERS_SUSPENDED => get_string('members_suspended', 'tool_mucohort'),
                    self::MEMBERS_ACTIVE => get_string('members_active', 'tool_mucohort'),
                ]),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    /**
     * Cohort custom fields are not checked in each row,
     * for reports with rows restricted to cohorts the user may view.
     *
     * @return self
     */
    public function set_customfields_managed(): self {
        $this->customfieldsmanaged = true;
        return $this;
    }

    /**
     * Returns cohort custom fields.
     *
     * @return customfields
     */
    public function get_customfields(): customfields {
        if ($this->customfields === null) {
            $this->customfields = (new customfields($this, 'core_cohort', 'cohort'))
                ->set_unrestricted(fn(field_controller $field): bool => $this->customfieldsmanaged
                    || has_any_capability(['moodle/cohort:manage', 'moodle/cohort:view'], \core\context\system::instance()))
                ->set_cell_visibility(function (field_controller $field, row $row): bool {
                    $context = $row->get_context($this->alias);
                    return $context && has_any_capability(['moodle/cohort:manage', 'moodle/cohort:view'], $context);
                });
        }
        return $this->customfields;
    }

    /**
     * Returns SQL of cohort type, MuTMS type, standard or plugin.
     *
     * @return string
     */
    private function get_type_sql(): string {
        $alias = $this->alias;
        return "CASE
                    WHEN $alias.component = '' THEN '" . type\standard::TYPE . "'
                    WHEN $alias.component = 'tool_mucohort' AND {$alias}_mc.type IS NOT NULL THEN {$alias}_mc.type
                    ELSE '" . type\plugin::TYPE . "'
                END";
    }

    /**
     * Returns SQL of cohort members state.
     *
     * @return string
     */
    private function get_members_sql(): string {
        $alias = $this->alias;
        return "CASE
                    WHEN NOT EXISTS (SELECT 'x' FROM {cohort_members} cmn WHERE cmn.cohortid = $alias.id)
                        THEN '" . self::MEMBERS_NONE . "'
                    WHEN NOT EXISTS (SELECT 'x'
                                       FROM {cohort_members} cma
                                       JOIN {user} ua ON ua.id = cma.userid AND ua.deleted = 0 AND ua.suspended = 0
                                      WHERE cma.cohortid = $alias.id)
                        THEN '" . self::MEMBERS_SUSPENDED . "'
                    ELSE '" . self::MEMBERS_ACTIVE . "'
                END";
    }

    /**
     * Returns cohort type options.
     *
     * @return array type => name
     */
    public static function get_type_options(): array {
        return [
            type\standard::TYPE => type\standard::get_name(),
            type\curated::TYPE => type\curated::get_name(),
            type\rules::TYPE => type\rules::get_name(),
            type\plugin::TYPE => get_string('type_plugin', 'tool_mucohort'),
        ];
    }

    /**
     * Returns name of cohort type.
     *
     * @param stdClass $fields with type and component
     * @return string plain text
     */
    private static function get_type_name(stdClass $fields): string {
        if ($fields->type === null) {
            return '';
        }
        if ($fields->type === type\plugin::TYPE) {
            return type\plugin::get_component_type_name((string)$fields->component);
        }
        return get_string('type_' . $fields->type, 'tool_mucohort');
    }

    /**
     * Define cohort name column, linked to the cohort page.
     *
     * @return column
     */
    private function define_name_column(): column {
        $alias = $this->alias;
        $name = function (stdClass $fields, bool $escape): string {
            $context = \core\context::instance_by_id($fields->contextid, IGNORE_MISSING) ?: \core\context\system::instance();
            return format_string($fields->name, true, ['context' => $context, 'escape' => $escape]);
        };
        $url = fn(stdClass $fields): url => new url('/admin/tool/mucohort/cohort.php', ['id' => $fields->id]);
        return $this->create_column('name', new lang_string('name', 'core_cohort'), column::TYPE_TEXT)
            ->add_field('name', "$alias.name")
            ->add_field('id', "$alias.id")
            ->add_field('contextid', "$alias.contextid")
            ->set_sortable(true)
            ->add_formatter(
                'name',
                fn(cell $cell): string => $name($cell->get_fields(), true),
                fn(cell $cell): export_value => export_value::text($name($cell->get_fields(), false))
            )
            ->add_formatter(
                'link',
                fn(cell $cell): string => \html_writer::link($url($cell->get_fields()), $name($cell->get_fields(), true)),
                fn(cell $cell): export_value => export_value::link($url($cell->get_fields()), $name($cell->get_fields(), false))
            )
            ->set_default_formatter('link');
    }

    /**
     * Define cohort category column, linked to the cohort list of the category.
     *
     * @return column
     */
    private function define_category_column(): column {
        $alias = $this->alias;
        $name = function (stdClass $fields): string {
            $context = \core\context::instance_by_id($fields->contextid, IGNORE_MISSING);
            if (!$context) {
                return get_string('error_contextmissing', 'tool_mucohort');
            }
            return $context->get_context_name(false, false, false);
        };
        return $this->create_column('category', new lang_string('category'), column::TYPE_TEXT)
            ->add_field('contextid', "$alias.contextid")
            ->add_formatter(
                'name',
                fn(cell $cell): string => s($name($cell->get_fields())),
                fn(cell $cell): export_value => export_value::text($name($cell->get_fields()))
            )
            ->add_formatter(
                'link',
                function (cell $cell) use ($name): string {
                    $fields = $cell->get_fields();
                    $context = \core\context::instance_by_id($fields->contextid, IGNORE_MISSING);
                    if (!$context || !management::can_view_index($context)) {
                        return s($name($fields));
                    }
                    return \html_writer::link(management::get_index_url($context), s($name($fields)));
                },
                fn(cell $cell): export_value => export_value::text($name($cell->get_fields()))
            )
            ->set_default_formatter('link');
    }

    /**
     * Define cohort actions column.
     *
     * @return column
     */
    private function define_actions_column(): column {
        $alias = $this->alias;
        $column = $this->create_actions_column('actions', new lang_string('actions'))
            ->add_field('id', "$alias.id");
        $cohort = fn(stdClass $fields, \tool_mureport\mureport\row $row): type\base
            => type\base::from_record($row->get_cached_record('cohort', (int)$fields->id));
        $url = fn(string $script): \Closure => fn(stdClass $fields): url
            => new url("/admin/tool/mucohort/management/$script.php", ['id' => $fields->id]);
        $column->add_action(new \tool_mureport\mureport\action(
            'update',
            new lang_string('cohort_update', 'tool_mucohort'),
            'i/settings'
        ))
            ->set_available(fn(stdClass $fields, \tool_mureport\mureport\row $row): bool => $cohort($fields, $row)->can_manage())
            ->set_url($url('cohort_update'))
            ->set_dialog('xl');
        $column->add_action(new \tool_mureport\mureport\action(
            'delete',
            new lang_string('cohort_delete', 'tool_mucohort'),
            'i/delete'
        ))
            ->set_available(fn(stdClass $fields, \tool_mureport\mureport\row $row): bool => $cohort($fields, $row)->can_delete())
            ->set_url($url('cohort_delete'))
            ->set_dialog('sm')
            ->set_destructive();
        return $column;
    }

    /**
     * Returns names of cohort contexts, the system context or course categories.
     *
     * @param string[] $contextids
     * @return array context id => plain text name
     */
    public static function get_category_labels(array $contextids): array {
        global $DB;
        if (!$contextids) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal(array_map('intval', $contextids), SQL_PARAMS_NAMED, 'ctx');
        $params['catlevel'] = CONTEXT_COURSECAT;
        $sql = "SELECT ctx.id, ctx.contextlevel, cc.name
                  FROM {context} ctx
             LEFT JOIN {course_categories} cc ON cc.id = ctx.instanceid AND ctx.contextlevel = :catlevel
                 WHERE ctx.id $insql";
        $result = [];
        $syscontext = \core\context\system::instance();
        foreach ($DB->get_records_sql($sql, $params) as $record) {
            if ((int)$record->contextlevel === CONTEXT_SYSTEM) {
                $result[$record->id] = $syscontext->get_context_name(false, false, false);
            } else if ($record->name !== null) {
                $result[$record->id] = format_string($record->name, true, ['context' => $syscontext, 'escape' => false]);
            }
        }
        return $result;
    }
}
