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

namespace tool_mulib\phpunit\local\router;

use core\api\repository\api_token_repository;
use core\api\token_manager;
use core\context\system;
use core\di;
use core\tests\router\route_testcase;
use GuzzleHttp\Psr7\Utils;
use tool_mulib\local\router\webui_scope;
use tool_mulib\route\api\webui\picker\cohort;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Internal scope tests.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(webui_scope::class)]
#[Group('MuTMS')]
final class webui_scope_test extends route_testcase {
    public function test_scope(): void {
        $this->assertSame('tool_mulib:webui', webui_scope::get_identifier());
        $this->assertNotEmpty(webui_scope::get_summary());
        $this->assertNotEmpty(webui_scope::get_description());

        // Tokens can be granted only scopes from the scope map.
        $map = di::get(\core\router\scope\util::class)->get_scope_map();
        $this->assertNotEmpty($map);
        $this->assertArrayNotHasKey('tool_mulib:webui', $map);
        $this->assertNotContains(webui_scope::class, $map);
    }

    public function test_route(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(cohort::class);
        $admin = get_admin();
        $body = [
            'source' => \tool_mulib\picker\cohort\context_cohorts::class,
            'args' => [system::instance()->id],
            'query' => '',
            'exclude' => [],
        ];

        // Any token is rejected, the webui scope cannot be granted.
        $repository = di::get(api_token_repository::class);
        $token = $repository->create_token('Test', 'correctsecret', $admin->id, ['core_user:user:read']);
        $bearer = rtrim(token_manager::TOKEN_PREFIX . base64_encode("{$token->get_id()}/correctsecret"), '=');
        $response = $this->process_api_request(
            'POST',
            '/webui/picker/cohort/search',
            ['HTTP_ACCEPT' => 'application/json', 'Content-Type' => 'application/json', 'Authorization' => "Bearer {$bearer}"],
            Utils::streamFor(json_encode($body)),
        );
        $this->assertSame(403, $response->getStatusCode(), (string)$response->getBody());
        $this->assertSame('insufficientscope', json_decode((string)$response->getBody())->errorcode);

        // Browser session works.
        $this->setUser($admin);
        $response = $this->process_api_request(
            'POST',
            '/webui/picker/cohort/search',
            ['HTTP_ACCEPT' => 'application/json', 'Content-Type' => 'application/json', 'X-Moodle-Sesskey' => sesskey()],
            Utils::streamFor(json_encode($body)),
        );
        $this->assertSame(200, $response->getStatusCode(), (string)$response->getBody());
    }
}
