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

namespace tool_mureport\mureport\entity;

use tool_mureport\mureport\action;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\column;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\filter;
use tool_mureport\mureport\util\registry;
use tool_mulib\local\sql;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Report entity, reports registered in tool_mureport_report with their types.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class report extends entity {
    #[\Override]
    public function get_default_source(): sql {
        return new sql('{tool_mureport_report}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('entity_report', 'tool_mureport');
    }

    #[\Override]
    public function get_column_names(): array {
        return [
            'id', 'title', 'component', 'classname', 'systemreport', 'configured', 'revision', 'timecreated', 'timemodified',
            'actions',
        ];
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $type = "{$alias}_type";
        $column = match ($selector) {
            'id' => $this->create_column('id', new lang_string('report_id', 'tool_mureport'), column::TYPE_INTEGER)
                ->add_field('id', "$alias.id")
                ->set_sortable(true),
            'title' => $this->create_column('title', new lang_string('report_title', 'tool_mureport'), column::TYPE_TEXT)
                ->add_field('classname', "$type.classname")
                ->add_helper_join($type)
                ->add_formatter(
                    'title',
                    fn(cell $cell): string => clean_string(self::get_class_title($cell->get_value())),
                    fn(cell $cell): export_value => export_value::text(self::get_class_title($cell->get_value()))
                )
                ->add_formatter('link', function (cell $cell): string {
                    $title = clean_string(self::get_class_title($cell->get_value()));
                    $url = self::get_class_url($cell->get_value());
                    return $url ? \html_writer::link($url, $title) : $title;
                }, function (cell $cell): export_value {
                    $title = self::get_class_title($cell->get_value());
                    $url = self::get_class_url($cell->get_value());
                    return $url ? export_value::link($url, $title) : export_value::text($title);
                })
                ->set_default_formatter('link'),
            'component' => $this->create_column('component', new lang_string('plugin'), column::TYPE_TEXT)
                ->add_field('component', "$type.component")
                ->add_helper_join($type)
                ->set_sortable(true),
            'classname' => $this->create_column(
                'classname',
                new lang_string('report_classname', 'tool_mureport'),
                column::TYPE_TEXT
            )
                ->add_field('classname', "$type.classname")
                ->add_helper_join($type)
                ->set_sortable(true),
            'systemreport' => $this->create_column(
                'systemreport',
                new lang_string('report_systemreport', 'tool_mureport'),
                column::TYPE_BOOLEAN
            )
                ->add_field('systemreport', "$type.systemreport")
                ->add_helper_join($type)
                ->set_sortable(true),
            'configured' => $this->create_column(
                'configured',
                new lang_string('report_configured', 'tool_mureport'),
                column::TYPE_BOOLEAN
            )
                ->add_field('configured', $this->get_configured_sql())
                ->set_sortable(true),
            'revision' => $this->create_column(
                'revision',
                new lang_string('report_revision', 'tool_mureport'),
                column::TYPE_INTEGER
            )
                ->add_field('revision', "$alias.revision")
                ->set_sortable(true),
            'timecreated', 'timemodified' => $this->create_column(
                $selector,
                new lang_string($selector, 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field($selector, "$alias.$selector")
                ->set_sortable(true),
            'actions' => $this->define_actions_column(),
            default => null,
        };
        return $column ? [$column] : [];
    }

    #[\Override]
    public function get_filter_names(): array {
        return ['id', 'component', 'classname', 'systemreport', 'configured', 'timemodified'];
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $type = "{$alias}_type";
        $filter = match ($selector) {
            'id' => (new filter\number($alias, 'id', new lang_string('report_id', 'tool_mureport'), "$alias.id"))
                ->set_multisearch(),
            'component' => (new filter\text($alias, 'component', new lang_string('plugin'), "$type.component"))
                ->add_helper_join($type),
            'classname' => (new filter\text(
                $alias,
                'classname',
                new lang_string('report_classname', 'tool_mureport'),
                "$type.classname"
            ))->add_helper_join($type),
            'systemreport' => (new filter\boolean(
                $alias,
                'systemreport',
                new lang_string('report_systemreport', 'tool_mureport'),
                "$type.systemreport"
            ))->add_helper_join($type),
            'configured' => new filter\boolean(
                $alias,
                'configured',
                new lang_string('report_configured', 'tool_mureport'),
                $this->get_configured_sql()
            ),
            'timemodified' => new filter\date(
                $alias,
                'timemodified',
                new lang_string('timemodified', 'core_reportbuilder'),
                "$alias.timemodified"
            ),
            default => null,
        };
        return $filter ? [$filter] : [];
    }

    #[\Override]
    public function get_context_sql(): ?sql {
        return new sql("{$this->alias}.contextid");
    }

    #[\Override]
    public function get_helper_join(string $helperalias): sql {
        if ($helperalias === "{$this->alias}_type") {
            return new sql("JOIN {tool_mureport_type} $helperalias ON $helperalias.id = {$this->alias}.typeid");
        }
        return parent::get_helper_join($helperalias);
    }

    /**
     * Define row actions of system reports.
     *
     * @return column
     */
    private function define_actions_column(): column {
        $alias = $this->alias;
        $type = "{$alias}_type";
        $allowed = has_capability('tool/mureport:managesystemreports', \core\context\system::instance());
        $column = $this->create_actions_column('actions', new lang_string('actions'))
            ->add_field('id', "$alias.id")
            ->add_field('systemreport', "$type.systemreport")
            ->add_field('configured', $this->get_configured_sql())
            ->add_helper_join($type);

        $column->add_action(new action('configure', new lang_string('report_configure', 'tool_mureport'), 'i/settings'))
            ->set_allowed($allowed)
            ->set_available(fn(stdClass $fields): bool => (bool)$fields->systemreport)
            ->set_url(fn(stdClass $fields) => new url('/admin/tool/mureport/management/configure.php', ['id' => $fields->id]));

        $column->add_action(new action('reset', new lang_string('report_reset', 'tool_mureport'), 'i/reload'))
            ->set_allowed($allowed)
            ->set_available(fn(stdClass $fields): bool => $fields->systemreport && $fields->configured)
            ->set_url(fn(stdClass $fields) => new url('/admin/tool/mureport/action/report/reset.php', ['id' => $fields->id]))
            ->set_dialog('sm')
            ->set_destructive();

        return $column;
    }

    /**
     * Returns SQL of configured flag.
     *
     * @return string
     */
    private function get_configured_sql(): string {
        $alias = $this->alias;
        return "CASE WHEN $alias.columnsjson IS NULL AND $alias.filtersjson IS NULL AND $alias.settingsjson IS NULL
                     THEN 0 ELSE 1 END";
    }

    /**
     * Returns title of report class, class name when the class is not valid.
     *
     * @param string $classname stored system report class name, may be invalid
     * @return string
     */
    public static function get_class_title(string $classname): string {
        try {
            registry::validate_system_report_class($classname);
        } catch (\core\exception\coding_exception) {
            return $classname;
        }
        return $classname::get_title();
    }

    /**
     * Returns page URL of report class, null if not known.
     *
     * @param string $classname stored system report class name, may be invalid
     * @return url|null
     */
    public static function get_class_url(string $classname): ?url {
        try {
            registry::validate_system_report_class($classname);
        } catch (\core\exception\coding_exception) {
            return null;
        }
        return $classname::get_url();
    }
}
