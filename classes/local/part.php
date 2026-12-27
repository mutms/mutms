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
 * Parts of a presentation.
 *
 * @package    mod_mudeck
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_mudeck\local;

use mod_mudeck\event\part_created;
use mod_mudeck\event\part_deleted;
use mod_mudeck\event\part_updated;
use stdClass;

/**
 * A part is one Markdown document - the unit of ownership, ordering and editing.
 */
final class part {
    /**
     * Module context of a presentation, needed to report what happened to its parts.
     *
     * @param stdClass $mudeck
     * @return \context_module
     */
    private static function context(stdClass $mudeck): \context_module {
        $cm = get_coursemodule_from_instance('mudeck', $mudeck->id, $mudeck->course, false, MUST_EXIST);
        return \context_module::instance($cm->id);
    }

    /**
     * Report what happened to a part, reading it back so the event carries the whole record.
     *
     * @param int $partid
     * @param stdClass $mudeck
     * @param string $eventclass one of the part events
     */
    private static function report(int $partid, stdClass $mudeck, string $eventclass): void {
        global $DB;

        $part = $DB->get_record('mudeck_part', ['id' => $partid], '*', MUST_EXIST);
        $eventclass::create_from_part($part, self::context($mudeck))->trigger();
    }

    /**
     * Where the next part goes: at the end.
     *
     * @param int $mudeckid
     * @return int
     */
    private static function next_sortorder(int $mudeckid): int {
        global $DB;
        return (int)$DB->get_field_sql(
            'SELECT COALESCE(MAX(sortorder), 0) + 1 FROM {mudeck_part} WHERE mudeckid = ?',
            [$mudeckid]
        );
    }

    /**
     * The first part of a presentation.
     *
     * @param int $mudeckid
     * @return stdClass|null
     */
    public static function get_single(int $mudeckid): ?stdClass {
        global $DB;
        $records = $DB->get_records('mudeck_part', ['mudeckid' => $mudeckid], 'sortorder ASC, id ASC', '*', 0, 1);
        return $records ? reset($records) : null;
    }

    /**
     * Does the part hold any slides?
     *
     * Empty parts render no slides at all, they are not shown as a blank slide.
     *
     * @param stdClass|null $part
     * @return bool
     */
    public static function has_content(?stdClass $part): bool {
        return $part !== null && trim($part->content ?? '') !== '';
    }

    /**
     * Every part of a presentation, in the order they are shown.
     *
     * @param int $mudeckid
     * @return stdClass[] keyed by part id
     */
    public static function get_all(int $mudeckid): array {
        global $DB;
        return $DB->get_records('mudeck_part', ['mudeckid' => $mudeckid], 'sortorder ASC, id ASC');
    }

    /**
     * The part ids of a presentation, in the order they are shown.
     *
     * @param int $mudeckid
     * @return int[]
     */
    public static function get_order(int $mudeckid): array {
        return array_values(array_map(fn($one) => (int)$one->id, self::get_all($mudeckid)));
    }

    /**
     * The records a part hangs off: the part, its presentation, course module, context and course.
     *
     * Fetching only; the caller decides who may do what.
     *
     * @param int $partid
     * @return array{part: stdClass, mudeck: stdClass, cm: stdClass, context: \context_module, course: stdClass}
     */
    public static function fetch_records(int $partid): array {
        global $DB;

        $part = $DB->get_record('mudeck_part', ['id' => $partid], '*', MUST_EXIST);
        $mudeck = $DB->get_record('mudeck', ['id' => $part->mudeckid], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('mudeck', $mudeck->id, $mudeck->course, false, MUST_EXIST);
        $course = $DB->get_record('course', ['id' => $mudeck->course], '*', MUST_EXIST);
        $context = \context_module::instance($cm->id);

        return ['part' => $part, 'mudeck' => $mudeck, 'cm' => $cm, 'context' => $context, 'course' => $course];
    }

    /**
     * The parts that actually hold slides.
     *
     * An empty part is skipped by the show, it is not a blank slide.
     *
     * @param int $mudeckid
     * @return stdClass[]
     */
    public static function get_playable(int $mudeckid): array {
        return array_filter(self::get_all($mudeckid), fn($part) => self::has_content($part));
    }

    /**
     * Add a part at the end of the presentation.
     *
     * @param stdClass $mudeck
     * @param string $name
     * @param string $content
     * @return int new part id
     */
    public static function create(stdClass $mudeck, string $name, string $content = ''): int {
        global $DB, $USER;

        $now = time();
        $record = new stdClass();
        $record->mudeckid = $mudeck->id;
        $record->name = $name;
        $record->sortorder = self::next_sortorder($mudeck->id);
        $record->content = $content;
        $record->contenthash = sha1($content);
        $record->usermodified = $USER->id;
        $record->timecreated = $now;
        $record->timemodified = $now;

        $partid = $DB->insert_record('mudeck_part', $record);
        self::report($partid, $mudeck, part_created::class);

        return $partid;
    }

    /**
     * Delete a part together with its files.
     *
     * @param stdClass $part
     * @param \context_module $context
     */
    public static function delete(stdClass $part, \context_module $context): void {
        global $DB;

        // Built while the part is still there, reported once it is gone.
        $event = part_deleted::create_from_part($part, $context);

        get_file_storage()->delete_area_files($context->id, 'mod_mudeck', media::FILEAREA, $part->id);
        $DB->delete_records('mudeck_part', ['id' => $part->id]);

        $event->trigger();
    }

    /**
     * Move a part one place towards the start or the end.
     *
     * @param stdClass $part
     * @param int $direction -1 earlier, 1 later
     */
    public static function move(stdClass $part, int $direction): void {
        $all = array_values(self::get_all((int)$part->mudeckid));
        $index = null;
        foreach ($all as $i => $one) {
            if ((int)$one->id === (int)$part->id) {
                $index = $i;
                break;
            }
        }
        if ($index === null) {
            return;
        }

        self::move_to($part, $index + 1 + ($direction < 0 ? -1 : 1));
    }

    /**
     * Put a part at a given place in the running order.
     *
     * Dragging a part and choosing its position from a list are the same thing to the
     * server: both say where it should end up.
     *
     * @param stdClass $part
     * @param int $position 1-based place in the presentation
     */
    public static function move_to(stdClass $part, int $position): void {
        global $DB;

        $all = array_values(self::get_all((int)$part->mudeckid));
        $from = null;
        foreach ($all as $i => $one) {
            if ((int)$one->id === (int)$part->id) {
                $from = $i;
                break;
            }
        }
        $to = $position - 1;
        if ($from === null || $to < 0 || $to >= count($all) || $to === $from) {
            return;
        }

        // Take it out, put it back where it belongs, then renumber - the list is short.
        array_splice($all, $from, 1);
        array_splice($all, $to, 0, [$part]);
        foreach ($all as $i => $one) {
            $DB->set_field('mudeck_part', 'sortorder', $i + 1, ['id' => $one->id]);
        }

        $mudeck = $DB->get_record('mudeck', ['id' => $part->mudeckid], '*', MUST_EXIST);
        self::report($part->id, $mudeck, part_updated::class);
    }

    /**
     * How many slides Marp renders from a part.
     *
     * @param stdClass|null $part
     * @return int
     */
    public static function count_slides(?stdClass $part): int {
        if (!self::has_content($part)) {
            return 0;
        }
        return count(self::slide_breaks(self::body($part->content))) + 1;
    }

    /**
     * The front matter and the first slide of a part, nothing after the first break.
     *
     * @param string $content Markdown of a part
     * @return string
     */
    public static function first_slide(string $content): string {
        $front = self::front_matter($content);
        $lines = preg_split('/\r?\n/', self::body($content));
        $breaks = self::slide_breaks(self::body($content));
        if ($breaks) {
            $lines = array_slice($lines, 0, $breaks[0]);
        }
        return $front . implode("\n", $lines);
    }

    /**
     * Front matter at the very top, which belongs to the deck rather than to a slide.
     *
     * @param string $content
     * @return string the front matter with its trailing newline, or empty
     */
    private static function front_matter(string $content): string {
        return preg_match('/^\s*---\r?\n.*?\r?\n---[ \t]*(\r?\n|$)/s', $content, $match) ? $match[0] : '';
    }

    /**
     * The Markdown after the front matter.
     *
     * @param string $content
     * @return string
     */
    private static function body(string $content): string {
        return substr($content, strlen(self::front_matter($content)));
    }

    /**
     * Line numbers of the slide breaks, by the rules Marp applies.
     *
     * A break is three dashes on a line of their own, outside a code fence, and not
     * directly under prose, where dashes underline a heading instead.
     *
     * @param string $body Markdown without front matter
     * @return int[] zero-based line numbers
     */
    private static function slide_breaks(string $body): array {
        $breaks = [];
        $fence = null;
        $previousblank = true;
        foreach (preg_split('/\r?\n/', $body) as $number => $line) {
            // The escape \x60 is a backtick, kept out of the string itself.
            if (preg_match('/^[ \t]{0,3}(\x60{3,}|~{3,})/', $line, $match)) {
                $marker = substr(trim($match[1]), 0, 3);
                $fence = $fence === null ? $marker : ($fence === $marker ? null : $fence);
                $previousblank = false;
                continue;
            }
            if ($fence === null && $previousblank && preg_match('/^[ \t]{0,3}(-{3,}|_{3,}|\*{3,})[ \t]*$/', $line)) {
                $breaks[] = $number;
                $previousblank = false;
                continue;
            }
            // A paragraph line is the only thing dashes can underline.
            $previousblank = trim($line) === ''
                || (bool)preg_match('/^[ \t]{0,3}([#>|]|[-*+][ \t]|\d+[.)][ \t])/', $line);
        }
        return $breaks;
    }

    /**
     * Create a part, or update the given one.
     *
     * @param stdClass $mudeck
     * @param stdClass|null $part existing part or null to create one
     * @param string $name
     * @param string $content raw Marp Markdown
     * @return int part id
     */
    public static function save(stdClass $mudeck, ?stdClass $part, string $name, string $content): int {
        global $DB, $USER;

        // Concurrent edits: the last save wins.

        $now = time();
        $record = new stdClass();
        $record->name = $name;
        $record->content = $content;
        // Media is deliberately not part of the hash, images may be replaced freely.
        $record->contenthash = sha1($content);
        $record->usermodified = $USER->id;
        $record->timemodified = $now;

        if ($part) {
            $record->id = $part->id;
            $DB->update_record('mudeck_part', $record);
            self::report($part->id, $mudeck, part_updated::class);
            return $part->id;
        }

        $record->mudeckid = $mudeck->id;
        $record->sortorder = self::next_sortorder($mudeck->id);
        $record->timecreated = $now;
        $partid = $DB->insert_record('mudeck_part', $record);
        self::report($partid, $mudeck, part_created::class);

        return $partid;
    }
}
