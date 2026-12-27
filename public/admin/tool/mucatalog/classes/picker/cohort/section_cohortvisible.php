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

namespace tool_mucatalog\picker\cohort;

use core\context;

/**
 * Cohorts that may see a section.
 *
 * @package     tool_mucatalog
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class section_cohortvisible extends \tool_mulib\picker\cohort\base {
    /** @var context section context */
    private context $context;

    /**
     * Constructor.
     *
     * @param int $sectionid existing section, 0 for a new one
     * @param int $contextid context of a new section, ignored for existing ones
     */
    public function __construct(
        /** @var int section id */
        private readonly int $sectionid,
        /** @var int context id of new section */
        private readonly int $contextid
    ) {
        global $DB;
        if ($sectionid) {
            $section = $DB->get_record('tool_mucatalog_section', ['id' => $sectionid], '*', MUST_EXIST);
            $this->context = context::instance_by_id($section->contextid);
        } else {
            $this->context = context::instance_by_id($contextid);
        }
        require_capability('tool/mucatalog:manage', $this->context);
    }

    #[\Override]
    public function get_args(): array {
        return [$this->sectionid, $this->contextid];
    }

    #[\Override]
    protected function get_context(): context {
        return $this->context;
    }

    /**
     * Cohorts already used stay valid.
     *
     * @return int[]
     */
    #[\Override]
    protected function get_current_cohortids(): array {
        global $DB;
        if (!$this->sectionid) {
            return [];
        }
        $cohortids = $DB->get_fieldset('tool_mucatalog_section_cohortvisible', 'cohortid', ['sectionid' => $this->sectionid]);
        return array_map('intval', $cohortids);
    }
}
