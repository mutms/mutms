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

namespace tool_mutrain\privacy;

use core_privacy\local\metadata\collection;

/**
 * Privacy Subsystem for tool_mutrain.
 *
 * Tables tool_mutrain_completion and tool_mutrain_credit are caches rebuilt by cron
 * from course and program completions, they are purged automatically when the source
 * completions are deleted, so there is nothing to export or delete here. The metadata
 * lists the cache tables for transparency only.
 *
 * @package    tool_mutrain
 * @copyright  2024 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\null_provider,
    \core_privacy\local\metadata\provider {
    /**
     * Get the language string identifier with the component's language
     * file to explain why this plugin stores no data.
     *
     * @return  string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }

    /**
     * Returns meta-data about this system.
     *
     * @param collection $collection The initialised collection to add items to.
     * @return collection A listing of user data stored through this system.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'tool_mutrain_completion',
            [
                'fieldid' => 'privacy:metadata:fieldid',
                'instanceid' => 'privacy:metadata:instanceid',
                'userid' => 'privacy:metadata:userid',
                'timecompleted' => 'privacy:metadata:timecompleted',
            ],
            'privacy:metadata:tool_mutrain_completion:tableexplanation'
        );

        $collection->add_database_table(
            'tool_mutrain_credit',
            [
                'frameworkid' => 'privacy:metadata:frameworkid',
                'userid' => 'privacy:metadata:userid',
                'credits' => 'privacy:metadata:credits',
                'timereached' => 'privacy:metadata:timereached',
            ],
            'privacy:metadata:tool_mutrain_credit:tableexplanation'
        );

        return $collection;
    }
}
