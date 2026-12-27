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

namespace tool_mucertify\local;

use stdClass;
use tool_muprog\local\course_reset;
use core\exception\invalid_parameter_exception;
use core\url;
use tool_mulib\local\customfield_util;
use tool_mulib\local\sql;

/**
 * Certification helper.
 *
 * @package    tool_mucertify
 * @copyright  2023 Open LMS (https://www.openlms.net/)
 * @copyright  2025 Petr Skoda
 * @author     Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class certification {
    /** @var string relative date disabling flag */
    public const SINCE_NEVER = 'never';
    /** @var string relative to certified date */
    public const SINCE_CERTIFIED = 'certified';
    /** @var string relative to window start date */
    public const SINCE_WINDOWSTART = 'windowstart';
    /** @var string relative to window due date */
    public const SINCE_WINDOWDUE = 'windowdue';
    /** @var string relative to window end date */
    public const SINCE_WINDOWEND = 'windowend';

    /**
     * Tenant whose certification assignments may only include members of that tenant and users without a tenant.
     *
     * @param stdClass $certification
     * @return int|null null when tenant rules do not apply
     */
    public static function get_restricted_tenantid(stdClass $certification): ?int {
        global $DB;

        if (!\tool_mulib\local\mulib::is_mutenancy_active()) {
            return null;
        }
        $tenantid = $DB->get_field('context', 'tenantid', ['id' => $certification->contextid]);
        return $tenantid ? (int)$tenantid : null;
    }

    /**
     * Options for editing of certification descriptions.
     *
     * @return array
     */
    public static function get_description_editor_options(): array {
        global $CFG;
        require_once($CFG->dirroot . '/lib/formslib.php');

        $syscontext = \context_system::instance();
        return ['maxfiles' => EDITOR_UNLIMITED_FILES, 'maxbytes' => get_site()->maxbytes, 'context' => $syscontext];
    }

    /**
     * Options for editing of certification image.
     *
     * @return array
     */
    public static function get_image_filemanager_options(): array {
        global $CFG;
        require_once($CFG->dirroot . '/lib/formslib.php');

        return ['maxbytes' => $CFG->maxbytes, 'maxfiles' => 1, 'subdirs' => 0, 'accepted_types' => ['.jpg', '.jpeg', '.jpe', '.png']];
    }

    /**
     * Add new certification.
     *
     * NOTE: no access control done, includes hacks for form submission.
     *
     * @param stdClass $data
     * @return stdClass certification record
     */
    public static function create(stdClass $data): stdClass {
        global $DB, $CFG;
        $data = clone($data);

        $syscontext = \context_system::instance();
        $context = \context::instance_by_id($data->contextid);
        if (!($context instanceof \context_system) && !($context instanceof \context_coursecat)) {
            throw new \coding_exception('certification contextid must be a system or course category');
        }

        if (trim($data->fullname ?? '') === '') {
            throw new \coding_exception('certification fullname is required');
        }

        if (trim($data->idnumber ?? '') === '') {
            throw new \coding_exception('certification idnumber is required');
        }

        $trans = $DB->start_delegated_transaction();

        $editorused = false;
        $rawdescription = null;
        if (isset($data->description_editor)) {
            $rawdescription = $data->description_editor['text'];
            $data->description = $rawdescription;
            $data->descriptionformat = $data->description_editor['format'];
            $editorused = true;
        } else if (!isset($data->description)) {
            $data->description = '';
        }
        if (!isset($data->descriptionformat)) {
            $data->descriptionformat = FORMAT_HTML;
        }

        $data->presentationjson = \tool_mulib\local\mulib::json_encode([]);
        unset($data->presentation);

        unset($data->publicaccess); // Legacy catalogue visibility.
        $data->archived = isset($data->archived) ? (int)(bool)$data->archived : 0;

        $data->periodsjson = \tool_mulib\local\mulib::json_encode(self::get_periods_defaults());

        if (isset($data->programid1)) {
            if (!$DB->record_exists('tool_muprog_program', ['id' => $data->programid1, 'draft' => 0])) {
                throw new \invalid_parameter_exception('Invalid programid1');
            }
            if (isset($data->recertify)) {
                if (isset($data->programid2)) {
                    if (!$DB->record_exists('tool_muprog_program', ['id' => $data->programid2, 'draft' => 0])) {
                        throw new \invalid_parameter_exception('Invalid programid2');
                    }
                } else {
                    $data->programid2 = $data->programid1;
                }
            } else {
                $data->recertify = null;
                $data->programid2 = null;
            }
        } else {
            if (isset($data->programid2) && $DB->record_exists('tool_muprog_program', ['id' => $data->programid2])) {
                throw new \invalid_parameter_exception('Unexpected programid2');
            }
            $data->programid1 = null;
            $data->programid2 = null;
        }

        $data->blockprogramreuse = empty($data->blockprogramreuse) ? 0 : 1;

        $data->timecreated = time();
        $data->id = $DB->insert_record('tool_mucertify_certification', $data);

        self::update_image($data);

        if ($CFG->usetags && isset($data->tags)) {
            \core_tag_tag::set_item_tags('tool_mucertify', 'tool_mucertify_certification', $data->id, $syscontext, $data->tags);
        }

        if ($editorused) {
            $editoroptions = self::get_description_editor_options();
            $data = file_postupdate_standard_editor(
                $data,
                'description',
                $editoroptions,
                $editoroptions['context'],
                'tool_mucertify',
                'description',
                $data->id
            );
            if ($rawdescription !== $data->description) {
                $DB->set_field('tool_mucertify_certification', 'description', $data->description, ['id' => $data->id]);
            }
        }

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $data->id], '*', MUST_EXIST);

        // Save custom fields if there are any of them in the form.
        $handler = \tool_mucertify\customfield\certification_handler::create();
        $data->id = $certification->id;
        $handler->instance_form_save($data);

        $trans->allow_commit();

        util::fix_mucertify_active();

        if (!empty($data->addsources) && is_array($data->addsources)) {
            foreach ($data->addsources as $sourcetype => $addsource) {
                if (!$addsource) {
                    continue;
                }
                $classname = assignment::get_source_classname($sourcetype);
                if ($classname && $classname::is_new_allowed_in_new()) {
                    $classname::update_source((object)[
                        'certificationid' => $certification->id,
                        'type' => $sourcetype,
                        'enable' => 1,
                    ]);
                }
            }
        }

        \tool_mucertify\event\certification_created::create_from_certification($certification)->trigger();

        return $certification;
    }

    /**
     * Update general certification settings.
     *
     * @param stdClass $data
     * @return stdClass certification record
     */
    public static function update_general(stdClass $data): stdClass {
        global $DB, $CFG;

        $data = clone($data);

        $trans = $DB->start_delegated_transaction();

        $oldcertification = $DB->get_record('tool_mucertify_certification', ['id' => $data->id], '*', MUST_EXIST);
        $context = \context::instance_by_id($oldcertification->contextid);
        $syscontext = \context_system::instance();

        $record = new stdClass();
        $record->id = $oldcertification->id;

        if (property_exists($data, 'contextid')) {
            if ($data->contextid != $oldcertification->contextid) {
                throw new \core\exception\coding_exception('certification::update_general() cannot change contextid, use certification::move() instead');
            }
        }

        if (isset($data->fullname)) {
            if (trim($data->fullname) === '') {
                throw new \coding_exception('certification fullname is required');
            }
            $record->fullname = $data->fullname;
        }
        if (isset($data->idnumber)) {
            if (trim($data->idnumber) === '') {
                throw new \coding_exception('certification idnumber is required');
            }
            $record->idnumber = $data->idnumber;
        }

        if (isset($data->description_editor)) {
            $data->description = $data->description_editor['text'];
            $data->descriptionformat = $data->description_editor['format'];
            $editoroptions = self::get_description_editor_options();
            $data = file_postupdate_standard_editor(
                $data,
                'description',
                $editoroptions,
                $editoroptions['context'],
                'tool_mucertify',
                'description',
                $data->id
            );
        }
        if (isset($data->description)) {
            $record->description = $data->description;
        }
        if (isset($data->descriptionformat)) {
            $record->descriptionformat = $data->descriptionformat;
        }
        if (isset($data->blockprogramreuse)) {
            $record->blockprogramreuse = (int)(bool)$data->blockprogramreuse;
        }
        // Do not change archived flag here!
        if (isset($data->archived) && $data->archived != $oldcertification->archived) {
            debugging('Use certification::archive() and certification::restore() to change archived flag', DEBUG_DEVELOPER);
        }

        if (count((array)$record) > 1) {
            $DB->update_record('tool_mucertify_certification', $record);
        }

        if ($CFG->usetags && isset($data->tags)) {
            \core_tag_tag::set_item_tags('tool_mucertify', 'tool_mucertify_certification', $data->id, $syscontext, $data->tags);
        }

        $certification = self::update_image($data);

        // Save custom fields if there are any of them in the form.
        $handler = \tool_mucertify\customfield\certification_handler::create();
        $handler->instance_form_save($data);

        $trans->allow_commit();

        util::fix_mucertify_active();

        \tool_mucertify\event\certification_updated::create_from_certification($certification)->trigger();

        \tool_mucertify\local\assignment::fix_assignment_sources($certification->id, null);
        self::request_allocations_sync((int)$certification->id);

        return $certification;
    }

    /**
     * Move certification to a different context.
     *
     * @param int $id certification id
     * @param int $contextid new context id
     * @return stdClass certification record
     */
    public static function move(int $id, int $contextid): stdClass {
        global $DB;

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $id], '*', MUST_EXIST);

        $context = \context::instance_by_id($contextid);
        if ($context->contextlevel != CONTEXT_SYSTEM && $context->contextlevel != CONTEXT_COURSECAT) {
            throw new invalid_parameter_exception('System or category context expected');
        }

        if ($certification->contextid == $context->id) {
            return $certification;
        }

        $trans = $DB->start_delegated_transaction();

        $record = (object)[
            'id' => $certification->id,
            'contextid' => $context->id,
        ];

        $DB->update_record('tool_mucertify_certification', $record);

        // Custom field data is stored in the certification context.
        customfield_util::change_instances_context(
            'tool_mucertify',
            'certification',
            0,
            new sql(":certificationid1", ['certificationid1' => $certification->id]),
            $context
        );
        customfield_util::change_instances_context(
            'tool_mucertify',
            'assignment',
            0,
            new sql(
                "SELECT a.id FROM {tool_mucertify_assignment} a WHERE a.certificationid = :certificationid2",
                ['certificationid2' => $certification->id]
            ),
            $context
        );

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certification->id], '*', MUST_EXIST);

        \tool_mucertify\event\certification_updated::create_from_certification($certification)->trigger();

        $trans->allow_commit();

        return $certification;
    }

    /**
     * Update certification image changed via file manager.
     *
     * @param stdClass $data
     * @return stdClass certification record
     */
    private static function update_image(stdClass $data): stdClass {
        global $DB;

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $data->id], '*', MUST_EXIST);
        $syscontext = \context_system::instance();

        if (isset($data->image)) {
            file_save_draft_area_files($data->image, $syscontext->id, 'tool_mucertify', 'image', $data->id, ['subdirs' => 0, 'maxfiles' => 1]);
            $files = get_file_storage()->get_area_files($syscontext->id, 'tool_mucertify', 'image', $data->id, '', false);
            $presenation = (array)json_decode($certification->presentationjson);
            if ($files) {
                $file = reset($files);
                $presenation['image'] = $file->get_filename();
            } else {
                unset($presenation['image']);
            }
            $DB->set_field('tool_mucertify_certification', 'presentationjson', \tool_mulib\local\mulib::json_encode($presenation), ['id' => $certification->id]);
            $certification = $DB->get_record('tool_mucertify_certification', ['id' => $data->id], '*', MUST_EXIST);
        }

        return $certification;
    }

    /**
     * Returns certification image URL.
     *
     * @param stdClass $certification must include id, contextid and presentationjson property.
     * @param bool $generateifmissing
     * @return url|null
     */
    public static function get_image_url(stdClass $certification, bool $generateifmissing): ?url {
        global $CFG;

        $syscontext = \context_system::instance();
        $presentation = (array)json_decode($certification->presentationjson);
        if (!empty($presentation['image'])) {
            return url::make_file_url(
                "$CFG->wwwroot/pluginfile.php",
                '/' . $syscontext->id . '/tool_mucertify/image/' . $certification->id . '/' . $presentation['image']
            );
        }

        if (!$generateifmissing) {
            return null;
        }

        return url::make_file_url(
            "$CFG->wwwroot/pluginfile.php",
            '/' . $syscontext->id . '/tool_mucertify/image/' . $certification->id . '/geopattern.svg'
        );
    }

    /**
     * Create certification image using geopattern.
     *
     * @param int $certificationid
     * @return \core_geopattern
     */
    public static function get_image_geopattern(int $certificationid): \core_geopattern {
        $colornumbers = range(1, 10);
        $basecolors = [];
        foreach ($colornumbers as $number) {
            $basecolors[] = get_config('core_admin', 'coursecolor' . $number);
        }
        $color = $basecolors[($certificationid + 7) % 10]; // Do not start with the same colour as courses.

        $pattern = new \core_geopattern();
        $pattern->setColor($color);
        $pattern->patternbyid('certification_' . $certificationid);

        return $pattern;
    }

    /**
     * Archive certification.
     *
     * @param int $certificationid
     * @return stdClass
     */
    public static function archive(int $certificationid): stdClass {
        global $DB;

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certificationid], '*', MUST_EXIST);

        if ($certification->archived) {
            return $certification;
        }

        $trans = $DB->start_delegated_transaction();

        $DB->set_field('tool_mucertify_certification', 'archived', '1', ['id' => $certification->id]);

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certification->id], '*', MUST_EXIST);

        $trans->allow_commit();

        util::fix_mucertify_active();

        \tool_mucertify\event\certification_archived::create_from_certification($certification)->trigger();

        \tool_mucertify\local\assignment::fix_assignment_sources($certification->id, null);
        self::request_allocations_sync((int)$certification->id);

        return $certification;
    }

    /**
     * Restore certification.
     *
     * @param int $certificationid
     * @return stdClass
     */
    public static function restore(int $certificationid): stdClass {
        global $DB;

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certificationid], '*', MUST_EXIST);

        if (!$certification->archived) {
            return $certification;
        }

        $trans = $DB->start_delegated_transaction();

        $DB->set_field('tool_mucertify_certification', 'archived', '0', ['id' => $certification->id]);

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certification->id], '*', MUST_EXIST);

        $trans->allow_commit();

        util::fix_mucertify_active();

        \tool_mucertify\event\certification_restored::create_from_certification($certification)->trigger();

        \tool_mucertify\local\assignment::fix_assignment_sources($certification->id, null);
        self::request_allocations_sync((int)$certification->id);

        return $certification;
    }

    /**
     * Update certification period settings.
     *
     * @param stdClass $data
     * @return stdClass certification record
     */
    public static function update_settings(stdClass $data): stdClass {
        global $DB;

        if (empty($data->id)) {
            throw new \coding_exception('Invalid data');
        }

        $trans = $DB->start_delegated_transaction();

        $oldcertification = $DB->get_record('tool_mucertify_certification', ['id' => $data->id], '*', MUST_EXIST);
        $periods = (object)json_decode($oldcertification->periodsjson, true);

        $record = new stdClass();
        $record->id = $oldcertification->id;

        if (property_exists($data, 'programid1') && $oldcertification->programid1 != $data->programid1) {
            if ($data->programid1) {
                $program = $DB->get_record('tool_muprog_program', ['id' => $data->programid1], '*', MUST_EXIST);
                if ($program->draft) {
                    throw new \invalid_parameter_exception('Draft program cannot be used in certifications');
                }
                $record->programid1 = $program->id;
            } else {
                $record->programid1 = null;
            }
        } else {
            $record->programid1 = $oldcertification->programid1;
        }
        if (property_exists($data, 'resettype1')) {
            if (!array_key_exists($data->resettype1, self::get_resettype_options())) {
                throw new \invalid_parameter_exception('invalid resettype1');
            }
            $periods->resettype1 = $data->resettype1;
        }
        if (property_exists($data, 'due1')) {
            $periods->due1 = $data->due1;
            if ($periods->due1 <= 0) {
                $periods->due1 = null;
            }
        }
        if (property_exists($data, 'valid1')) {
            if (!array_key_exists($data->valid1, self::get_valid_options())) {
                throw new \invalid_parameter_exception('invalid valid1');
            }
            $periods->valid1 = $data->valid1;
        }
        if (isset($data->windowend1)) {
            if (!array_key_exists($data->windowend1['since'], self::get_windowend_options())) {
                throw new \invalid_parameter_exception('invalid windowend1');
            }
            $periods->windowend1['since'] = $data->windowend1['since'];
            if ($periods->windowend1['since'] === self::SINCE_NEVER) {
                $periods->windowend1['delay'] = null;
            } else if (array_key_exists('delay', $data->windowend1)) {
                $periods->windowend1['delay'] = util::normalise_delay($data->windowend1['delay']);
            } else {
                $periods->windowend1['delay'] = util::get_submitted_delay('windowend1', $data);
            }
        }
        if (isset($data->expiration1)) {
            if (!array_key_exists($data->expiration1['since'], self::get_expiration_options())) {
                throw new \invalid_parameter_exception('invalid expiration1');
            }
            $periods->expiration1['since'] = $data->expiration1['since'];
            if ($periods->expiration1['since'] === self::SINCE_NEVER) {
                $periods->expiration1['delay'] = null;
            } else if (array_key_exists('delay', $data->expiration1)) {
                $periods->expiration1['delay'] = util::normalise_delay($data->expiration1['delay']);
            } else {
                $periods->expiration1['delay'] = util::get_submitted_delay('expiration1', $data);
            }
        }
        if (property_exists($data, 'recertify')) {
            $record->recertify = $data->recertify;
            if (!$record->recertify) {
                $record->recertify = null;
            }
            if (!isset($oldcertification->recertify) && isset($record->recertify)) {
                if (isset($periods->expiration1)) {
                    $periods->expiration2 = $periods->expiration1;
                }
                $record->programid2 = $record->programid1;
            }
        } else {
            $record->recertify = $oldcertification->recertify;
        }

        if ($record->recertify === null) {
            // Remove program reference to prevent security issues,
            // because we do not verify access for previous program values.
            $record->programid2 = null;
            // Keep only the window2 end and expiration2 in sync, not valid2 and resettype.
            $periods->windowend2 = $periods->windowend1;
            $periods->expiration2 = $periods->expiration1;
        } else {
            if (property_exists($data, 'programid2') && $oldcertification->programid2 != $data->programid2) {
                if ($data->programid2) {
                    $program = $DB->get_record('tool_muprog_program', ['id' => $data->programid2], '*', MUST_EXIST);
                    if ($program->draft) {
                        throw new \invalid_parameter_exception('Draft program cannot be used in certifications');
                    }
                    $record->programid2 = $program->id;
                } else {
                    $record->programid2 = null;
                }
            } else {
                $record->programid2 = $oldcertification->programid2;
            }
            if ($record->programid1 && !$record->programid2) {
                $record->programid2 = $record->programid1;
            }
            if (property_exists($data, 'grace2')) {
                if (!$data->grace2) {
                    $periods->grace2 = null;
                } else {
                    $periods->grace2 = (int)$data->grace2;
                }
            }
            if (property_exists($data, 'resettype2')) {
                if (!array_key_exists($data->resettype2, self::get_resettype_options())) {
                    throw new \invalid_parameter_exception('invalid resettype2');
                }
                $periods->resettype2 = $data->resettype2;
            }
            if (property_exists($data, 'valid2')) {
                if (!array_key_exists($data->valid2, self::get_valid_options())) {
                    throw new \invalid_parameter_exception('invalid valid2');
                }
                $periods->valid2 = $data->valid2;
            }
            if (isset($data->windowend2)) {
                if (!array_key_exists($data->windowend2['since'], self::get_windowend_options())) {
                    throw new \invalid_parameter_exception('invalid windowend2');
                }
                $periods->windowend2['since'] = $data->windowend2['since'];
                if ($periods->windowend2['since'] === self::SINCE_NEVER) {
                    $periods->windowend2['delay'] = null;
                } else if (array_key_exists('delay', $data->windowend2)) {
                    $periods->windowend2['delay'] = util::normalise_delay($data->windowend2['delay']);
                } else {
                    $periods->windowend2['delay'] = util::get_submitted_delay('windowend2', $data);
                }
            }
            if (isset($data->expiration2)) {
                if (!array_key_exists($data->expiration2['since'], self::get_expiration_options())) {
                    throw new \invalid_parameter_exception('invalid expiration2');
                }
                $periods->expiration2['since'] = $data->expiration2['since'];
                if ($periods->expiration2['since'] === self::SINCE_NEVER) {
                    $periods->expiration2['delay'] = null;
                } else if (array_key_exists('delay', $data->expiration2)) {
                    $periods->expiration2['delay'] = util::normalise_delay($data->expiration2['delay']);
                } else {
                    $periods->expiration2['delay'] = util::get_submitted_delay('expiration2', $data);
                }
            }
        }

        $record->periodsjson = \tool_mulib\local\mulib::json_encode($periods);

        $DB->update_record('tool_mucertify_certification', $record);

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $record->id], '*', MUST_EXIST);

        $trans->allow_commit();

        \tool_mucertify\event\certification_updated::create_from_certification($certification)->trigger();

        \tool_mucertify\local\assignment::fix_assignment_sources($certification->id, null);
        self::request_allocations_sync((int)$certification->id);

        return $certification;
    }

    /**
     * Request sync of program allocations of all certification users.
     *
     * @param int $certificationid
     */
    public static function request_allocations_sync(int $certificationid): void {
        \core\di::get(\tool_mulib\mutask_manager::class)->process_idempotent(\tool_mucertify\mutask\allocations::class, $certificationid);
    }

    /**
     * Update certificate template.
     *
     * @param int $certificationid
     * @param int|null $templateid
     * @return stdClass
     */
    public static function update_certificate(int $certificationid, ?int $templateid): stdClass {
        global $DB;

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certificationid], '*', MUST_EXIST);
        if ($templateid) {
            $template = $DB->get_record('tool_certificate_templates', ['id' => $templateid], '*', MUST_EXIST);
            $templateid = $template->id;
        } else {
            $templateid = null;
        }

        if ($templateid == $certification->templateid) {
            return $certification;
        }

        $trans = $DB->start_delegated_transaction();

        $DB->set_field('tool_mucertify_certification', 'templateid', $templateid, ['id' => $certification->id]);

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $certification->id], '*', MUST_EXIST);

        $trans->allow_commit();

        \tool_mucertify\event\certification_updated::create_from_certification($certification)->trigger();

        if ($templateid) {
            certificate::request_certificates_sync((int)$certification->id, null);
        }

        return $certification;
    }

    /**
     * Delete certification.
     *
     * @param int $id
     * @return void
     */
    public static function delete(int $id): void {
        global $DB;

        $trans = $DB->start_delegated_transaction();

        $certification = $DB->get_record('tool_mucertify_certification', ['id' => $id], '*', MUST_EXIST);
        $syscontext = \context_system::instance();

        // Delete notifications configuration and data.
        notification_manager::delete_certification_notifications($certification);

        $handler = \tool_mucertify\customfield\assignment_handler::create();
        $assignmentids = $DB->get_fieldset_select('tool_mucertify_assignment', 'id', 'certificationid = ?', [$certification->id]);
        foreach ($assignmentids as $assignmentid) {
            $handler->delete_instance($assignmentid);
        }
        unset($assignmentids);
        $DB->delete_records('tool_mucertify_assignment', ['certificationid' => $certification->id]);
        $sources = $DB->get_records('tool_mucertify_source', ['certificationid' => $certification->id]);
        foreach ($sources as $source) {
            $DB->delete_records('tool_mucertify_request', ['sourceid' => $source->id]);
            $DB->delete_records('tool_mucertify_src_cohort', ['sourceid' => $source->id]);
        }
        unset($sources);
        $DB->delete_records('tool_mucertify_source', ['certificationid' => $certification->id]);
        $DB->delete_records('tool_mucertify_period', ['certificationid' => $certification->id]);

        // Certification details last.
        \core_tag_tag::remove_all_item_tags('tool_mucertify', 'tool_mucertify_certification', $certification->id);

        $fs = get_file_storage();
        $fs->delete_area_files($syscontext->id, 'tool_mucertify', 'description', $certification->id);
        $fs->delete_area_files($syscontext->id, 'tool_mucertify', 'image', $certification->id);

        $DB->delete_records('tool_mucertify_certification', ['id' => $certification->id]);

        $handler = \tool_mucertify\customfield\certification_handler::create();
        $handler->delete_instance($certification->id);

        $trans->allow_commit();

        util::fix_mucertify_active();

        \tool_mucertify\event\certification_deleted::create_from_certification($certification)->trigger();

        // Deal with leftover program allocations.
        self::request_allocations_sync((int)$certification->id);
    }

    /**
     * Called before course category is deleted.
     *
     * @param stdClass $category
     * @return void
     */
    public static function pre_course_category_delete(stdClass $category): void {
        global $DB;

        $catcontext = \context_coursecat::instance($category->id);
        $parentcontext = $catcontext->get_parent_context();

        $certifications = $DB->get_records('tool_mucertify_certification', ['contextid' => $catcontext->id]);
        foreach ($certifications as $certification) {
            if (!$certification->archived) {
                self::archive($certification->id);
            }
            self::move($certification->id, $parentcontext->id);
        }
    }

    /**
     * Returns defaults for period settings in new certifications.
     *
     * @return stdClass
     */
    public static function get_periods_defaults(): stdClass {
        // NOTE: we should probably add admin settings for defaults later...
        return (object)[
            'resettype1' => course_reset::RESETTYPE_STANDARD,
            'due1' => null,
            'valid1' => self::SINCE_CERTIFIED,
            'windowend1' => ['since' => self::SINCE_NEVER, 'delay' => null],
            'expiration1' => ['since' => self::SINCE_NEVER, 'delay' => null],
            'grace2' => null,
            'resettype2' => course_reset::RESETTYPE_STANDARD,
            'valid2' => self::SINCE_WINDOWDUE,
            'windowend2' => ['since' => self::SINCE_NEVER, 'delay' => null],
            'expiration2' => ['since' => self::SINCE_NEVER, 'delay' => null],
        ];
    }

    /**
     * Returns settings for periods.
     *
     * @param stdClass $certification
     * @return stdClass
     */
    public static function get_periods_settings(stdClass $certification): stdClass {
        $resettypes = self::get_resettype_options();
        $validoptions = self::get_valid_options();
        $windowendoptions = self::get_windowend_options();
        $expirationoptions = self::get_expiration_options();
        $defaults = self::get_periods_defaults();

        $settings = (object)json_decode($certification->periodsjson, true);
        $settings->programid1 = $certification->programid1;
        $settings->programid2 = ($certification->programid2 ?? $certification->programid1);
        $settings->recertify = $certification->recertify;

        if (!isset($settings->resettype1) || !isset($resettypes[$settings->resettype1])) {
            debugging("invalid resettype1 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->resettype1 = $defaults->resettype1;
        }

        if (!property_exists($settings, 'due1')) {
            debugging("invalid due1 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->due1 = $defaults->due1;
        }

        if (!isset($settings->valid1) || !isset($validoptions[$settings->valid1])) {
            debugging("invalid valid1 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->valid1 = $defaults->valid1;
        }

        if (!property_exists($settings, 'windowend1') || !isset($windowendoptions[$settings->windowend1['since']])) {
            debugging("invalid windowend1 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->windowend1 = $defaults->windowend1;
        }

        if (!property_exists($settings, 'expiration1') || !isset($expirationoptions[$settings->expiration1['since']])) {
            debugging("invalid expiration1 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->expiration1 = $defaults->expiration1;
        }

        if (!property_exists($settings, 'grace2')) {
            debugging("invalid grace2 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->grace2 = $defaults->grace2;
        }

        if (!isset($settings->resettype2) || !isset($resettypes[$settings->resettype2])) {
            debugging("invalid resettype2 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->resettype2 = $defaults->resettype2;
        }

        if (!isset($settings->valid2) || !isset($validoptions[$settings->valid2])) {
            debugging("invalid valid2 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->valid2 = $settings->valid1;
        }

        if (!property_exists($settings, 'windowend2')  || !isset($windowendoptions[$settings->windowend2['since']])) {
            debugging("invalid windowend2 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->windowend2 = $settings->windowend1;
        }

        if (!property_exists($settings, 'expiration2') || !isset($expirationoptions[$settings->expiration2['since']])) {
            debugging("invalid expiration2 detected in $certification->id certification", DEBUG_DEVELOPER);
            $settings->expiration2 = $settings->expiration1;
        }

        return $settings;
    }

    /**
     * Recertification reset types.
     *
     * NOTE: higher number means more data is purged.
     *
     * @return array
     */
    public static function get_resettype_options(): array {
        $result = [
            course_reset::RESETTYPE_NONE => new \lang_string('resettype_none', 'tool_muprog'),
            course_reset::RESETTYPE_DEALLOCATE => new \lang_string('resettype_deallocate', 'tool_muprog'),
            course_reset::RESETTYPE_STANDARD => new \lang_string('resettype_standard', 'tool_muprog'),
            course_reset::RESETTYPE_FULL => new \lang_string('resettype_full', 'tool_muprog'),
        ];
        return $result;
    }

    /**
     * Valid until relative date types.
     *
     * @return \lang_string[]
     */
    public static function get_valid_options(): array {
        return [
            self::SINCE_CERTIFIED => new \lang_string('certifieddate', 'tool_mucertify'),
            self::SINCE_WINDOWSTART => new \lang_string('windowstartdate', 'tool_mucertify'),
            self::SINCE_WINDOWDUE => new \lang_string('windowduedate', 'tool_mucertify'),
            self::SINCE_WINDOWEND => new \lang_string('windowenddate', 'tool_mucertify'),
        ];
    }

    /**
     * Window end relative date types.
     *
     * @return \lang_string[]
     */
    public static function get_windowend_options(): array {
        return [
            self::SINCE_NEVER => new \lang_string('never', 'tool_mucertify'),
            self::SINCE_WINDOWSTART => new \lang_string('windowstartdate', 'tool_mucertify'),
            self::SINCE_WINDOWDUE => new \lang_string('windowduedate', 'tool_mucertify'),
        ];
    }

    /**
     * Certification expiration relative date types.
     *
     * @return \lang_string[]
     */
    public static function get_expiration_options(): array {
        return [
            self::SINCE_NEVER => new \lang_string('never', 'tool_mucertify'),
            self::SINCE_CERTIFIED => new \lang_string('certifieddate', 'tool_mucertify'),
            self::SINCE_WINDOWSTART => new \lang_string('windowstartdate', 'tool_mucertify'),
            self::SINCE_WINDOWDUE => new \lang_string('windowduedate', 'tool_mucertify'),
            self::SINCE_WINDOWEND => new \lang_string('windowenddate', 'tool_mucertify'),
        ];
    }

    /**
     * Returns first Universal catalogue item with this certification that the user may see.
     *
     * @param stdClass $certification
     * @param int|null $userid defaults to current user
     * @return stdClass|null catalogue item record
     */
    public static function get_catalogue_item(stdClass $certification, ?int $userid = null): ?stdClass {
        global $USER;

        if ($userid === null) {
            $userid = (int)$USER->id;
        }

        if ($certification->archived) {
            return null;
        }

        $tenantid = null;
        if (\tool_mulib\local\mulib::is_mutenancy_active()) {
            if ($userid == $USER->id) {
                $tenantid = \tool_mutenancy\local\tenancy::get_current_tenantid();
            } else {
                $tenantid = \tool_mutenancy\local\tenancy::get_user_tenantid($userid);
            }
            if ($tenantid) {
                $certificationcontext = \context::instance_by_id($certification->contextid);
                if ($certificationcontext->tenantid && $certificationcontext->tenantid != $tenantid) {
                    return null;
                }
            }
        }

        return \tool_mucatalog\local\catalogue::get_visible_reference_item('certification', (int)$certification->id, $userid, $tenantid);
    }

    /**
     * Returns URL of the first Universal catalogue item with this certification that the current user may see.
     *
     * @param stdClass $certification
     * @return \core\url|null
     */
    public static function get_catalogue_item_url(stdClass $certification): ?\core\url {
        $item = self::get_catalogue_item($certification);
        if (!$item) {
            return null;
        }
        return new \core\url('/admin/tool/mucatalog/item.php', ['id' => $item->id]);
    }

    /**
     * Returns list of actions available to current user in Universal catalogue.
     *
     * @param stdClass $certification
     * @return string[] html fragments
     */
    public static function get_catalogue_actions(stdClass $certification): array {
        global $DB;

        $actions = [];
        /** @var \tool_mucertify\local\source\base[] $sourceclasses */ // Type hack.
        $sourceclasses = assignment::get_source_classes();
        foreach ($sourceclasses as $type => $classname) {
            $source = $DB->get_record('tool_mucertify_source', ['certificationid' => $certification->id, 'type' => $type]);
            if (!$source) {
                continue;
            }
            $actions = array_merge($actions, $classname::get_catalogue_actions($certification, $source));
        }

        return $actions;
    }

    /**
     * Render certifications with a tag that current user is assigned to
     * or can see in Universal catalogue.
     *
     * @param int $tagid
     * @param bool $exclusive
     * @param int $limitfrom
     * @param int $limitnum
     * @return array ['content' => string, 'totalcount' => int]
     */
    public static function get_tagged_certifications(int $tagid, bool $exclusive, int $limitfrom, int $limitnum): array {
        global $DB, $USER, $OUTPUT;

        // NOTE: When learners browse certifications we ignore the contexts, certifications have a flat structure.

        $sql = "SELECT c.*, ca.id AS assignmentid
                  FROM {tool_mucertify_certification} c
                  JOIN {tag_instance} tt ON tt.itemid = c.id AND tt.itemtype = 'tool_mucertify_certification' AND tt.tagid = :tagid AND tt.component = 'tool_mucertify'
             LEFT JOIN {tool_mucertify_assignment} ca ON ca.certificationid = c.id AND ca.userid = :userid AND ca.archived = 0
                 WHERE c.archived = 0
                       AND (ca.id IS NOT NULL OR EXISTS (
                            SELECT 'x'
                              FROM {tool_mucatalog_item} ci
                             WHERE ci.type = 'certification' AND ci.referenceid = c.id))
              ORDER BY c.fullname ASC, c.id ASC";
        $params = ['tagid' => $tagid, 'userid' => $USER->id];
        $certifications = $DB->get_records_sql($sql, $params);

        // Catalogue visibility rules are not simple, luckily there should not be many certifications with the same tag.
        foreach ($certifications as $k => $certification) {
            if ($certification->assignmentid) {
                continue;
            }
            if (!self::get_catalogue_item($certification)) {
                unset($certifications[$k]);
            }
        }

        $totalcount = count($certifications);
        $certifications = array_slice($certifications, $limitfrom, $limitnum);

        $result = [];
        foreach ($certifications as $certification) {
            $fullname = format_string($certification->fullname);
            // Certification page redirects to catalogue if user is not assigned.
            $url = new \core\url('/admin/tool/mucertify/my/certification.php', ['id' => $certification->id]);
            $icon = $OUTPUT->pix_icon('certification', '', 'tool_mucertify');
            $result[] = '<div class="certification-link">' . $icon . \html_writer::link($url, $fullname) . '</div>';
        }

        return ['content' => implode('', $result), 'totalcount' => $totalcount];
    }
}
