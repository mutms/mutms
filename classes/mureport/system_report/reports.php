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

namespace tool_mureport\mureport\system_report;

use tool_mureport\mureport\system_report;
use tool_mureport\mureport\entity\report;
use tool_mureport\mureport\util\registry;
use tool_mulib\local\sql;
use core\lang_string;
use core\url;

/**
 * System reports registered on this site, administrators configure their columns and filters.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class reports extends system_report {
    /**
     * Make report instance.
     *
     * @return self
     */
    public static function make_instance(): self {
        return self::from_constraints();
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('report_reports', 'tool_mureport');
    }

    #[\Override]
    public static function get_url(): url {
        return new url('/admin/tool/mureport/management/reports.php');
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('tool/mureport:managesystemreports');
    }

    #[\Override]
    protected function define(): void {
        global $DB;

        $this->set_main_entity(new report('mureport'));

        $classes = registry::get_system_report_classes() ?: [''];
        [$insql, $params] = $DB->get_in_or_equal($classes, SQL_PARAMS_NAMED, 'mureportclass');
        $params['mureportcontextid'] = \core\context\system::instance()->id;
        $this->add_restriction(new sql(
            "mureport.contextid = :mureportcontextid AND mureport.typeid IN (
                SELECT id
                  FROM {tool_mureport_type}
                 WHERE systemreport = 1 AND classname $insql
            )",
            $params
        ), ['mureport']);

        $this->set_default_columns([
            'mureport:title',
            'mureport:component',
            'mureport:configured',
            'mureport:timemodified',
            'mureport:actions',
        ]);
        $this->set_default_filters([
            'mureport:component' => ['multisearch' => true],
            'mureport:classname' => ['multisearch' => true],
            'mureport:configured',
            'mureport:id' => ['multisearch' => true],
        ]);
        $this->set_multisearch_label(new lang_string('searchreports', 'tool_mureport'));
        $this->set_default_sorting(['mureport:component' => 'asc']);
        $this->set_export_allowed(false);
    }
}
