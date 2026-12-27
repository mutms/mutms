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
// phpcs:disable moodle.Files.RequireLogin.Missing
// phpcs:disable moodle.Commenting.InlineComment.TypeHintingMatch

/**
 * System reports registered on this site.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mureport\mureport\system_report\reports;
use tool_mureport\mureport\util\registry;

/** @var core_renderer $OUTPUT */
/** @var moodle_page $PAGE */
/** @var stdClass $CFG */

require('../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$report = reports::make_instance();
$report->require_access();
$report->init_page();
admin_externalpage_setup('tool_mureport_reports', '', null, reports::get_url());
$PAGE->set_title(reports::get_title());
$PAGE->set_heading(reports::get_title());

registry::sync_system_reports();

echo $OUTPUT->header();
echo $OUTPUT->render(new tool_mureport\output\report_full($report));
echo $OUTPUT->footer();
