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

namespace mod_mudeck\route\api\webui;

use core\param;
use core\router\require_login;
use core\router\route;
use core\router\scope\scopeset;
use core\router\schema\parameters\path_parameter;
use core\router\schema\response\payload_response;
use mod_mudeck\local\session;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use tool_mulib\local\router\webui_scope;

/**
 * The presentation has been left, so the session stops looking live to other devices.
 *
 * @package    mod_mudeck
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(path: '/webui')]
class session_end {
    /**
     * End the session.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @param int $sessionid
     * @return payload_response
     */
    #[route(
        path: '/session/{sessionid}/end',
        method: ['POST'],
        pathtypes: [
            new path_parameter(name: 'sessionid', type: param::INT),
        ],
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function end(
        ServerRequestInterface $request,
        ResponseInterface $response,
        int $sessionid,
    ): payload_response {
        global $USER;

        ['session' => $session, 'mudeck' => $mudeck, 'cm' => $cm, 'context' => $context, 'course' => $course]
            = session::fetch_records($sessionid, $USER->id);

        require_login($course, false, $cm); // Includes the 'mod/mudeck:view' check.
        require_capability('mod/mudeck:syncdevices', $context);
        require_capability('mod/mudeck:fullaccess', $context);
        if (!$mudeck->allowdevicesync) {
            throw new \core\exception\moodle_exception('nopermissions', 'error', '', 'device sync');
        }

        session::end($session);

        return new payload_response(
            payload: ['success' => true],
            request: $request,
            response: $response,
        );
    }
}
