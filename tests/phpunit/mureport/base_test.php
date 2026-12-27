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
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\mureport;

use tool_mureport\mureport\base;
use tool_mureport\mureport\column;
use tool_mureport\mureport\join;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Report definition base tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(base::class)]
#[CoversClass(column::class)]
#[CoversClass(join::class)]
#[Group('MuTMS')]
final class base_test extends \advanced_testcase {
    public function test_validate_name(): void {
        base::validate_name('abc');
        base::validate_name('a1');
        base::validate_name('profilefield:Short_name-1', true);
        base::validate_name(str_repeat('a', 50));
        base::validate_name('profilefield:' . str_repeat('a', 100), true);
        foreach (['', 'Abc', '1a', 'a_b', 'a-b', 'a:b', 'á', str_repeat('a', 51)] as $name) {
            try {
                base::validate_name($name);
                $this->fail('Exception expected: ' . $name);
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
            }
        }
        foreach (['a:b:c', 'a:', ':b', 'A:b'] as $name) {
            try {
                base::validate_name($name, true);
                $this->fail('Exception expected: ' . $name);
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
            }
        }
    }

    public function test_validate_alias(): void {
        base::validate_alias('auser');
        base::validate_alias('learner');
        foreach (['user', 'order', 'group', 'rowid', 'a_b'] as $alias) {
            try {
                base::validate_alias($alias);
                $this->fail('Exception expected: ' . $alias);
            } catch (\core\exception\moodle_exception $ex) {
                $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
            }
        }
    }

    public function test_column(): void {
        $column = new column('auser', 'lastaccess', 'Last access', column::TYPE_TIMESTAMP);
        $this->assertSame('auser:lastaccess', $column->get_id());
        $this->assertSame(['auser'], $column->get_aliases());
        $this->assertFalse($column->is_sortable());
        $this->assertSame([], $column->get_sort_expressions());
        $this->assertSame(['datetime', 'date'], array_keys($column->get_formatters()));

        $column->add_field('lastaccess', 'auser.lastaccess');
        $column->set_sortable(true);
        $this->assertSame('auser.lastaccess', $column->get_sort_expressions()[0]->sql);
        $this->assertSame(['value' => 'Last access'], $column->get_sorts());
        $this->assertSame('value', $column->get_default_sort());

        $column->add_sort('created', 'Created', ['auser.timecreated', 'auser.id']);
        $this->assertSame('value', $column->get_default_sort());
        $this->assertSame('value', $column->resolve_sort('unknown'));
        $this->assertSame('created', $column->resolve_sort('created'));
        $this->assertSame(['auser.timecreated', 'auser.id'], array_map(fn($e) => $e->sql, $column->get_sort_expressions('created')));
        $column->set_default_sort('created');
        $this->assertSame('created', $column->resolve_sort(null));
        $column->set_sortable(false);
        $this->assertFalse($column->is_sortable());
        $this->assertNull($column->resolve_sort('created'));
        $column->set_sortable(true);
        $this->assertInstanceOf(\tool_mureport\mureport\formatter\timestamp::class, $column->get_formatter());

        $column->add_formatter('ago', fn(\tool_mureport\mureport\cell $cell) => 'x' . $cell->get_value());
        $column->set_default_formatter('ago');
        $row = new \tool_mureport\mureport\row(\tool_mureport\mureport\system_report\test_fixture_users::make_instance(), '1', [], []);
        $cell = new \tool_mureport\mureport\cell($row, $column, (object)['lastaccess' => 10], 10);
        $this->assertSame('x10', $column->get_formatter()->display($cell));

        try {
            $column->add_field('lastaccess', 'auser.lastaccess');
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
        try {
            $column->set_default_formatter('unknown');
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
        try {
            new column('auser', 'x', 'X', 'unknown');
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\coding_exception::class, $ex);
        }
    }

    public function test_column_actions(): void {
        $column = new column('auser', 'actions', 'Actions', column::TYPE_ACTIONS);
        $column->add_action(new \tool_mureport\mureport\action('edit', 'Edit'));
        $column->add_action(new \tool_mureport\mureport\action('delete', 'Delete'))->set_allowed(false);
        $this->assertSame(['edit'], array_keys($column->get_actions()));

        $column->remove_actions(['edit']);
        $this->assertSame([], array_keys($column->get_actions()));
        try {
            $column->add_action(new \tool_mureport\mureport\action('delete', 'Remove'));
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $ex) {
            $this->assertStringContainsString('Duplicate action: delete', $ex->getMessage());
        }

        $this->assertSame($column, $column->remove_all_actions());
        $column->add_action(new \tool_mureport\mureport\action('delete', 'Remove'));
        $this->assertSame(['delete'], array_keys($column->get_actions()));
    }

    public function test_join(): void {
        $join = new join('auser', 'tenant.id = auser.tenantid');
        $this->assertSame('auser', $join->parentalias);
        $this->assertSame('tenant.id = auser.tenantid', $join->on->sql);
        $this->assertFalse($join->inner);
        $this->assertTrue((new join('auser', 'tenant.id = auser.tenantid', true))->inner);
    }

    public function test_row_template(): void {
        global $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->set_url('/');
        require_once(__DIR__ . '/../fixtures/row_template_report.php');
        require_once(__DIR__ . '/../fixtures/row_template_actions_report.php');
        require_once(__DIR__ . '/../fixtures/row_template_bulk_report.php');

        $user = $this->getDataGenerator()->create_user(['firstname' => 'Row', 'lastname' => 'Tester', 'email' => 'aaa@example.com']);
        $report = \tool_mureport\phpunit\fixtures\row_template_report::make_instance();
        $report->require_access();
        $structure = $report->export_structure();
        $this->assertTrue($structure['rowtemplate']);
        // Columns keep their headers and sorting.
        $this->assertSame(['learner:fullname', 'learner:email'], array_column($structure['columns'], 'id'));

        $rows = array_column($report->get_query()->get_page(\tool_mureport\mureport\request::from_array([]))->export_rows(), null, 'key');
        $row = $rows[(string)$user->id];
        // The template gets the row and the formatted cells, the cells are still exported.
        $this->assertStringContainsString('ROW ' . $user->id . ': ', $row['html']);
        $this->assertStringContainsString('aaa@example.com', $row['html']);
        $this->assertStringContainsString('aaa@example.com', $row['cells']['learner:email']);

        // Reports without row templates have no row HTML.
        require_once(__DIR__ . '/../fixtures/test_report.php');
        $other = \tool_mureport\phpunit\fixtures\test_report::make_instance(userid: 2);
        $this->assertFalse($other->export_structure()['rowtemplate']);

        // Row templates render their own menus.
        foreach (['row_template_actions_report', 'row_template_bulk_report'] as $class) {
            $class = '\\tool_mureport\\phpunit\\fixtures\\' . $class;
            try {
                $class::make_instance()->export_structure();
                $this->fail('Exception expected: ' . $class);
            } catch (\core\exception\coding_exception $e) {
                $this->assertStringContainsString('row templates', $e->getMessage());
            }
        }
    }

    public function test_export_structure_repeated_entities(): void {
        $this->resetAfterTest();

        require_once(__DIR__ . '/../fixtures/test_report.php');
        $report = \tool_mureport\phpunit\fixtures\test_report::make_instance(userid: 2);
        $structure = $report->export_structure();

        $this->assertSame(['Learner: Full name', 'Email address', 'Allocated by: Full name'], array_column($structure['columns'], 'title'));
        $titles = array_values($report->get_column_titles());
        $this->assertSame(['Learner: Full name', 'Email address', 'Allocated by: Full name'], $titles);
        $filters = array_column($structure['filters'], null, 'id');
        $this->assertSame('Learner: Full name', $filters['learner:fullname']['title']);
        $this->assertSame('Suspended', $filters['learner:suspended']['title']);
        $this->assertSame('Allocated by: Full name', $filters['allocator:fullname']['title']);
        $this->assertSame('City/town', $filters['allocator:city']['title']);
        $this->assertSame('Learner · Person', $filters['learner:fullname']['group']);
        $this->assertSame('Learner · Account', $filters['learner:suspended']['group']);
        $this->assertSame('Allocated by · Person', $filters['allocator:city']['group']);

        $user = new \tool_mureport\mureport\entity\user('auser');
        $this->assertSame('User', $user->get_title());
        $this->assertSame('Learner', $user->set_title('Learner')->get_title());
    }

    public function test_disallowed_columns_and_filters(): void {
        $this->resetAfterTest();

        require_once(__DIR__ . '/../fixtures/presence_report.php');
        $report = \tool_mureport\phpunit\fixtures\presence_report::make_instance();
        $this->assertSame(['auser:fullname', 'auser:username'], array_keys($report->get_columns()));
        $this->assertSame(['auser:suspended', 'auser:fullname'], array_keys($report->get_filters()));
        $this->assertSame(['auser:suspended' => ['value' => 0]], $report->get_preset_filters());
        $this->assertSame([['column' => 'auser:fullname', 'sort' => 'lastname', 'direction' => 'asc']], $report->get_default_sorting());
        $this->assertSame(['auser:fullname'], array_keys($report->get_multisearch_filters()));
    }

    public function test_capability_restriction(): void {
        global $DB, $PAGE;
        $this->resetAfterTest();

        require_once(__DIR__ . '/../fixtures/capability_report.php');
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $viewer = $this->getDataGenerator()->create_user();
        $managerroleid = (int)$DB->get_field('role', 'id', ['shortname' => 'manager']);
        $keys = function (): array {
            $report = \tool_mureport\phpunit\fixtures\capability_report::make_instance();
            $rows = $report->get_query()->get_page(new \tool_mureport\mureport\request([]))->rows;
            return array_map('intval', array_keys($rows));
        };

        $this->setUser($viewer);
        $this->assertSame([], $keys());
        $report = \tool_mureport\phpunit\fixtures\capability_report::make_instance();
        $this->assertTrue($report->is_always_empty());
        $this->assertSame('Nothing to display', $report->get_always_empty_message());
        $html = $PAGE->get_renderer('core')->render(new \tool_mureport\output\report_full($report));
        $this->assertStringContainsString('tool_mureport-empty', $html);
        $this->assertStringNotContainsString('initReport', $html);

        role_assign($managerroleid, $viewer->id, \context_user::instance($user2->id)->id);
        $this->assertSame([(int)$user2->id], $keys());
        $report = \tool_mureport\phpunit\fixtures\capability_report::make_instance();
        $this->assertFalse($report->is_always_empty());

        role_assign($managerroleid, $viewer->id, \context_system::instance()->id);
        $this->assertCount(5, $keys());

        $this->setAdminUser();
        $this->assertCount(5, $keys());
    }

    public function test_constraint_restrictions(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        require_once(__DIR__ . '/../fixtures/constraint_report.php');
        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $syscontext = \context_system::instance();
        $usercontext1 = \context_user::instance($user1->id);
        $category = $this->getDataGenerator()->create_category();
        $categorycontext = \context_coursecat::instance($category->id);
        $keys = function (?int $userid, ?int $contextid, bool $subcontexts = true): array {
            $report = \tool_mureport\phpunit\fixtures\constraint_report::make_instance($userid, $contextid, $subcontexts);
            $rows = $report->get_query()->get_page(new \tool_mureport\mureport\request([]))->rows;
            return array_map('intval', array_keys($rows));
        };

        $this->assertSame([(int)$user1->id], $keys($user1->id, $syscontext->id));
        $this->assertSame([], $keys($user1->id, $syscontext->id, false));
        $this->assertSame([(int)$user1->id], $keys($user1->id, $usercontext1->id, false));
        $this->assertSame([], $keys($user2->id, $usercontext1->id));
        $this->assertSame([], $keys($user1->id, $categorycontext->id));
        $this->assertSame([], $keys($user1->id, null));
        $this->assertSame([], $keys($user1->id, -1));
        $this->assertSame([], $keys(null, $syscontext->id));
        $this->assertTrue(\tool_mureport\phpunit\fixtures\constraint_report::make_instance($user1->id, -1)->is_always_empty());
        $this->assertTrue(\tool_mureport\phpunit\fixtures\constraint_report::make_instance(null, $syscontext->id)->is_always_empty());
        $report = \tool_mureport\phpunit\fixtures\constraint_report::make_instance($user2->id, $usercontext1->id);
        $this->assertFalse($report->is_always_empty());
        $report = \tool_mureport\phpunit\fixtures\constraint_report::make_instance(0, $syscontext->id);
        $this->assertTrue($report->is_always_empty());
        $this->assertSame('No user selected', $report->get_always_empty_message());

        $report = \tool_mureport\phpunit\fixtures\constraint_report::make_instance($user1->id, -1);
        $this->assertSame($user1->username, $report->get_constraint_record('user', 'userid')->username);
        $this->assertNull($report->get_constraint_record('user', 'contextid'));
        $this->assertNull($report->get_constraint_context());
        $DB->delete_records('user', ['id' => $user1->id]);
        $this->assertSame($user1->username, $report->get_constraint_record('user', 'userid')->username);
        $report = \tool_mureport\phpunit\fixtures\constraint_report::make_instance($user1->id, $syscontext->id);
        $this->assertNull($report->get_constraint_record('user', 'userid'));
        $this->assertSame($syscontext->id, $report->get_constraint_context()->id);
    }

    public function test_make_definition(): void {
        $this->resetAfterTest();

        require_once(__DIR__ . '/../fixtures/test_report.php');
        $report = \tool_mureport\phpunit\fixtures\test_report::make_definition();
        $this->assertTrue($report->is_definition_only());
        $this->assertFalse(\tool_mureport\phpunit\fixtures\test_report::make_instance(userid: 2)->is_definition_only());
        $this->assertSame(['learner', 'allocator', 'manual'], $report->get_entity_aliases());
        $this->assertSame(
            ['learner:fullname', 'learner:email', 'allocator:fullname'],
            array_column($report->get_default_column_selectors(), 'selector')
        );
        $this->assertSame(
            ['learner:fullname', 'learner:suspended', 'allocator:fullname', 'allocator:city'],
            array_column($report->get_default_filter_selectors(), 'selector')
        );
        $columns = $report->get_selector_columns('manual:username');
        $this->assertSame(['manual:username'], array_keys($columns));
        $this->assertSame($columns, $report->get_selector_columns('manual:username'));
        $this->assertSame(['allocator:city'], array_keys($report->get_selector_filters('allocator:city')));
        $this->assertSame([], $report->get_selector_columns('learner:unknown'));
        $this->assertSame([], $report->get_selector_columns('unknown:fullname'));
        $this->assertSame([], $report->get_selector_filters('fullname'));

        foreach (['get_constraints', 'get_columns', 'get_filters', 'get_query', 'require_access', 'can_view'] as $method) {
            try {
                $report->$method();
                $this->fail('Exception expected: ' . $method);
            } catch (\core\exception\coding_exception $e) {
                $this->assertStringContainsString('definition', $e->getMessage());
            }
        }
    }

    public function test_selector_flags(): void {
        $this->resetAfterTest();

        require_once(__DIR__ . '/../fixtures/presence_report.php');
        $report = \tool_mureport\phpunit\fixtures\presence_report::make_definition();
        $this->assertSame([
            ['selector' => 'auser:fullname', 'checkcolumn' => true, 'checkcell' => true, 'showtitle' => false],
            ['selector' => 'auser:email', 'checkcolumn' => true, 'checkcell' => true, 'showtitle' => false],
            ['selector' => 'auser:username', 'checkcolumn' => false, 'checkcell' => true, 'showtitle' => false],
            ['selector' => 'auser:unknown', 'checkcolumn' => true, 'checkcell' => true, 'showtitle' => false],
        ], $report->get_default_column_selectors());
    }
}
