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

namespace tool_mureport\route\api\webui\picker;

use core\param;
use core\router\require_login;
use core\router\route;
use core\router\scope\scopeset;
use core\router\schema\objects\array_of_strings;
use core\router\schema\objects\scalar_type;
use core\router\schema\objects\schema_object;
use core\router\schema\request_body;
use core\router\schema\response\content\payload_response_type;
use core\router\schema\response\payload_response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use tool_mureport\picker\filtervalue\base;
use tool_mulib\local\router\webui_scope;

/**
 * Endpoints of the report filter values picker family.
 *
 * The source class is reinstantiated from the request, its constructor makes the report and requires access;
 * only subclasses of tool_mureport\picker\filtervalue\base living in <component>\picker\filtervalue
 * namespaces of installed components are accepted.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(path: '/webui')]
class filtervalue {
    /**
     * One page of values offered by a source.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/picker/filtervalue/search',
        method: ['POST'],
        title: 'Search report filter values',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'source' => new scalar_type(param::RAW, required: true),
                        'args' => new array_of_strings(param::INT, param::RAW),
                        'query' => new scalar_type(param::RAW, required: true),
                        'exclude' => new array_of_strings(param::INT, param::RAW),
                        'page' => new scalar_type(param::INT),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function search(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $source = self::get_source($body);
        $query = $body['query'] ?? '';
        $page = $body['page'] ?? 0;
        $payload = $source->search(
            is_string($query) ? $query : '',
            self::get_values($body['exclude'] ?? []),
            is_scalar($page) ? (int)$page : 0
        );
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Labels of values, values that may not be picked are left out.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/picker/filtervalue/labels',
        method: ['POST'],
        title: 'Labels of report filter values',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'source' => new scalar_type(param::RAW, required: true),
                        'args' => new array_of_strings(param::INT, param::RAW),
                        'values' => new array_of_strings(param::INT, param::RAW),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function labels(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $labels = self::get_source($body)->labels(self::get_values($body['values'] ?? []));
        return new payload_response(payload: ['labels' => (object)$labels], request: $request, response: $response);
    }

    /**
     * Returns source of request.
     *
     * @param array $body
     * @return base
     */
    private static function get_source(array $body): base {
        base::require_browser_session();
        $class = $body['source'] ?? '';
        return base::instantiate(is_string($class) ? $class : '', (array)($body['args'] ?? []));
    }

    /**
     * Returns string values of request.
     *
     * @param mixed $values
     * @return string[]
     */
    private static function get_values(mixed $values): array {
        $result = [];
        foreach ((array)$values as $value) {
            if (is_scalar($value)) {
                $result[] = (string)$value;
            }
        }
        return $result;
    }
}
