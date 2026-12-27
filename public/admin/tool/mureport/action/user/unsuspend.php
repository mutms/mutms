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
 * Unsuspend user account.
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mulib\local\user_util;
use tool_mulib\muform\handler;

/** @var moodle_database $DB */
/** @var moodle_page $PAGE */
/** @var stdClass $CFG */

require('../../../../../config.php');

$id = required_param('id', PARAM_INT);
$returnurl = optional_param('returnurl', null, PARAM_LOCALURL);

require_login();

$user = $DB->get_record('user', ['id' => $id, 'deleted' => 0], '*', MUST_EXIST);
// Intentionally user context unlike Moodle core, accounts can be managed individually by role in user context.
$context = context_user::instance($user->id);
require_capability('moodle/user:update', $context);

$currenturl = new core\url('/admin/tool/mureport/action/user/unsuspend.php', ['id' => $user->id]);
if ($returnurl) {
    $currenturl->param('returnurl', $returnurl);
    $returnurl = new core\url($returnurl);
} else {
    $returnurl = new core\url('/admin/user.php');
}

$PAGE->set_context($context);
$PAGE->set_url($currenturl);
$title = get_string('unsuspenduser', 'admin');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$handler = handler::from_request();

if (!user_util::is_unsuspendable($user)) {
    $handler->submitted($returnurl, ['changed' => 'rows']);
}

$current = [
    'fullname' => fullname($user, has_capability('moodle/site:viewfullnames', $context)),
    'username' => $user->username,
];
$form = new \tool_mureport\local\form\user_unsuspend($currenturl, $current);

if ($form->is_cancelled()) {
    $handler->cancelled($returnurl);
}

if ($form->get_data()) {
    user_util::unsuspend($user);
    $handler->submitted($returnurl, ['changed' => 'rows']);
}

$handler->render($form);
