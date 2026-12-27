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
 * Compromised password blocking settings.
 *
 * @package    tool_mupwned
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var core_renderer $OUTPUT */
/** @var admin_root $ADMIN */

defined('MOODLE_INTERNAL') || die();

$settings = new admin_settingpage(
    'tool_mupwned_settings',
    new lang_string('pluginname', 'tool_mupwned'),
    'moodle/site:config'
);
if (!$ADMIN->locate('authsettings')) {
    return;
}
$ADMIN->add('authsettings', $settings);
if ($ADMIN->fulltree) {
    $warning = '';
    if (empty($CFG->passwordpolicy)) {
        $warning = get_string('warning_passwordpolicy_disabled', 'tool_mupwned');
        $warning = '<div class="alert-danger">' . markdown_to_html($warning) . '</div>';
    }
    $settings->add(new admin_setting_configcheckbox(
        'tool_mupwned/enabled',
        new lang_string('enabled', 'tool_mupwned'),
        $warning . get_string('enabled_desc', 'tool_mupwned'),
        0
    ));

    // Do not access the API here, all settings are loaded when searching in admin tree.
    $url = new moodle_url('/report/status/index.php', ['detail' => 'tool_mupwned_api']);
    $settings->add(new admin_setting_description(
        'tool_mupwned/checkapi',
        new lang_string('checkapi', 'tool_mupwned'),
        html_writer::link($url, get_string('checkapi_test', 'tool_mupwned'))
    ));

    if (empty($CFG->passwordpolicycheckonlogin)) {
        $warning = get_string('warning_passwordpolicycheckonlogin_disabled', 'tool_mupwned');
        $warning = '<div class="alert-danger">' . markdown_to_html($warning) . '</div>';
    }
    $settings->add(new admin_setting_configcheckbox(
        'tool_mupwned/resetpassword',
        new lang_string('resetpassword', 'tool_mupwned'),
        $warning . get_string('resetpassword_desc', 'tool_mupwned'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'tool_mupwned/expiretokens',
        new lang_string('expiretokens', 'tool_mupwned'),
        new lang_string('expiretokens_desc', 'tool_mupwned'),
        1
    ));
}
