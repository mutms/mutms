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
 * Privileged sessions settings.
 *
 * @package    tool_musudo
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$beforesibling = has_capability('moodle/role:manage', context_system::instance()) ? 'defineroles' : null;

/** @var admin_root $ADMIN */
$ADMIN->add('roles', new admin_externalpage(
    'tool_musudo_sudoers',
    get_string('sudoers', 'tool_musudo'),
    new moodle_url('/admin/tool/musudo/index.php'),
    'tool/musudo:view'
), $beforesibling);

if ($hassiteconfig) {
    $settings = new admin_settingpage('tool_musudo_settings', get_string('settings', 'tool_musudo'));
    $settings->add(new admin_setting_configduration(
        'tool_musudo/maxduration',
        new lang_string('maxduration', 'tool_musudo'),
        new lang_string('maxduration_desc', 'tool_musudo'),
        HOURSECS
    ));
    $ADMIN->add('roles', $settings, $beforesibling);
}
