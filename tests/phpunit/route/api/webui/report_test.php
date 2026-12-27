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

namespace tool_mureport\phpunit\route\api\webui;

use core\tests\router\route_testcase;
use GuzzleHttp\Psr7\Utils;
use tool_mureport\route\api\webui\report;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Report data endpoints tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(report::class)]
#[CoversClass(\tool_mureport\mureport\util\registry::class)]
#[CoversClass(\tool_mureport\mureport\util\preferences::class)]
#[CoversClass(\tool_mureport\mureport\util\export::class)]
#[Group('MuTMS')]
final class report_test extends route_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(report::class);
    }

    /**
     * Post JSON body to endpoint.
     *
     * @param string $path
     * @param array $body
     * @return \Psr\Http\Message\ResponseInterface
     */
    private function post(string $path, array $body): \Psr\Http\Message\ResponseInterface {
        return $this->process_api_request(
            'POST',
            $path,
            ['HTTP_ACCEPT' => 'application/json', 'Content-Type' => 'application/json', 'X-Moodle-Sesskey' => sesskey()],
            Utils::streamFor(json_encode($body)),
        );
    }

    /**
     * Returns id of the users report.
     *
     * @return int
     */
    private function get_reportid(): int {
        return (int)\tool_mureport\mureport\util\registry::get_system_report(test_fixture_users::class)->id;
    }

    public function test_rows(): void {
        $this->setAdminUser();
        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Petr', 'lastname' => 'Novak', 'suspended' => 1]);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Jana', 'lastname' => 'Svobodova']);

        $response = $this->post('/webui/report/rows', [
            'reportid' => $this->get_reportid(),
            'constraints' => [],
            'state' => [
                'filters' => ['auser:username' => ['value' => 'username']],
                'sorting' => [['column' => 'auser:fullname', 'sort' => 'firstname', 'direction' => 'asc']],
                'page' => 0,
                'pagesize' => 10,
            ],
        ]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame(2, $payload['count']);
        $this->assertSame(0, $payload['page']);
        $this->assertSame(10, $payload['pagesize']);
        $this->assertSame([['column' => 'auser:fullname', 'sort' => 'firstname', 'direction' => 'asc']], $payload['sorting']);
        $this->assertSame([(string)$user2->id, (string)$user1->id], array_column($payload['rows'], 'key'));
        $this->assertStringContainsString('Jana Svobodova', $payload['rows'][0]['cells']['auser:fullname']);
        $this->assertSame(['edit', 'suspend', 'delete'], array_column($payload['rows'][0]['actions']['auser:actions'], 'name'));
        $this->assertSame(['edit', 'unsuspend', 'delete'], array_column($payload['rows'][1]['actions']['auser:actions'], 'name'));

        $response = $this->post('/webui/report/rows', ['reportid' => $this->get_reportid(), 'state' => ['multisearch' => 'svobodova']]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame([(string)$user2->id], array_column($payload['rows'], 'key'));
        $this->assertNull($payload['rows'][0]['bulk']);
        $this->assertSame([], $payload['notifications']);

        \core\notification::success('2 user accounts suspended');
        $response = $this->post('/webui/report/rows', [
            'reportid' => $this->get_reportid(), 'state' => ['multisearch' => 'svobodova', 'bulkaction' => 'suspend'],
        ]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame(['id' => (string)$user2->id, 'selectable' => true], $payload['rows'][0]['bulk']);
        $this->assertSame([['message' => '2 user accounts suspended', 'type' => 'success']], $payload['notifications']);

        $response = $this->post('/webui/report/rows', ['reportid' => $this->get_reportid(), 'state' => []]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame([], $payload['notifications']);
    }

    public function test_refresh(): void {
        $this->setAdminUser();
        $user1 = $this->getDataGenerator()->create_user(['firstname' => 'Petr']);
        $user2 = $this->getDataGenerator()->create_user(['firstname' => 'Jana']);
        \core\user::update_user((object)['id' => $user2->id, 'suspended' => 1], false);

        $response = $this->post('/webui/report/refresh', [
            'reportid' => $this->get_reportid(),
            'state' => ['filters' => ['auser:suspended' => ['value' => 0]]],
            'keys' => [$user1->id, (string)$user2->id, 'x/y'],
        ]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame([(string)$user1->id], array_column($payload['rows'], 'key'));
        $this->assertSame([(string)$user2->id], $payload['missing']);
    }

    public function test_filteroptions(): void {
        global $DB;
        $this->setAdminUser();
        $this->getDataGenerator()->create_user(['auth' => 'nologin']);
        $user = $this->getDataGenerator()->create_user();
        $DB->set_field('user', 'auth', 'removed', ['id' => $user->id]);

        $response = $this->post('/webui/report/filteroptions', ['reportid' => $this->get_reportid(), 'filter' => 'auser:auth']);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $values = array_column($payload['options'], 'label', 'value');
        $this->assertEqualsCanonicalizing(['manual', 'nologin', 'removed'], array_keys($values));
        $this->assertSame('removed', $values['removed']);
        $this->assertSame(get_string('pluginname', 'auth_manual'), $values['manual']);
        $this->assertArrayNotHasKey('email', $values);

        $response = $this->post('/webui/report/filteroptions', [
            'reportid' => $this->get_reportid(),
            'filter' => 'auser:auth',
            'selected' => ['email'],
        ]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertContains('email', array_column($payload['options'], 'value'));

        $response = $this->post('/webui/report/filteroptions', ['reportid' => $this->get_reportid(), 'filter' => 'auser:email']);
        $this->assertSame(400, $response->getStatusCode());

        $response = $this->post('/webui/report/rows', [
            'reportid' => $this->get_reportid(),
            'state' => ['filters' => ['auser:auth' => ['values' => ['removed']]]],
        ]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame(1, $payload['count']);
    }

    public function test_savedfilters(): void {
        $this->setAdminUser();
        $reportid = $this->get_reportid();

        $response = $this->post('/webui/report/savedfilters', ['reportid' => $reportid]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertTrue($payload['cansave']);
        $this->assertSame([], $payload['savedfilters']);

        $response = $this->post('/webui/report/savedfilters/save', [
            'reportid' => $reportid,
            'name' => 'Prague',
            'filters' => ['auser:city' => ['value' => 'Prague']],
        ]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $id = $payload['id'];
        $this->assertSame([['id' => $id, 'name' => 'Prague', 'filters' => ['auser:city' => ['value' => 'Prague']],
            'problems' => [], 'own' => true]], $payload['savedfilters']);

        $response = $this->post('/webui/report/savedfilters/rename', ['reportid' => $reportid, 'id' => $id, 'name' => 'City']);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame('City', $payload['savedfilters'][0]['name']);

        $response = $this->post('/webui/report/savedfilters/delete', ['reportid' => $reportid, 'id' => $id]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame([], $payload['savedfilters']);

        $response = $this->post('/webui/report/savedfilters/delete', ['reportid' => $reportid, 'id' => $id]);
        $this->assertSame(400, $response->getStatusCode());

        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertNotSame(200, $this->post('/webui/report/savedfilters', ['reportid' => $reportid])->getStatusCode());
    }

    public function test_invalid_address(): void {
        $this->setAdminUser();
        $reportid = $this->get_reportid();
        $bodies = [
            ['reportid' => $reportid + 1000],
            ['reportid' => $reportid, 'constraints' => ['programid' => 5]],
            ['reportid' => $reportid, 'constraints' => ['x' => [1]]],
        ];
        foreach ($bodies as $i => $body) {
            $this->assertSame(400, $this->post('/webui/report/rows', $body)->getStatusCode(), "Body $i");
        }
        $response = $this->post('/webui/report/rows', ['reportid' => $reportid, 'constraints' => ['programid' => null]]);
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_access(): void {
        $body = ['reportid' => $this->get_reportid()];

        $this->setUser(null);
        $this->assertNotSame(200, $this->post('/webui/report/rows', $body)->getStatusCode());

        $this->setGuestUser();
        $this->assertNotSame(200, $this->post('/webui/report/rows', $body)->getStatusCode());

        $this->setUser($this->getDataGenerator()->create_user());
        foreach (['/webui/report/rows', '/webui/report/refresh', '/webui/report/filteroptions'] as $path) {
            $response = $this->post($path, $body + ['filter' => 'auser:auth', 'keys' => [2]]);
            $this->assertNotSame(200, $response->getStatusCode(), $path);
        }
    }

    public function test_preferences(): void {
        $this->setAdminUser();

        $response = $this->post('/webui/report/preferences', ['reportid' => $this->get_reportid(), 'pagesize' => 50]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame(['pagesize' => 50, 'pagesizepreference' => 50], $payload);
        $this->assertSame('50', get_user_preferences('tool_mureport_pagesize'));

        $response = $this->post('/webui/report/preferences', ['reportid' => $this->get_reportid()]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame(['pagesize' => 50, 'pagesizepreference' => 50], $payload);

        $response = $this->post('/webui/report/preferences', ['reportid' => $this->get_reportid(), 'pagesize' => 33]);
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertSame(['pagesize' => 20, 'pagesizepreference' => null], $payload);
        $this->assertNull(get_user_preferences('tool_mureport_pagesize'));

        $this->setGuestUser();
        $response = $this->post('/webui/report/preferences', ['reportid' => $this->get_reportid(), 'pagesize' => 50]);
        $this->assertNotSame(200, $response->getStatusCode());
    }

    public function test_export(): void {
        $this->setAdminUser();
        $this->getDataGenerator()->create_user(['firstname' => 'Petr', 'lastname' => 'Novak', 'email' => 'petr@example.org']);
        $this->getDataGenerator()->create_user(['firstname' => 'Jana', 'lastname' => 'Svobodova', 'email' => 'jana@example.org']);
        $this->getDataGenerator()->create_user(['firstname' => 'Karel', 'lastname' => 'Dvorak', 'email' => '=cmd@example.org']);

        $response = $this->post('/webui/report/export', [
            'reportid' => $this->get_reportid(),
            'state' => [
                'filters' => ['auser:email' => ['value' => 'example.org']],
                'sorting' => [['column' => 'auser:fullname', 'sort' => 'firstname', 'direction' => 'desc']],
                'page' => 3,
                'pagesize' => 1,
            ],
            'format' => 'csv',
        ]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $this->assertSame('text/csv', $response->getHeaderLine('Content-Type'));
        $this->assertMatchesRegularExpression('/^attachment; filename="Users test report \d{4}-\d{2}-\d{2}\.csv"; '
            . 'filename\*=UTF-8\'\'Users%20test%20report%20\d{4}-\d{2}-\d{2}\.csv$/', $response->getHeaderLine('Content-Disposition'));
        $lines = explode("\r\n", substr((string)$response->getBody(), 3));
        $this->assertSame("\xEF\xBB\xBF", substr((string)$response->getBody(), 0, 3));
        $this->assertSame('"Full name","Email address","Last access",Suspended', $lines[0]);
        $this->assertSame('"Petr Novak",petr@example.org,,No', $lines[1]);
        $this->assertSame('"Karel Dvorak",\'=cmd@example.org,,No', $lines[2]);
        $this->assertSame('"Jana Svobodova",jana@example.org,,No', $lines[3]);
        $this->assertSame('', $lines[4]);
        $this->assertCount(5, $lines);

        $response = $this->post('/webui/report/export', ['reportid' => $this->get_reportid(), 'format' => 'xlsx']);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $mimetype = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
        $this->assertSame($mimetype, $response->getHeaderLine('Content-Type'));
        $this->assertStringStartsWith('PK', (string)$response->getBody());

        $response = $this->post('/webui/report/export', ['reportid' => $this->get_reportid(), 'format' => 'ods']);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $this->assertSame('application/vnd.oasis.opendocument.spreadsheet', $response->getHeaderLine('Content-Type'));

        $response = $this->post('/webui/report/export', ['reportid' => $this->get_reportid(), 'format' => 'html']);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $this->assertSame('text/html', $response->getHeaderLine('Content-Type'));
        $this->assertSame('nosniff', $response->getHeaderLine('X-Content-Type-Options'));
        $this->assertStringStartsWith('<!DOCTYPE html>', (string)$response->getBody());

        $response = $this->post('/webui/report/export', ['reportid' => $this->get_reportid(), 'format' => 'pdf']);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $this->assertSame('application/pdf', $response->getHeaderLine('Content-Type'));
        $this->assertStringStartsWith('%PDF-', (string)$response->getBody());

        $response = $this->post('/webui/report/export', ['reportid' => $this->get_reportid(), 'format' => 'docx']);
        $this->assertNotSame(200, $response->getStatusCode());

        $this->setGuestUser();
        $response = $this->post('/webui/report/export', ['reportid' => $this->get_reportid(), 'format' => 'csv']);
        $this->assertNotSame(200, $response->getStatusCode());
    }

    public function test_debug(): void {
        global $CFG;
        require_once(__DIR__ . '/../../../fixtures/broken_report.php');
        $this->setAdminUser();
        $body = ['reportid' => $this->get_reportid(), 'state' => ['multisearch' => 'Novak']];
        $brokenid = (int)\tool_mureport\mureport\util\registry::get_system_report(
            \tool_mureport\phpunit\fixtures\broken_report::class
        )->id;

        $CFG->debugdeveloper = false;
        $structure = json_decode((string)$this->post('/webui/report/structure', ['reportid' => $brokenid])->getBody(), true)['structure'];
        $this->assertFalse($structure['debugsql']);
        $this->assertStringContainsString('/admin/tool/mureport/management/configure.php', $structure['configureurl']);
        $this->assertNotSame(200, $this->post('/webui/report/debugsql', ['reportid' => $brokenid])->getStatusCode());
        $this->assertNotSame(200, $this->post('/webui/report/rows', ['reportid' => $brokenid])->getStatusCode());

        $CFG->debugdeveloper = true;
        $payload = json_decode((string)$this->post('/webui/report/rows', $body)->getBody(), true);
        $this->assertSame(['query', 'format', 'reads', 'memory'], array_keys($payload['performance']));
        $this->assertGreaterThan(0, $payload['performance']['reads']);
        $this->assertTrue(json_decode((string)$this->post('/webui/report/structure', ['reportid' => $body['reportid']])->getBody(), true)['structure']['debugsql']);

        $response = $this->post('/webui/report/debugsql', $body);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertNull($payload['error']);
        $this->assertSame(['count', 'rows'], array_column($payload['queries'], 'name'));
        $this->assertStringContainsString('SELECT COUNT(1)', $payload['queries'][0]['sql']);
        $this->assertStringContainsString('"' . $CFG->prefix . 'user" auser', $payload['queries'][0]['sql']);
        $this->assertStringNotContainsString('{user}', $payload['queries'][1]['sql']);
        $this->assertStringContainsString('%Novak%', $payload['queries'][1]['sql']);

        $response = $this->post('/webui/report/rows', ['reportid' => $brokenid]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $this->assertStringContainsString('nonexistingfield', $payload['dberror']);
        $this->assertArrayNotHasKey('rows', $payload);
        $payload = json_decode((string)$this->post('/webui/report/debugsql', ['reportid' => $brokenid])->getBody(), true);
        $this->assertStringContainsString('auser.nonexistingfield', $payload['queries'][1]['sql']);

        $user = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->setUser($user);
        $this->assertNotSame(200, $this->post('/webui/report/debugsql', $body)->getStatusCode());
        $this->assertNotSame(200, $this->post('/webui/report/rows', ['reportid' => $brokenid])->getStatusCode());
        $structure = json_decode((string)$this->post('/webui/report/structure', ['reportid' => $body['reportid']])->getBody(), true)['structure'];
        $this->assertFalse($structure['debugsql']);
        $this->assertNull($structure['configureurl']);
    }
}
