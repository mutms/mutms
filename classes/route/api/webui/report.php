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

namespace tool_mureport\route\api\webui;

use core\param;
use core\router\require_login;
use core\router\route;
use core\router\scope\scopeset;
use core\router\schema\objects\array_of_things;
use core\router\schema\objects\scalar_type;
use core\router\schema\objects\schema_object;
use core\router\schema\request_body;
use core\router\schema\response\content\payload_response_type;
use core\router\schema\response\payload_response;
use core\exception\access_denied_exception;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use tool_mureport\mureport\request;
use tool_mureport\mureport\system_report;
use tool_mureport\mureport\writer;
use tool_mureport\mureport\util\export;
use tool_mureport\mureport\util\preferences;
use tool_mureport\mureport\util\registry;
use tool_mureport\mureport\util\saved_filters;
use tool_mulib\local\router\webui_scope;

/**
 * Data endpoints of reports.
 *
 * Every request carries the report address (report id and constraint values) and is checked
 * with the same access checks as report pages, the body contains only what cannot widen access.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(path: '/webui')]
class report {
    /**
     * Make report from the address in request body and require access.
     *
     * @param array $body
     * @return system_report
     */
    private static function get_report(array $body): system_report {
        global $PAGE;

        if (!\core\session\manager::is_session_active() && !(defined('PHPUNIT_TEST') && PHPUNIT_TEST)) {
            throw new access_denied_exception('accessdenied', 'admin');
        }
        $constraints = is_array($body['constraints'] ?? null) ? $body['constraints'] : [];
        $report = registry::make_report((int)($body['reportid'] ?? 0), $constraints);
        $report->require_access();
        $PAGE->set_context($report->get_context());
        return $report;
    }

    /**
     * Returns report request from body state.
     *
     * @param array $body
     * @return request
     */
    private static function get_request(array $body): request {
        return request::from_array(is_array($body['state'] ?? null) ? $body['state'] : []);
    }

    /**
     * One page of rows with count.
     *
     * Browser endpoint of report pages: access control is the login session and the report,
     * not OAuth scopes, hence unscoped; requests without a browser session are refused.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/rows',
        method: ['POST'],
        title: 'Report rows',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'state' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function rows(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        global $CFG, $DB;

        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        $query = $report->get_query();
        $reportrequest = self::get_request($body);
        $start = microtime(true);
        $reads = $DB->perf_get_reads();
        try {
            $result = $query->get_page($reportrequest);
        } catch (\dml_exception $e) {
            if (!system_report::can_debug_sql()) {
                throw $e;
            }
            $payload = ['dberror' => trim($e->getMessage() . "\n" . $e->debuginfo)];
            return new payload_response(payload: $payload, request: $request, response: $response);
        }
        $querytime = microtime(true) - $start;
        $start = microtime(true);
        $rows = $result->export_rows();
        $payload = [
            'count' => $result->count,
            'page' => $result->page,
            'pagesize' => $result->pagesize,
            'sorting' => $query->get_sorting($reportrequest),
            'rows' => $rows,
            'notifications' => self::fetch_notifications(),
        ];
        if (!empty($CFG->debugdeveloper)) {
            $payload['performance'] = [
                'query' => (int)round($querytime * 1000),
                'format' => (int)round((microtime(true) - $start) * 1000),
                'reads' => $DB->perf_get_reads() - $reads,
                'memory' => (int)round(memory_get_peak_usage() / 1048576),
            ];
        }
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * SQL of count and page queries for administrators with developer debugging, nothing is executed.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/debugsql',
        method: ['POST'],
        title: 'Report SQL',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'state' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function debugsql(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        if (!system_report::can_debug_sql()) {
            throw new access_denied_exception('accessdenied', 'admin');
        }
        try {
            $queries = [];
            foreach ($report->get_query()->get_debug_sql(self::get_request($body)) as $name => $sql) {
                $queries[] = ['name' => $name, 'sql' => $sql->export_debug_query()];
            }
            $payload = ['queries' => $queries, 'error' => null];
        } catch (\Throwable $e) {
            $payload = ['queries' => [], 'error' => get_class($e) . ': ' . $e->getMessage()];
        }
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Report structure, for reload after configuration changes.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/structure',
        method: ['POST'],
        title: 'Report structure',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function structure(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $report = self::get_report((array)$request->getParsedBody());
        $payload = ['structure' => $report->export_structure()];
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Returns notifications queued by actions, they are shown as toasts.
     *
     * @return array list of ['message' => HTML, 'type' => success, info, warning or error]
     */
    private static function fetch_notifications(): array {
        return array_map(fn(\core\output\notification $notification): array => [
            'message' => $notification->get_message(),
            'type' => $notification->get_message_type(),
        ], \core\notification::fetch());
    }

    /**
     * Rows by keys, for refresh of rows after actions.
     *
     * Keys of rows that do not match the report state any more are returned as missing.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/refresh',
        method: ['POST'],
        title: 'Refresh report rows',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'state' => new array_of_things(),
                        'keys' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function refresh(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        $keys = is_array($body['keys'] ?? null) ? $body['keys'] : [];
        $result = $report->get_query()->get_rows(self::get_request($body), $keys);
        $payload = [
            'rows' => $result->export_rows(),
            'missing' => $result->missing,
            'notifications' => self::fetch_notifications(),
        ];
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Options of one filter, present values of rows the viewer may see for filters that offer only them.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/filteroptions',
        method: ['POST'],
        title: 'Report filter options',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'filter' => new scalar_type(param::RAW, required: true),
                        'selected' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function filteroptions(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        $filterid = is_string($body['filter'] ?? null) ? $body['filter'] : '';
        $selected = is_array($body['selected'] ?? null) ? $body['selected'] : [];
        $options = $report->get_query()->get_filter_options($filterid, $selected);
        if ($options === null) {
            throw new \core\exception\invalid_parameter_exception('Invalid filter');
        }
        return new payload_response(payload: ['options' => $options], request: $request, response: $response);
    }

    /**
     * Returns payload with saved filters of the current user.
     *
     * @param system_report $report
     * @param array $extra
     * @return array
     */
    private static function saved_filters_payload(system_report $report, array $extra = []): array {
        return $extra + [
            'cansave' => saved_filters::can_save(),
            'savedfilters' => saved_filters::get_list($report),
        ];
    }

    /**
     * Saved filters of the current user.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/savedfilters',
        method: ['POST'],
        title: 'Report saved filters',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function savedfilters(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $report = self::get_report((array)$request->getParsedBody());
        return new payload_response(payload: self::saved_filters_payload($report), request: $request, response: $response);
    }

    /**
     * Save current filter values as a new saved filter, or replace values of an own saved filter.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/savedfilters/save',
        method: ['POST'],
        title: 'Save report filters',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'id' => new scalar_type(param::INT),
                        'name' => new scalar_type(param::RAW, required: true),
                        'filters' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function savefilters(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        $id = saved_filters::save(
            $report,
            empty($body['id']) ? null : (int)$body['id'],
            is_string($body['name'] ?? null) ? $body['name'] : '',
            is_array($body['filters'] ?? null) ? $body['filters'] : [],
        );
        $payload = self::saved_filters_payload($report, ['id' => $id]);
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Rename own saved filter.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/savedfilters/rename',
        method: ['POST'],
        title: 'Rename saved report filters',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'id' => new scalar_type(param::INT, required: true),
                        'name' => new scalar_type(param::RAW, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function renamefilters(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        saved_filters::rename($report, (int)($body['id'] ?? 0), is_string($body['name'] ?? null) ? $body['name'] : '');
        return new payload_response(payload: self::saved_filters_payload($report), request: $request, response: $response);
    }

    /**
     * Delete own saved filter.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/savedfilters/delete',
        method: ['POST'],
        title: 'Delete saved report filters',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'id' => new scalar_type(param::INT, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function deletefilters(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        saved_filters::delete($report, (int)($body['id'] ?? 0));
        return new payload_response(payload: self::saved_filters_payload($report), request: $request, response: $response);
    }

    /**
     * Change report preferences of the current user.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/report/preferences',
        method: ['POST'],
        title: 'Report preferences',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'pagesize' => new scalar_type(param::INT),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function preferences(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        if (array_key_exists('pagesize', $body)) {
            preferences::set_page_size($report, empty($body['pagesize']) ? null : (int)$body['pagesize']);
        }
        $payload = [
            'pagesize' => preferences::get_page_size($report),
            'pagesizepreference' => preferences::get_page_size_preference(),
        ];
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Export all rows matching filters, multi-search and sorting into a file.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return ResponseInterface file download
     */
    #[route(
        path: '/report/export',
        method: ['POST'],
        title: 'Export report',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'constraints' => new array_of_things(),
                        'state' => new array_of_things(),
                        'format' => new scalar_type(param::ALPHANUM, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function export(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        $body = (array)$request->getParsedBody();
        $report = self::get_report($body);
        if (!$report->is_export_allowed()) {
            throw new \core\exception\moodle_exception('error_exportnotallowed', 'tool_mureport');
        }
        $writer = writer::create((string)($body['format'] ?? ''));

        \core_php_time_limit::raise(export::TIME_LIMIT);
        raise_memory_limit(MEMORY_EXTRA);
        $filepath = make_request_directory() . '/export.' . $writer->get_extension();
        export::write($report, self::get_request($body), $writer, $filepath);

        $filename = export::get_filename($report, $writer);
        $ascii = preg_replace('/[^A-Za-z0-9 ._-]/', '_', $filename);
        return $response
            ->withHeader('Content-Type', $writer->get_mimetype())
            ->withHeader('Content-Disposition', 'attachment; filename="' . $ascii . '"; filename*=UTF-8\'\''
                . rawurlencode($filename))
            ->withHeader('Content-Length', (string)filesize($filepath))
            ->withHeader('Cache-Control', 'no-store')
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withBody(\GuzzleHttp\Psr7\Utils::streamFor(fopen($filepath, 'rb')));
    }
}
