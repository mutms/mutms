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

namespace tool_mureport\output;

use tool_mureport\mureport\system_report;
use core\output\renderable;
use core\output\templatable;
use core\output\renderer_base;

/**
 * Configuration editor of system report, the browser loads the configuration through configure routes.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class report_configure implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param system_report $definition report definition, configuration access was verified
     */
    public function __construct(
        /** @var system_report report definition */
        private readonly system_report $definition,
    ) {
    }

    /**
     * Returns localised strings of the editor, filter value editors use report UI strings.
     *
     * @return array
     */
    public static function get_strings(): array {
        $strings = report_full::get_strings();
        $names = [
            'addcolumn', 'checkcell', 'checkcolumn', 'checkfilter', 'columns', 'customtitle', 'customtitle_help',
            'defaultsused', 'entity', 'filters', 'formatter', 'multisearch', 'offered', 'onlyoffered', 'preset', 'presetvalue',
            'resetcolumn', 'resetfilter', 'resetsetting', 'selector', 'setting_export', 'setting_multisearch',
            'setting_multisearchlabel', 'settingdefault', 'settings', 'showtitle',
        ];
        foreach ($names as $name) {
            $strings['report_' . $name] = get_string('report_' . $name, 'tool_mureport');
        }
        $names = [
            'configure', 'configureall', 'customtitlehint', 'checkoff', 'moveleft', 'moveright', 'reloadreport', 'unknownitem',
        ];
        foreach ($names as $name) {
            $strings[$name] = get_string('ui_' . $name, 'tool_mureport');
        }
        $strings['remove'] = get_string('remove');
        $strings['default'] = get_string('default');
        $strings['settings'] = get_string('settings');
        return $strings;
    }

    #[\Override]
    public function export_for_template(renderer_base $output): array {
        return [
            'uniqid' => 'tool_mureport_configure_' . random_string(8),
            'reportid' => $this->definition->get_reportid(),
            'strings' => json_encode(self::get_strings()),
        ];
    }
}
