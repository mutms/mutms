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

namespace tool_musudo\local;

use stdClass;

/**
 * Sudoer helper.
 *
 * @package    tool_musudo
 * @copyright  2025 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class sudoer {
    /**
     * Add sudo user.
     *
     * @param stdClass $data
     * @return stdClass sudoer record
     */
    public static function create(stdClass $data): stdClass {
        global $DB;

        $user = $DB->get_record('user', ['id' => $data->userid, 'deleted' => 0, 'confirmed' => 1], '*', MUST_EXIST);

        if ($DB->record_exists('tool_musudo_sudoer', ['userid' => $user->id])) {
            throw new \core\exception\invalid_parameter_exception('user is already privileged');
        }

        $record = new stdClass();
        $record->userid = $user->id;
        $record->mfarequired = (int)(bool)($data->mfarequired ?? 0);
        $record->note = $data->note ?? '';

        $privileges = [];
        foreach ($data->contextid as $i => $contextid) {
            if (!$contextid) {
                throw new \core\exception\invalid_parameter_exception('contextid is required');
            }
            if (empty($data->roleid[$i])) {
                throw new \core\exception\invalid_parameter_exception('roleid is required');
            }
            $context = \context::instance_by_id($contextid);
            $role = $DB->get_record('role', ['id' => $data->roleid[$i]], '*', MUST_EXIST);
            $privileges[] = ['contextid' => (int)$context->id, 'roleid' => (int)$role->id];
        }
        $record->privilegesjson = json_encode($privileges);
        $record->timecreated = time();

        $record->id = $DB->insert_record('tool_musudo_sudoer', $record);

        util::fix_musudo_active();

        $sudoer = $DB->get_record('tool_musudo_sudoer', ['id' => $record->id], '*', MUST_EXIST);
        \tool_musudo\event\sudoer_created::create_from_sudoer($sudoer)->trigger();

        return $sudoer;
    }

    /**
     * Update sudo user.
     *
     * @param stdClass $data
     * @return stdClass sudoer record
     */
    public static function update(stdClass $data): stdClass {
        global $DB;

        $oldsudoer = $DB->get_record('tool_musudo_sudoer', ['id' => $data->id], '*', MUST_EXIST);

        $record = new stdClass();
        $record->id = $oldsudoer->id;
        if (property_exists($data, 'mfarequired')) {
            $record->mfarequired = (int)(bool)$data->mfarequired;
        }
        if (property_exists($data, 'note')) {
            $record->note = $data->note;
        }

        $privileges = [];
        foreach ($data->contextid as $i => $contextid) {
            if (!$contextid) {
                throw new \core\exception\invalid_parameter_exception('contextid is required');
            }
            if (empty($data->roleid[$i])) {
                throw new \core\exception\invalid_parameter_exception('roleid is required');
            }
            $context = \context::instance_by_id($contextid);
            $role = $DB->get_record('role', ['id' => $data->roleid[$i]], '*', MUST_EXIST);
            $privileges[] = ['contextid' => (int)$context->id, 'roleid' => (int)$role->id];
        }
        $record->privilegesjson = json_encode($privileges);

        $DB->update_record('tool_musudo_sudoer', $record);

        util::fix_musudo_active();

        $sudoer = $DB->get_record('tool_musudo_sudoer', ['id' => $record->id], '*', MUST_EXIST);
        \tool_musudo\event\sudoer_updated::create_from_sudoer($sudoer)->trigger();

        return $sudoer;
    }

    /**
     * Remove sudo user.
     *
     * @param int $sudoerid
     */
    public static function delete(int $sudoerid): void {
        global $DB;

        $sudoer = $DB->get_record('tool_musudo_sudoer', ['id' => $sudoerid]);
        if (!$sudoer) {
            util::fix_musudo_active();
            return;
        }

        $DB->delete_records('tool_musudo_sudoer', ['id' => $sudoer->id]);

        util::fix_musudo_active();

        \tool_musudo\event\sudoer_deleted::create_from_sudoer($sudoer)->trigger();
    }

    /**
     * Fetch role options for sudoers.
     *
     * @return array
     */
    public static function get_role_options(): array {
        return role_fix_names(get_all_roles(), \context_system::instance(), ROLENAME_ORIGINAL, true);
    }

    /**
     * Return human-readable description of privileges.
     *
     * @param stdClass $sudoer
     * @param bool $addlinks
     * @return string
     */
    public static function get_privileges_description(stdClass $sudoer, bool $addlinks = false): string {
        $roles = role_fix_names(get_all_roles(), \context_system::instance(), ROLENAME_ORIGINAL, true);
        $result = [];
        $privileges = json_decode($sudoer->privilegesjson);
        foreach ($privileges as $privilege) {
            $context = \context::instance_by_id($privilege->contextid, IGNORE_MISSING);
            $rolename = $roles[$privilege->roleid] ?? null;
            if (!$context || !$rolename) {
                $result[] = get_string('error');
            } else {
                $contexname = $context->get_context_name(true);
                if ($addlinks && $context->contextlevel != CONTEXT_SYSTEM) {
                    $url = $context->get_url();
                    $contexname = \html_writer::link($url, $contexname);
                }
                $a = ['role' => $rolename, 'context' => $contexname];
                $result[] = get_string('privilege_details', 'tool_musudo', $a);
            }
        }
        return implode('<br />', $result);
    }

    /**
     * Can current user sudo?
     *
     * @param bool $usecache
     * @return bool
     */
    public static function can_sudo(bool $usecache = false): bool {
        global $DB, $USER;

        if (CLI_SCRIPT && !PHPUNIT_TEST) {
            return false;
        }
        if (WS_SERVER) {
            return false;
        }

        if (!util::is_musudo_active()) {
            return false;
        }

        if (\core\session\manager::is_loggedinas()) {
            return false;
        }

        if (is_siteadmin()) {
            return false;
        }

        if ($usecache && isset($USER->access['sudoer']) && is_bool($USER->access['sudoer'])) {
            return $USER->access['sudoer'];
        }

        $USER->access['sudoer'] = $DB->record_exists('tool_musudo_sudoer', ['userid' => $USER->id]);
        return $USER->access['sudoer'];
    }

    /**
     * Is sudo session started?
     *
     * The state is stored in $SESSION because $USER->access is replaced
     * whenever Moodle reloads capabilities after permission changes.
     *
     * @return bool
     */
    public static function is_sudo_started(): bool {
        global $SESSION;

        return !empty($SESSION->tool_musudo);
    }

    /**
     * Returns maximum duration of sudo sessions.
     *
     * @return int seconds, 0 means unlimited
     */
    public static function get_max_duration(): int {
        $maxduration = get_config('tool_musudo', 'maxduration');
        if ($maxduration === false) {
            // Not installed yet, use the default.
            return HOURSECS;
        }
        return max(0, (int)$maxduration);
    }

    /**
     * Returns time when the current sudo session ends automatically.
     *
     * The current maximum duration setting is used, changes apply to active sessions too.
     *
     * @return int|null timestamp, null if not started or duration not limited
     */
    public static function get_sudo_expiry(): ?int {
        global $SESSION;

        if (!self::is_sudo_started()) {
            return null;
        }
        $maxduration = self::get_max_duration();
        if ($maxduration <= 0) {
            return null;
        }
        return (int)$SESSION->tool_musudo->since + $maxduration;
    }

    /**
     * Returns role switches of privileges.
     *
     * @param string $privilegesjson
     * @return array context path => role id, privileges with deleted contexts or roles are skipped
     */
    private static function get_role_switches(string $privilegesjson): array {
        global $DB;

        $roles = $DB->get_records_menu('role', null, '', 'id, shortname');
        $result = [];
        foreach ((array)json_decode($privilegesjson) as $privilege) {
            if (!isset($roles[$privilege->roleid])) {
                continue;
            }
            $context = \context::instance_by_id($privilege->contextid, IGNORE_MISSING);
            if (!$context) {
                continue;
            }
            $result[$context->path] = (int)$privilege->roleid;
        }
        return $result;
    }

    /**
     * Start sudo session.
     *
     * @return bool false if user cannot sudo or there are no valid privileges
     */
    public static function start_sudo(): bool {
        global $DB, $USER, $SESSION;

        if (!self::can_sudo()) {
            return false;
        }

        $user = $DB->get_record('user', ['id' => $USER->id, 'deleted' => 0], '*', MUST_EXIST);
        $sudoer = $DB->get_record('tool_musudo_sudoer', ['userid' => $USER->id], '*', MUST_EXIST);
        $switches = self::get_role_switches($sudoer->privilegesjson);
        if (!$switches) {
            return false;
        }

        // Restart user session to get new session caches, $SESSION including MFA state is kept.
        // Do not use core API to prevent unexpected caches being filled,
        // see \core\session\manager::login_user() that should match this minus the enrolments.
        $sid = session_id();
        if (!PHPUNIT_TEST) {
            session_regenerate_id(true);
            \core\session\manager::destroy($sid);
            \core\session\manager::add_session($user->id);
            \core\session\manager::set_user($user);
        }

        load_all_capabilities();
        $USER->access['rsw'] = $switches;

        $SESSION->tool_musudo = (object)[
            'since' => time(),
            'sudoer' => $sudoer,
            'switches' => $switches,
        ];

        \tool_musudo\event\sudo_started::create_from_sudoer($sudoer)->trigger();

        return true;
    }

    /**
     * End sudo session.
     *
     * Works also when the privileges were removed in the meantime.
     *
     * @param string|null $reason null means ended by user, otherwise string identifier of warning
     */
    public static function end_sudo(?string $reason = null): void {
        global $DB, $USER, $SESSION;

        if (!self::is_sudo_started()) {
            return;
        }
        $state = $SESSION->tool_musudo;

        $user = $DB->get_record('user', ['id' => $USER->id, 'deleted' => 0], '*', MUST_EXIST);

        // Fully restart user session to get new session caches, $SESSION including MFA state is kept.
        unset($SESSION->tool_musudo);
        \core\session\manager::login_user($user);

        // Log the current record, or the one from session start if privileges were removed.
        $sudoer = $DB->get_record('tool_musudo_sudoer', ['userid' => $USER->id]) ?: $state->sudoer;
        \tool_musudo\event\sudo_ended::create_from_sudoer($sudoer)->trigger();

        if ($reason !== null) {
            \core\notification::warning(get_string('sudo_ended_' . $reason, 'tool_musudo'));
        }
    }

    /**
     * User deleted event observer.
     *
     * @param \core\event\user_deleted $event
     * @return void
     */
    public static function user_deleted(\core\event\user_deleted $event): void {
        global $DB;

        if (!util::is_musudo_active()) {
            return;
        }

        $userid = $event->objectid;

        $DB->delete_records('tool_musudo_sudoer', ['userid' => $userid]);
    }

    /**
     * Verify sudo session on each page.
     *
     * Expired sessions, removed privileges, newly required MFA and role switches by user in privileged
     * course contexts end the session, changed privileges are applied and role switches lost after
     * reloading of capabilities are restored.
     *
     * @param \core\hook\after_config $hook
     * @return void
     */
    public static function after_config(\core\hook\after_config $hook): void {
        global $DB, $USER, $SESSION, $SCRIPT, $ACCESSLIB_PRIVATE;

        if (during_initial_install()) {
            return;
        }

        if (!self::is_sudo_started()) {
            return;
        }
        $state = $SESSION->tool_musudo;

        if ($SCRIPT === '/course/switchrole.php' && confirm_sesskey()) {
            // Any role switch by user in a privileged course context ends the session.
            $courseid = optional_param('id', 0, PARAM_INT);
            $context = \context_course::instance($courseid, IGNORE_MISSING);
            if ($context && isset($state->switches[$context->path])) {
                self::end_sudo('switched');
                redirect(new \core\url('/course/view.php', ['id' => $courseid]));
            }
        }

        $sudoer = $DB->get_record('tool_musudo_sudoer', ['userid' => $USER->id]);
        $reason = null;
        $expiry = self::get_sudo_expiry();
        if ($expiry !== null && $expiry <= time()) {
            $reason = 'expired';
        } else if (!$sudoer) {
            $reason = 'removed';
        } else if ($sudoer->mfarequired && !$state->sudoer->mfarequired && mfa::is_mfa_enabled()) {
            $reason = 'mfa';
        }
        if ($reason === null) {
            // Privileges may be changed, or their roles and contexts deleted.
            $switches = self::get_role_switches($sudoer->privilegesjson);
            if (!$switches) {
                $reason = 'removed';
            } else if ($switches !== $state->switches) {
                foreach ($state->switches as $path => $roleid) {
                    unset($USER->access['rsw'][$path]);
                }
                $state->switches = $switches;
            }
            if ($sudoer->privilegesjson !== $state->sudoer->privilegesjson) {
                $state->sudoer = $sudoer;
            }
        }

        if ($reason !== null) {
            if (AJAX_SCRIPT || WS_SERVER || (CLI_SCRIPT && !PHPUNIT_TEST)) {
                // Do not restart session in the middle of ajax requests, only drop privileges.
                foreach ($state->switches as $path => $roleid) {
                    unset($USER->access['rsw'][$path]);
                }
                return;
            }
            self::end_sudo($reason);
            return;
        }

        // Reload capabilities now if needed, Moodle would do it later in the page and drop the role switches.
        \context_system::instance()->reload_if_dirty();
        if (!empty($ACCESSLIB_PRIVATE->dirtycontexts)) {
            reload_all_capabilities();
        }

        // Restore role switches, they are lost when Moodle reloads capabilities.
        if (!isset($USER->access)) {
            load_all_capabilities();
        }
        foreach ($state->switches as $path => $roleid) {
            $USER->access['rsw'][$path] = $roleid;
        }
    }

    /**
     * User menu hook.
     *
     * @param \core_user\hook\extend_user_menu $hook
     * @return void
     */
    public static function extend_user_menu(\core_user\hook\extend_user_menu $hook): void {
        if (during_initial_install()) {
            return;
        }

        if (!util::is_musudo_active()) {
            return;
        }

        if (self::is_sudo_started()) {
            $item = new \core_user\output\user_action_menu\link(
                new \core\url('/admin/tool/musudo/sudo_end.php', ['sesskey' => sesskey()]),
                get_string('sudo_end', 'tool_musudo'),
                'sudo_end,tool_musudo'
            );
            $hook->add_menu_item($item);
            return;
        }

        if (!self::can_sudo(true)) {
            return;
        }

        $item = new \core_user\output\user_action_menu\link(
            new \core\url('/admin/tool/musudo/sudo_start.php'),
            get_string('sudo_start', 'tool_musudo'),
            'sudo_start,tool_musudo'
        );
        $hook->add_menu_item($item);
    }
}
