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

namespace tool_mucatalog\mureport\system_report;

use tool_mureport\mureport\action;
use tool_mureport\mureport\join;
use tool_mureport\mureport\row;
use tool_mureport\mureport\system_report;
use tool_mucatalog\mureport\entity\item;
use tool_mucatalog\mureport\entity\section;
use tool_mucatalog\local\util;
use tool_mulib\local\sql;
use core\exception\invalid_parameter_exception;
use core\lang_string;
use core\url;
use stdClass;

/**
 * Items of one catalogue collection, for catalogue managers.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class collection_items extends system_report {
    /**
     * Make report instance.
     *
     * @param int $collectionid
     * @return self
     */
    public static function make_instance(int $collectionid): self {
        return self::from_constraints(['collectionid' => $collectionid]);
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('collectionitems', 'tool_mucatalog');
    }

    #[\Override]
    public function get_context(): \core\context {
        $collection = $this->get_constraint_record('tool_mucatalog_collection', 'collectionid');
        if (!$collection) {
            throw new invalid_parameter_exception('Invalid collection');
        }
        return \core\context::instance_by_id($collection->contextid);
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('tool/mucatalog:view');
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new item('item'));
        $this->add_entity(new section('section'), new join('item', 'section.id = item.sectionid', inner: true));
        $this->set_row_muted(new sql(
            'item.status <> :mutedstatus1 OR section.status <> :mutedstatus2',
            ['mutedstatus1' => util::STATUS_ACTIVE, 'mutedstatus2' => util::STATUS_ACTIVE]
        ), ['item', 'section']);

        $this->set_default_columns([
            'item:name',
            'item:type',
            'item:reference',
            'item:hiddenbefore',
            'item:hiddenafter',
            'item:status',
            'section:name',
            'section:status',
            'item:actions',
        ]);
        $this->set_default_filters([
            'item:name' => ['multisearch' => true],
            'item:type',
            'item:status',
            'section:name' => ['multisearch' => true],
            'section:status',
        ]);
        $this->remove_columns(['section:actions']);
        $this->set_multisearch_label(new lang_string('itemsearch', 'tool_mucatalog'));
        $this->set_default_sorting(['item:name' => 'asc']);
    }

    #[\Override]
    protected function apply_constraints(): void {
        $collection = $this->get_constraint_record('tool_mucatalog_collection', 'collectionid');
        if (!$collection) {
            $this->set_always_empty();
            return;
        }
        $this->add_restriction(new sql(
            "EXISTS (SELECT 'x'
                       FROM {tool_mucatalog_collection_item} rci
                      WHERE rci.itemid = item.id AND rci.collectionid = :collectionid)",
            ['collectionid' => $collection->id]
        ), ['item']);
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $columns = parent::define_columns($selector);
        if ($selector === 'item:actions') {
            $column = $columns['item:actions']->remove_all_actions();
            $column->add_action(new action('remove', new lang_string('collection_item_remove', 'tool_mucatalog'), 'i/delete'))
                ->set_available(function (stdClass $fields, row $row): bool {
                    $context = $row->get_report_context();
                    return has_capability('tool/mucatalog:manage', $context);
                })
                ->set_url(fn(stdClass $fields): url => new url('/admin/tool/mucatalog/management/collection_item_remove.php', [
                    'collectionid' => $this->get_constraint('collectionid'),
                    'itemid' => $fields->id,
                ]))
                ->set_dialog('sm')
                ->set_destructive();
        }
        return $columns;
    }
}
