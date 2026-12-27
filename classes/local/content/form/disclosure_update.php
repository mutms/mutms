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

namespace mod_mubook\local\content\form;

use stdClass;
use mod_mubook\local\toc;
use mod_mubook\local\chapter;
use mod_mubook\local\content;
use tool_mulib\muform\element\info;
use tool_mulib\muform\element\text;

/**
 * Update disclosure button.
 *
 * @package    mod_mubook
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class disclosure_update extends \mod_mubook\local\form\content_update_base {
    #[\Override]
    protected function definition(): void {
        /** @var content $content */
        $content = $this->get_extra_data()['content'];
        /** @var chapter $chapter */
        $chapter = $this->get_extra_data()['chapter'];

        $nextinfo = null;
        foreach ($chapter->get_contents() as $c) {
            if ($c->sortorder == $content->sortorder + 1) {
                if ($c->can_view()) {
                    $nextinfo = $c->get_identification();
                } else {
                    // Do not preview hidden content.
                    $nextinfo = $c->sortorder . ' - ' . $c::get_name();
                }
                break;
            }
        }
        if (!$nextinfo) {
            $nextinfo = get_string('content_type_disclosure_target_none', 'mod_mubook');
        }
        $this->add(new info('target', get_string('content_type_disclosure_target', 'mod_mubook'), $nextinfo, info::PLAIN));

        $this->add(new text('labelshow', get_string('content_type_disclosure_show_custom', 'mod_mubook')));
        $this->add(new text('labelhide', get_string('content_type_disclosure_hide_custom', 'mod_mubook')));
        $this->add(new text('labelprinted', get_string('content_type_disclosure_printed_custom', 'mod_mubook')));

        $this->add_shared_content_elements();

        $this->add_content_buttons(get_string('content_update', 'mod_mubook'));
    }

    #[\Override]
    protected static function get_content_current_data(content $content, \context_module $context): array {
        $options = (object)json_decode($content->data1 ?? '[]');
        return [
            'labelshow' => $options->labelshow ?? '',
            'labelhide' => $options->labelhide ?? '',
            'labelprinted' => $options->labelprinted ?? '',
        ];
    }

    #[\Override]
    public static function before_db_update(stdClass $record, stdClass $data, chapter $chapter, stdClass $mubook, \context_module $context): void {
        global $DB;

        // The update record has only the changed fields, keep labels that were not submitted.
        $current = $DB->get_field('mubook_content', 'data1', ['id' => $record->id]);
        $options = (array)json_decode($current ?: '[]');

        if (property_exists($data, 'labelshow')) {
            $options['labelshow'] = $data->labelshow;
        }

        if (property_exists($data, 'labelhide')) {
            $options['labelhide'] = $data->labelhide;
        }

        if (property_exists($data, 'labelprinted')) {
            $options['labelprinted'] = $data->labelprinted;
        }

        $record->data1 = json_encode($options, JSON_UNESCAPED_UNICODE);
    }
}
