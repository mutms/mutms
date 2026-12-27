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

// phpcs:disable moodle.Files.LineLength.TooLong
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\route\api\webui;

use core\tests\router\route_testcase;
use GuzzleHttp\Psr7\Utils;
use tool_mureport\route\api\webui\configure;
use tool_mureport\route\api\webui\report;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Configuration editor endpoints tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(configure::class)]
#[CoversClass(\tool_mureport\mureport\util\configuration::class)]
#[Group('MuTMS')]
final class configure_test extends route_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(configure::class);
        $this->add_class_routes_to_route_loader(report::class);
    }

    /**
     * Post JSON body to endpoint and decode successful answer.
     *
     * @param string $path
     * @param array $body
     * @param int $status expected status
     * @return array
     */
    private function post(string $path, array $body, int $status = 200): array {
        $response = $this->process_api_request(
            'POST',
            $path,
            ['HTTP_ACCEPT' => 'application/json', 'Content-Type' => 'application/json', 'X-Moodle-Sesskey' => sesskey()],
            Utils::streamFor(json_encode($body)),
        );
        $this->assertSame($status, $response->getStatusCode(), (string)$response->getBody());
        return (array)json_decode((string)$response->getBody(), true);
    }

    /**
     * Returns id of the users report.
     *
     * @return int
     */
    private function get_reportid(): int {
        return (int)\tool_mureport\mureport\util\registry::get_system_report(test_fixture_users::class)->id;
    }

    /**
     * Returns filter item of payload.
     *
     * @param array $payload
     * @param string $selector
     * @return array
     */
    private function get_filter(array $payload, string $selector): array {
        foreach ($payload['filters']['items'] as $item) {
            if ($item['selector'] === $selector) {
                return $item;
            }
        }
        $this->fail('Filter not found: ' . $selector);
    }

    public function test_load(): void {
        $this->setAdminUser();
        $reportid = $this->get_reportid();

        $payload = $this->post('/webui/configure/load', ['reportid' => $reportid]);
        $this->assertSame($reportid, $payload['reportid']);
        $this->assertSame(1, $payload['revision']);
        $this->assertNull($payload['error']);
        $this->assertFalse($payload['columns']['configured']);
        $this->assertSame(
            ['auser:fullname', 'auser:identityfields', 'auser:lastaccess', 'auser:suspended', 'auser:actions'],
            array_column($payload['columns']['entries'], 'selector')
        );
        $this->assertSame(['checkcolumn' => true, 'checkcell' => true], $payload['columns']['entries'][0]['flags']);
        $this->assertSame(['showtitle' => false], $payload['columns']['entries'][4]['flags']);
        $this->assertTrue($payload['columns']['entries'][4]['actions']);
        $this->assertSame('User', $payload['columns']['entries'][0]['group']);
        $this->assertContains('auser:email', array_column($payload['columns']['addable'], 'selector'));

        $suspended = $this->get_filter($payload, 'auser:suspended');
        $this->assertTrue($suspended['offered']);
        $this->assertTrue($suspended['preset']);
        $this->assertSame(['value' => 0], $suspended['presetvalue']);
        $this->assertSame('boolean', $suspended['type']);
        $this->assertFalse($this->get_filter($payload, 'auser:lang')['offered']);
        $profile = $this->get_filter($payload, 'auser:allprofilefields');
        $this->assertFalse($profile['presetallowed']);
        $this->assertNull($profile['type']);

        $this->assertSame(['checkfilter' => true, 'multisearch' => true], $this->get_filter($payload, 'auser:email')['flags']);
        $this->assertSame(['checkfilter' => true, 'multisearch' => false], $this->get_filter($payload, 'auser:city')['flags']);
        $this->assertSame(['checkfilter' => true], $suspended['flags']);

        $settings = ['configured' => false, 'export' => null, 'exportdefault' => true, 'multisearch' => null, 'multisearchlabel' => null,
            'multisearchlabeldefault' => 'Search users'];
        $this->assertSame($settings, $payload['settings']);
        $this->assertStringContainsString('/admin/tool/mureport/action/report/reset.php', $payload['reseturl']);
    }

    public function test_changes(): void {
        $this->setAdminUser();
        $reportid = $this->get_reportid();
        $body = ['reportid' => $reportid];

        $payload = $this->post('/webui/configure/add', $body + ['revision' => 1, 'type' => 'column', 'selector' => 'auser:email']);
        $this->assertNull($payload['error']);
        $this->assertSame(2, $payload['revision']);
        $this->assertTrue($payload['columns']['configured']);
        $this->assertSame('auser:email', end($payload['columns']['entries'])['selector']);

        $payload = $this->post('/webui/configure/move', $body + ['revision' => 2, 'selector' => 'auser:email', 'position' => 0]);
        $this->assertSame('auser:email', $payload['columns']['entries'][0]['selector']);

        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 3, 'type' => 'column', 'selector' => 'auser:email',
            'values' => ['title' => 'Work {$a->title}', 'checkcell' => false, 'showtitle' => true]]);
        $this->assertSame('Work {$a->title}', $payload['columns']['entries'][0]['customtitle']);
        $this->assertSame(['checkcolumn' => true, 'checkcell' => false], $payload['columns']['entries'][0]['flags']);
        $this->assertSame([], $payload['columns']['entries'][0]['formatters']);

        $fullname = fn(array $payload): array => current(array_filter(
            $payload['columns']['entries'],
            fn(array $entry): bool => $entry['selector'] === 'auser:fullname'
        ));
        $this->assertSame(['fullname', 'link', 'picturelink', 'picturelinkstatus'], array_column($fullname($payload)['formatters'], 'id'));
        $this->assertSame('picturelinkstatus', $fullname($payload)['defaultformatter']);
        $this->assertNull($fullname($payload)['formatter']);
        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 4, 'type' => 'column', 'selector' => 'auser:fullname',
            'values' => ['formatter' => 'link']]);
        $this->assertSame('link', $fullname($payload)['formatter']);
        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 5, 'type' => 'column', 'selector' => 'auser:fullname',
            'values' => ['formatter' => 'unknown']]);
        $this->assertNull($fullname($payload)['formatter']);
        $this->assertSame([], $fullname($payload)['formatoptions']);

        $payload = $this->post('/webui/configure/remove', $body + ['revision' => 6, 'type' => 'column', 'selector' => 'auser:suspended']);
        $this->assertNotContains('auser:suspended', array_column($payload['columns']['entries'], 'selector'));

        $payload = $this->post('/webui/configure/add', $body + ['revision' => 7, 'type' => 'filter', 'selector' => 'auser:lang']);
        $this->assertTrue($this->get_filter($payload, 'auser:lang')['offered']);
        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 8, 'type' => 'filter', 'selector' => 'auser:confirmed',
            'values' => ['preset' => true, 'presetvalue' => ['value' => 1], 'checkfilter' => false]]);
        $confirmed = $this->get_filter($payload, 'auser:confirmed');
        $this->assertTrue($confirmed['preset']);
        $this->assertSame(['value' => 1], $confirmed['presetvalue']);
        $this->assertSame(['checkfilter' => false], $confirmed['flags']);
        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 9, 'type' => 'filter', 'selector' => 'auser:confirmed',
            'values' => ['presetvalue' => ['value' => 'broken']]]);
        $this->assertNull($this->get_filter($payload, 'auser:confirmed')['presetvalue']);

        $settings = ['configured' => true, 'export' => false, 'exportdefault' => true, 'multisearch' => null, 'multisearchlabel' => null,
            'multisearchlabeldefault' => 'Search users'];
        $payload = $this->post('/webui/configure/setting', $body + ['revision' => 10, 'name' => 'export', 'value' => false]);
        $this->assertSame($settings, $payload['settings']);
        $payload = $this->post('/webui/configure/setting', $body + ['revision' => 11, 'name' => 'export']);
        $this->assertSame(['configured' => false, 'export' => null] + $settings, $payload['settings']);
        $this->post('/webui/configure/setting', $body + ['revision' => 12, 'name' => 'other', 'value' => true], 400);

        $payload = $this->post('/webui/configure/remove', $body + ['revision' => 7, 'type' => 'filter', 'selector' => 'auser:lang']);
        $this->assertSame(get_string('error_reportchanged', 'tool_mureport'), $payload['error']);
        $this->assertSame(12, $payload['revision']);
        $this->assertTrue($this->get_filter($payload, 'auser:lang')['offered']);

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:confirmed' => null, 'auser:suspended' => ['value' => 0]], $report->get_preset_filters());

        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 12, 'type' => 'filter', 'selector' => 'auser:city',
            'values' => ['multisearch' => true]]);
        $this->assertTrue($this->get_filter($payload, 'auser:city')['flags']['multisearch']);
        $payload = $this->post('/webui/configure/setting', $body + ['revision' => 13, 'name' => 'multisearchlabel', 'text' => ' Find people ']);
        $this->assertSame('Find people', $payload['settings']['multisearchlabel']);
        $payload = $this->post('/webui/configure/setting', $body + ['revision' => 14, 'name' => 'multisearch', 'value' => false]);
        $this->assertFalse($payload['settings']['multisearch']);

        $report = test_fixture_users::make_instance();
        $this->assertSame([], $report->get_multisearch_filters());
        $this->assertNull($report->export_structure()['multisearch']);
        $this->post('/webui/configure/setting', $body + ['revision' => 15, 'name' => 'multisearch']);
        $report = test_fixture_users::make_instance();
        $expected = ['auser:fullname', 'auser:username', 'auser:idnumber', 'auser:email', 'auser:id', 'auser:city'];
        $this->assertSame($expected, array_keys($report->get_multisearch_filters()));
        $this->assertSame('Find people', $report->export_structure()['multisearch']);
        $this->post('/webui/configure/setting', $body + ['revision' => 16, 'name' => 'multisearchlabel', 'text' => '']);
        $this->assertSame('Search users', test_fixture_users::make_instance()->export_structure()['multisearch']);
    }

    public function test_format_options(): void {
        $this->setAdminUser();
        $body = ['reportid' => $this->get_reportid()];
        $entry = fn(array $payload): array => current(array_filter(
            $payload['columns']['entries'],
            fn(array $entry): bool => $entry['selector'] === 'auser:timecreated'
        ));

        $payload = $this->post('/webui/configure/add', $body + ['revision' => 1, 'type' => 'column', 'selector' => 'auser:timecreated']);
        $options = $entry($payload)['formatoptions'];
        $this->assertSame(['format'], array_column($options, 'name'));
        $this->assertSame('strftimedatetimeshort', $options[0]['default']);
        $this->assertNull($options[0]['value']);
        $this->assertCount(4, $options[0]['choices']);

        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 2, 'type' => 'column', 'selector' => 'auser:timecreated',
            'values' => ['format' => ['format' => 'strftimedatetime', 'other' => 'x']]]);
        $this->assertSame('strftimedatetime', $entry($payload)['formatoptions'][0]['value']);

        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 3, 'type' => 'column', 'selector' => 'auser:timecreated',
            'values' => ['format' => ['format' => 'strftimedate']]]);
        $this->assertNull($entry($payload)['formatoptions'][0]['value']);

        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 4, 'type' => 'column', 'selector' => 'auser:timecreated',
            'values' => ['format' => ['format' => 'strftimedaydatetime']]]);
        $this->assertSame('strftimedaydatetime', $entry($payload)['formatoptions'][0]['value']);
        $payload = $this->post('/webui/configure/entry', $body + ['revision' => 5, 'type' => 'column', 'selector' => 'auser:timecreated',
            'values' => ['formatter' => 'date']]);
        $this->assertSame('date', $entry($payload)['formatter']);
        $this->assertNull($entry($payload)['formatoptions'][0]['value']);
        $this->assertSame('strftimedate', $entry($payload)['formatoptions'][0]['default']);
    }

    public function test_filter(): void {
        $this->setAdminUser();
        $body = ['reportid' => $this->get_reportid()];

        $payload = $this->post('/webui/configure/filter', $body + ['selector' => 'auser:suspended']);
        $this->assertSame('auser:suspended', $payload['filter']['id']);
        $this->assertSame('boolean', $payload['filter']['type']);
        $this->assertNull($this->post('/webui/configure/filter', $body + ['selector' => 'auser:allprofilefields'])['filter']);
        $this->assertNull($this->post('/webui/configure/filter', $body + ['selector' => 'auser:unknown'])['filter']);
    }

    public function test_structure(): void {
        $this->setAdminUser();
        $body = ['reportid' => $this->get_reportid()];

        $payload = $this->post('/webui/report/structure', $body);
        $this->assertTrue($payload['structure']['configurable']);
        $this->post('/webui/configure/remove', $body + ['revision' => 1, 'type' => 'column', 'selector' => 'auser:suspended']);
        $payload = $this->post('/webui/report/structure', $body);
        $this->assertNotContains('auser:suspended', array_column($payload['structure']['columns'], 'id'));
    }

    public function test_access(): void {
        $body = ['reportid' => $this->get_reportid()];
        $user = $this->getDataGenerator()->create_user();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/user:update', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->setUser($user);

        $paths = ['/webui/configure/load', '/webui/configure/add', '/webui/configure/remove', '/webui/configure/move', '/webui/configure/entry',
            '/webui/configure/setting', '/webui/configure/filter'];
        foreach ($paths as $path) {
            $response = $this->process_api_request(
                'POST',
                $path,
                ['HTTP_ACCEPT' => 'application/json', 'Content-Type' => 'application/json', 'X-Moodle-Sesskey' => sesskey()],
                Utils::streamFor(json_encode($body + ['revision' => 1, 'type' => 'column', 'selector' => 'auser:email',
                    'position' => 0, 'name' => 'export'])),
            );
            $this->assertNotSame(200, $response->getStatusCode(), $path);
        }
        $this->assertFalse($this->post('/webui/report/structure', $body)['structure']['configurable']);
    }
}
