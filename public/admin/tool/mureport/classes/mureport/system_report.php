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

namespace tool_mureport\mureport;

use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\registry;
use core\exception\moodle_exception;
use core\lang_string;
use core\url;
use core\exception\coding_exception;
use stdClass;

/**
 * System report defined in code.
 *
 * Each class has its own public static make_instance() method, parameters are constraints:
 * names [a-z][a-z0-9]*, scalar types only, nullable or default value means optional.
 *
 * Pages: make_instance() → require_access() → init_page() → render, routes: registry::make_report() →
 * require_access(); make_definition() lists columns, filters and defaults without constraints.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class system_report extends base {
    /** @var string page parameter of the saved filter id */
    public const SAVED_FILTER_PARAM = 'sfid';

    /** @var stdClass|null tool_mureport_report record */
    private ?stdClass $reportrecord = null;
    /** @var bool report owns the page URL */
    private bool $pageowner = false;
    /** @var int|null saved filter id from page parameters */
    private ?int $pagesavedfilterid = null;

    /**
     * Returns report title.
     *
     * @return string
     */
    abstract public static function get_title(): string;

    /**
     * Returns URL of the report page, null when the report needs constraints or has no page of its own.
     *
     * @return url|null
     */
    public static function get_url(): ?url {
        return null;
    }

    /**
     * Is the report available on this site?
     *
     * Site level only, for example a report of a disabled Moodle feature; test_fixture_* reports are never
     * available outside of Behat and PHPUnit. Must be cheap, no user checks and no database writes.
     * Unavailable reports cannot be viewed and are left out of report lists.
     *
     * @return bool
     */
    public static function is_available(): bool {
        return true;
    }

    /**
     * Returns report record, created on first use.
     *
     * @return stdClass tool_mureport_report record
     */
    final public function get_report_record(): stdClass {
        if ($this->reportrecord === null) {
            $this->reportrecord = registry::get_system_report(static::class);
        }
        return clone($this->reportrecord);
    }

    /**
     * Set report record loaded by registry, avoids another lookup.
     *
     * @param stdClass $record tool_mureport_report record with classname property
     */
    final public function set_report_record(stdClass $record): void {
        if ($this->reportrecord !== null || ($record->classname ?? null) !== static::class) {
            throw new coding_exception('Invalid report record');
        }
        $this->reportrecord = $record;
    }

    #[\Override]
    protected function is_configured(): bool {
        $record = $this->get_report_record();
        return $record->columnsjson !== null || $record->filtersjson !== null;
    }

    #[\Override]
    protected function get_settings(): array {
        return overlay::decode_settings($this->get_report_record()->settingsjson);
    }

    #[\Override]
    public function get_configure_url(): ?url {
        return new url('/admin/tool/mureport/management/configure.php', ['id' => $this->get_reportid()]);
    }

    #[\Override]
    public function is_configurable(): bool {
        return has_capability('tool/mureport:managesystemreports', \core\context\system::instance());
    }

    #[\Override]
    protected function get_configured_preset_filters(): ?array {
        $entries = overlay::decode($this->get_report_record()->filtersjson, overlay::TYPE_FILTER);
        if ($entries === null) {
            return null;
        }
        $presets = [];
        foreach ($entries as $entry) {
            if ($entry['preset']) {
                $presets[$entry['selector']] = $entry['presetvalue'];
            }
        }
        return $presets;
    }

    #[\Override]
    protected function get_column_entries(): array {
        return overlay::decode($this->get_report_record()->columnsjson, overlay::TYPE_COLUMN) ?? parent::get_column_entries();
    }

    #[\Override]
    protected function get_filter_entries(): array {
        return overlay::decode($this->get_report_record()->filtersjson, overlay::TYPE_FILTER) ?? parent::get_filter_entries();
    }

    /**
     * Returns report id.
     *
     * @return int
     */
    final public function get_reportid(): int {
        return (int)$this->get_report_record()->id;
    }

    /**
     * Returns report context, the most specific context derived from constraints.
     *
     * Course and activity for require_login() are derived from it.
     *
     * @return \core\context
     */
    public function get_context(): \core\context {
        return \core\context\system::instance();
    }

    /**
     * May guests and not logged in users view the report?
     *
     * @return bool
     */
    protected function is_guest_allowed(): bool {
        return false;
    }

    /**
     * Check report specific access after login, throws standard exceptions.
     *
     * Must be cheap: capabilities and constraint records only, no columns or filters,
     * no formatting and no $PAGE use.
     */
    abstract protected function check_access(): void;

    /**
     * Require login and access, first report call of pages and routes.
     */
    final public function require_access(): void {
        if ($this->is_definition_only()) {
            throw new coding_exception('Report definition cannot be accessed');
        }
        if (!static::is_available() || (registry::is_test_fixture(static::class) && !registry::is_test_site())) {
            throw new moodle_exception('error_reportnotavailable', 'tool_mureport');
        }
        $ajax = defined('AJAX_SCRIPT') && AJAX_SCRIPT;
        if (!$this->is_guest_allowed()) {
            // Constraints must not be validated before login, invalid values would be revealed to anonymous users.
            if (!isloggedin()) {
                require_login(null, false, null, !$ajax, $ajax);
            }
            if (isguestuser()) {
                throw new \core\exception\require_login_exception('Guests are not allowed');
            }
        }
        [$course, $cm] = $this->get_login_course();
        if ($this->is_guest_allowed()) {
            require_course_login($course ?? get_site(), true, $cm, !$ajax, $ajax);
        } else {
            require_login($course, false, $cm, !$ajax, $ajax);
        }
        $this->check_access();
    }

    /**
     * Can the current user view the report? Non-throwing variant of require_access().
     *
     * @return bool
     */
    final public function can_view(): bool {
        if ($this->is_definition_only()) {
            throw new coding_exception('Report definition cannot be accessed');
        }
        if (!static::is_available() || (registry::is_test_fixture(static::class) && !registry::is_test_site())) {
            return false;
        }
        if ((!isloggedin() || isguestuser()) && !$this->is_guest_allowed()) {
            return false;
        }
        try {
            [$course, $cm] = $this->get_login_course();
            if ($cm && !$cm->uservisible) {
                return false;
            }
            if ($course && !can_access_course($course)) {
                return false;
            }
            $this->check_access();
        } catch (moodle_exception) {
            return false;
        }
        return true;
    }

    /**
     * Course and activity of report context for require_login().
     *
     * @return array [stdClass|null course, \cm_info|null cm]
     */
    private function get_login_course(): array {
        $context = $this->get_context();
        $coursecontext = $context->get_course_context(false);
        if (!$coursecontext || $coursecontext->instanceid == SITEID) {
            return [null, null];
        }
        $modinfo = get_fast_modinfo($coursecontext->instanceid);
        $cm = null;
        if ($context->contextlevel == CONTEXT_MODULE) {
            $cm = $modinfo->get_cm($context->instanceid);
        }
        return [$modinfo->get_course(), $cm];
    }

    /**
     * Set up the page of the main report: page URL, context and saved filter from page parameters.
     *
     * The report owns the page URL, the browser keeps the saved filter parameter updated.
     *
     * @param url|null $url page URL without the saved filter parameter
     */
    final public function init_page(?url $url = null): void {
        global $PAGE;

        $url = $url ?? static::get_url();
        if ($url === null) {
            throw new coding_exception('Report page URL is required');
        }
        $url = new url($url);
        $url->remove_params([self::SAVED_FILTER_PARAM]);
        $PAGE->set_url($url);
        $PAGE->set_context($this->get_context());
        $savedfilterid = optional_param(self::SAVED_FILTER_PARAM, 0, PARAM_INT);
        $this->pagesavedfilterid = $savedfilterid > 0 ? $savedfilterid : null;
        $this->pageowner = true;
    }

    /**
     * Does the report own the page URL?
     *
     * @return bool
     */
    final public function is_page_owner(): bool {
        return $this->pageowner;
    }

    /**
     * Returns saved filter id from page parameters.
     *
     * @return int|null
     */
    final public function get_page_savedfilterid(): ?int {
        return $this->pagesavedfilterid;
    }

    /**
     * Returns query of the report.
     *
     * @return query
     */
    final public function get_query(): query {
        if ($this->is_definition_only()) {
            throw new coding_exception('Report definition cannot be accessed');
        }
        return new query($this);
    }

    /**
     * Does current user have capability in report context?
     *
     * @param string $capability
     * @return bool
     */
    final protected function has_capability(string $capability): bool {
        return has_capability($capability, $this->get_context());
    }

    /**
     * Require capability in report context.
     *
     * @param string $capability
     */
    final protected function require_capability(string $capability): void {
        require_capability($capability, $this->get_context());
    }
}
