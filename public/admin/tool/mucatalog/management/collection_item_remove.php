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
// phpcs:disable moodle.Files.LineLength.TooLong
// phpcs:disable moodle.Commenting.InlineComment.TypeHintingMatch

/**
 * Remove item from collection.
 *
 * @package    tool_mucatalog
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\url;
use tool_mucatalog\local\collection;
use tool_mulib\muform\handler;

/** @var moodle_database $DB */
/** @var moodle_page $PAGE */

require('../../../../config.php');

$collectionid = required_param('collectionid', PARAM_INT);
$itemid = required_param('itemid', PARAM_INT);

$ci = $DB->get_record('tool_mucatalog_collection_item', ['collectionid' => $collectionid, 'itemid' => $itemid], '*', MUST_EXIST);
$collection = $DB->get_record('tool_mucatalog_collection', ['id' => $ci->collectionid], '*', MUST_EXIST);
$item = $DB->get_record('tool_mucatalog_item', ['id' => $ci->itemid], '*', MUST_EXIST);
$context = context::instance_by_id($collection->contextid);

require_login();
require_capability('tool/mucatalog:manage', $context);

$currenturl = new url('/admin/tool/mucatalog/management/collection_item_remove.php', ['collectionid' => $collection->id, 'itemid' => $item->id]);
$returnurl = new url('/admin/tool/mucatalog/management/collection_items.php', ['id' => $collection->id]);

$PAGE->set_context($context);
$PAGE->set_url($currenturl);
$title = get_string('collection_item_remove', 'tool_mucatalog');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$handler = handler::from_request();

$form = new \tool_mucatalog\local\form\collection_item_remove($currenturl, [], ['collection' => $collection, 'item' => $item]);

if ($form->is_cancelled()) {
    $handler->cancelled($returnurl);
}

if ($data = $form->get_data()) {
    collection::remove_item($collection->id, $item->id);
    $handler->submitted($returnurl, ['changed' => 'rows']);
}

$handler->render($form);
