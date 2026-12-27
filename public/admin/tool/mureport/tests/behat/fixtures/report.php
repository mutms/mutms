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
 * Page showing any system report on Behat sites, for tests of reports without their own page.
 *
 * The report is given by the component and report parameters (class name in the mureport\system_report
 * namespace of the component), all other parameters are constraints of the report, for example
 * report.php?component=tool_muprog&report=user_programs&userid=2.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_mureport\mureport\system_report;
use tool_mureport\mureport\util\registry;

/** @var core_renderer $OUTPUT */
/** @var moodle_page $PAGE */

require(__DIR__ . '/../../../../../../config.php');

if (!defined('BEHAT_SITE_RUNNING')) {
    die();
}

$component = required_param('component', PARAM_COMPONENT);
$name = required_param('report', PARAM_ALPHANUMEXT);
$classname = $component . '\\mureport\\system_report\\' . $name;

$constraints = [];
foreach ($_GET as $key => $value) {
    if ($key !== 'component' && $key !== 'report' && $key !== system_report::SAVED_FILTER_PARAM && is_string($value)) {
        $constraints[$key] = $value;
    }
}

registry::sync_system_reports();
$record = registry::get_system_report($classname);
$report = registry::make_report((int)$record->id, $constraints);
$report->require_access();
$report->init_page(new \core\url(
    '/admin/tool/mureport/tests/behat/fixtures/report.php',
    ['component' => $component, 'report' => $name] + $constraints
));

$PAGE->set_pagelayout('admin');
$PAGE->set_title($classname::get_title());
$PAGE->set_heading($classname::get_title());

echo $OUTPUT->header();
echo $OUTPUT->render(new tool_mureport\output\report_full($report));
echo $OUTPUT->footer();
