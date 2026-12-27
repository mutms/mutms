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
use core\router\route;
use core\router\scope\scopeset;
use core\router\schema\parameters\path_parameter;
use core\router\schema\response\payload_response;
use core\router\require_login;
use mod_mudeck\local\completed;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use tool_mulib\local\router\webui_scope;

/**
 * Completion by reaching the end, posted once by the viewer.
 *
 * @package    mod_mudeck
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(path: '/webui')]
class presentation_reached_end {
    /**
     * The user watching this presentation has reached its last slide.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @param int $cmid
     * @return payload_response
     */
    #[route(
        path: '/presentation/{cmid}/reached-end',
        method: ['POST'],
        pathtypes: [
            new path_parameter(name: 'cmid', type: param::INT),
        ],
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function reached(
        ServerRequestInterface $request,
        ResponseInterface $response,
        int $cmid,
    ): payload_response {
        global $DB, $USER;

        [$course, $cm] = get_course_and_cm_from_cmid($cmid, 'mudeck');
        require_login($course, false, $cm); // Includes the 'mod/mudeck:view' check.
        require_capability('mod/mudeck:present', $cm->context);

        $mudeck = $DB->get_record('mudeck', ['id' => $cm->instance], '*', MUST_EXIST);
        if (completed::is_wanted($mudeck, $cm)) {
            completed::record($mudeck, $cm, (int)$USER->id);
        }

        return new payload_response(
            payload: ['success' => true],
            request: $request,
            response: $response,
        );
    }
}
