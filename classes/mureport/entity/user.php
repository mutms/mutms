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

namespace tool_mureport\mureport\entity;

use tool_mureport\mureport\action;
use tool_mureport\mureport\bulk_action;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\cell;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\column;
use tool_mureport\mureport\filter;
use tool_mureport\mureport\row;
use tool_mulib\local\sql;
use tool_mulib\local\profilefield\fields as profile_fields;
use tool_mulib\local\profilefield_cache;
use tool_mulib\local\user_util;
use core_user\fields;
use core\lang_string;
use core\url;
use stdClass;

/**
 * User entity.
 *
 * Custom profile fields are columns and filters named "profilefield:shortname",
 * placeholder "allprofilefields" returns all of them.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user extends entity {
    /** @var string[] user fields shown only as identity fields in user lists */
    public const IDENTITY_ONLY_FIELDS = ['idnumber', 'institution', 'department', 'phone1', 'phone2', 'address'];

    /** @var array|null cached profile fields, fieldid => time populated, 0 means not ready */
    private ?array $cachedprofilefields = null;

    #[\Override]
    public function get_default_source(): sql {
        return new sql('{user}');
    }

    #[\Override]
    protected function get_default_title(): string {
        return get_string('entity_user', 'tool_mureport');
    }

    #[\Override]
    public function get_column_names(): array {
        $names = [
            'fullname', 'firstname', 'lastname', 'middlename', 'alternatename', 'firstnamephonetic', 'lastnamephonetic',
            'username', 'email', 'idnumber', 'id', 'institution', 'department', 'phone1', 'phone2', 'address', 'city',
            'country', 'lang', 'auth', 'confirmed', 'suspended', 'firstaccess', 'lastaccess', 'lastip',
            'timecreated', 'timemodified', 'allprofilefields',
        ];
        foreach (\core\di::get(profile_fields::class)->get_handlers() as $handler) {
            $names[] = 'profilefield:' . $handler->get_field()->shortname;
        }
        $names[] = 'actions';
        return $names;
    }

    #[\Override]
    protected function define_columns(string $selector): array {
        $alias = $this->alias;
        $name = $selector;
        $column = match ($name) {
            'fullname' => $this->define_fullname_column(),
            'id' => $this->create_column('id', new lang_string('userid', 'tool_mureport'), column::TYPE_INTEGER)
                ->add_field('id', "$alias.id")
                ->set_sortable(true),
            'firstname', 'lastname', 'middlename', 'alternatename', 'firstnamephonetic', 'lastnamephonetic',
            'username', 'email', 'idnumber', 'institution', 'department', 'phone1', 'phone2', 'address', 'city',
            'lastip' => $this->create_column($name, new lang_string($name), column::TYPE_TEXT)
                ->add_field($name, "$alias.$name")
                ->set_sortable(true),
            'country' => $this->create_column('country', new lang_string('country'), column::TYPE_ENUMERATION)
                ->add_field('country', "$alias.country")
                ->set_options(fn() => get_string_manager()->get_list_of_countries())
                ->set_sortable(true),
            'lang' => $this->create_column('lang', new lang_string('language'), column::TYPE_ENUMERATION)
                ->add_field('lang', "$alias.lang")
                ->set_options(fn() => get_string_manager()->get_list_of_translations())
                ->set_sortable(true),
            'auth' => $this->create_column('auth', new lang_string('authentication'), column::TYPE_ENUMERATION)
                ->add_field('auth', "$alias.auth")
                ->set_options(fn() => self::get_auth_options())
                ->set_sortable(true),
            'confirmed' => $this->create_column('confirmed', new lang_string('confirmed', 'admin'), column::TYPE_BOOLEAN)
                ->add_field('confirmed', "$alias.confirmed")
                ->set_sortable(true),
            'suspended' => $this->create_column('suspended', new lang_string('suspended'), column::TYPE_BOOLEAN)
                ->add_field('suspended', "$alias.suspended")
                ->set_sortable(true),
            'firstaccess', 'lastaccess' => $this->create_column($name, new lang_string($name), column::TYPE_TIMESTAMP)
                ->add_field($name, "$alias.$name")
                ->set_sortable(true),
            'timecreated', 'timemodified' => $this->create_column(
                $name,
                new lang_string($name, 'core_reportbuilder'),
                column::TYPE_TIMESTAMP
            )
                ->add_field($name, "$alias.$name")
                ->set_sortable(true),
            'actions' => $this->define_actions_column(),
            'allprofilefields' => $this->define_all_profile_field_columns(),
            default => $this->define_profile_field_column($name),
        };
        if (is_array($column)) {
            return $column;
        }
        if ($column) {
            $this->set_column_privacy($column, $name);
        }
        return $column ? [$column] : [];
    }

    /**
     * Apply Moodle rules for user details to a column.
     *
     * Identity fields are shown only to users who see them in user lists or all user details, username needs
     * all user details; email follows the email display setting of each user unless the viewer sees all emails.
     *
     * @param column $column
     * @param string $name column name
     */
    protected function set_column_privacy(column $column, string $name): void {
        if (in_array($name, self::IDENTITY_ONLY_FIELDS, true)) {
            $column->set_allowed(fn() => self::is_identity_field_shown($name));
        } else if ($name === 'username') {
            $column->set_allowed(fn() => self::can_view_all_details());
        } else if ($name === 'email') {
            $column->add_field('maildisplay', "{$this->alias}.maildisplay")
                ->set_sort_allowed(fn() => self::is_identity_field_shown('email'))
                ->set_cell_visibility($this->get_email_visibility());
        }
    }

    /**
     * Returns email cell visibility check, the same rules as user profiles.
     *
     * @return \Closure
     */
    protected function get_email_visibility(): \Closure {
        $alias = $this->alias;
        $unrestricted = null;
        return function (stdClass $fields, row $row) use ($alias, &$unrestricted): bool {
            global $USER;
            $unrestricted ??= self::is_identity_field_shown('email');
            $userid = $row->get_entity_key($alias);
            if ($unrestricted || $userid === null || (int)$userid === (int)$USER->id) {
                return true;
            }
            $context = $row->get_report_context()->get_course_context(false) ?: $row->get_context($alias);
            if (!$context) {
                return false;
            }
            if (in_array('email', fields::get_identity_fields($context, false), true)) {
                return true;
            }
            if (!has_capability('moodle/user:viewhiddendetails', $context) && self::is_hidden_user_field('email')) {
                return false;
            }
            $maildisplay = (int)$fields->maildisplay;
            if ($maildisplay === \core_user::MAILDISPLAY_EVERYONE) {
                return true;
            }
            if ($maildisplay === \core_user::MAILDISPLAY_COURSE_MEMBERS_ONLY && enrol_sharing_course((int)$userid, $USER)) {
                return true;
            }
            return has_capability('moodle/course:useremail', $context);
        };
    }

    /**
     * Can the current user see the user field of all users, as identity field in system context or with all details?
     *
     * @param string $name
     * @return bool
     */
    public static function is_identity_field_shown(string $name): bool {
        if (self::can_view_all_details()) {
            return true;
        }
        return in_array($name, fields::get_identity_fields(\core\context\system::instance(), false), true);
    }

    /**
     * Can the current user see all user details, for example usernames?
     *
     * @return bool
     */
    public static function can_view_all_details(): bool {
        return has_capability('moodle/user:viewalldetails', \core\context\system::instance());
    }

    /**
     * Is the user field hidden by the hiddenuserfields setting?
     *
     * @param string $name
     * @return bool
     */
    protected static function is_hidden_user_field(string $name): bool {
        global $CFG;
        return in_array($name, explode(',', (string)$CFG->hiddenuserfields), true);
    }

    #[\Override]
    public function get_filter_names(): array {
        $names = [
            'fullname', 'firstname', 'lastname', 'middlename', 'alternatename', 'firstnamephonetic', 'lastnamephonetic',
            'email', 'idnumber', 'id', 'institution', 'department', 'phone1', 'phone2', 'address', 'city', 'country',
            'username', 'auth', 'confirmed', 'suspended', 'lang', 'firstaccess', 'lastaccess', 'lastip',
            'timecreated', 'timemodified', 'allprofilefields',
        ];
        foreach (\core\di::get(profile_fields::class)->get_handlers() as $handler) {
            if (self::is_profile_field_filterable($handler)) {
                $names[] = 'profilefield:' . $handler->get_field()->shortname;
            }
        }
        return $names;
    }

    #[\Override]
    protected function define_filters(string $selector): array {
        $alias = $this->alias;
        $name = $selector;
        if ($name === 'allprofilefields') {
            return $this->define_all_profile_field_filters();
        }
        $filter = match ($name) {
            'fullname' => $this->define_fullname_filter(),
            'firstname', 'lastname', 'middlename', 'alternatename', 'firstnamephonetic', 'lastnamephonetic',
            'idnumber', 'institution', 'department', 'phone1', 'phone2', 'address', 'city', 'username',
            'lastip' => new filter\text($alias, $name, new lang_string($name), "$alias.$name"),
            'email' => new filter\email($alias, 'email', new lang_string('email'), "$alias.email"),
            'id' => (new filter\number($alias, 'id', new lang_string('userid', 'tool_mureport'), "$alias.id"))
                ->set_multisearch(),
            'country' => (new filter\picker($alias, 'country', new lang_string('country'), "$alias.country"))
                ->set_labels(fn(array $values): array => array_intersect_key(
                    get_string_manager()->get_list_of_countries(),
                    array_flip($values)
                )),
            'auth' => (new filter\checkboxes($alias, 'auth', new lang_string('authentication'), "$alias.auth"))
                ->set_options(fn() => self::get_auth_options())
                ->set_present_values_only(),
            'confirmed' => new filter\boolean($alias, 'confirmed', new lang_string('confirmed', 'admin'), "$alias.confirmed"),
            'suspended' => new filter\boolean($alias, 'suspended', new lang_string('suspended'), "$alias.suspended"),
            'lang' => (new filter\checkboxes($alias, 'lang', new lang_string('language'), "$alias.lang"))
                ->set_options(fn() => get_string_manager()->get_list_of_translations())
                ->set_present_values_only(),
            'firstaccess', 'lastaccess' => new filter\date($alias, $name, new lang_string($name), "$alias.$name"),
            'timecreated', 'timemodified' => new filter\date(
                $alias,
                $name,
                new lang_string($name, 'core_reportbuilder'),
                "$alias.$name"
            ),
            default => null,
        };
        if ($filter) {
            if (in_array($name, self::IDENTITY_ONLY_FIELDS, true) || $name === 'email') {
                $filter->set_allowed(fn() => self::is_identity_field_shown($name));
            } else if ($name === 'username') {
                $filter->set_allowed(fn() => self::can_view_all_details());
            }
            $account = ['id', 'username', 'auth', 'confirmed', 'suspended', 'lang', 'firstaccess', 'lastaccess', 'lastip',
                'timecreated', 'timemodified'];
            $category = in_array($name, $account, true) ? 'useraccount' : 'userperson';
            return [$filter->set_category(new lang_string($category, 'tool_mureport'))];
        }
        $filter = $this->define_profile_field_filter($name);
        return $filter ? [$filter] : [];
    }

    /**
     * Returns bulk actions of users, reports pick the ones they offer.
     *
     * @return bulk_action[] name => bulk action
     */
    public function get_bulk_actions(): array {
        $alias = $this->alias;
        $result = [];
        $statuses = [
            'suspend' => ['bulksuspendusers', 't/show', [user_util::class, 'is_suspendable']],
            'unsuspend' => ['bulkunsuspendusers', 't/hide', [user_util::class, 'is_unsuspendable']],
        ];
        foreach ($statuses as $name => [$string, $icon, $check]) {
            $url = new url("/admin/tool/mureport/action/user/bulk$name.php");
            $result[$name] = (new bulk_action($name, new lang_string($string, 'tool_mureport'), $alias, $url, $icon))
                ->add_field('id', "$alias.id")
                ->add_field('deleted', "$alias.deleted")
                ->add_field('mnethostid', "$alias.mnethostid")
                ->add_field('suspended', "$alias.suspended")
                ->add_field('confirmed', "$alias.confirmed")
                ->set_allowed(has_capability('moodle/user:update', \core\context\system::instance()))
                ->set_selectable(function (stdClass $fields, row $row) use ($alias, $check): bool {
                    $context = $row->get_context($alias);
                    return $check($fields) && $context && has_capability('moodle/user:update', $context);
                });
        }
        return $result;
    }

    /**
     * Returns ids of identity columns visible in context.
     *
     * @param \core\context $context
     * @return string[] column ids
     */
    public function get_identity_column_ids(\core\context $context): array {
        $columns = array_flip($this->get_column_names());
        $result = [];
        foreach (fields::get_identity_fields($context) as $field) {
            if (preg_match(fields::PROFILE_FIELD_REGEX, $field, $matches)) {
                $name = 'profilefield:' . $matches[1];
            } else {
                $name = $field;
            }
            if (isset($columns[$name])) {
                $result[] = $this->alias . ':' . $name;
            }
        }
        return $result;
    }

    #[\Override]
    public function get_helper_join(string $helperalias): sql {
        $prefix = preg_quote($this->alias, '/');
        if (preg_match("/^{$prefix}_pf(\d+)$/D", $helperalias, $matches)) {
            $fieldid = (int)$matches[1];
            return new sql(
                "LEFT JOIN {tool_mulib_profilefield} $helperalias
                        ON $helperalias.userid = {$this->alias}.id AND $helperalias.fieldid = :fieldid",
                ['fieldid' => $fieldid]
            );
        }
        if (preg_match("/^{$prefix}_pd(\d+)$/D", $helperalias, $matches)) {
            $fieldid = (int)$matches[1];
            return new sql(
                "LEFT JOIN {user_info_data} $helperalias
                        ON $helperalias.userid = {$this->alias}.id AND $helperalias.fieldid = :fieldid",
                ['fieldid' => $fieldid]
            );
        }
        return parent::get_helper_join($helperalias);
    }

    #[\Override]
    public function get_context_sql(): ?sql {
        $ctx = "{$this->alias}_ctx";
        return new sql(
            "(SELECT $ctx.id
                FROM {context} $ctx
               WHERE $ctx.contextlevel = :usercontextlevel AND $ctx.instanceid = {$this->alias}.id)",
            ['usercontextlevel' => CONTEXT_USER]
        );
    }

    #[\Override]
    public function get_context_for_key(int|string $key): ?\core\context {
        return \core\context\user::instance((int)$key, IGNORE_MISSING) ?: null;
    }

    /**
     * Define full name column.
     *
     * @return column
     */
    private function define_fullname_column(): column {
        $alias = $this->alias;
        $viewfullnames = has_capability('moodle/site:viewfullnames', \core\context\system::instance());
        $column = $this->create_column('fullname', new lang_string('fullname'), column::TYPE_TEXT)
            ->add_field('id', "$alias.id")
            ->add_sort('lastname', new lang_string('sortlastname', 'tool_mureport'), ["$alias.lastname", "$alias.firstname"])
            ->add_sort('firstname', new lang_string('sortfirstname', 'tool_mureport'), ["$alias.firstname", "$alias.lastname"])
            ->set_default_sort(self::get_default_user_sort());
        foreach (array_unique(array_merge(fields::get_name_fields(), fields::get_picture_fields())) as $field) {
            if ($field !== 'id') {
                $column->add_field($field, "$alias.$field");
            }
        }
        $text = fn(cell $cell): export_value => export_value::text(fullname($cell->get_fields(), $viewfullnames));
        $link = function (cell $cell) use ($viewfullnames): export_value {
            $fields = $cell->get_fields();
            return export_value::link(new url('/user/profile.php', ['id' => $fields->id]), fullname($fields, $viewfullnames));
        };
        $column
            ->add_formatter('fullname', function (cell $cell) use ($viewfullnames): string {
                $fields = $cell->get_fields();
                return clean_string(fullname($fields, $viewfullnames));
            }, $text, new lang_string('formatter_fullname', 'tool_mureport'))
            ->add_formatter('link', function (cell $cell) use ($viewfullnames): string {
                $fields = $cell->get_fields();
                $url = new url('/user/profile.php', ['id' => $fields->id]);
                return \html_writer::link($url, clean_string(fullname($fields, $viewfullnames)));
            }, $link, new lang_string('formatter_link', 'tool_mureport'))
            ->add_formatter('picturelink', function (cell $cell) use ($viewfullnames): string {
                $fields = $cell->get_fields();
                global $OUTPUT;
                $url = new url('/user/profile.php', ['id' => $fields->id]);
                $picture = $OUTPUT->user_picture($fields, ['link' => false, 'alttext' => false]);
                return \html_writer::link($url, $picture . clean_string(fullname($fields, $viewfullnames)));
            }, $link, new lang_string('formatter_picturelink', 'tool_mureport'))
            ->add_field('suspendedflag', "$alias.suspended")
            ->add_field('confirmedflag', "$alias.confirmed")
            ->add_formatter('picturelinkstatus', function (cell $cell) use ($column): string {
                $fields = $cell->get_fields();
                $html = $column->get_formatters()['picturelink']->display($cell);
                if ($fields->suspendedflag) {
                    $html .= ' <span class="badge text-bg-warning ms-1">' . get_string('suspended', 'auth') . '</span>';
                }
                if (!$fields->confirmedflag) {
                    $html .= ' <span class="badge text-bg-danger ms-1">' . get_string('confirmationpending', 'admin') . '</span>';
                }
                return $html;
            }, $link, new lang_string('formatter_picturelinkstatus', 'tool_mureport'))
            ->set_default_formatter('fullname');
        return $column;
    }

    /**
     * Define row actions.
     *
     * Suspending is checked in user context unlike Moodle core, individual accounts can be managed
     * by role assignments in user context, in line with multi-tenancy logic.
     *
     * @return column
     */
    private function define_actions_column(): column {
        $alias = $this->alias;
        $canupdate = has_capability('moodle/user:update', \core\context\system::instance());
        $column = $this->create_actions_column('actions', new lang_string('actions'));
        foreach (['id', 'deleted', 'confirmed', 'mnethostid', 'suspended'] as $field) {
            $column->add_field($field, "$alias.$field");
        }

        $column->add_action(new action('edit', new lang_string('edit'), 't/edit'))
            ->set_allowed($canupdate)
            ->set_available(fn(stdClass $fields): bool => is_siteadmin() || !is_siteadmin($fields->id))
            ->set_url(fn(stdClass $fields) => new url('/user/editadvanced.php', ['id' => $fields->id, 'course' => SITEID]));

        $statuses = [
            'suspend' => ['suspenduser', 't/show', [user_util::class, 'is_suspendable']],
            'unsuspend' => ['unsuspenduser', 't/hide', [user_util::class, 'is_unsuspendable']],
        ];
        foreach ($statuses as $name => [$string, $icon, $check]) {
            $column->add_action(new action($name, new lang_string($string, 'admin'), $icon))
                ->set_available(function (stdClass $fields, row $row) use ($alias, $check): bool {
                    $context = $row->get_context($alias);
                    return $check($fields) && $context && has_capability('moodle/user:update', $context);
                })
                ->set_url(fn(stdClass $fields) => new url("/admin/tool/mureport/action/user/$name.php", ['id' => $fields->id]))
                ->set_dialog('sm');
        }

        $column->add_action(new action('delete', new lang_string('delete'), 't/delete'))
            ->set_allowed(has_capability('moodle/user:delete', \context_system::instance()))
            ->set_available(function (stdClass $fields): bool {
                global $USER, $CFG;
                return $fields->id != $USER->id && $fields->mnethostid == $CFG->mnet_localhost_id && !is_siteadmin($fields->id);
            })
            ->set_url(fn(stdClass $fields) => new url('/admin/user.php', ['delete' => $fields->id, 'sesskey' => sesskey()]))
            ->set_destructive();

        return $column;
    }

    /**
     * All profile fields, placeholder in definition-only mode.
     *
     * @return column[]
     */
    private function define_all_profile_field_columns(): array {
        if ($this->is_definition_only()) {
            return [$this->create_placeholder_column('allprofilefields', new lang_string('allprofilefields', 'tool_mureport'))];
        }
        $columns = [];
        foreach ($this->get_column_names() as $name) {
            if (str_starts_with($name, 'profilefield:')) {
                $columns += $this->get_selector_columns($name);
            }
        }
        return $columns;
    }

    /**
     * Define profile field column, values hidden by Moodle profile field visibility are checked in each row.
     *
     * @param string $name profilefield:shortname
     * @return column|null
     */
    protected function define_profile_field_column(string $name): ?column {
        $handler = $this->get_profile_field_handler($name);
        if (!$handler) {
            return null;
        }
        $field = $handler->get_field();
        $fieldid = (int)$field->id;
        $column = $this->create_profile_field_column_definition($fieldid, $handler)
            ->set_available(fn() => $this->is_profile_field_ready($fieldid))
            ->set_allowed(fn() => self::is_profile_field_present($field))
            ->set_sort_allowed(fn() => self::is_profile_field_unrestricted($field));
        $visibility = $this->get_profile_field_visibility($field);
        if ($visibility) {
            $column->set_cell_visibility($visibility);
        }
        return $column;
    }

    /**
     * Create profile field column without access rules.
     *
     * @param int $fieldid
     * @param \tool_mulib\local\profilefield\base $handler
     * @return column
     */
    private function create_profile_field_column_definition(int $fieldid, \tool_mulib\local\profilefield\base $handler): column {
        $field = $handler->get_field();
        $name = 'profilefield:' . $field->shortname;
        $title = $handler->get_field_name();
        $cache = "{$this->alias}_pf{$fieldid}";
        $cachecolumn = $handler->get_cache_column();

        if ($field->datatype === 'text') {
            $data = "{$this->alias}_pd{$fieldid}";
            return $this->create_column($name, $title, column::TYPE_TEXT)
                ->add_field('value', new sql("COALESCE($data.data, :defaultdata)", ['defaultdata' => (string)$field->defaultdata]))
                ->add_helper_join($data)
                ->add_helper_join($cache)
                ->set_sortable(true, ["$cache.$cachecolumn"]);
        }
        if ($field->datatype === 'checkbox') {
            return $this->create_column($name, $title, column::TYPE_BOOLEAN)
                ->add_field('value', "$cache.$cachecolumn")
                ->add_helper_join($cache)
                ->set_sortable(true);
        }
        if ($field->datatype === 'datetime') {
            $column = $this->create_column($name, $title, column::TYPE_TIMESTAMP)
                ->add_field('value', "$cache.$cachecolumn")
                ->add_helper_join($cache)
                ->set_sortable(true);
            if (empty($field->param3)) {
                $column->set_default_formatter('date');
            }
            return $column;
        }
        $type = ($cachecolumn === 'intvalue') ? column::TYPE_INTEGER : column::TYPE_TEXT;
        return $this->create_column($name, $title, $type)
            ->add_field('value', "$cache.$cachecolumn")
            ->add_helper_join($cache)
            ->set_sortable(true);
    }

    /**
     * Define full name filter.
     *
     * @return filter
     */
    private function define_fullname_filter(): filter {
        $viewfullnames = has_capability('moodle/site:viewfullnames', \core\context\system::instance());
        [$fullnamesql, $fullnameparams] = fields::get_sql_fullname($this->alias, $viewfullnames);
        return new filter\text($this->alias, 'fullname', new lang_string('fullname'), new sql($fullnamesql, $fullnameparams));
    }

    /**
     * All profile field filters, placeholder in definition-only mode.
     *
     * @return filter[]
     */
    private function define_all_profile_field_filters(): array {
        if ($this->is_definition_only()) {
            return [$this->create_placeholder_filter('allprofilefields', new lang_string('allprofilefields', 'tool_mureport'))];
        }
        $filters = [];
        foreach ($this->get_filter_names() as $name) {
            if (str_starts_with($name, 'profilefield:')) {
                $filters += $this->get_selector_filters($name);
            }
        }
        return $filters;
    }

    /**
     * Define profile field filter, allowed only when values of all users are visible to the current user.
     *
     * @param string $name profilefield:shortname
     * @return filter|null
     */
    protected function define_profile_field_filter(string $name): ?filter {
        $handler = $this->get_profile_field_handler($name);
        if (!$handler || !self::is_profile_field_filterable($handler)) {
            return null;
        }
        $field = $handler->get_field();
        $fieldid = (int)$field->id;
        return $this->create_profile_field_filter($fieldid, $handler)
            ->set_category(new lang_string('profilefields', 'admin'))
            ->set_available(fn() => $this->is_profile_field_ready($fieldid))
            ->set_allowed(fn() => self::is_profile_field_unrestricted($field));
    }

    /**
     * Create profile field filter without access rules.
     *
     * @param int $fieldid
     * @param \tool_mulib\local\profilefield\base $handler
     * @return filter
     */
    private function create_profile_field_filter(int $fieldid, \tool_mulib\local\profilefield\base $handler): filter {
        $field = $handler->get_field();
        $name = 'profilefield:' . $field->shortname;
        $title = $handler->get_field_name();
        $cache = "{$this->alias}_pf{$fieldid}";
        $expression = "$cache." . $handler->get_cache_column();

        if ($field->datatype === 'menu') {
            $options = function () use ($field): array {
                $result = [];
                foreach (preg_split('/\R/', (string)$field->param1) as $option) {
                    $option = trim($option);
                    if ($option !== '') {
                        $option = \core_text::substr($option, 0, 255);
                        $result[$option] = format_string($option, true, ['context' => \core\context\system::instance()]);
                    }
                }
                return $result;
            };
            return (new filter\checkboxes($this->alias, $name, $title, $expression))
                ->set_options($options)
                ->add_helper_join($cache);
        }
        if ($field->datatype === 'checkbox') {
            return (new filter\boolean($this->alias, $name, $title, $expression))
                ->add_helper_join($cache);
        }
        if ($field->datatype === 'datetime') {
            return (new filter\date($this->alias, $name, $title, $expression))
                ->add_helper_join($cache);
        }
        return (new filter\text($this->alias, $name, $title, $expression))
            ->add_helper_join($cache);
    }

    /**
     * Returns name of the default sort of user names from site settings.
     *
     * @return string 'lastname' or 'firstname'
     */
    public static function get_default_user_sort(): string {
        return (get_config('tool_mureport', 'userorder') === 'firstname') ? 'firstname' : 'lastname';
    }

    /**
     * Returns authentication plugin options.
     *
     * @return array
     */
    public static function get_auth_options(): array {
        $result = [];
        foreach (array_keys(\core_component::get_plugin_list('auth')) as $auth) {
            $result[$auth] = \core\di::get(\core\authentication::class)->get_plugin($auth)->get_title();
        }
        \core_collator::asort($result);
        return $result;
    }

    /**
     * Is the profile field cached and ready?
     *
     * @param int $fieldid
     * @return bool
     */
    protected function is_profile_field_ready(int $fieldid): bool {
        if ($this->cachedprofilefields === null) {
            $this->cachedprofilefields = profilefield_cache::get_fields();
        }
        return !empty($this->cachedprofilefields[$fieldid]);
    }

    /**
     * Returns handler of profile field named in column or filter name "profilefield:shortname".
     *
     * @param string $name
     * @return \tool_mulib\local\profilefield\base|null
     */
    protected function get_profile_field_handler(string $name): ?\tool_mulib\local\profilefield\base {
        if (!str_starts_with($name, 'profilefield:')) {
            return null;
        }
        return \core\di::get(profile_fields::class)->get_handler_by_shortname(substr($name, strlen('profilefield:')));
    }

    /**
     * Does the profile field type support filtering?
     *
     * @param \tool_mulib\local\profilefield\base $handler
     * @return bool
     */
    protected static function is_profile_field_filterable(\tool_mulib\local\profilefield\base $handler): bool {
        $datatype = $handler->get_field()->datatype;
        return in_array($datatype, ['menu', 'checkbox', 'datetime'], true) || $handler->get_cache_column() === 'charvalue';
    }

    /**
     * Is the profile field shown in reports for the current user?
     *
     * Values of individual users are checked again in each row.
     *
     * @param stdClass $field user_info_field record
     * @return bool
     */
    public static function is_profile_field_present(stdClass $field): bool {
        global $CFG;
        require_once($CFG->dirroot . '/user/profile/lib.php');
        $syscontext = \core\context\system::instance();
        if ((string)$field->visible === PROFILE_VISIBLE_ALL) {
            return true;
        }
        if (has_capability('moodle/user:viewalldetails', $syscontext)) {
            return true;
        }
        if ((string)$field->visible === PROFILE_VISIBLE_TEACHERS) {
            return has_capability('moodle/site:viewuseridentity', $syscontext);
        }
        return false;
    }

    /**
     * Can the current user filter and sort by profile field values of all users?
     *
     * @param stdClass $field user_info_field record
     * @return bool
     */
    public static function is_profile_field_unrestricted(stdClass $field): bool {
        global $CFG;
        require_once($CFG->dirroot . '/user/profile/lib.php');
        if ((string)$field->visible === PROFILE_VISIBLE_ALL) {
            return true;
        }
        return has_capability('moodle/user:viewalldetails', \core\context\system::instance());
    }

    /**
     * Returns cell visibility check of restricted profile field, null when visible to everybody.
     *
     * Values are checked in the course context of course reports, in the user context otherwise.
     *
     * @param stdClass $field user_info_field record
     * @return \Closure|null
     */
    protected function get_profile_field_visibility(stdClass $field): ?\Closure {
        global $CFG;
        require_once($CFG->dirroot . '/user/profile/lib.php');
        if ((string)$field->visible === PROFILE_VISIBLE_ALL) {
            return null;
        }
        $profilefield = profile_get_user_field($field->datatype, (int)$field->id, 0, $field);
        $alias = $this->alias;
        return function (stdClass $fields, row $row) use ($profilefield, $alias): bool {
            $userid = $row->get_entity_key($alias);
            if ($userid === null) {
                return true;
            }
            $profilefield->set_userid((int)$userid);
            $context = $row->get_report_context()->get_course_context(false) ?: $row->get_context($alias);
            return $profilefield->is_visible($context);
        };
    }
}
