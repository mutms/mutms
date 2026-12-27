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
// phpcs:disable moodle.Files.LineLength.TooLong
// phpcs:disable moodle.Commenting.DocblockDescription.Missing

namespace tool_muprog\phpunit\local;

use tool_muprog\local\content\set;
use tool_muprog\local\content\top;
use tool_mulib\local\mulib;
use tool_muprog\local\export;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Program helper test.
 *
 * @package    tool_muprog
 * @copyright  2024 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_muprog\local\upload::class)]
#[Group('MuTMS')]
final class upload_test extends \advanced_testcase {
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    public function test_process(): void {
        global $DB;
        $this->setAdminUser();

        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $syscontext = \context_system::instance();
        $category1 = $this->getDataGenerator()->create_category([]);
        $catcontext1 = \context_coursecat::instance($category1->id);
        $category2 = $this->getDataGenerator()->create_category([]);
        $catcontext2 = \context_coursecat::instance($category2->id);

        $program0 = $generator->create_program([
            'contextid' => $syscontext->id,
        ]);
        $program1 = $generator->create_program([
            'contextid' => $catcontext1->id,
            'timeallocationstart' => strtotime('2024-08-15T15:20:01+01:00'),
            'timeallocationend' => strtotime('2030-01-15T16:52:02+01:00'),
            'sources' => ['manual' => [], 'approval' => [], 'selfallocation' => []],
        ]);
        $program2 = $generator->create_program([
            'contextid' => $catcontext2->id,
            'startdate' => ['type' => 'date', 'date' => strtotime('2024-01-02T15:20:01+01:00')],
            'duedate' => ['type' => 'delay', 'delay' => 'P20D'],
            'enddate' => ['type' => 'delay', 'delay' => 'P2M'],
            'sources' => ['manual' => [],
                'approval' => ['approval_allowrequest' => 0],
                'selfallocation' => ['selfallocation_allowsignup' => 1, 'selfallocation_key' => 'abc', 'selfallocation_maxusers' => 10]],
        ]);

        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();

        if (mulib::is_mutrain_available()) {
            /** @var \tool_mutrain_generator $creditsgenerator */
            $creditsgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mutrain');
            $fielcategory = $this->getDataGenerator()->create_custom_field_category(
                ['component' => 'core_course', 'area' => 'course']
            );
            $field1 = $this->getDataGenerator()->create_custom_field(
                ['categoryid' => $fielcategory->get('id'), 'type' => 'mutrain', 'shortname' => 'field1']
            );
            $data = (object)[
                'name' => 'Some framework',
                'fields' => [$field1->get('id')],
            ];
            $framework1 = $creditsgenerator->create_framework($data);
        } else {
            $framework1 = null;
        }

        $top0 = top::load($program0->id);
        $set0 = $top0->append_set($top0, ['fullname' => 'Optional set', 'sequencetype' => set::SEQUENCE_TYPE_ATLEAST, 'minprerequisites' => 2]);
        $item0x1 = $top0->append_course($set0, $course1->id);
        if ($framework1) {
            $item0x2 = $top0->append_credits($set0, $framework1->id);
        }

        $top1 = top::load($program1->id);
        $top1->update_set($top1, ['sequencetype' => 'allinorder', 'completiondelay' => 3]);
        $set1 = $top1->append_set($top1, ['fullname' => 'Another set', 'sequencetype' => set::SEQUENCE_TYPE_MINPOINTS, 'minpoints' => 3]);
        $item1x1 = $top1->append_course($set1, $course1->id, ['points' => 3]);
        if ($framework1) {
            $item1x2 = $top1->append_credits($set1, $framework1->id, ['completiondelay' => 11]);
        }

        $sql = export::get_export_sql((object)['contextid' => $syscontext->id, 'includesubcontexts' => 1]);
        $rawprograms = export::export_programs($sql);
        $oldprograms = fullclone($rawprograms);
        $this->assertCount(3, $rawprograms);

        \tool_muprog\local\program::delete($program0->id);
        \tool_muprog\local\program::delete($program1->id);
        \tool_muprog\local\program::delete($program2->id);

        \tool_muprog\local\upload::validate_references($rawprograms);

        $data = (object)[
            'usecategory' => 1,
            'encoding' => 'UTF-8',
        ];
        \tool_muprog\local\upload::process($data, $rawprograms);

        $sql = export::get_export_sql((object)['contextid' => $syscontext->id, 'includesubcontexts' => 1]);
        $rawprograms2 = export::export_programs($sql);
        $this->assertEquals($oldprograms, $rawprograms2);

        $program0x = $DB->get_record('tool_muprog_program', ['idnumber' => $program0->idnumber], '*', MUST_EXIST);
        $this->assertSame($program0->contextid, $program0x->contextid);
        $program1x = $DB->get_record('tool_muprog_program', ['idnumber' => $program1->idnumber], '*', MUST_EXIST);
        $this->assertSame($program1->contextid, $program1x->contextid);
        $program2x = $DB->get_record('tool_muprog_program', ['idnumber' => $program2->idnumber], '*', MUST_EXIST);
        $this->assertSame($program2->contextid, $program2x->contextid);

        \tool_muprog\local\program::delete($program0x->id);
        \tool_muprog\local\program::delete($program1x->id);
        \tool_muprog\local\program::delete($program2x->id);

        \tool_muprog\local\upload::validate_references($rawprograms2);
        $data = (object)[
            'usecategory' => 0,
            'contextid' => $catcontext2->id,
            'encoding' => 'UTF-8',
        ];
        \tool_muprog\local\upload::process($data, $rawprograms2);
        $program0x = $DB->get_record('tool_muprog_program', ['idnumber' => $program0->idnumber], '*', MUST_EXIST);
        $this->assertSame($catcontext2->id, (int)$program0x->contextid);
        $program1x = $DB->get_record('tool_muprog_program', ['idnumber' => $program1->idnumber], '*', MUST_EXIST);
        $this->assertSame($catcontext2->id, (int)$program1x->contextid);
        $program2x = $DB->get_record('tool_muprog_program', ['idnumber' => $program2->idnumber], '*', MUST_EXIST);
        $this->assertSame($catcontext2->id, (int)$program2x->contextid);
    }

    public function test_decode_json_file(): void {
        $this->setAdminUser();

        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $syscontext = \context_system::instance();
        $category1 = $this->getDataGenerator()->create_category([]);
        $catcontext1 = \context_coursecat::instance($category1->id);
        $category2 = $this->getDataGenerator()->create_category([]);
        $catcontext2 = \context_coursecat::instance($category2->id);

        $program0 = $generator->create_program([
            'contextid' => $syscontext->id,
        ]);
        $program1 = $generator->create_program([
            'contextid' => $catcontext1->id,
            'timeallocationstart' => strtotime('2024-08-15T15:20:01+01:00'),
            'timeallocationend' => strtotime('2030-01-15T16:52:02+01:00'),
            'sources' => ['manual' => [], 'approval' => [], 'selfallocation' => []],
        ]);
        $program2 = $generator->create_program([
            'contextid' => $catcontext2->id,
            'startdate' => ['type' => 'date', 'date' => strtotime('2024-01-02T15:20:01+01:00')],
            'duedate' => ['type' => 'delay', 'delay' => 'P20D'],
            'enddate' => ['type' => 'delay', 'delay' => 'P2M'],
            'sources' => ['manual' => [],
                'approval' => ['approval_allowrequest' => 0],
                'selfallocation' => ['selfallocation_allowsignup' => 1, 'selfallocation_key' => 'abc', 'selfallocation_maxusers' => 10]],
        ]);

        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();

        if (mulib::is_mutrain_available()) {
            /** @var \tool_mutrain_generator $creditsgenerator */
            $creditsgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mutrain');
            $fielcategory = $this->getDataGenerator()->create_custom_field_category(
                ['component' => 'core_course', 'area' => 'course']
            );
            $field1 = $this->getDataGenerator()->create_custom_field(
                ['categoryid' => $fielcategory->get('id'), 'type' => 'mutrain', 'shortname' => 'field1']
            );
            $data = (object)[
                'name' => 'Some framework',
                'fields' => [$field1->get('id')],
            ];
            $framework1 = $creditsgenerator->create_framework($data);
        } else {
            $framework1 = null;
        }

        $top0 = top::load($program0->id);
        $set0 = $top0->append_set($top0, ['fullname' => 'Optional set', 'sequencetype' => set::SEQUENCE_TYPE_ATLEAST, 'minprerequisites' => 2]);
        $item0x1 = $top0->append_course($set0, $course1->id);
        if ($framework1) {
            $item0x2 = $top0->append_credits($set0, $framework1->id);
        }

        $top1 = top::load($program1->id);
        $top1->update_set($top1, ['sequencetype' => 'allinorder', 'completiondelay' => 3]);
        $set1 = $top1->append_set($top1, ['fullname' => 'Another set', 'sequencetype' => set::SEQUENCE_TYPE_MINPOINTS, 'minpoints' => 3]);
        $item1x1 = $top1->append_course($set1, $course1->id, ['points' => 3]);
        if ($framework1) {
            $item1x2 = $top1->append_credits($set1, $framework1->id, ['completiondelay' => 11]);
        }

        $sql = export::get_export_sql((object)['contextid' => $syscontext->id, 'includesubcontexts' => 1]);
        $rawprograms = export::export_programs($sql);

        $data = (object)[
            'contextid' => $syscontext->id,
            'includesubcontexts' => 1,
            'archived' => 0,
        ];
        $file = export::export_json($data);

        $dir = \make_request_directory();
        $packer = get_file_packer('application/zip');
        $packer->extract_to_pathname($file, $dir);
        $jsonfile = "$dir/programs.json";

        $result = \tool_muprog\local\upload::decode_json_file($jsonfile, 'UTF-8');

        $this->assertEquals($rawprograms, $result);
    }

    public function test_decode_csv_files(): void {
        $this->setAdminUser();

        /** @var \tool_muprog_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_muprog');

        $syscontext = \context_system::instance();
        $category1 = $this->getDataGenerator()->create_category([]);
        $catcontext1 = \context_coursecat::instance($category1->id);
        $category2 = $this->getDataGenerator()->create_category([]);
        $catcontext2 = \context_coursecat::instance($category2->id);

        $program0 = $generator->create_program([
            'contextid' => $syscontext->id,
        ]);
        $program1 = $generator->create_program([
            'contextid' => $catcontext1->id,
            'timeallocationstart' => strtotime('2024-08-15T15:20:01+01:00'),
            'timeallocationend' => strtotime('2030-01-15T16:52:02+01:00'),
            'sources' => ['manual' => [], 'approval' => [], 'selfallocation' => []],
        ]);
        $program2 = $generator->create_program([
            'contextid' => $catcontext2->id,
            'startdate' => ['type' => 'date', 'date' => strtotime('2024-01-02T15:20:01+01:00')],
            'duedate' => ['type' => 'delay', 'delay' => 'P20D'],
            'enddate' => ['type' => 'delay', 'delay' => 'P2M'],
            'sources' => ['manual' => [],
                'approval' => ['approval_allowrequest' => 0],
                'selfallocation' => ['selfallocation_allowsignup' => 1, 'selfallocation_key' => 'abc', 'selfallocation_maxusers' => 10]],
        ]);

        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();

        if (mulib::is_mutrain_available()) {
            /** @var \tool_mutrain_generator $creditsgenerator */
            $creditsgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mutrain');
            $fielcategory = $this->getDataGenerator()->create_custom_field_category(
                ['component' => 'core_course', 'area' => 'course']
            );
            $field1 = $this->getDataGenerator()->create_custom_field(
                ['categoryid' => $fielcategory->get('id'), 'type' => 'mutrain', 'shortname' => 'field1']
            );
            $data = (object)[
                'name' => 'Some framework',
                'fields' => [$field1->get('id')],
            ];
            $framework1 = $creditsgenerator->create_framework($data);
        } else {
            $framework1 = null;
        }

        $top0 = top::load($program0->id);
        $set0 = $top0->append_set($top0, ['fullname' => 'Optional set', 'sequencetype' => set::SEQUENCE_TYPE_ATLEAST, 'minprerequisites' => 2]);
        $item0x1 = $top0->append_course($set0, $course1->id);
        if ($framework1) {
            $item0x2 = $top0->append_credits($set0, $framework1->id);
        }

        $top1 = top::load($program1->id);
        $top1->update_set($top1, ['sequencetype' => 'allinorder', 'completiondelay' => 3]);
        $set1 = $top1->append_set($top1, ['fullname' => 'Another set', 'sequencetype' => set::SEQUENCE_TYPE_MINPOINTS, 'minpoints' => 3]);
        $item1x1 = $top1->append_course($set1, $course1->id, ['points' => 3]);
        if ($framework1) {
            $item1x2 = $top1->append_credits($set1, $framework1->id, ['completiondelay' => 11]);
        }

        $sql = export::get_export_sql((object)['contextid' => $syscontext->id, 'includesubcontexts' => 1]);
        $rawprograms = export::export_programs($sql);
        $data = (object)[
            'contextid' => $syscontext->id,
            'includesubcontexts' => 1,
            'archived' => 0,
            'delimiter_name' => 'comma',
            'encoding' => 'UTF-8',
        ];
        $file = export::export_csv($data);

        $dir = \make_request_directory();
        $packer = get_file_packer('application/zip');
        $packer->extract_to_pathname($file, $dir);
        $csvfiles = [
            "$dir/programs.csv",
            "$dir/programs_contents.csv",
            "$dir/programs_sources.csv",
        ];
        foreach ($csvfiles as $csvfile) {
            $this->assertFileExists($csvfile);
        }

        $result = \tool_muprog\local\upload::decode_csv_files($csvfiles, 'UTF-8');

        $this->assertEquals($rawprograms, $result);
    }

    /**
     * Prepare categories and courses referenced from upload fixtures.
     *
     * @return string fixtures directory
     */
    protected function prepare_upload_fixtures(): string {
        global $CFG;

        // NOTE: Default 'Category 1' is already present.
        $this->getDataGenerator()->create_category(['name' => 'Category 2', 'idnumber' => 'CAT2']);
        for ($i = 1; $i <= 5; $i++) {
            $this->getDataGenerator()->create_course(['shortname' => 'C0' . $i, 'idnumber' => 'C0' . $i]);
        }

        return "$CFG->dirroot/admin/tool/muprog/tests/fixtures/upload";
    }

    /**
     * Upload decoded programs and delete them again.
     *
     * @param array $rawprograms
     */
    protected function process_and_delete_programs(array $rawprograms): void {
        global $DB;

        $this->assertCount(3, $rawprograms);
        \tool_muprog\local\upload::validate_references($rawprograms);
        foreach ($rawprograms as $rawprogram) {
            $this->assertSame([], $rawprogram->errors);
        }
        \tool_muprog\local\upload::process((object)['usecategory' => 1, 'encoding' => 'UTF-8'], $rawprograms);
        $this->assertDebuggingNotCalled();

        $programs = $DB->get_records('tool_muprog_program', [], 'idnumber ASC');
        $this->assertSame(['P00', 'P01', 'P02'], array_column($programs, 'idnumber'));
        foreach ($programs as $program) {
            \tool_muprog\local\program::delete($program->id);
        }
    }

    public function test_fixtures_json(): void {
        $this->setAdminUser();
        $fixturesdir = $this->prepare_upload_fixtures();

        $content = file_get_contents("$fixturesdir/programs.json");
        $this->assertStringNotContainsString('"public"', $content);
        $this->assertStringNotContainsString('"publicaccess"', $content);

        $rawprograms = \tool_muprog\local\upload::decode_json_file("$fixturesdir/programs.json", 'UTF-8');
        $this->process_and_delete_programs($rawprograms);
    }

    public function test_fixtures_csv(): void {
        $this->setAdminUser();
        $fixturesdir = $this->prepare_upload_fixtures();

        $content = file_get_contents("$fixturesdir/programs.csv");
        $this->assertStringNotContainsString('public', $content);

        $csvfiles = [
            "$fixturesdir/programs.csv",
            "$fixturesdir/programs_contents.csv",
            "$fixturesdir/programs_sources.csv",
        ];
        $rawprograms = \tool_muprog\local\upload::decode_csv_files($csvfiles, 'UTF-8');
        $this->process_and_delete_programs($rawprograms);
    }

    public function test_fixtures_csv_custom_delimiter(): void {
        global $CFG;
        $this->setAdminUser();
        $fixturesdir = $this->prepare_upload_fixtures();

        $CFG->CSV_DELIMITER = '|';
        $csvfiles = [
            "$fixturesdir/programs.csv",
            "$fixturesdir/programs_contents.csv",
            "$fixturesdir/programs_sources.csv",
        ];
        $rawprograms = \tool_muprog\local\upload::decode_csv_files($csvfiles, 'UTF-8');
        $this->process_and_delete_programs($rawprograms);
    }

    /**
     * Files exported before migration to Universal catalogue contain catalogue visibility flag,
     * the flag was called 'public' originally and 'publicaccess' later, it is ignored now.
     */
    public function test_legacy_fixtures_json(): void {
        $this->setAdminUser();
        $fixturesdir = $this->prepare_upload_fixtures();

        $content = file_get_contents("$fixturesdir/programs_legacy_public.json");
        $this->assertStringContainsString('"public"', $content);
        $this->assertStringNotContainsString('"publicaccess"', $content);
        $rawprograms = \tool_muprog\local\upload::decode_json_file("$fixturesdir/programs_legacy_public.json", 'UTF-8');
        $this->process_and_delete_programs($rawprograms);

        $content = file_get_contents("$fixturesdir/programs_legacy_publicaccess.json");
        $this->assertStringContainsString('"publicaccess"', $content);
        $this->assertStringNotContainsString('"public"', $content);
        $rawprograms = \tool_muprog\local\upload::decode_json_file("$fixturesdir/programs_legacy_publicaccess.json", 'UTF-8');
        $legacyprograms = fullclone($rawprograms);
        $this->process_and_delete_programs($rawprograms);

        // The only difference from the current format is the ignored flag.
        foreach ($legacyprograms as $legacyprogram) {
            $this->assertObjectHasProperty('publicaccess', $legacyprogram);
            unset($legacyprogram->publicaccess);
        }
        $this->assertEquals(
            \tool_muprog\local\upload::decode_json_file("$fixturesdir/programs.json", 'UTF-8'),
            $legacyprograms
        );
    }

    /**
     * Files exported before migration to Universal catalogue contain catalogue visibility column,
     * the column was called 'public' originally and 'publicaccess' later, it is ignored now.
     */
    public function test_legacy_fixtures_csv(): void {
        $this->setAdminUser();
        $fixturesdir = $this->prepare_upload_fixtures();

        $csvfiles = [
            "$fixturesdir/programs.csv",
            "$fixturesdir/programs_contents.csv",
            "$fixturesdir/programs_sources.csv",
        ];
        $currentprograms = \tool_muprog\local\upload::decode_csv_files($csvfiles, 'UTF-8');

        $this->assertStringContainsString(',public,', file_get_contents("$fixturesdir/programs_legacy_public.csv"));
        $csvfiles[0] = "$fixturesdir/programs_legacy_public.csv";
        $rawprograms = \tool_muprog\local\upload::decode_csv_files($csvfiles, 'UTF-8');
        $this->assertEquals($currentprograms, $rawprograms);
        $this->process_and_delete_programs($rawprograms);

        $this->assertStringContainsString(',publicaccess,', file_get_contents("$fixturesdir/programs_legacy_publicaccess.csv"));
        $csvfiles[0] = "$fixturesdir/programs_legacy_publicaccess.csv";
        $rawprograms = \tool_muprog\local\upload::decode_csv_files($csvfiles, 'UTF-8');
        $this->assertEquals($currentprograms, $rawprograms);
        $this->process_and_delete_programs($rawprograms);
    }

    public function test_process_draft(): void {
        global $DB;
        $this->setAdminUser();

        $syscontext = \context_system::instance();

        $rawprograms = [
            (object)['idnumber' => 'UP1', 'fullname' => 'Upload 1', 'contextid' => $syscontext->id, 'errors' => []],
            (object)['idnumber' => 'UP2', 'fullname' => 'Upload 2', 'contextid' => $syscontext->id, 'draft' => 1, 'errors' => []],
            (object)['idnumber' => 'UP3', 'fullname' => 'Upload 3', 'contextid' => $syscontext->id, 'draft' => 0, 'errors' => []],
        ];
        \tool_muprog\local\upload::process((object)['usecategory' => 1, 'encoding' => 'UTF-8'], $rawprograms);

        $this->assertSame('0', $DB->get_field('tool_muprog_program', 'draft', ['idnumber' => 'UP1'], MUST_EXIST));
        $this->assertSame('1', $DB->get_field('tool_muprog_program', 'draft', ['idnumber' => 'UP2'], MUST_EXIST));
        $this->assertSame('0', $DB->get_field('tool_muprog_program', 'draft', ['idnumber' => 'UP3'], MUST_EXIST));
    }

    public function test_validate_references_course_access(): void {
        global $DB;

        $category1 = $this->getDataGenerator()->create_category(['idnumber' => 'CAT1']);
        $catcontext1 = \context_coursecat::instance($category1->id);
        $course1 = $this->getDataGenerator()->create_course(['shortname' => 'C1']);
        $course2 = $this->getDataGenerator()->create_course(['shortname' => 'C2']);

        $user = $this->getDataGenerator()->create_user();
        $managerroleid = $this->getDataGenerator()->create_role();
        assign_capability('tool/muprog:upload', CAP_ALLOW, $managerroleid, $catcontext1->id);
        role_assign($managerroleid, $user->id, $catcontext1->id);
        $this->getDataGenerator()->enrol_user($user->id, $course1->id, 'editingteacher');
        $this->setUser($user);

        $contents = function (string $shortname): \stdClass {
            return (object)[
                'itemtype' => 'set',
                'items' => [(object)['itemtype' => 'course', 'reference' => $shortname]],
            ];
        };
        $rawprograms = [
            (object)['idnumber' => 'UP1', 'fullname' => 'Upload 1', 'category' => 'CAT1',
                'contents' => $contents('C1')],
            (object)['idnumber' => 'UP2', 'fullname' => 'Upload 2', 'category' => 'CAT1',
                'contents' => $contents('C2')],
        ];

        \tool_muprog\local\upload::validate_references($rawprograms);
        $this->assertSame([], $rawprograms[0]->errors);
        $this->assertSame((int)$course1->id, (int)$rawprograms[0]->contents->items[0]->courseid);
        $this->assertArrayHasKey('contents', $rawprograms[1]->errors);

        \tool_muprog\local\upload::process((object)['usecategory' => 1, 'encoding' => 'UTF-8'], $rawprograms);
        $this->assertTrue($DB->record_exists('tool_muprog_program', ['idnumber' => 'UP1']));
        $this->assertFalse($DB->record_exists('tool_muprog_program', ['idnumber' => 'UP2']));
    }

    public function test_process_tenant(): void {
        global $DB;
        if (!mulib::is_mutenancy_available()) {
            $this->markTestSkipped('tenant support not available');
        }
        $this->setAdminUser();

        /** @var \tool_mutenancy_generator $tenantgenerator */
        $tenantgenerator = $this->getDataGenerator()->get_plugin_generator('tool_mutenancy');
        \tool_mutenancy\local\tenancy::activate();

        $tenant1 = $tenantgenerator->create_tenant();
        $tenantcontext1 = \context_coursecat::instance($tenant1->categoryid);
        $tenant2 = $tenantgenerator->create_tenant();
        $course0 = $this->getDataGenerator()->create_course(['shortname' => 'C0']);
        $course1 = $this->getDataGenerator()->create_course(['shortname' => 'C1', 'category' => $tenant1->categoryid]);
        $course2 = $this->getDataGenerator()->create_course(['shortname' => 'C2', 'category' => $tenant2->categoryid]);

        $contents = function (string $shortname): \stdClass {
            return (object)[
                'itemtype' => 'set',
                'items' => [(object)['itemtype' => 'course', 'reference' => $shortname]],
            ];
        };
        $rawprograms = [
            (object)['idnumber' => 'UP0', 'fullname' => 'Upload 0', 'contents' => $contents('C0')],
            (object)['idnumber' => 'UP1', 'fullname' => 'Upload 1', 'contents' => $contents('C1')],
            (object)['idnumber' => 'UP2', 'fullname' => 'Upload 2', 'contents' => $contents('C2')],
        ];
        \tool_muprog\local\upload::validate_references($rawprograms);
        $this->assertSame([], $rawprograms[0]->errors);
        $this->assertSame([], $rawprograms[1]->errors);
        $this->assertSame([], $rawprograms[2]->errors);

        $data = (object)['usecategory' => 0, 'contextid' => $tenantcontext1->id, 'encoding' => 'UTF-8'];
        \tool_muprog\local\upload::process($data, $rawprograms);
        $this->assertTrue($DB->record_exists('tool_muprog_program', ['idnumber' => 'UP0']));
        $this->assertTrue($DB->record_exists('tool_muprog_program', ['idnumber' => 'UP1']));
        $this->assertFalse($DB->record_exists('tool_muprog_program', ['idnumber' => 'UP2']));
    }
}
