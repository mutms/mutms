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

namespace tool_mureport\phpunit\route\api\webui\picker;

use core\tests\router\route_testcase;
use GuzzleHttp\Psr7\Utils;
use tool_mureport\mureport\system_report\test_fixture_users;
use tool_mureport\picker\filtervalue\report_filter;
use tool_mureport\route\api\webui\picker\filtervalue;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Report filter values picker tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(filtervalue::class)]
#[CoversClass(report_filter::class)]
#[CoversClass(\tool_mureport\picker\filtervalue\base::class)]
#[Group('MuTMS')]
final class filtervalue_test extends route_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(filtervalue::class);
    }

    /**
     * Post JSON body to an endpoint.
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
     * Returns source of the country filter of the users report.
     *
     * @param string $filterid
     * @return array
     */
    private function get_source(string $filterid = 'auser:country'): array {
        $reportid = (int)\tool_mureport\mureport\util\registry::get_system_report(test_fixture_users::class)->id;
        return ['source' => report_filter::class, 'args' => [$reportid, '{}', $filterid]];
    }

    public function test_search(): void {
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $generator->create_user(['country' => 'CZ']);
        $generator->create_user(['country' => 'CZ']);
        $generator->create_user(['country' => 'SK']);
        $generator->create_user(['country' => 'AT']);
        $generator->create_user(['country' => 'DE', 'deleted' => 1]);

        $response = $this->post('/webui/picker/filtervalue/search', $this->get_source() + ['query' => '']);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $payload = json_decode((string)$response->getBody(), true);
        $values = array_column($payload['rows'], 'value');
        $this->assertContains('CZ', $values);
        $this->assertContains('SK', $values);
        $this->assertNotContains('DE', $values);
        $this->assertSame(count($values), $payload['total']);
        $this->assertFalse($payload['overflow']);
        $this->assertSame(50, $payload['perpage']);

        $payload = json_decode((string)$this->post('/webui/picker/filtervalue/search', $this->get_source()
            + ['query' => 'slova', 'exclude' => ['CZ']])->getBody(), true);
        $this->assertSame([['value' => 'SK', 'label' => 'Slovakia']], $payload['rows']);
        $payload = json_decode((string)$this->post('/webui/picker/filtervalue/search', $this->get_source()
            + ['query' => 'czech', 'exclude' => ['CZ']])->getBody(), true);
        $this->assertSame([], $payload['rows']);

        $response = $this->post('/webui/picker/filtervalue/labels', $this->get_source() + ['values' => ['CZ', 'DE', 'XX', 'a,b']]);
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
        $this->assertSame(['CZ' => 'Czechia'], json_decode((string)$response->getBody(), true)['labels']);

        $source = new report_filter(...$this->get_source()['args']);
        $this->assertTrue($source->are_allowed(['CZ', 'SK']));
        $this->assertFalse($source->are_allowed(['CZ', 'DE']));
        $this->assertSame('Country', $source->export_panel(true)['strings']['title']);
    }

    public function test_access(): void {
        $this->setAdminUser();
        $response = $this->post('/webui/picker/filtervalue/search', $this->get_source('auser:email') + ['query' => '']);
        $this->assertSame(400, $response->getStatusCode());
        $response = $this->post('/webui/picker/filtervalue/search', ['source' => 'tool_mureport\\picker\\filtervalue\\base',
            'args' => [], 'query' => '']);
        $this->assertSame(400, $response->getStatusCode());

        $this->setUser($this->getDataGenerator()->create_user());
        $response = $this->post('/webui/picker/filtervalue/search', $this->get_source() + ['query' => '']);
        $this->assertNotSame(200, $response->getStatusCode());
        $response = $this->post('/webui/picker/filtervalue/labels', $this->get_source() + ['values' => ['CZ']]);
        $this->assertNotSame(200, $response->getStatusCode());
    }
}
