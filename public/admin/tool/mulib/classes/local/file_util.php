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

namespace tool_mulib\local;

/**
 * File helpers.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class file_util {
    /** @var int default maximum number of files in an uploaded zip archive */
    public const int ZIP_MAXFILES = 1000;

    /** @var int default multiple of the upload limit an uploaded zip archive may take once unpacked */
    public const int ZIP_SIZEFACTOR = 10;

    /**
     * Default maximum size of uploaded zip archive contents once unpacked.
     *
     * @param int $coursemaxbytes course upload limit, 0 means site limit only
     * @return int bytes
     */
    public static function get_zip_maxbytes(int $coursemaxbytes = 0): int {
        global $CFG;
        return self::ZIP_SIZEFACTOR * (int)get_max_upload_file_size($CFG->maxbytes, $coursemaxbytes);
    }

    /**
     * Check that a zip archive can be unpacked within limits, without unpacking it.
     *
     * Sizes come from the archive listing, the zip library refuses
     * entries that inflate past their listed size when unpacking.
     *
     * @param string|\stored_file $archive zip file path or stored file
     * @param int $maxbytes maximum total size of unpacked files
     * @param int $maxfiles maximum number of files
     * @return string|null error message, null if the archive is acceptable
     */
    public static function validate_zip(string|\stored_file $archive, int $maxbytes, int $maxfiles = self::ZIP_MAXFILES): ?string {
        $packer = get_file_packer('application/zip');
        if ($archive instanceof \stored_file) {
            $entries = $archive->list_files($packer);
        } else {
            $entries = $packer->list_files($archive);
        }
        if ($entries === false) {
            return get_string('file_zip_invalid', 'tool_mulib');
        }
        if (count($entries) > $maxfiles) {
            return get_string('file_zip_toomanyfiles', 'tool_mulib', $maxfiles);
        }
        $total = 0;
        foreach ($entries as $entry) {
            $total += (int)$entry->size;
        }
        if ($total > $maxbytes) {
            return get_string('file_zip_toolarge', 'tool_mulib', display_size($maxbytes));
        }
        return null;
    }
}
