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
 * Return columns and filters of system report to defaults from code.
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\registry;
use tool_mulib\muform\handler;

/** @var moodle_page $PAGE */

require('../../../../../config.php');

$id = required_param('id', PARAM_INT);
$type = optional_param('type', '', PARAM_ALPHA) ?: null;
$returnurl = optional_param('returnurl', null, PARAM_LOCALURL);

require_login();
$context = context_system::instance();
require_capability('tool/mureport:managesystemreports', $context);

$definition = registry::make_definition($id);
$record = $definition->get_report_record();
if ($type !== null && $type !== 'setting') {
    overlay::get_flags($type);
}

$currenturl = new core\url('/admin/tool/mureport/action/report/reset.php', ['id' => $id]);
if ($type !== null) {
    $currenturl->param('type', $type);
}
if ($returnurl) {
    $currenturl->param('returnurl', $returnurl);
    $returnurl = new core\url($returnurl);
} else {
    $returnurl = new core\url('/admin/tool/mureport/management/configure.php', ['id' => $id]);
}

$PAGE->set_context($context);
$PAGE->set_url($currenturl);
$title = get_string($type === null ? 'report_reset' : 'report_reset' . $type, 'tool_mureport');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$handler = handler::from_request();

if ($type === null) {
    $configured = $record->columnsjson !== null || $record->filtersjson !== null || $record->settingsjson !== null;
} else if ($type === 'setting') {
    $configured = (bool)overlay::get_settings($definition);
} else {
    $configured = overlay::is_configured($definition, $type);
}
if (!$configured) {
    $handler->submitted($returnurl, ['changed' => 'rows']);
}

$current = ['title' => $definition::get_title(), 'revision' => $record->revision];
$form = new \tool_mureport\local\form\report_reset($currenturl, $current, ['type' => $type]);

if ($form->is_cancelled()) {
    $handler->cancelled($returnurl);
}

if ($data = $form->get_data()) {
    overlay::reset($definition, (int)$data->revision, $type);
    $handler->submitted($returnurl, ['changed' => 'rows']);
}

$handler->render($form);
