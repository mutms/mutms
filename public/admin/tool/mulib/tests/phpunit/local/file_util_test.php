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
// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace tool_mulib\phpunit\local;

use tool_mulib\local\file_util;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * File helper tests.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mulib\local\file_util::class)]
#[Group('MuTMS')]
final class file_util_test extends \advanced_testcase {
    public function test_get_zip_maxbytes(): void {
        global $CFG;
        $this->resetAfterTest();

        $CFG->maxbytes = 2000;
        $this->assertSame(20000, file_util::get_zip_maxbytes());
        $this->assertSame(10000, file_util::get_zip_maxbytes(1000));
    }

    public function test_validate_zip_accepts_archive_within_limits(): void {
        $zip = $this->make_zip(['a.txt' => str_repeat('x', 600), 'b/c.txt' => str_repeat('y', 400)]);

        $this->assertNull(file_util::validate_zip($zip, 1000, 2));
    }

    public function test_validate_zip_refuses_too_large_contents(): void {
        // Compresses to a few bytes, the unpacked size counts.
        $zip = $this->make_zip(['a.txt' => str_repeat('x', 1001)]);

        $this->assertSame(
            get_string('file_zip_toolarge', 'tool_mulib', display_size(1000)),
            file_util::validate_zip($zip, 1000)
        );
    }

    public function test_validate_zip_refuses_too_many_files(): void {
        $zip = $this->make_zip(['a.txt' => 'a', 'b.txt' => 'b', 'c.txt' => 'c']);

        $this->assertSame(
            get_string('file_zip_toomanyfiles', 'tool_mulib', 2),
            file_util::validate_zip($zip, 1000, 2)
        );
    }

    public function test_validate_zip_refuses_invalid_archive(): void {
        $file = make_request_directory() . '/notzip.zip';
        file_put_contents($file, 'not a zip');

        $this->assertSame(get_string('file_zip_invalid', 'tool_mulib'), file_util::validate_zip($file, 1000));
        // Core zip_archive reports the broken archive too.
        $this->assertDebuggingCalled();
    }

    public function test_validate_zip_accepts_stored_file(): void {
        $this->resetAfterTest();

        $zip = $this->make_zip(['a.txt' => str_repeat('x', 100)]);
        $file = get_file_storage()->create_file_from_pathname([
            'contextid' => \context_system::instance()->id,
            'component' => 'tool_mulib',
            'filearea' => 'test',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'test.zip',
        ], $zip);

        $this->assertNull(file_util::validate_zip($file, 100));
        $this->assertNotNull(file_util::validate_zip($file, 99));
    }

    /**
     * Create zip archive.
     *
     * @param array $files path in archive => content
     * @return string archive path
     */
    private function make_zip(array $files): string {
        $zipfile = make_request_directory() . '/archive.zip';
        $zip = new \ZipArchive();
        $zip->open($zipfile, \ZipArchive::CREATE);
        foreach ($files as $path => $content) {
            $zip->addFromString($path, $content);
        }
        $zip->close();
        return $zipfile;
    }
}
