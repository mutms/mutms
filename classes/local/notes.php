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

/**
 * Presenter notes.
 *
 * @package    mod_mudeck
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_mudeck\local;

/**
 * Presenter notes carried inside the Markdown.
 *
 * Marp keeps notes off the slide but not out of the Markdown, so they are removed
 * on the server for anybody who may not see them.
 */
final class notes {
    /**
     * Matches an HTML comment - how Marp carries both directives and notes.
     *
     * A comment that is never closed runs to the end of the Markdown, as it does in Marp.
     */
    private const COMMENT = '/<!--([\s\S]*?)(?:-->|\z)/';

    /** Matches a directive line, optionally in its spot form. */
    private const DIRECTIVE = '/^\s*_?([A-Za-z][\w-]*)\s*:/';

    /**
     * Directives a comment may hold and still be kept, same as ALLOWEDDIRECTIVES in js/esm/src/sanitize.ts.
     *
     * The client drops any other directive anyway, so there is no point in keeping it.
     */
    private const ALLOWEDDIRECTIVES = [
        'theme',
        'paginate',
        'header',
        'footer',
        'class',
        'backgroundColor',
        'backgroundImage',
        'backgroundPosition',
        'backgroundRepeat',
        'backgroundSize',
        'color',
        'transition',
        'marp',
    ];

    /**
     * Remove presenter notes, keeping directive comments untouched.
     *
     * Only comments made entirely of allowed directives are kept. This does not parse
     * Markdown, so a comment inside a code sample is removed too.
     *
     * @param string $markdown raw Marp Markdown
     * @return string Markdown without the notes
     */
    public static function strip(string $markdown): string {
        return (string)preg_replace_callback(self::COMMENT, function (array $matches): string {
            if (self::is_directive_comment($matches[1])) {
                return $matches[0];
            }
            return '';
        }, $markdown);
    }

    /**
     * Does the Markdown contain any presenter note?
     *
     * @param string $markdown
     * @return bool
     */
    public static function exist(string $markdown): bool {
        return self::strip($markdown) !== $markdown;
    }

    /**
     * Is the comment made of allowed directives only?
     *
     * @param string $body the inside of a comment
     * @return bool
     */
    private static function is_directive_comment(string $body): bool {
        $found = false;
        foreach (preg_split('/\R/', $body) as $line) {
            if (trim($line) === '') {
                continue;
            }
            if (!preg_match(self::DIRECTIVE, $line, $matches)) {
                return false;
            }
            if (!in_array($matches[1], self::ALLOWEDDIRECTIVES, true)) {
                return false;
            }
            $found = true;
        }
        return $found;
    }
}
