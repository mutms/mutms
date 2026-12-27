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

namespace tool_mureport\mureport\system_report;

use tool_mureport\mureport\entity\mutask;
use tool_mureport\mureport\entity\mutask_entry;
use tool_mureport\mureport\entity\user;
use tool_mureport\mureport\join;
use tool_mureport\mureport\system_report;
use core\lang_string;
use core\url;

/**
 * Queue of all MuTMS tasks, for administrators and managers.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class mutask_queue extends system_report {
    /**
     * Make report instance.
     *
     * @return self
     */
    public static function make_instance(): self {
        return self::from_constraints();
    }

    #[\Override]
    public static function get_title(): string {
        return get_string('report_mutaskqueue', 'tool_mureport');
    }

    #[\Override]
    public static function get_url(): url {
        return new url('/admin/tool/mureport/management/mutask_queue.php');
    }

    #[\Override]
    protected function check_access(): void {
        $this->require_capability('tool/mulib:mutaskview');
    }

    #[\Override]
    protected function define(): void {
        $this->set_main_entity(new mutask_entry('entry'));
        $this->add_entity(new mutask('mutask'), new join('entry', 'mutask.id = entry.mutaskid', inner: true));
        $this->add_entity(
            (new user('auser'))->set_title(new lang_string('mutask_usercreated', 'tool_mureport')),
            new join('entry', 'auser.id = entry.usercreated')
        );

        $this->set_default_columns([
            'entry:timecreated',
            'mutask:classname',
            'mutask:itemid',
            'entry:subitemid',
            'entry:status',
            'entry:timestarted',
            'entry:duration',
            'entry:error',
            'auser:fullname',
        ]);
        $this->set_default_filters([
            'entry:status',
            'mutask:component',
            'mutask:classname',
            'mutask:itemid' => ['multisearch' => true],
            'entry:subitemid',
            'entry:claim',
            'entry:id' => ['multisearch' => true],
            'entry:timecreated',
            'entry:timestarted',
        ]);
        $this->set_multisearch_label(new lang_string('searchmutasks', 'tool_mureport'));
        $this->set_default_sorting(['entry:timecreated' => 'desc']);
    }
}
