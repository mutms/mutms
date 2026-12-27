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

/**
 * Advanced report builder settings.
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// phpcs:ignore moodle.Commenting.InlineComment.TypeHintingMatch
/** @var admin_root $ADMIN */

$ADMIN->add('reports', new admin_category('tool_mureport', get_string('pluginname', 'tool_mureport')));
$settings = new admin_settingpage('tool_mureport_settings', get_string('settings'));
$ADMIN->add('tool_mureport', $settings);
$ADMIN->add('tool_mureport', new admin_externalpage(
    'tool_mureport_reports',
    get_string('report_reports', 'tool_mureport'),
    new core\url('/admin/tool/mureport/management/reports.php'),
    'tool/mureport:managesystemreports'
));
$ADMIN->add('tool_mulib_mutask', new admin_externalpage(
    'tool_mureport_mutaskqueue',
    get_string('report_mutaskqueue', 'tool_mureport'),
    new core\url('/admin/tool/mureport/management/mutask_queue.php'),
    'tool/mulib:mutaskview'
));
if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configselect(
        'tool_mureport/userorder',
        get_string('userorder', 'tool_mureport'),
        get_string('userorder_desc', 'tool_mureport'),
        'lastname',
        [
            'lastname' => get_string('sortlastname', 'tool_mureport'),
            'firstname' => get_string('sortfirstname', 'tool_mureport'),
        ]
    ));
}
