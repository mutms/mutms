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
 * Markdown slide deck welcome page.
 *
 * The presentation only starts when asked for, so opening the activity does not
 * count as viewing it for completion.
 *
 * @package    mod_mudeck
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Commenting.InlineComment.TypeHintingMatch
/** @var moodle_database $DB */
/** @var moodle_page $PAGE */
/** @var \core\output\core_renderer $OUTPUT */
// phpcs:enable moodle.Commenting.InlineComment.TypeHintingMatch

use core\url;

require(__DIR__ . '/../../config.php');

$id = optional_param('id', 0, PARAM_INT);
$m = optional_param('m', 0, PARAM_INT);

if ($id) {
    $cm = get_coursemodule_from_id('mudeck', $id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $mudeck = $DB->get_record('mudeck', ['id' => $cm->instance], '*', MUST_EXIST);
} else {
    $mudeck = $DB->get_record('mudeck', ['id' => $m], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('mudeck', $mudeck->id, $mudeck->course, false, MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $id = $cm->id;
}
$context = context_module::instance($cm->id);

require_course_login($course, true, $cm); // Includes the 'mod/mudeck:view' check.

$PAGE->set_context($context);
$PAGE->set_url(new url('/mod/mudeck/view.php', ['id' => $cm->id]));
$PAGE->set_title($mudeck->name);
$PAGE->add_body_class('limitedwidth');
mudeck_name_presentation_tab($PAGE);

$playableparts = \mod_mudeck\local\part::get_playable($mudeck->id);
$allparts = \mod_mudeck\local\part::get_all($mudeck->id);

// The first part with slides, notes stripped, is enough to draw the first slide as the poster.
$hasslides = false;
$poster = null;
if ($playableparts) {
    $hasslides = true;
    $firstpart = reset($playableparts);
    $poster = [
        // Only the first slide travels: a viewer may not read the rest of the part.
        'markdown' => \mod_mudeck\local\media::rewrite(
            \mod_mudeck\local\part::first_slide(\mod_mudeck\local\notes::strip($firstpart->content)),
            $context,
            (int)$firstpart->id
        ),
        'theme' => \mod_mudeck\local\theme::resolve($mudeck->theme),
        'themecss' => \mod_mudeck\local\theme::get_custom_css(new url('/mod/mudeck')),
    ];
}

$canpresent = has_capability('mod/mudeck:present', $context);
$presenturl = null;
$printurl = null;
$editurl = null;
$addurl = null;
$overviewurl = null;
$importurl = null;

if ($hasslides) {
    $presenturl = new url('/mod/mudeck/present.php', ['id' => $cm->id]);
    $presenturl = $presenturl->out(false);
}
if ($hasslides && $canpresent) {
    $printurl = new url('/mod/mudeck/print.php', ['id' => $cm->id]);
    $printurl = $printurl->out(false);
}

if (has_capability('mod/mudeck:edit', $context)) {
    // A presentation of one part has one obvious thing to edit, so it can be offered from
    // here. With several, which one to open is a question, and the overview answers it.
    if (count($allparts) === 1) {
        $onepart = reset($allparts);
        $params = ['cmid' => $cm->id, 'partid' => $onepart->id, 'returnto' => 'view'];
        $editurl = new url('/mod/mudeck/management/part_edit.php', $params);
        $editurl = $editurl->out(false);
    } else if (!$allparts) {
        $addurl = new url('/mod/mudeck/management/part_edit.php', ['cmid' => $cm->id, 'returnto' => 'view']);
        $addurl = $addurl->out(false);
    } else {
        $overviewurl = new url('/mod/mudeck/management/overview.php', ['cmid' => $cm->id]);
        $overviewurl = $overviewurl->out(false);
    }
    $importurl = new url('/mod/mudeck/management/part_import.php', ['cmid' => $cm->id]);
    $importurl = $importurl->out(false);
}

\mod_mudeck\event\course_module_viewed::create_from_mudeck($mudeck, $context)->trigger();

echo $OUTPUT->header();

echo $OUTPUT->render_from_template('mod_mudeck/view', [
    'hasslides' => $hasslides,
    'presenturl' => $presenturl,
    'canpresent' => $canpresent,
    'posterjson' => json_encode($poster),
    'printurl' => $printurl,
    'editurl' => $editurl,
    'addurl' => $addurl,
    'overviewurl' => $overviewurl,
    'importurl' => $importurl,
]);

echo $OUTPUT->footer();
