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
// phpcs:disable moodle.Commenting.InlineComment.TypeHintingMatch

/**
 * Configure columns, filters and settings of a system report.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mureport\mureport\util\registry;

/** @var core_renderer $OUTPUT */
/** @var moodle_page $PAGE */
/** @var stdClass $CFG */

require('../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = required_param('id', PARAM_INT);

require_login();
require_capability('tool/mureport:managesystemreports', context_system::instance());

$definition = registry::make_definition($id);
$url = new core\url('/admin/tool/mureport/management/configure.php', ['id' => $id]);
admin_externalpage_setup('tool_mureport_reports', '', null, $url);
$title = get_string('report_configureheading', 'tool_mureport', $definition::get_title());
$PAGE->set_title($title);
$PAGE->set_heading($title);
$PAGE->navbar->add($title, $url);

echo $OUTPUT->header();

$backlink = new core\output\action_link(
    tool_mureport\mureport\system_report\reports::get_url(),
    get_string('report_reports', 'tool_mureport'),
    null,
    ['class' => 'tool_mureport-back'],
    new core\output\pix_icon('t/left', '')
);
echo html_writer::div($OUTPUT->render($backlink), 'mb-3');

echo $OUTPUT->render(new tool_mureport\output\report_configure($definition));

echo $OUTPUT->footer();
