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
 * MuTMS lib settings.
 *
 * @package    tool_mulib
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/** @var admin_root $ADMIN */

$ADMIN->add('server', new admin_category('tool_mulib_extdb', get_string('extdb', 'tool_mulib')));

$ADMIN->add('tool_mulib_extdb', new admin_externalpage(
    'tool_mulib_extdb_servers',
    get_string('extdb_servers', 'tool_mulib'),
    new moodle_url('/admin/tool/mulib/extdb/servers.php'),
    'moodle/site:config'
));

$ADMIN->add('tool_mulib_extdb', new admin_externalpage(
    'tool_mulib_extdb_queries',
    get_string('extdb_queries', 'tool_mulib'),
    new moodle_url('/admin/tool/mulib/extdb/queries.php'),
    'tool/mulib:useextdb'
));

$settings = new admin_settingpage('tool_mulib_profilefields', get_string('profilefields', 'tool_mulib'));
$ADMIN->add('accounts', $settings);
if ($ADMIN->fulltree) {
    $setting = new admin_setting_configduration(
        'tool_mulib/profilefieldlifetime',
        get_string('profilefieldlifetime', 'tool_mulib'),
        get_string('profilefieldlifetime_desc', 'tool_mulib'),
        DAYSECS,
        HOURSECS
    );
    $setting->set_min_duration(HOURSECS);
    $settings->add($setting);
    $settings->add(new \tool_mulib\local\setting\profilefields());
}

$settings = new admin_settingpage('tool_mulib_lang', get_string('lang_settings', 'tool_mulib'));
$ADMIN->add('language', $settings);
if ($ADMIN->fulltree) {
    $setting = new admin_setting_configcheckbox(
        'tool_mulib/purgedownloadedlang',
        get_string('purgedownloadedlang', 'tool_mulib'),
        get_string('purgedownloadedlang_desc', 'tool_mulib'),
        1
    );
    $setting->set_updatedcallback([\tool_mulib\local\mulib::class, 'purge_downloaded_translations']);
    $settings->add($setting);
}

$ADMIN->add('server', new admin_category('tool_mulib_mutask', get_string('mutask', 'tool_mulib')));
$settings = new admin_settingpage('tool_mulib_mutask_settings', get_string('settings'));
$ADMIN->add('tool_mulib_mutask', $settings);
if ($ADMIN->fulltree) {
    $setting = new admin_setting_configduration(
        'tool_mulib/mutaskretention',
        get_string('mutaskretention', 'tool_mulib'),
        get_string('mutaskretention_desc', 'tool_mulib'),
        30 * DAYSECS,
        DAYSECS
    );
    $setting->set_min_duration(DAYSECS);
    $settings->add($setting);

    $setting = new admin_setting_configduration(
        'tool_mulib/mutaskskippedretention',
        get_string('mutaskskippedretention', 'tool_mulib'),
        get_string('mutaskskippedretention_desc', 'tool_mulib'),
        7 * DAYSECS,
        DAYSECS
    );
    $setting->set_min_duration(DAYSECS);
    $settings->add($setting);

    $setting = new admin_setting_configduration(
        'tool_mulib/mutaskmaxtime',
        get_string('mutaskmaxtime', 'tool_mulib'),
        get_string('mutaskmaxtime_desc', 'tool_mulib'),
        10 * MINSECS,
        MINSECS
    );
    $setting->set_min_duration(MINSECS);
    $settings->add($setting);

    $settings->add(new admin_setting_configcheckbox(
        'tool_mulib/mutaskerrorlog',
        get_string('mutaskerrorlog', 'tool_mulib'),
        get_string('mutaskerrorlog_desc', 'tool_mulib'),
        0
    ));
}
