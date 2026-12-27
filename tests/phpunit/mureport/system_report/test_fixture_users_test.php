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

namespace tool_mureport\phpunit\mureport\system_report;

use tool_mureport\mureport\system_report\test_fixture_users;
use tool_mureport\mureport\request;
use tool_mulib\local\profilefield_cache;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Site users report tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(test_fixture_users::class)]
#[CoversClass(\tool_mureport\mureport\entity\user::class)]
#[CoversClass(\tool_mureport\mureport\query::class)]
#[CoversClass(\tool_mureport\mureport\result::class)]
#[Group('MuTMS')]
final class test_fixture_users_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Returns row keys of report page.
     *
     * @param request $request
     * @return string[]
     */
    private function get_keys(request $request): array {
        $report = test_fixture_users::make_instance();
        $report->require_access();
        $result = $report->get_query()->get_page($request);
        return array_map('strval', array_keys($result->rows));
    }

    /**
     * Returns names of available actions in result rows.
     *
     * @param \tool_mureport\mureport\system_report $report
     * @param \tool_mureport\mureport\result $result
     * @return array row key => action names
     */
    private function get_available_actions(\tool_mureport\mureport\system_report $report, \tool_mureport\mureport\result $result): array {
        $actions = [];
        foreach ($result->rows as $key => $row) {
            $actions[$key] = [];
            foreach ($report->get_column('auser:actions')->get_actions() as $name => $action) {
                if ($action->is_available($row->get_fields('auser:actions'), $row)) {
                    $actions[$key][] = $name;
                }
            }
        }
        return $actions;
    }

    public function test_bulk_actions(): void {
        global $USER;
        $generator = $this->getDataGenerator();
        $active = $generator->create_user(['firstname' => 'Active']);
        $suspended = $generator->create_user(['firstname' => 'Suspended', 'suspended' => 1]);
        $unconfirmed = $generator->create_user(['firstname' => 'Unconfirmed', 'confirmed' => 0]);
        $this->setAdminUser();

        $report = test_fixture_users::make_instance();
        $report->require_access();
        $this->assertSame(['suspend', 'unsuspend'], array_keys($report->get_bulk_actions()));
        $structure = $report->export_structure();
        $this->assertSame(['suspend', 'unsuspend'], array_column($structure['bulkactions'], 'name'));
        $url = 'https://www.example.com/moodle/admin/tool/mureport/action/user/bulksuspend.php';
        $this->assertSame($url, $structure['bulkactions'][0]['url']);
        $this->assertSame('ids', $structure['bulkactions'][0]['parameter']);
        $this->assertSame('xl', $structure['bulkactions'][0]['dialog']);
        $this->assertSame(100, $structure['maxselected']);

        $rows = $report->get_query()->get_page(new request([], null, 0, 100))->export_rows();
        $this->assertNull($rows[0]['bulk']);

        $result = $report->get_query()->get_page(new request([], null, 0, 100, '', 'suspend'));
        $bulk = array_combine(array_keys($result->rows), array_column($result->export_rows(), 'bulk'));
        $this->assertSame(['id' => (string)$active->id, 'selectable' => true], $bulk[$active->id]);
        $this->assertSame(['id' => (string)$suspended->id, 'selectable' => false], $bulk[$suspended->id]);
        $this->assertSame(['id' => (string)$USER->id, 'selectable' => false], $bulk[$USER->id]);
        $this->assertFalse($bulk[$unconfirmed->id]['selectable']);

        $result = $report->get_query()->get_page(new request([], null, 0, 100, '', 'unsuspend'));
        $bulk = array_combine(array_keys($result->rows), array_column($result->export_rows(), 'bulk'));
        $this->assertFalse($bulk[$active->id]['selectable']);
        $this->assertTrue($bulk[$suspended->id]['selectable']);

        $result = $report->get_query()->get_page(new request([], null, 0, 100, '', 'unknown'));
        $this->assertNull($result->export_rows()[0]['bulk']);
    }

    public function test_access(): void {
        $user = $this->getDataGenerator()->create_user();
        $manager = $this->getDataGenerator()->create_user();
        $deleter = $this->getDataGenerator()->create_user();
        $syscontext = \context_system::instance();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $manager->id, $syscontext);
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:delete', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $deleter->id, $syscontext);

        $this->setAdminUser();
        $this->assertTrue(test_fixture_users::make_instance()->can_view());
        test_fixture_users::make_instance()->require_access();

        $this->setUser($manager);
        $this->assertTrue(test_fixture_users::make_instance()->can_view());

        $this->setUser($deleter);
        $this->assertTrue(test_fixture_users::make_instance()->can_view());

        $this->setUser($user);
        $this->assertFalse(test_fixture_users::make_instance()->can_view());
        try {
            test_fixture_users::make_instance()->require_access();
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $ex) {
            $this->assertInstanceOf(\core\exception\required_capability_exception::class, $ex);
        }

        $this->setGuestUser();
        $this->assertFalse(test_fixture_users::make_instance()->can_view());

        $this->setUser(null);
        $this->assertFalse(test_fixture_users::make_instance()->can_view());

        $this->setAdminUser();
        $this->assertTrue(test_fixture_users::is_available());
    }

    public function test_restrictions_count_paging(): void {
        global $USER;
        $this->setAdminUser();

        $users = [];
        for ($i = 1; $i <= 25; $i++) {
            $users[$i] = $this->getDataGenerator()->create_user(['firstname' => 'First', 'lastname' => sprintf('Last%02d', $i)]);
        }
        delete_user($users[25]);

        $report = test_fixture_users::make_instance();

        $report->require_access();
        $query = $report->get_query();

        $this->assertSame(25, $query->get_count(new request()));

        $result = $query->get_page(new request([], null, 0, 10));
        $this->assertSame(25, $result->count);
        $this->assertSame(0, $result->page);
        $this->assertSame(10, $result->pagesize);
        $this->assertCount(10, $result->rows);
        $this->assertSame((string)$users[1]->id, (string)array_key_first($result->rows));

        $result = $query->get_page(new request([], null, 2, 10));
        $this->assertSame(2, $result->page);
        $this->assertCount(5, $result->rows);

        $result = $query->get_page(new request([], null, 7, 10));
        $this->assertSame(2, $result->page);
        $this->assertCount(5, $result->rows);

        $result = $query->get_page(new request([], null, 0, 13));
        $this->assertSame(20, $result->pagesize);

        $result = $query->get_page(new request(['auser:lastname' => ['value' => 'nothing']], null, 3, 10));
        $this->assertSame(0, $result->count);
        $this->assertSame(0, $result->page);
        $this->assertSame([], $result->rows);
    }

    public function test_sorting(): void {
        $this->setAdminUser();

        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Bob', 'lastname' => 'Brown', 'city' => 'Prague', 'lastaccess' => 0]);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Alice', 'lastname' => 'Brown', 'city' => 'Brno', 'lastaccess' => 100]);
        $user3 = $this->getDataGenerator()->create_user(['firstname' => 'Alice', 'lastname' => 'Adams', 'city' => 'Prague', 'lastaccess' => 200]);
        $user4 = $this->getDataGenerator()->create_user(['firstname' => 'Alice', 'lastname' => 'Adams', 'city' => 'Brno', 'lastaccess' => 200]);
        $filters = ['auser:email' => ['value' => 'example.com'], 'auser:username' => ['value' => 'username']];

        $this->assertSame([$user3->id, $user4->id, $user2->id, $user1->id], $this->get_keys(new request($filters)));

        $sorting = [['column' => 'auser:fullname', 'direction' => 'desc']];
        $this->assertSame([$user1->id, $user2->id, $user3->id, $user4->id], $this->get_keys(new request($filters, $sorting)));

        $sorting = [['column' => 'auser:lastaccess', 'direction' => 'desc'], ['column' => 'auser:fullname', 'direction' => 'asc']];
        $this->assertSame([$user3->id, $user4->id, $user2->id, $user1->id], $this->get_keys(new request($filters, $sorting)));

        $sorting = [['column' => 'auser:unknown', 'direction' => 'desc'], ['column' => 'auser:lastaccess', 'direction' => 'asc']];
        $this->assertSame([$user1->id, $user2->id, $user3->id, $user4->id], $this->get_keys(new request($filters, $sorting)));

        $sorting = [];
        $this->assertSame([$user1->id, $user2->id, $user3->id, $user4->id], $this->get_keys(new request($filters, $sorting)));
    }

    public function test_fullname_sorting(): void {
        $this->setAdminUser();

        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Adam', 'lastname' => 'Zeman']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Zdeněk', 'lastname' => 'Novák']);
        $user3 = $this->getDataGenerator()->create_user(['firstname' => 'Adam', 'lastname' => 'Novák']);
        $filters = ['auser:email' => ['value' => 'example.com'], 'auser:username' => ['value' => 'username']];
        $lastname = [$user3->id, $user2->id, $user1->id];
        $firstname = [$user3->id, $user1->id, $user2->id];

        $this->assertSame($lastname, $this->get_keys(new request($filters)));
        $sorting = [['column' => 'auser:fullname', 'direction' => 'asc']];
        $this->assertSame($lastname, $this->get_keys(new request($filters, $sorting)));
        $sorting = [['column' => 'auser:fullname', 'sort' => 'firstname', 'direction' => 'asc']];
        $this->assertSame($firstname, $this->get_keys(new request($filters, $sorting)));
        $sorting = [['column' => 'auser:fullname', 'sort' => 'unknown', 'direction' => 'asc']];
        $this->assertSame($lastname, $this->get_keys(new request($filters, $sorting)));
        $sorting = [['column' => 'auser:fullname', 'sort' => 'lastname', 'direction' => 'desc']];
        $this->assertSame(array_reverse($lastname), $this->get_keys(new request($filters, $sorting)));

        $report = test_fixture_users::make_instance();

        $report->require_access();
        $this->assertSame(
            [['column' => 'auser:fullname', 'sort' => 'lastname', 'direction' => 'asc']],
            $report->get_query()->get_sorting(request::from_array(['sorting' => [['column' => 'auser:fullname', 'sort' => 'x']]]))
        );

        set_config('userorder', 'firstname', 'tool_mureport');
        $this->assertSame($firstname, $this->get_keys(new request($filters)));
        $sorting = [['column' => 'auser:fullname', 'direction' => 'asc']];
        $this->assertSame($firstname, $this->get_keys(new request($filters, $sorting)));
        $sorting = [['column' => 'auser:fullname', 'sort' => 'lastname', 'direction' => 'asc']];
        $this->assertSame($lastname, $this->get_keys(new request($filters, $sorting)));
    }

    public function test_filters(): void {
        $this->setAdminUser();
        $this->setTimezone('Europe/Prague');

        $user1 = $this->getDataGenerator()->create_user([
            'firstname' => 'Petr', 'lastname' => 'Novak', 'username' => 'pnovak', 'idnumber' => 'ID1',
            'email' => 'petr@example.com', 'department' => 'Sales', 'institution' => 'ACME', 'city' => 'Prague',
            'country' => 'CZ', 'confirmed' => 1, 'suspended' => 0, 'auth' => 'manual', 'lastip' => '10.0.0.1',
            'lastaccess' => make_timestamp(2026, 3, 15, 12),
        ]);
        $user2 = $this->getDataGenerator()->create_user([
            'firstname' => 'Jana', 'lastname' => 'Svobodova', 'username' => 'jsvobodova', 'idnumber' => 'ID2',
            'email' => 'jana@example.org', 'department' => 'Support', 'institution' => 'Other', 'city' => 'Brno',
            'country' => 'SK', 'confirmed' => 0, 'suspended' => 1, 'auth' => 'nologin', 'lastip' => '10.0.0.2',
            'lastaccess' => make_timestamp(2026, 3, 16, 0, 30),
        ]);
        $user3 = $this->getDataGenerator()->create_user([
            'firstname' => 'Karel', 'lastname' => 'Novotny', 'username' => 'knovotny', 'idnumber' => 'ID3',
            'email' => 'karel@example.com', 'department' => 'Sales', 'institution' => 'ACME', 'city' => 'Prague',
            'country' => 'CZ', 'confirmed' => 1, 'suspended' => 0, 'auth' => 'manual', 'lastip' => '10.0.0.3',
            'lastaccess' => 0,
        ]);
        $restrict = ['auser:username' => ['value' => 'o']];

        $tests = [
            [['auser:fullname' => ['value' => 'petr nov']], [$user1]],
            [['auser:firstname' => ['value' => 'JANA']], [$user2]],
            [['auser:lastname' => ['value' => 'nov']], [$user1, $user3]],
            [['auser:username' => ['value' => 'svob']], [$user2]],
            [['auser:idnumber' => ['value' => 'id3']], [$user3]],
            [['auser:email' => ['value' => '@example.org']], [$user2]],
            [['auser:department' => ['value' => 'sales']], [$user1, $user3]],
            [['auser:institution' => ['value' => 'other']], [$user2]],
            [['auser:city' => ['value' => 'brno']], [$user2]],
            [['auser:lastip' => ['value' => '10.0.0.3']], [$user3]],
            [['auser:country' => ['values' => ['SK']]], [$user2]],
            [['auser:country' => ['values' => ['XX']]], []],
            [['auser:country' => ['value' => 'SK']], [$user2]],
            [['auser:auth' => ['values' => ['nologin']]], [$user2]],
            [['auser:auth' => ['values' => ['nologin', 'manual']]], [$user1, $user3, $user2]],
            [['auser:auth' => ['values' => []]], [$user1, $user3, $user2]],
            [['auser:auth' => ['values' => ['xyz']]], []],
            [['auser:confirmed' => ['value' => 0]], [$user2]],
            [['auser:confirmed' => ['value' => '1']], [$user1, $user3]],
            [['auser:suspended' => ['value' => true]], [$user2]],
            [['auser:suspended' => ['value' => 'x']], [$user1, $user3, $user2]],
            [['auser:lastaccess' => ['from' => make_timestamp(2026, 3, 15), 'to' => make_timestamp(2026, 3, 15, 23, 59)]], [$user1]],
            [['auser:lastaccess' => ['from' => make_timestamp(2026, 3, 16)]], [$user2]],
            [['auser:lastaccess' => ['to' => make_timestamp(2026, 3, 16, 23, 59)]], [$user1, $user2]],
            [['auser:lastaccess' => ['from' => make_timestamp(2026, 3, 17), 'to' => make_timestamp(2026, 3, 15)]], []],
            [['auser:lastaccess' => ['from' => '2026-03-01']], [$user1, $user3, $user2]],
            [['auser:fullname' => ['value' => 'nov'], 'auser:city' => ['value' => 'prague'], 'auser:idnumber' => ['value' => '1']], [$user1]],
            [['auser:unknown' => ['value' => 'x']], [$user1, $user3, $user2]],
        ];
        foreach ($tests as $i => [$filters, $expected]) {
            $expected = array_map(fn($user) => $user->id, $expected);
            $this->assertSame($expected, $this->get_keys(new request($filters + $restrict)), "Test $i");
        }
    }

    public function test_profile_fields(): void {
        $this->setAdminUser();
        $this->setTimezone('Europe/Prague');
        $generator = $this->getDataGenerator();

        $text = $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'dept', 'name' => 'Dept', 'defaultdata' => 'None', 'visible' => 2]);
        $menu = $generator->create_custom_profile_field(['datatype' => 'menu', 'shortname' => 'level', 'name' => 'Level', 'param1' => "Junior\nSenior", 'defaultdata' => 'Junior', 'visible' => 2]);
        $checkbox = $generator->create_custom_profile_field(['datatype' => 'checkbox', 'shortname' => 'vip', 'name' => 'VIP', 'defaultdata' => 0, 'visible' => 2]);
        $datetime = $generator->create_custom_profile_field(['datatype' => 'datetime', 'shortname' => 'hired', 'name' => 'Hired', 'param1' => 2000, 'param2' => 2050, 'visible' => 2]);
        $hidden = $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'secret', 'name' => 'Secret', 'visible' => 0]);
        $uncached = $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'uncached', 'name' => 'Uncached', 'visible' => 2]);

        $user1 = $generator->create_user(['firstname' => 'Adam', 'profile_field_dept' => 'Sales department', 'profile_field_level' => 'Senior',
            'profile_field_vip' => 1, 'profile_field_hired' => make_timestamp(2020, 5, 1), 'profile_field_secret' => 'x1']);
        $user2 = $generator->create_user(['firstname' => 'Bob', 'profile_field_dept' => 'Support', 'profile_field_secret' => 'x2']);

        profilefield_cache::add_supported_fields();
        profilefield_cache::remove_field($uncached->id);
        profilefield_cache::populate_pending_fields(new \null_progress_trace());

        $report = test_fixture_users::make_instance();

        $report->require_access();
        $report = $report;
        $filters = $report->get_filters();
        $this->assertArrayHasKey('auser:profilefield:dept', $filters);
        $this->assertArrayHasKey('auser:profilefield:level', $filters);
        $this->assertArrayHasKey('auser:profilefield:vip', $filters);
        $this->assertArrayHasKey('auser:profilefield:hired', $filters);
        $this->assertArrayHasKey('auser:profilefield:secret', $filters);
        $this->assertArrayNotHasKey('auser:profilefield:uncached', $filters);
        $entity = test_fixture_users::make_instance()->get_entity('auser');
        $this->assertContains('profilefield:uncached', $entity->get_column_names());
        $this->assertFalse($entity->get_column('profilefield:uncached')->is_available());
        $this->assertTrue($entity->get_column('profilefield:dept')->is_available());

        $restrict = ['auser:username' => ['value' => 'username']];
        $tests = [
            [['auser:profilefield:dept' => ['value' => 'SALES']], [$user1]],
            [['auser:profilefield:dept' => ['value' => 'none']], []],
            [['auser:profilefield:level' => ['values' => ['Junior']]], [$user2]],
            [['auser:profilefield:level' => ['values' => ['Senior']]], [$user1]],
            [['auser:profilefield:level' => ['values' => ['Senior', 'Junior']]], [$user1, $user2]],
            [['auser:profilefield:vip' => ['value' => 1]], [$user1]],
            [['auser:profilefield:vip' => ['value' => 0]], [$user2]],
            [['auser:profilefield:hired' => ['from' => make_timestamp(2020, 5, 1), 'to' => make_timestamp(2020, 5, 1, 23, 59)]], [$user1]],
            [['auser:profilefield:secret' => ['value' => 'x1']], [$user1]],
        ];
        foreach ($tests as $i => [$filters, $expected]) {
            $expected = array_map(fn($user) => $user->id, $expected);
            $this->assertSame($expected, $this->get_keys(new request($filters + $restrict)), "Test $i");
        }
        $this->assertSame([$user2->id], $this->get_keys(new request(['auser:profilefield:dept' => ['value' => 'support'], 'auser:profilefield:level' => ['values' => ['Junior']]])));

        $viewer = $generator->create_user();
        $roleid = $generator->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $viewer->id, \context_system::instance());
        $this->setUser($viewer);
        $filters = test_fixture_users::make_instance()->get_filters();
        $this->assertArrayHasKey('auser:profilefield:dept', $filters);
        $this->assertArrayNotHasKey('auser:profilefield:secret', $filters);
    }

    public function test_columns_and_export(): void {
        global $PAGE, $CFG;
        $this->setAdminUser();
        $PAGE->set_context(\context_system::instance());
        $CFG->showuseridentity = 'email,profile_field_dept';

        $generator = $this->getDataGenerator();
        $text = $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'dept', 'name' => 'Dept', 'defaultdata' => 'None', 'visible' => 2]);
        $user1 = $generator->create_user(['firstname' => 'Adam', 'lastname' => 'Smith', 'email' => 'adam@example.com',
            'profile_field_dept' => 'Sales <b>department</b>', 'suspended' => 1, 'lastaccess' => 0]);
        $user2 = $generator->create_user(['firstname' => 'Bob', 'lastname' => 'Smith', 'email' => 'bob@example.com',
            'confirmed' => 0, 'lastaccess' => time() - 3600]);
        profilefield_cache::add_supported_fields();
        profilefield_cache::populate_pending_fields(new \null_progress_trace());

        $report = test_fixture_users::make_instance();

        $report->require_access();
        $structure = $report->export_structure();
        $columnids = array_column($structure['columns'], 'id');
        $expected = ['auser:fullname', 'auser:email', 'auser:profilefield:dept', 'auser:lastaccess', 'auser:suspended', 'auser:actions'];
        $this->assertSame($expected, $columnids);
        $this->assertSame([['column' => 'auser:fullname', 'sort' => 'lastname', 'direction' => 'asc']], $structure['sorting']);
        $sorts = [['name' => 'lastname', 'title' => 'Last name, first name'], ['name' => 'firstname', 'title' => 'First name, last name']];
        $this->assertSame($sorts, $structure['columns'][0]['sorts']);
        $this->assertSame('lastname', $structure['columns'][0]['defaultsort']);
        $filters = array_column($structure['filters'], null, 'id');
        $this->assertSame('Person', $filters['auser:city']['group']);
        $this->assertSame('Account', $filters['auser:suspended']['group']);
        $this->assertNull($filters['auser:city']['description']);
        $this->assertSame('User profile fields', $filters['auser:profilefield:dept']['group']);
        $this->assertSame(
            [['id' => 'auser:suspended', 'value' => ['value' => 0]]],
            $structure['presetfilters']
        );

        $result = $report->get_query()->get_page(new request(['auser:lastname' => ['value' => 'smith']]));
        $rows = $result->export_rows();
        $this->assertCount(2, $rows);

        $this->assertSame((string)$user1->id, $rows[0]['key']);
        $this->assertStringContainsString('Adam Smith', $rows[0]['cells']['auser:fullname']);
        $this->assertStringContainsString(get_string('suspended', 'auth'), $rows[0]['cells']['auser:fullname']);
        $this->assertSame('adam@example.com', $rows[0]['cells']['auser:email']);
        $this->assertSame('Sales &#60;b&#62;department&#60;/b&#62;', $rows[0]['cells']['auser:profilefield:dept']);
        $this->assertSame(get_string('never'), $rows[0]['cells']['auser:lastaccess']);
        $this->assertSame(['edit', 'unsuspend', 'delete'], array_column($rows[0]['actions']['auser:actions'], 'name'));

        $this->assertStringContainsString(get_string('confirmationpending', 'admin'), $rows[1]['cells']['auser:fullname']);
        $this->assertSame('None', $rows[1]['cells']['auser:profilefield:dept']);
        $this->assertSame(format_time(3600), $rows[1]['cells']['auser:lastaccess']);
        $this->assertSame(['edit', 'delete'], array_column($rows[1]['actions']['auser:actions'], 'name'));
        $this->assertSame('sm', $rows[0]['actions']['auser:actions'][1]['dialog']);
        $this->assertStringContainsString('fa-', $rows[0]['actions']['auser:actions'][1]['iconhtml']);
        $this->assertFalse($rows[0]['actions']['auser:actions'][1]['destructive']);
        $this->assertTrue($rows[0]['actions']['auser:actions'][2]['destructive']);
        $this->assertSame('https://www.example.com/moodle/admin/tool/mureport/action/user/unsuspend.php?id=' . $user1->id, $rows[0]['actions']['auser:actions'][1]['url']);
    }

    public function test_profile_field_visibility(): void {
        global $PAGE;
        $PAGE->set_context(\context_system::instance());
        $generator = $this->getDataGenerator();
        foreach (['public' => 2, 'private' => 1, 'teachers' => 3, 'none' => 0] as $shortname => $visible) {
            $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => $shortname, 'name' => $shortname, 'visible' => $visible]);
        }
        $values = ['lastname' => 'Tester', 'profile_field_public' => 'pu', 'profile_field_private' => 'pr',
            'profile_field_teachers' => 'te', 'profile_field_none' => 'no'];
        $user1 = $generator->create_user(['firstname' => 'Adam'] + $values);
        $viewer = $generator->create_user(['firstname' => 'Bob'] + $values);
        profilefield_cache::add_supported_fields();
        profilefield_cache::populate_pending_fields(new \null_progress_trace());

        $syscontext = \context_system::instance();
        $roleid = $generator->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, $syscontext);
        assign_capability('moodle/site:viewuseridentity', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $viewer->id, $syscontext);
        /** @var \tool_mureport_generator $reportgenerator */
        $reportgenerator = $generator->get_plugin_generator('tool_mureport');
        $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:fullname']);
        $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:allprofilefields']);
        $this->setUser($viewer);

        $report = test_fixture_users::make_instance();
        $report->require_access();
        $columns = $report->get_columns();
        $this->assertArrayHasKey('auser:profilefield:public', $columns);
        $this->assertArrayHasKey('auser:profilefield:teachers', $columns);
        $this->assertArrayNotHasKey('auser:profilefield:private', $columns);
        $this->assertArrayNotHasKey('auser:profilefield:none', $columns);
        $this->assertTrue($columns['auser:profilefield:public']->is_sortable());
        $this->assertFalse($columns['auser:profilefield:teachers']->is_sortable());
        $filters = $report->get_filters();
        $this->assertArrayHasKey('auser:profilefield:public', $filters);
        $this->assertArrayNotHasKey('auser:profilefield:teachers', $filters);
        $this->assertArrayNotHasKey('auser:profilefield:private', $filters);

        $entity = $report->get_entity('auser');
        $column = $entity->get_column('profilefield:none');
        $this->assertFalse($column->is_allowed());
        $this->assertFalse($column->is_sortable());
        $column->set_checks(false, false);
        $this->assertTrue($column->is_allowed());
        $this->assertTrue($column->is_sortable());
        $column->set_checks(false, true);
        $this->assertFalse($column->is_sortable());
        $filter = $entity->get_filter('profilefield:none');
        $this->assertFalse($filter->is_allowed());
        $filter->set_checks(false);
        $this->assertTrue($filter->is_allowed());

        $request = new request(['auser:lastname' => ['value' => 'Tester']]);
        $result = $report->get_query()->get_page($request);
        $rows = $result->export_rows();
        $this->assertSame([(string)$user1->id, (string)$viewer->id], array_column($rows, 'key'));
        $hidden = '<span class="tool_mureport-muted">' . get_string('cellhidden', 'tool_mureport') . '</span>';
        $this->assertSame('pu', $rows[0]['cells']['auser:profilefield:public']);
        $this->assertSame($hidden, $rows[0]['cells']['auser:profilefield:teachers']);
        $this->assertSame('te', $rows[1]['cells']['auser:profilefield:teachers']);
        $exported = $result->export_values();
        $hiddenvalue = \tool_mureport\mureport\export_value::text(get_string('cellhidden', 'tool_mureport'));
        $this->assertEquals($hiddenvalue, $exported[0]['auser:profilefield:teachers']);
        $this->assertEquals(\tool_mureport\mureport\export_value::text('te'), $exported[1]['auser:profilefield:teachers']);

        assign_capability('moodle/user:viewalldetails', CAP_ALLOW, $roleid, $syscontext);
        $report = test_fixture_users::make_instance();
        $columns = $report->get_columns();
        $filters = $report->get_filters();
        foreach (['public', 'private', 'teachers', 'none'] as $shortname) {
            $this->assertArrayHasKey('auser:profilefield:' . $shortname, $columns);
            $this->assertTrue($columns['auser:profilefield:' . $shortname]->is_sortable());
            $this->assertArrayHasKey('auser:profilefield:' . $shortname, $filters);
        }
        $rows = $report->get_query()->get_page($request)->export_rows();
        $this->assertSame('pr', $rows[0]['cells']['auser:profilefield:private']);
        $this->assertSame('te', $rows[0]['cells']['auser:profilefield:teachers']);
        $this->assertSame('no', $rows[0]['cells']['auser:profilefield:none']);
    }

    public function test_user_details_privacy(): void {
        global $PAGE;
        $this->resetAfterTest();
        $PAGE->set_context(\context_system::instance());
        set_config('showuseridentity', 'email,department');
        $generator = $this->getDataGenerator();
        $values = ['lastname' => 'Tester', 'idnumber' => 'X', 'department' => 'Sales'];
        $user1 = $generator->create_user(['firstname' => 'A', 'email' => 'a@example.com', 'maildisplay' => 1] + $values);
        $user2 = $generator->create_user(['firstname' => 'B', 'email' => 'b@example.com', 'maildisplay' => 0] + $values);
        $user3 = $generator->create_user(['firstname' => 'C', 'email' => 'c@example.com', 'maildisplay' => 2] + $values);
        $user4 = $generator->create_user(['firstname' => 'D', 'email' => 'd@example.com', 'maildisplay' => 2] + $values);
        $viewer = $generator->create_user(['firstname' => 'E', 'email' => 'e@example.com', 'maildisplay' => 0] + $values);
        $course = $generator->create_course();
        $generator->enrol_user($user3->id, $course->id);
        $generator->enrol_user($viewer->id, $course->id);

        $syscontext = \context_system::instance();
        $roleid = $generator->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, $syscontext);
        role_assign($roleid, $viewer->id, $syscontext);
        /** @var \tool_mureport_generator $reportgenerator */
        $reportgenerator = $generator->get_plugin_generator('tool_mureport');
        foreach (['fullname', 'email', 'idnumber', 'department', 'username'] as $name) {
            $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:' . $name]);
            $reportgenerator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:' . $name]);
        }
        $this->setUser($viewer);
        $request = new request(['auser:fullname' => ['value' => 'Tester']]);
        $hidden = '<span class="tool_mureport-muted">' . get_string('cellhidden', 'tool_mureport') . '</span>';

        $report = test_fixture_users::make_instance();
        $report->require_access();
        $this->assertSame(['auser:fullname', 'auser:email'], array_keys($report->get_columns()));
        $this->assertFalse($report->get_column('auser:email')->is_sortable());
        $this->assertSame(['auser:fullname'], array_keys($report->get_filters()));
        $rows = $report->get_query()->get_page($request)->export_rows();
        $expected = ['a@example.com', $hidden, 'c@example.com', $hidden, 'e@example.com'];
        $this->assertSame($expected, array_column(array_column($rows, 'cells'), 'auser:email'));

        set_config('hiddenuserfields', 'email');
        $rows = test_fixture_users::make_instance()->get_query()->get_page($request)->export_rows();
        $this->assertSame([$hidden, $hidden, $hidden, $hidden, 'e@example.com'], array_column(array_column($rows, 'cells'), 'auser:email'));

        assign_capability('moodle/site:viewuseridentity', CAP_ALLOW, $roleid, $syscontext);
        set_config('hiddenuserfields', '');
        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:fullname', 'auser:email', 'auser:department'], array_keys($report->get_columns()));
        $this->assertTrue($report->get_column('auser:email')->is_sortable());
        $this->assertSame(['auser:fullname', 'auser:email', 'auser:department'], array_keys($report->get_filters()));
        $rows = $report->get_query()->get_page($request)->export_rows();
        $expected = ['a@example.com', 'b@example.com', 'c@example.com', 'd@example.com', 'e@example.com'];
        $this->assertSame($expected, array_column(array_column($rows, 'cells'), 'auser:email'));

        assign_capability('moodle/user:viewalldetails', CAP_ALLOW, $roleid, $syscontext);
        $report = test_fixture_users::make_instance();
        $expected = ['auser:fullname', 'auser:email', 'auser:idnumber', 'auser:department', 'auser:username'];
        $this->assertSame($expected, array_keys($report->get_columns()));
        $this->assertSame($expected, array_keys($report->get_filters()));

        $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:phone1', 'checkcolumn' => '0']);
        unassign_capability('moodle/user:viewalldetails', $roleid, $syscontext);
        $this->assertArrayHasKey('auser:phone1', test_fixture_users::make_instance()->get_columns());
    }

    public function test_get_rows(): void {
        $this->setAdminUser();

        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Adam']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Bob']);
        $user3 = $this->getDataGenerator()->create_user(['firstname' => 'Cyril']);

        $query = test_fixture_users::make_instance()->get_query();
        $request = new request(['auser:suspended' => ['value' => 0]]);

        $result = $query->get_rows($request, [(string)$user1->id, $user2->id, 'x/y', (string)$user3->id]);
        $this->assertSame([$user1->id, $user2->id, $user3->id], array_map('strval', array_keys($result->rows)));
        $this->assertSame([], $result->missing);
        $this->assertNull($result->count);

        $this->getDataGenerator()->create_user();
        \core\user::update_user((object)['id' => $user2->id, 'suspended' => 1], false);
        delete_user($user3);
        $result = $query->get_rows($request, [$user1->id, $user2->id, $user3->id, '999999999']);
        $this->assertSame([$user1->id], array_map('strval', array_keys($result->rows)));
        $this->assertSame([(string)$user2->id, (string)$user3->id, '999999999'], $result->missing);

        $result = $query->get_rows($request, []);
        $this->assertSame([], $result->rows);
    }

    public function test_muted_rows(): void {
        $this->setAdminUser();

        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Adam']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Bob', 'suspended' => 1]);

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser'], $report->get_row_muted()['aliases']);
        $query = $report->get_query();
        $rows = $query->get_rows(new request([]), [(string)$user1->id, (string)$user2->id])->export_rows();
        $this->assertSame([false, true], array_column($rows, 'muted'));
        $this->assertSame([(string)$user1->id, (string)$user2->id], array_column($rows, 'key'));

        $request = new request(['auser:suspended' => ['value' => 1]]);
        $rows = $query->get_page($request)->export_rows();
        $this->assertSame([true], array_column($rows, 'muted'));

        $this->assertNull(\tool_mureport\mureport\system_report\reports::make_instance()->get_row_muted());
    }

    public function test_formatter_choice(): void {
        global $DB;
        $this->setAdminUser();
        $user = $this->getDataGenerator()->create_user(['firstname' => 'Adam', 'lastname' => 'Abel', 'suspended' => 1]);
        $cell = function () use ($user): string {
            $report = test_fixture_users::make_instance();
            $rows = $report->get_query()->get_rows(new request([]), [(string)$user->id])->export_rows();
            return $rows[0]['cells']['auser:fullname'];
        };
        $this->assertStringContainsString('badge', $cell());

        $definition = test_fixture_users::make_definition();
        $column = $definition->get_selector_columns('auser:fullname')['auser:fullname'];
        $this->assertSame(['fullname', 'link', 'picturelink', 'picturelinkstatus'], array_keys($column->get_formatter_choices()));
        $this->assertSame('picturelinkstatus', $column->get_default_formatter_id());
        $lastaccess = $definition->get_selector_columns('auser:lastaccess')['auser:lastaccess'];
        $this->assertSame([], $lastaccess->get_formatter_choices());
        $timecreated = $definition->get_selector_columns('auser:timecreated')['auser:timecreated'];
        $this->assertSame(['datetime', 'date'], array_keys($timecreated->get_formatter_choices()));
        $this->assertSame([], $definition->get_selector_columns('auser:email')['auser:email']->get_formatter_choices());

        /** @var \tool_mureport_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mureport');
        $generator->create_report_column(['report' => test_fixture_users::class, 'selector' => 'auser:fullname',
            'formatter' => 'fullname']);
        $this->assertSame('Adam Abel', $cell());

        $reportid = (int)\tool_mureport\mureport\util\registry::get_system_report(test_fixture_users::class)->id;
        $DB->set_field('tool_mureport_report', 'columnsjson', json_encode([
            ['selector' => 'auser:fullname', 'formatter' => 'actions'],
        ]), ['id' => $reportid]);
        $this->assertStringContainsString('badge', $cell());
    }

    public function test_format_options(): void {
        $this->setAdminUser();
        $created = make_timestamp(2025, 7, 9, 8, 30);
        $user = $this->getDataGenerator()->create_user(['firstname' => 'Adam', 'timecreated' => $created]);
        $cell = function () use ($user): string {
            $report = test_fixture_users::make_instance();
            $rows = $report->get_query()->get_rows(new request([]), [(string)$user->id])->export_rows();
            return $rows[0]['cells']['auser:timecreated'];
        };

        $column = test_fixture_users::make_definition()->get_selector_columns('auser:timecreated')['auser:timecreated'];
        $options = $column->get_format_options();
        $this->assertSame(
            ['strftimedatetimeshort', 'strftimedatetime', 'strftimedaydatetime', 'strftimerecentfull'],
            array_keys($options['format']['choices'])
        );
        $this->assertSame('strftimedatetimeshort', $options['format']['default']);
        $sample = \tool_mureport\mureport\formatter\timestamp::get_sample_time();
        $this->assertSame(userdate($sample, get_string('strftimedatetime', 'core_langconfig')), $options['format']['choices']['strftimedatetime']);
        $this->assertStringContainsString('23', $options['format']['choices']['strftimedatetime']);
        $this->assertSame(
            ['strftimedatefullshort', 'strftimedate', 'strftimedatemonthabbr', 'strftimedaydate'],
            array_keys($column->get_format_options('date')['format']['choices'])
        );

        /** @var \tool_mureport_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mureport');
        $generator->create_report_column(['report' => test_fixture_users::class, 'selector' => 'auser:fullname']);
        $generator->create_report_column(['report' => test_fixture_users::class, 'selector' => 'auser:timecreated',
            'format' => '{"format":"strftimedaydatetime"}']);
        $this->assertSame(userdate($created, get_string('strftimedaydatetime', 'core_langconfig')), $cell());

        global $DB;
        $reportid = (int)\tool_mureport\mureport\util\registry::get_system_report(test_fixture_users::class)->id;
        $DB->set_field('tool_mureport_report', 'columnsjson', json_encode([
            ['selector' => 'auser:timecreated', 'formatter' => 'date', 'format' => ['format' => 'strftimedaydate']],
        ]), ['id' => $reportid]);
        $this->assertSame(userdate($created, get_string('strftimedaydate', 'core_langconfig')), $cell());
        $DB->set_field('tool_mureport_report', 'columnsjson', json_encode([
            ['selector' => 'auser:timecreated', 'formatter' => 'date', 'format' => ['format' => 'strftimedatetime']],
        ]), ['id' => $reportid]);
        $this->assertSame(userdate($created, get_string('strftimedate', 'core_langconfig')), $cell());
    }

    public function test_export(): void {
        $this->setAdminUser();

        $users = [];
        for ($i = 1; $i <= 7; $i++) {
            $users[$i] = $this->getDataGenerator()->create_user(
                ['firstname' => 'First', 'lastname' => sprintf('Last%02d', $i), 'lastaccess' => 1000 + $i]
            );
        }
        $query = test_fixture_users::make_instance()->get_query();
        $request = new request(['auser:lastname' => ['value' => 'Last']], [['column' => 'auser:lastaccess', 'direction' => 'desc']]);

        $expected = array_map(fn($user) => (string)$user->id, array_reverse($users));
        $this->assertSame($expected, $query->get_keys($request));

        $chunks = [];
        $values = [];
        $query->export_chunks($request, function (\tool_mureport\mureport\result $chunk) use (&$chunks, &$values): void {
            $chunks[] = array_map('strval', array_keys($chunk->rows));
            $values = array_merge($values, $chunk->export_values());
        }, 3);
        $this->assertSame(array_chunk($expected, 3), $chunks);
        $this->assertCount(7, $values);
        $url = new \core\url('/user/profile.php', ['id' => $users[7]->id]);
        $this->assertEquals(\tool_mureport\mureport\export_value::link($url, 'First Last07'), $values[0]['auser:fullname']);
        $this->assertEquals(\tool_mureport\mureport\export_value::datetime(1007), $values[0]['auser:lastaccess']);
        $this->assertEquals(\tool_mureport\mureport\export_value::datetime(1001), $values[6]['auser:lastaccess']);
    }

    public function test_actions_availability(): void {
        global $USER;
        $generator = $this->getDataGenerator();
        $manager = $generator->create_user(['firstname' => 'Manager']);
        $admin2 = $generator->create_user(['firstname' => 'Admin2']);
        $active = $generator->create_user(['firstname' => 'Active']);
        $suspended = $generator->create_user(['firstname' => 'Suspended', 'suspended' => 1]);
        $remote = $generator->create_user(['firstname' => 'Remote', 'mnethostid' => 123]);
        set_config('siteadmins', get_admin()->id . ',' . $admin2->id);

        $roleid = $generator->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $manager->id, \context_system::instance());

        $actions = function (): array {
            $report = test_fixture_users::make_instance();
            $report->require_access();
            $result = $report->get_query()->get_page(new request([], null, 0, 100));
            return $this->get_available_actions($report, $result);
        };

        $this->setAdminUser();
        $result = $actions();
        $this->assertSame(['edit'], $result[$USER->id]);
        $this->assertSame(['edit'], $result[$admin2->id]);
        $this->assertSame(['edit', 'suspend', 'delete'], $result[$manager->id]);
        $this->assertSame(['edit', 'suspend', 'delete'], $result[$active->id]);
        $this->assertSame(['edit', 'unsuspend', 'delete'], $result[$suspended->id]);
        $this->assertSame(['edit'], $result[$remote->id]);

        $this->setUser($manager);
        $result = $actions();
        $this->assertSame([], $result[get_admin()->id]);
        $this->assertSame([], $result[$admin2->id]);
        $this->assertSame(['edit'], $result[$manager->id]);
        $this->assertSame(['edit', 'suspend'], $result[$active->id]);
        $this->assertSame(['edit', 'unsuspend'], $result[$suspended->id]);

        $deleter = $generator->create_user();
        $roleid = $generator->create_role();
        assign_capability('moodle/user:delete', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $deleter->id, \context_system::instance());
        $this->setUser($deleter);
        $result = $actions();
        $this->assertSame(['delete'], $result[$active->id]);
        $this->assertSame([], $result[$deleter->id]);
        $this->assertSame([], $result[$admin2->id]);
    }

    public function test_actions_user_context(): void {
        $generator = $this->getDataGenerator();
        $manager = $generator->create_user(['firstname' => 'Manager']);
        $user1 = $generator->create_user(['firstname' => 'User1']);
        $user2 = $generator->create_user(['firstname' => 'User2']);

        $roleid = $generator->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $manager->id, \context_system::instance());
        role_change_permission($roleid, \context_user::instance($user1->id), 'moodle/user:update', CAP_PROHIBIT);

        $this->setUser($manager);
        $report = test_fixture_users::make_instance();
        $report->require_access();
        $result = $report->get_query()->get_page(new request(['auser:firstname' => ['value' => 'user']]));
        $actions = $this->get_available_actions($report, $result);
        $this->assertSame(['edit'], $actions[$user1->id]);
        $this->assertSame(['edit', 'suspend'], $actions[$user2->id]);
    }

    public function test_multisearch(): void {
        global $DB;
        $this->setAdminUser();

        $user1 = $this->getDataGenerator()->create_user([
            'firstname' => 'Petr', 'lastname' => 'Novak', 'username' => 'pnovak', 'idnumber' => 'ID1', 'email' => 'petr@example.com',
        ]);
        $user2 = $this->getDataGenerator()->create_user([
            'firstname' => 'Jana', 'lastname' => 'Svobodova', 'username' => 'jsvobodova', 'idnumber' => 'ID2', 'email' => 'jana@example.org',
        ]);
        $user3 = $this->getDataGenerator()->create_user([
            'firstname' => 'Karel', 'lastname' => 'Novotny', 'username' => 'knovotny', 'idnumber' => 'X' . $user1->id, 'email' => 'karel@example.com',
        ]);
        $user4 = $this->getDataGenerator()->create_user([
            'firstname' => 'Sean', 'lastname' => "O'Brien", 'username' => 'sbrien', 'department' => 'R&D',
        ]);
        $user5 = $this->getDataGenerator()->create_user([
            'firstname' => 'Mary', 'lastname' => 'O&#39;Brien', 'username' => 'mbrien', 'department' => 'R&amp;D',
        ]);
        $DB->set_field('user', 'lastname', 'O&#39;Brien', ['id' => $user5->id]);
        $DB->set_field('user', 'department', 'R&amp;D', ['id' => $user5->id]);
        $this->assertEqualsCanonicalizing([$user5->id, $user4->id], $this->get_keys(new request(['auser:username' => ['value' => 'brien']], null, 0, null, "o'brien")));
        $this->assertSame([$user5->id], $this->get_keys(new request(['auser:username' => ['value' => 'brien']], null, 0, null, "mary o'brien")));
        $this->assertSame([$user4->id], $this->get_keys(new request(['auser:department' => ['value' => 'R&D']])));
        $brien = ['auser:username' => ['value' => 'brien']];
        $this->assertEqualsCanonicalizing([$user5->id, $user4->id], $this->get_keys(new request($brien, null, 0, null, "o'brien d")));
        $this->assertEqualsCanonicalizing([$user5->id, $user4->id], $this->get_keys(new request($brien, null, 0, null, "O'B")));
        $DB->set_field('user', 'lastname', 'O&#039;Brien', ['id' => $user5->id]);
        $this->assertEqualsCanonicalizing([$user5->id, $user4->id], $this->get_keys(new request($brien, null, 0, null, "O'B")));
        $this->assertEqualsCanonicalizing([$user5->id, $user4->id], $this->get_keys(new request($brien, null, 0, null, 'r')));

        $restrict = ['auser:username' => ['value' => 'o']];

        $tests = [
            ['petr', [$user1]],
            ['PETR nov', [$user1]],
            ['nov', [$user1, $user3]],
            ['  nov   petr  ', [$user1]],
            ['example.org', [$user2]],
            ['id2', [$user2]],
            ['svobodova jana', [$user2]],
            ['petr jana', []],
            [(string)$user2->id, [$user2]],
            [(string)$user1->id, [$user1, $user3]],
            ['007', []],
            ['novak ' . $user1->id, [$user1]],
            ['petr ' . $user2->id, []],
            ['', [$user1, $user3, $user2]],
            ['   ', [$user1, $user3, $user2]],
        ];
        foreach ($tests as $i => [$search, $expected]) {
            $expected = array_map(fn($user) => $user->id, $expected);
            $this->assertSame($expected, $this->get_keys(new request($restrict, null, 0, null, $search)), "Test $i");
        }

        $this->assertSame([$user3->id], $this->get_keys(new request($restrict + ['auser:idnumber' => ['value' => 'x']], null, 0, null, 'nov')));
        $this->assertSame('Search users', test_fixture_users::make_instance()->export_structure()['multisearch']);

        $request = \tool_mureport\mureport\request::from_array(['multisearch' => 'petr', 'filters' => $restrict]);
        $this->assertSame('petr', $request->multisearch);
        $this->assertSame([$user1->id], $this->get_keys($request));
    }

    public function test_configured_multisearch(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Petr', 'lastname' => 'Novak', 'email' => 'petr@example.com',
            'city' => 'Prague']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Jana', 'lastname' => 'Prague', 'email' => 'jana@example.org']);
        /** @var \tool_mureport_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mureport');
        $generator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:city', 'multisearch' => '1']);
        $generator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:email']);
        $generator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:suspended', 'multisearch' => '1']);

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:city'], array_keys($report->get_multisearch_filters()));
        $this->assertSame([$user1->id], $this->get_keys(new request([], null, 0, null, 'prague')));
        $this->assertSame([], $this->get_keys(new request([], null, 0, null, 'example')));
        $this->assertSame([], $this->get_keys(new request([], null, 0, null, (string)$user1->id)));
        $structure = $report->export_structure();
        $this->assertSame('Search users', $structure['multisearch']);
        $this->assertSame(['auser:city'], array_column(array_filter($structure['filters'], fn($f) => $f['multisearch']), 'id'));

        $generator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:id', 'multisearch' => '1']);
        $generator->create_report_setting(['report' => 'Users test report', 'name' => 'multisearchlabel', 'value' => 'Find people']);
        $this->assertSame([$user2->id], $this->get_keys(new request([], null, 0, null, (string)$user2->id)));
        $this->assertSame('Find people', test_fixture_users::make_instance()->export_structure()['multisearch']);

        $generator->create_report_setting(['report' => 'Users test report', 'name' => 'multisearch', 'value' => '0']);
        $this->assertNull(test_fixture_users::make_instance()->export_structure()['multisearch']);
        $this->assertCount(2, array_intersect([$user1->id, $user2->id], $this->get_keys(new request([], null, 0, null, 'prague'))));
    }

    public function test_profile_field_selectors(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'dept', 'name' => 'Dept']);
        $generator->create_custom_profile_field(['datatype' => 'menu', 'shortname' => 'level', 'name' => 'Level', 'param1' => "Junior\nSenior"]);
        $generator->create_custom_profile_field(['datatype' => 'checkbox', 'shortname' => 'vip', 'name' => 'VIP']);
        $user1 = $generator->create_user(['lastname' => 'Tester', 'profile_field_dept' => 'Sales', 'profile_field_level' => 'Senior',
            'profile_field_vip' => 1]);
        $user2 = $generator->create_user(['lastname' => 'Tester', 'profile_field_dept' => 'IT', 'profile_field_level' => 'Junior']);
        profilefield_cache::add_supported_fields();
        profilefield_cache::populate_pending_fields(new \null_progress_trace());

        /** @var \tool_mureport_generator $reportgenerator */
        $reportgenerator = $generator->get_plugin_generator('tool_mureport');
        $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:fullname']);
        $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:profilefield:level', 'title' => 'Job {$a->title}']);
        $reportgenerator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:allprofilefields', 'title' => 'HR {$a->title}']);
        $reportgenerator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:lastname']);
        $reportgenerator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:profilefield:dept']);
        $reportgenerator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:allprofilefields']);

        $definition = test_fixture_users::make_definition();
        $placeholder = $definition->get_selector_columns('auser:allprofilefields')['auser:allprofilefields'];
        $this->assertTrue($placeholder->is_placeholder());
        $this->assertSame('All profile fields', $placeholder->get_title());
        $this->assertTrue($definition->get_selector_filters('auser:allprofilefields')['auser:allprofilefields']->is_placeholder());

        $report = test_fixture_users::make_instance();
        $this->assertSame([
            'auser:fullname' => 'Full name',
            'auser:profilefield:level' => 'Job Level',
            'auser:profilefield:dept' => 'HR Dept',
            'auser:profilefield:vip' => 'HR VIP',
        ], $report->get_column_titles());
        $this->assertSame(
            ['auser:lastname', 'auser:profilefield:dept', 'auser:profilefield:level', 'auser:profilefield:vip'],
            array_keys($report->get_filters())
        );

        $restrict = ['auser:lastname' => ['value' => 'Tester']];
        $request = new request($restrict, [['column' => 'auser:profilefield:dept', 'direction' => 'asc']]);
        $rows = $report->get_query()->get_page($request)->export_rows();
        $this->assertSame([(string)$user2->id, (string)$user1->id], array_column($rows, 'key'));
        $this->assertSame('Senior', $rows[1]['cells']['auser:profilefield:level']);
        $this->assertSame('Sales', $rows[1]['cells']['auser:profilefield:dept']);
        $this->assertSame('Yes', $rows[1]['cells']['auser:profilefield:vip']);

        $tests = [
            [['auser:profilefield:dept' => ['value' => 'Sales']], [$user1]],
            [['auser:profilefield:level' => ['values' => ['Junior']]], [$user2]],
            [['auser:profilefield:vip' => ['value' => 1]], [$user1]],
        ];
        foreach ($tests as [$filters, $expected]) {
            $rows = $report->get_query()->get_page(new request($restrict + $filters))->export_rows();
            $this->assertSame(array_map(fn($user) => (string)$user->id, $expected), array_column($rows, 'key'));
        }
    }
}
