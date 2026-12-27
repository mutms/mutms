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
use core\exception\invalid_parameter_exception;
use core\exception\moodle_exception;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use tool_mureport\mureport\system_report;
use tool_mureport\mureport\util\configuration;
use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\registry;
use tool_mulib\local\router\webui_scope;

/**
 * Endpoints of the system report configuration editor.
 *
 * Every change carries the revision it is based on, changes of somebody else are reported
 * with the current configuration instead of being overwritten.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(path: '/webui')]
class configure {
    /**
     * Make report definition from request body and require configuration access.
     *
     * @param array $body
     * @return system_report
     */
    private static function get_definition(array $body): system_report {
        global $PAGE;

        if (!\core\session\manager::is_session_active() && !(defined('PHPUNIT_TEST') && PHPUNIT_TEST)) {
            throw new access_denied_exception('accessdenied', 'admin');
        }
        $context = \core\context\system::instance();
        require_capability('tool/mureport:managesystemreports', $context);
        $PAGE->set_context($context);
        return registry::make_definition((int)($body['reportid'] ?? 0));
    }

    /**
     * Returns list type from request body.
     *
     * @param array $body
     * @return string
     */
    private static function get_type(array $body): string {
        $type = $body['type'] ?? null;
        if ($type !== overlay::TYPE_COLUMN && $type !== overlay::TYPE_FILTER) {
            throw new invalid_parameter_exception('Invalid type');
        }
        return $type;
    }

    /**
     * Apply change and answer current configuration.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @param callable $change function(system_report $definition, array $body, int $revision): void
     * @return payload_response
     */
    private static function change(
        ServerRequestInterface $request,
        ResponseInterface $response,
        callable $change
    ): payload_response {
        $body = (array)$request->getParsedBody();
        $definition = self::get_definition($body);
        $error = null;
        try {
            $change($definition, $body, (int)($body['revision'] ?? 0));
        } catch (moodle_exception $e) {
            if ($e->errorcode !== 'error_reportchanged') {
                throw $e;
            }
            $error = get_string('error_reportchanged', 'tool_mureport');
        }
        $payload = configuration::export($definition) + ['error' => $error];
        return new payload_response(payload: $payload, request: $request, response: $response);
    }

    /**
     * Current configuration of report.
     *
     * Browser endpoint of the configuration editor: access control is the login session and
     * the capability, not OAuth scopes, hence unscoped; requests without a browser session are refused.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/load',
        method: ['POST'],
        title: 'Report configuration',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function load(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        return self::change($request, $response, fn() => null);
    }

    /**
     * Add column or filter.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/add',
        method: ['POST'],
        title: 'Add report column or filter',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'revision' => new scalar_type(param::INT, required: true),
                        'type' => new scalar_type(param::ALPHA, required: true),
                        'selector' => new scalar_type(param::RAW, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function add(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        return self::change($request, $response, function (system_report $definition, array $body, int $revision): void {
            overlay::add($definition, self::get_type($body), (string)($body['selector'] ?? ''), $revision);
        });
    }

    /**
     * Remove column or filter.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/remove',
        method: ['POST'],
        title: 'Remove report column or filter',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'revision' => new scalar_type(param::INT, required: true),
                        'type' => new scalar_type(param::ALPHA, required: true),
                        'selector' => new scalar_type(param::RAW, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function remove(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        return self::change($request, $response, function (system_report $definition, array $body, int $revision): void {
            overlay::remove($definition, self::get_type($body), (string)($body['selector'] ?? ''), $revision);
        });
    }

    /**
     * Move column to position.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/move',
        method: ['POST'],
        title: 'Move report column',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'revision' => new scalar_type(param::INT, required: true),
                        'selector' => new scalar_type(param::RAW, required: true),
                        'position' => new scalar_type(param::INT, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function move(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        return self::change($request, $response, function (system_report $definition, array $body, int $revision): void {
            $selector = (string)($body['selector'] ?? '');
            overlay::move($definition, overlay::TYPE_COLUMN, $selector, (int)($body['position'] ?? 0), $revision);
        });
    }

    /**
     * Change custom title, checks and preset of column or filter.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/entry',
        method: ['POST'],
        title: 'Change report column or filter',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'revision' => new scalar_type(param::INT, required: true),
                        'type' => new scalar_type(param::ALPHA, required: true),
                        'selector' => new scalar_type(param::RAW, required: true),
                        'values' => new array_of_things(),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function entry(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        return self::change($request, $response, function (system_report $definition, array $body, int $revision): void {
            $type = self::get_type($body);
            $selector = (string)($body['selector'] ?? '');
            $values = is_array($body['values'] ?? null) ? $body['values'] : [];
            $allowed = overlay::get_selector_flags($definition, $type, $selector);
            $changes = [];
            foreach ($allowed as $flag) {
                if (array_key_exists($flag, $values)) {
                    $changes[$flag] = (bool)$values[$flag];
                }
            }
            if (array_key_exists('title', $values)) {
                $changes['title'] = is_string($values['title']) ? $values['title'] : null;
            }
            if ($type === overlay::TYPE_COLUMN && array_key_exists('formatter', $values)) {
                $choices = configuration::get_formatter_choices($definition, $selector);
                $changes['formatter'] = is_string($values['formatter']) && isset($choices[$values['formatter']])
                    ? $values['formatter'] : null;
                $changes['format'] = null;
            }
            if ($type === overlay::TYPE_COLUMN && array_key_exists('format', $values)) {
                $formatter = array_key_exists('formatter', $changes) ? $changes['formatter']
                    : configuration::get_entry_formatter($definition, $selector);
                $format = configuration::clean_format_options($definition, $selector, $formatter, $values['format']);
                $changes['format'] = $format ?: null;
            }
            if ($type === overlay::TYPE_FILTER) {
                $filter = configuration::get_filter($definition, $selector);
                if ($filter && array_key_exists('preset', $values)) {
                    $changes['preset'] = (bool)$values['preset'];
                }
                if ($filter && array_key_exists('presetvalue', $values)) {
                    $changes['presetvalue'] = $filter->clean_value($values['presetvalue']);
                }
            }
            overlay::update_entry($definition, $type, $selector, $changes, $revision);
        });
    }

    /**
     * Change report setting, null returns it to the default.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/setting',
        method: ['POST'],
        title: 'Change report setting',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'revision' => new scalar_type(param::INT, required: true),
                        'name' => new scalar_type(param::ALPHA, required: true),
                        'value' => new scalar_type(param::BOOL),
                        'text' => new scalar_type(param::RAW),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function setting(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        return self::change($request, $response, function (system_report $definition, array $body, int $revision): void {
            $name = (string)($body['name'] ?? '');
            $types = overlay::get_setting_types();
            if (!isset($types[$name])) {
                throw new invalid_parameter_exception('Unknown setting');
            }
            if ($types[$name] === 'text') {
                $value = is_string($body['text'] ?? null) ? $body['text'] : null;
            } else {
                $value = isset($body['value']) ? (bool)$body['value'] : null;
            }
            overlay::set_setting($definition, $name, $value, $revision);
        });
    }

    /**
     * Filter descriptor for the preset value editor.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        path: '/configure/filter',
        method: ['POST'],
        title: 'Report filter for preset value',
        requestbody: new request_body(
            content: new payload_response_type(
                schema: new schema_object(
                    content: [
                        'reportid' => new scalar_type(param::INT, required: true),
                        'selector' => new scalar_type(param::RAW, required: true),
                    ],
                ),
            ),
        ),
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function filter(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        $body = (array)$request->getParsedBody();
        $definition = self::get_definition($body);
        $filter = configuration::get_filter($definition, (string)($body['selector'] ?? ''));
        $payload = ['filter' => $filter ? $filter->export_for_ui() + ['group' => ''] : null];
        return new payload_response(payload: $payload, request: $request, response: $response);
    }
}
