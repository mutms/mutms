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
 * Info page displayed after log out from Incognito log-in-as session.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Commenting.InlineComment.TypeHintingMatch
/** @var moodle_page $PAGE */
/** @var core_renderer $OUTPUT */
/** @var stdClass $SITE */

// No login here, the log-in-as session was just terminated.
// phpcs:ignore moodle.Files.RequireLogin.Missing
require_once('../../../config.php');

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/admin/tool/muloginas/loggedout.php'));
$PAGE->set_pagelayout('login');
$heading = get_string('info_heading', 'tool_muloginas', format_string($SITE->shortname));
$PAGE->set_heading($heading);

echo $OUTPUT->header();
echo $OUTPUT->heading($heading);

echo '<div class="alert alert-warning">';
echo get_string('logoutinfo', 'tool_muloginas');
echo '</div>';

echo $OUTPUT->footer();
