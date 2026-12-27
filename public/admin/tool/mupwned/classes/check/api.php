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

namespace tool_mupwned\check;

use core\check\check;
use core\check\result;
use tool_mupwned\local\blocker;

/**
 * Status check of Have I Been Pwned API access.
 *
 * @package     tool_mupwned
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class api extends check {
    /** @var string first 5 characters of SHA-1 hash of 'password' */
    private const TEST_PREFIX = '5BAA6';
    /** @var string rest of SHA-1 hash of 'password' */
    private const TEST_SUFFIX = '1E4C9B93F3F0682250B6CF8331B7EE68FD8';

    #[\Override]
    public function get_action_link(): ?\action_link {
        return new \action_link(
            new \core\url('/admin/settings.php', ['section' => 'tool_mupwned_settings']),
            get_string('pluginname', 'tool_mupwned')
        );
    }

    #[\Override]
    public function get_result(): result {
        if (!get_config('tool_mupwned', 'enabled')) {
            return new result(result::NA, get_string('checkapi_disabled', 'tool_mupwned'));
        }

        $error = null;
        $response = blocker::fetch_range(self::TEST_PREFIX, $error);
        if ($response === null) {
            $details = get_string('checkapi_details', 'tool_mupwned', ['url' => blocker::API_URL, 'error' => s($error)]);
            return new result(result::ERROR, get_string('checkapi_error', 'tool_mupwned'), $details);
        }
        if (!str_contains($response, self::TEST_SUFFIX)) {
            $details = get_string('checkapi_details', 'tool_mupwned', ['url' => blocker::API_URL, 'error' => 'Invalid response']);
            return new result(result::ERROR, get_string('checkapi_error', 'tool_mupwned'), $details);
        }
        return new result(result::OK, get_string('checkapi_ok', 'tool_mupwned'));
    }
}
