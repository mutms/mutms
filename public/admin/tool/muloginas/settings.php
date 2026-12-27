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
 * Log-in-as settings.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// phpcs:disable moodle.Commenting.InlineComment.TypeHintingMatch
/** @var admin_root $ADMIN */
/** @var bool $hassiteconfig */

if ($hassiteconfig) {
    $settings = new admin_settingpage('tool_muloginas', new lang_string('pluginname', 'tool_muloginas'));
    $settings->add(new admin_setting_configcheckbox(
        'tool_muloginas/notifytarget',
        new lang_string('notifytarget', 'tool_muloginas'),
        new lang_string('notifytarget_desc', 'tool_muloginas'),
        0
    ));
    $ADMIN->add('roles', $settings);
}
