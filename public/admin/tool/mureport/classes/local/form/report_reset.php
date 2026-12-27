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

namespace tool_mureport\local\form;

use tool_mulib\muform\element\buttons;
use tool_mulib\muform\element\cancel;
use tool_mulib\muform\element\hidden;
use tool_mulib\muform\element\info;
use tool_mulib\muform\element\submit;
use tool_mulib\muform\form;
use core\param;

/**
 * Return columns and filters of system report to defaults from code.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class report_reset extends form {
    #[\Override]
    protected function definition(): void {
        $this->add(new info('title', get_string('report_title', 'tool_mureport'), null, info::PLAIN));
        $type = $this->get_extra_data()['type'] ?? '';
        $this->add(new info('confirm', '', get_string('report_reset' . $type . 'confirm', 'tool_mureport'), info::PLAIN));
        $this->add(new hidden('revision', param::INT));

        $this->add(new buttons('buttons'));
        $this->add(new submit('submit', get_string('report_reset' . $type, 'tool_mureport')), 'buttons');
        $this->add(new cancel(), 'buttons');
    }
}
