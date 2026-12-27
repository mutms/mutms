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
use mod_mudeck\local\part as local_part;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use tool_mulib\local\router\webui_scope;

/**
 * Part REST resource.
 *
 * A part is one Markdown document of a presentation, the unit of editing and ordering.
 * Every route here requires the capability to edit the presentation it belongs to.
 *
 * @package    mod_mudeck
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(path: '/webui')]
class part {
    /**
     * Delete a part, with everything that belongs to it.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @param int $partid
     * @return payload_response the remaining part ids, in order
     */
    #[route(
        path: '/part/{partid}',
        method: ['DELETE'],
        pathtypes: [
            new path_parameter(name: 'partid', type: param::INT),
        ],
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[scopeset(new webui_scope())]
    public function delete(
        ServerRequestInterface $request,
        ResponseInterface $response,
        int $partid,
    ): payload_response {
        ['part' => $part, 'mudeck' => $mudeck, 'cm' => $cm, 'context' => $context, 'course' => $course]
            = local_part::fetch_records($partid);

        require_login($course, false, $cm); // Includes the 'mod/mudeck:view' check.
        require_capability('mod/mudeck:edit', $context);

        local_part::delete($part, $context);

        return new payload_response(
            payload: ['order' => local_part::get_order($mudeck->id)],
            request: $request,
            response: $response,
        );
    }
}
