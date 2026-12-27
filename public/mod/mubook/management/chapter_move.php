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
 * Move chapter or sub-chapter.
 *
 * @package    mod_mubook
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_mubook\local\chapter;
use tool_mulib\muform\handler;

/** @var moodle_database $DB */
/** @var moodle_page $PAGE */
/** @var core_renderer $OUTPUT */

require('../../../config.php');

$chapterid = required_param('id', PARAM_INT);

$chapterrecord = $DB->get_record('mubook_chapter', ['id' => $chapterid], '*', MUST_EXIST);
$mubook = $DB->get_record('mubook', ['id' => $chapterrecord->mubookid], '*', MUST_EXIST);
$cm = get_coursemodule_from_instance('mubook', $mubook->id, $mubook->course, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$context = context_module::instance($cm->id);

require_login($course, true, $cm);
require_capability('mod/mubook:view', $context);
require_capability('mod/mubook:editchapter', $context);

$currenturl = new \core\url('/mod/mubook/management/chapter_move.php', ['id' => $chapterrecord->id]);
$returnurl = new \core\url('/mod/mubook/view.php', ['id' => $cm->id]);

$PAGE->set_context($context);
$PAGE->set_url($currenturl);
$title = get_string($chapterrecord->parentid ? 'subchapter_move' : 'chapter_move', 'mod_mubook');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$handler = handler::from_request();

// Check chapter permissions.
$chapter = new chapter($chapterrecord, $mubook, $context);
if (!$chapter->can_move()) {
    redirect($returnurl);
}

$toc = new \mod_mubook\local\toc($mubook);

$form = new \mod_mubook\local\form\chapter_move($currenturl, [], ['chapter' => $chapter, 'toc' => $toc]);
if ($form->is_cancelled()) {
    $handler->cancelled($returnurl);
} else if ($data = $form->get_data()) {
    if (!empty($data->subchapter)) {
        $chapter = chapter::move($chapter->id, true, (int)$data->positionsubchapter);
    } else {
        $chapter = chapter::move($chapter->id, false, (int)$data->positionchapter);
    }
    $toc = \mod_mubook\local\toc::fix_sortorders($mubook->id);

    if ($chapter->parentid) {
        $returnurl = new \core\url('/mod/mubook/viewchapter.php', ['id' => $chapter->parentid]);
    }

    $handler->submitted($returnurl);
}

$handler->render($form);
