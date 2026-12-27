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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../../lib/behat/behat_base.php');

/**
 * Cohort management behat steps.
 *
 * @package    tool_mucohort
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_tool_mucohort extends behat_base {
    /**
     * Convert page names to URLs for steps like 'When I am on the "[identifier]" "[page type]" page'.
     *
     * @param string $type identifies which type of page this is, e.g. 'Cohort'.
     * @param string $identifier cohort name or idnumber
     * @return moodle_url the corresponding URL.
     */
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        global $DB;

        $cohort = $DB->get_record('cohort', ['idnumber' => $identifier]);
        if (!$cohort) {
            $cohort = $DB->get_record('cohort', ['name' => $identifier]);
        }
        if (!$cohort) {
            throw new Exception('Invalid cohort "' . $identifier . '."');
        }

        switch (strtolower($type)) {
            case 'cohort':
                return new moodle_url('/admin/tool/mucohort/cohort.php', ['id' => $cohort->id]);
            case 'cohort members':
                return new moodle_url('/admin/tool/mucohort/cohort_members.php', ['id' => $cohort->id]);
            default:
                throw new Exception('Unrecognised tool_mucohort page type "' . $type . '."');
        }
    }
}
