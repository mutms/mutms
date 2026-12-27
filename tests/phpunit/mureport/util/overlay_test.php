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
// phpcs:disable moodle.Files.LineLength.MaxExceeded

namespace tool_mureport\phpunit\mureport\util;

use tool_mureport\mureport\util\overlay;
use tool_mureport\mureport\util\registry;
use tool_mureport\mureport\system_report\test_fixture_users;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Configured column and filter lists tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(overlay::class)]
#[CoversClass(\tool_mureport\mureport\system_report::class)]
#[Group('MuTMS')]
final class overlay_test extends \advanced_testcase {
    public function test_decode(): void {
        $this->assertNull(overlay::decode(null, overlay::TYPE_COLUMN));
        $this->assertSame([], overlay::decode('broken', overlay::TYPE_COLUMN));
        $json = json_encode([
            ['selector' => 'auser:email', 'checkcolumn' => false],
            ['selector' => 'auser:email'],
            ['selector' => ''],
            'auser:city',
            ['checkcell' => false],
            ['selector' => 'auser:city', 'checkcell' => 'no'],
        ]);
        $this->assertSame([
            ['selector' => 'auser:email', 'checkcolumn' => false, 'checkcell' => true, 'showtitle' => false, 'title' => null,
                'formatter' => null, 'format' => null],
            ['selector' => 'auser:city', 'checkcolumn' => true, 'checkcell' => true, 'showtitle' => false, 'title' => null,
                'formatter' => null, 'format' => null],
        ], overlay::decode($json, overlay::TYPE_COLUMN));
        $this->assertSame(
            [['format' => 'strftimedate'], null],
            array_column(overlay::decode(json_encode([
                ['selector' => 'auser:lastaccess', 'format' => ['format' => 'strftimedate', 'Bad' => 'x', 'other' => 5]],
                ['selector' => 'auser:email', 'format' => 'x'],
            ]), overlay::TYPE_COLUMN), 'format')
        );
        $this->assertSame(
            ['picturelink', null, null],
            array_column(overlay::decode(json_encode([
                ['selector' => 'auser:fullname', 'formatter' => 'picturelink'],
                ['selector' => 'auser:email', 'formatter' => 'Bad name'],
                ['selector' => 'auser:city', 'formatter' => 5],
            ]), overlay::TYPE_COLUMN), 'formatter')
        );
        $this->assertSame(
            [['selector' => 'auser:email', 'checkfilter' => false, 'multisearch' => false, 'title' => 'HR {$a->title}',
                'preset' => false, 'presetvalue' => null]],
            overlay::decode('[{"selector":"auser:email","checkfilter":false,"title":"HR {$a->title}"}]', overlay::TYPE_FILTER)
        );
        $this->assertSame(
            [
                ['selector' => 'auser:email', 'checkfilter' => true, 'multisearch' => true, 'title' => null, 'preset' => true,
                    'presetvalue' => ['value' => 'x']],
                ['selector' => 'auser:city', 'checkfilter' => true, 'multisearch' => false, 'title' => null, 'preset' => true,
                    'presetvalue' => null],
                ['selector' => 'auser:lang', 'checkfilter' => true, 'multisearch' => false, 'title' => null, 'preset' => false,
                    'presetvalue' => null],
            ],
            overlay::decode(json_encode([
                ['selector' => 'auser:email', 'multisearch' => true, 'preset' => true, 'presetvalue' => ['value' => 'x']],
                ['selector' => 'auser:city', 'preset' => true, 'presetvalue' => 'x'],
                ['selector' => 'auser:lang', 'multisearch' => 1, 'preset' => 1, 'presetvalue' => ['value' => 'x']],
            ]), overlay::TYPE_FILTER)
        );
    }

    public function test_operations(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $reportid = (int)registry::get_system_report(test_fixture_users::class)->id;
        $definition = registry::make_definition($reportid);
        $this->assertFalse(overlay::is_configured($definition, overlay::TYPE_COLUMN));
        $defaults = array_column($definition->get_default_column_selectors(), 'selector');
        $this->assertSame($defaults, array_column(overlay::get_entries($definition, overlay::TYPE_COLUMN), 'selector'));
        $this->assertContains('auser:email', overlay::get_addable_selectors($definition, overlay::TYPE_COLUMN));
        $this->assertNotContains('auser:fullname', overlay::get_addable_selectors($definition, overlay::TYPE_COLUMN));
        $this->assertSame('Full name', overlay::get_selector_title($definition, overlay::TYPE_COLUMN, 'auser:fullname'));
        $this->assertSame('All profile fields', overlay::get_selector_title($definition, overlay::TYPE_COLUMN, 'auser:allprofilefields'));
        $this->assertNull(overlay::get_selector_title($definition, overlay::TYPE_COLUMN, 'auser:unknown'));

        overlay::add($definition, overlay::TYPE_COLUMN, 'auser:email', 1);
        $definition = registry::make_definition($reportid);
        $this->assertTrue(overlay::is_configured($definition, overlay::TYPE_COLUMN));
        $this->assertFalse(overlay::is_configured($definition, overlay::TYPE_FILTER));
        $this->assertSame(array_merge($defaults, ['auser:email']), array_column(overlay::get_entries($definition, overlay::TYPE_COLUMN), 'selector'));

        overlay::move($definition, overlay::TYPE_COLUMN, 'auser:email', count($defaults) - 1, 2);
        overlay::move($definition, overlay::TYPE_COLUMN, 'auser:fullname', 1, 3);
        overlay::remove($definition, overlay::TYPE_COLUMN, 'auser:suspended', 4);
        overlay::update_entry($definition, overlay::TYPE_COLUMN, 'auser:email', ['checkcolumn' => false, 'title' => ' Work {$a->title} '], 5);
        $definition = registry::make_definition($reportid);
        $entries = overlay::get_entries($definition, overlay::TYPE_COLUMN);
        $this->assertSame(
            ['auser:identityfields', 'auser:fullname', 'auser:lastaccess', 'auser:email', 'auser:actions'],
            array_column($entries, 'selector')
        );
        $expected = ['selector' => 'auser:email', 'checkcolumn' => false, 'checkcell' => true, 'showtitle' => false,
            'title' => 'Work {$a->title}', 'formatter' => null, 'format' => null];
        $this->assertSame($expected, $entries[3]);
        $this->assertSame(6, (int)$DB->get_field('tool_mureport_report', 'revision', ['id' => $reportid]));

        try {
            overlay::remove($definition, overlay::TYPE_COLUMN, 'auser:email', 5);
            $this->fail('Exception expected');
        } catch (\core\exception\moodle_exception $e) {
            $this->assertSame('error_reportchanged', $e->errorcode);
        }
        try {
            overlay::add($definition, overlay::TYPE_COLUMN, 'auser:email', 6);
            $this->fail('Exception expected');
        } catch (\core\exception\coding_exception $e) {
            $this->assertStringContainsString('Selector cannot be added', $e->getMessage());
        }

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:email', 'auser:fullname', 'auser:lastaccess', 'auser:actions'], array_keys($report->get_columns()));
        $this->assertTrue($report->get_column('auser:email')->is_allowed());
        $this->assertSame('Full name', $report->get_column('auser:fullname')->get_title());
        $this->assertSame('Email address', $report->get_column('auser:email')->get_title());

        overlay::add($definition, overlay::TYPE_FILTER, 'auser:lang', 6);
        overlay::reset($definition, 7, overlay::TYPE_FILTER);
        $this->assertFalse(overlay::is_configured($definition, overlay::TYPE_FILTER));
        $this->assertTrue(overlay::is_configured($definition, overlay::TYPE_COLUMN));
        overlay::reset($definition, 8);
        $definition = registry::make_definition($reportid);
        $this->assertFalse(overlay::is_configured($definition, overlay::TYPE_COLUMN));
        $this->assertSame($defaults, array_column(overlay::get_entries($definition, overlay::TYPE_COLUMN), 'selector'));
    }

    public function test_resolve_never_breaks(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $reportid = (int)registry::get_system_report(test_fixture_users::class)->id;
        $DB->set_field('tool_mureport_report', 'columnsjson', json_encode([
            ['selector' => 'auser:unknown'],
            ['selector' => 'auser:email', 'title' => 'Work {$a->title}'],
            ['selector' => 'nothing'],
        ]), ['id' => $reportid]);
        $DB->set_field('tool_mureport_report', 'filtersjson', '{broken', ['id' => $reportid]);

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:email'], array_keys($report->get_columns()));
        $this->assertSame([], $report->get_filters());
        $this->assertSame([], $report->get_preset_filters());
        $this->assertSame([], $report->get_default_sorting());
        $this->assertSame([], $report->get_multisearch_filters());
        $result = $report->get_query()->get_page(new \tool_mureport\mureport\request([]));
        $this->assertNotEmpty($result->export_rows());

        $report = registry::make_report($reportid, []);
        $this->assertSame(['auser:email'], array_keys($report->get_columns()));
        $this->assertSame('Work Email address', $report->get_column('auser:email')->get_title());
        $this->assertSame(['auser:email' => 'Work Email address'], $report->get_column_titles());
    }

    public function test_export_setting(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $reportid = (int)registry::get_system_report(test_fixture_users::class)->id;
        $definition = registry::make_definition($reportid);
        $this->assertSame([], overlay::get_settings($definition));
        $this->assertTrue($definition->is_export_allowed_by_default());
        $this->assertTrue(test_fixture_users::make_instance()->is_export_allowed());
        $this->assertNotEmpty(test_fixture_users::make_instance()->export_structure()['exportformats']);

        overlay::set_setting($definition, 'export', false, 1);
        $this->assertSame(['export' => false], overlay::get_settings($definition));
        $report = test_fixture_users::make_instance();
        $this->assertFalse($report->is_export_allowed());
        $this->assertSame([], $report->export_structure()['exportformats']);

        overlay::set_setting($definition, 'export', null, 2);
        $this->assertSame([], overlay::get_settings($definition));
        overlay::set_setting($definition, 'export', true, 3);
        overlay::reset($definition, 4, 'setting');
        $this->assertSame([], overlay::get_settings($definition));

        $this->assertSame([], overlay::decode_settings('{"export":"no","other":true}'));
        $this->assertSame([], overlay::decode_settings('broken'));
    }

    public function test_generator(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        /** @var \tool_mureport_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('tool_mureport');
        $entry = $generator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:email', 'checkcell' => '0', 'title' => 'Work {$a->title}']);
        $expected = ['selector' => 'auser:email', 'checkcolumn' => true, 'checkcell' => false, 'showtitle' => false,
            'title' => 'Work {$a->title}', 'formatter' => null, 'format' => null];
        $this->assertSame($expected, $entry);
        $generator->create_report_column(['report' => test_fixture_users::class, 'selector' => 'auser:city']);
        $generator->create_report_filter(['report' => 'Users test report', 'selector' => 'auser:city', 'checkfilter' => '0']);
        $generator->create_report_setting(['report' => 'Users test report', 'name' => 'export', 'value' => '0']);

        $definition = $generator->get_report_definition('Users test report');
        $this->assertSame(['auser:email', 'auser:city'], array_column(overlay::get_entries($definition, overlay::TYPE_COLUMN), 'selector'));
        $expected = [['selector' => 'auser:city', 'checkfilter' => false, 'multisearch' => false, 'title' => null, 'preset' => false,
            'presetvalue' => null]];
        $this->assertSame($expected, overlay::get_entries($definition, overlay::TYPE_FILTER));
        $this->assertSame(['export' => false], overlay::get_settings($definition));
        $this->assertFalse(test_fixture_users::make_instance()->is_export_allowed());

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:email', 'auser:city'], array_keys($report->get_columns()));
        $this->assertSame(['checkcolumn', 'checkcell'], overlay::get_selector_flags($definition, overlay::TYPE_COLUMN, 'auser:email'));
        $this->assertSame(['showtitle'], overlay::get_selector_flags($definition, overlay::TYPE_COLUMN, 'auser:actions'));
        $generator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:actions', 'showtitle' => '1']);
        $structure = test_fixture_users::make_instance()->export_structure();
        $this->assertSame(['auser:email', 'auser:city', 'auser:actions'], array_column($structure['columns'], 'id'));
        $this->assertSame([true, true, true], array_column($structure['columns'], 'titlevisible'));
        $this->assertSame('actions', $structure['columns'][2]['type']);

        $generator->create_report_setting(['report' => 'Users test report', 'name' => 'export', 'value' => '']);
        $this->assertSame([], overlay::get_settings($definition));

        $this->expectException(\core\exception\coding_exception::class);
        $generator->create_report_column(['report' => 'Users test report', 'selector' => 'auser:unknown']);
    }

    public function test_filter_order_and_presets(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $reportid = (int)registry::get_system_report(test_fixture_users::class)->id;
        $definition = registry::make_definition($reportid);
        $entries = overlay::get_entries($definition, overlay::TYPE_FILTER);
        $suspended = $entries[array_search('auser:suspended', array_column($entries, 'selector'))];
        $this->assertTrue($suspended['preset']);
        $this->assertSame(['value' => 0], $suspended['presetvalue']);
        $this->assertFalse($entries[0]['preset']);

        overlay::add($definition, overlay::TYPE_FILTER, 'auser:lang', 1);
        $selectors = array_column(overlay::get_entries($definition, overlay::TYPE_FILTER), 'selector');
        $this->assertSame(array_search('auser:timecreated', $selectors) - 1, array_search('auser:lang', $selectors));
        $entries = overlay::get_entries($definition, overlay::TYPE_FILTER);
        $this->assertTrue($entries[array_search('auser:suspended', $selectors)]['preset']);

        overlay::update_entry($definition, overlay::TYPE_FILTER, 'auser:lang', ['preset' => true, 'presetvalue' => ['value' => 'cs']], 2);
        overlay::update_entry($definition, overlay::TYPE_FILTER, 'auser:suspended', ['preset' => false, 'presetvalue' => ['value' => 1]], 3);
        overlay::update_entry($definition, overlay::TYPE_FILTER, 'auser:email', ['preset' => true, 'presetvalue' => ['value' => '']], 4);
        overlay::update_entry($definition, overlay::TYPE_FILTER, 'auser:city', ['preset' => true], 5);
        $entries = overlay::get_entries($definition, overlay::TYPE_FILTER);
        $suspended = $entries[array_search('auser:suspended', $selectors)];
        $this->assertFalse($suspended['preset']);
        $this->assertNull($suspended['presetvalue']);

        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:email' => null, 'auser:city' => null, 'auser:lang' => ['values' => ['cs']]], $report->get_preset_filters());

        $DB->set_field('tool_mureport_report', 'filtersjson', json_encode([
            ['selector' => 'auser:unknown', 'preset' => true, 'presetvalue' => ['value' => 'x']],
            ['selector' => 'auser:allprofilefields', 'preset' => true, 'presetvalue' => ['value' => 'x']],
            ['selector' => 'auser:suspended', 'preset' => true, 'presetvalue' => ['value' => 'broken']],
            ['selector' => 'auser:confirmed', 'preset' => true, 'presetvalue' => ['value' => 1]],
        ]), ['id' => $reportid]);
        $report = test_fixture_users::make_instance();
        $this->assertSame(['auser:suspended' => null, 'auser:confirmed' => ['value' => 1]], $report->get_preset_filters());
        $report->export_structure();
    }
}
