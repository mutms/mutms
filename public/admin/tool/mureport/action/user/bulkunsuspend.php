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
 * Unsuspend several user accounts selected in a report.
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mulib\muform\handler;
use tool_mulib\muform\util\initial_values;
use tool_mulib\local\user_util;
use tool_mureport\local\form\user_bulkstatus;
use tool_mureport\picker\user\user_status;
use tool_mureport\mureport\bulk_action;

/** @var moodle_database $DB */
/** @var moodle_page $PAGE */
/** @var stdClass $CFG */

require('../../../../../config.php');

$returnurl = optional_param('returnurl', null, PARAM_LOCALURL);

require_login();
$context = context_system::instance();
require_capability('moodle/user:update', $context);

$currenturl = new core\url('/admin/tool/mureport/action/user/bulkunsuspend.php');
if ($returnurl) {
    $currenturl->param('returnurl', $returnurl);
    $returnurl = new core\url($returnurl);
} else {
    $returnurl = new core\url('/admin/user.php');
}

$PAGE->set_context($context);
$PAGE->set_url($currenturl);
$title = get_string('bulkunsuspendusers', 'tool_mureport');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$handler = handler::from_request();

$ids = initial_values::get_ids('ids', bulk_action::MAX_SELECTED) ?? [];
$ids = array_keys((new user_status('unsuspend'))->labels(array_map('strval', $ids)));
$form = new user_bulkstatus($currenturl, ['ids' => $ids], ['status' => 'unsuspend']);

if ($form->is_cancelled()) {
    $handler->cancelled($returnurl);
}

if ($data = $form->get_data()) {
    $count = 0;
    foreach ($data->ids as $id) {
        $user = $DB->get_record('user', ['id' => $id, 'deleted' => 0]);
        if (!$user || !user_util::is_unsuspendable($user)) {
            continue;
        }
        if (has_capability('moodle/user:update', context_user::instance($user->id))) {
            user_util::unsuspend($user);
            $count++;
        }
    }
    \core\notification::success(get_string('bulkunsuspended', 'tool_mureport', $count));
    $handler->submitted($returnurl, ['changed' => 'page']);
}

$handler->render($form);
