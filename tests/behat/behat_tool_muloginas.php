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

require_once(__DIR__ . '/../../../../../lib/behat/behat_base.php');

/**
 * Log-in-as behat steps.
 *
 * @package     tool_muloginas
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_tool_muloginas extends behat_base {
    /**
     * Open Log in as link from popup in a simulated new Incognito window.
     *
     * All browser cookies are deleted, which means the current session is lost in browser,
     * this is similar to opening a brand-new Incognito window.
     *
     * @When I open the Log in as link in a new Incognito window
     */
    public function i_open_loginas_link_in_new_incognito_window(): void {
        $link = $this->find('css', 'a[href*="/admin/tool/muloginas/loginas.php?token="]');
        $url = $link->getAttribute('href');

        $session = $this->getSession();
        $session->reset();
        $session->visit($url);
        $this->wait_for_pending_js();
    }
}
