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
 * Update sudoer.
 *
 * @package    tool_musudo
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mulib\muform\handler;
use tool_musudo\local\form\sudoer_update;
use tool_musudo\local\sudoer;
use tool_musudo\local\util;

/** @var moodle_database $DB */
/** @var moodle_page $PAGE */
/** @var stdClass $CFG */

require('../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = required_param('id', PARAM_INT);

$pageurl = new core\url('/admin/tool/musudo/management/sudoer_update.php', ['id' => $id]);
admin_externalpage_setup('tool_musudo_sudoers', '', null, $pageurl, ['pagelayout' => 'report', 'nosearch' => true]);

util::require_admin();

$title = get_string('sudoer_update', 'tool_musudo');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$sudoer = $DB->get_record('tool_musudo_sudoer', ['id' => $id], '*', MUST_EXIST);
$user = $DB->get_record('user', ['id' => $sudoer->userid]);

$returnurl = new core\url('/admin/tool/musudo/index.php');

$handler = handler::from_request();

$current = [
    'username' => $user ? fullname($user) : get_string('error'),
    'note' => $sudoer->note,
    'mfarequired' => $sudoer->mfarequired,
];
$current += sudoer_update::get_privileges_current_data(json_decode($sudoer->privilegesjson));
$form = new sudoer_update($pageurl, $current);

if ($form->is_cancelled()) {
    $handler->cancelled($returnurl);
}

if ($data = $form->get_data()) {
    $data->id = $sudoer->id;
    sudoer::update(sudoer_update::get_privileges_data($data));
    // Reload the page to update the warning about disabled MFA plugin.
    $mfachanged = property_exists($data, 'mfarequired') && (bool)$data->mfarequired !== (bool)$sudoer->mfarequired;
    $handler->submitted($returnurl, ['changed' => $mfachanged ? 'reload' : 'rows']);
}

$handler->render($form);
