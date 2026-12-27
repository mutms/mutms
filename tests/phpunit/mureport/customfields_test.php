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

namespace tool_mureport\phpunit\mureport;

use tool_mureport\mureport\column;
use tool_mureport\mureport\customfields;
use tool_mureport\mureport\entity;
use tool_mureport\mureport\filter;
use tool_mulib\local\sql;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Custom field columns and filters tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(customfields::class)]
#[Group('MuTMS')]
final class customfields_test extends \advanced_testcase {
    #[\Override]
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Returns entity of cohorts with cohort custom fields.
     *
     * @param bool $definitiononly
     * @return entity
     */
    private function create_entity(bool $definitiononly = false): entity {
        $entity = new class ('cohort') extends entity {
            /** @var customfields|null */
            public ?customfields $customfields = null;

            #[\Override]
            public function get_default_source(): sql {
                return new sql('{cohort}');
            }

            #[\Override]
            protected function get_default_title(): string {
                return 'Cohort';
            }

            #[\Override]
            public function get_column_names(): array {
                return $this->get_customfields()->get_column_names();
            }

            #[\Override]
            protected function define_columns(string $selector): array {
                return $this->get_customfields()->define_columns($selector) ?? [];
            }

            #[\Override]
            public function get_filter_names(): array {
                return $this->get_customfields()->get_filter_names();
            }

            #[\Override]
            protected function define_filters(string $selector): array {
                return $this->get_customfields()->define_filters($selector) ?? [];
            }

            #[\Override]
            public function get_helper_join(string $helperalias): sql {
                return $this->get_customfields()->get_helper_join($helperalias) ?? parent::get_helper_join($helperalias);
            }

            /**
             * Returns custom fields.
             *
             * @return customfields
             */
            public function get_customfields(): customfields {
                return $this->customfields ??= new customfields($this, 'core_cohort', 'cohort');
            }
        };
        $entity->set_definition_only($definitiononly);
        return $entity;
    }

    public function test_names(): void {
        global $DB;
        /** @var \core_customfield_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category(['component' => 'core_cohort', 'area' => 'cohort', 'name' => 'Extra']);
        $text = $generator->create_field(['categoryid' => $category->get('id'), 'shortname' => 'text1', 'type' => 'text']);
        $generator->create_field(['categoryid' => $category->get('id'), 'shortname' => 'check1', 'type' => 'checkbox']);
        $shared = $generator->create_category(['component' => 'core_customfield', 'area' => 'shared', 'name' => 'Shared']);
        $generator->create_field(['categoryid' => $shared->get('id'), 'shortname' => 'shared1', 'type' => 'text']);
        $DB->insert_record('customfield_shared', ['categoryid' => $shared->get('id'), 'component' => 'core_cohort',
            'area' => 'cohort', 'itemid' => 0, 'timecreated' => time(), 'timemodified' => time(), 'usermodified' => 0]);
        \core_customfield\handler::reset_caches();
        $shortnames = array_map(fn($field) => $field->get('shortname'), \core_customfield\handler::get_handler('core_cohort', 'cohort')->get_fields());
        $this->assertContains('shared1', $shortnames);

        $entity = $this->create_entity();
        $this->assertSame(['allcustomfields', 'customfield:text1', 'customfield:check1'], $entity->get_column_names());
        $this->assertSame(['allcustomfields', 'customfield:text1', 'customfield:check1'], $entity->get_filter_names());
        $this->assertTrue(customfields::is_selector('allcustomfields'));
        $this->assertTrue(customfields::is_selector('customfield:text1'));
        $this->assertFalse(customfields::is_selector('name'));
        $this->assertNull($entity->get_customfields()->define_columns('name'));
        $this->assertNull($entity->get_customfields()->define_filters('name'));
        $this->assertSame([], $entity->get_selector_columns('customfield:shared1'));
        $this->assertSame([], $entity->get_selector_filters('customfield:shared1'));

        $column = $entity->get_column('customfield:text1');
        $this->assertSame('cohort:customfield:text1', $column->get_id());
        $this->assertSame(column::TYPE_TEXT, $column->get_type());
        $this->assertSame(['cohort_cf' . $text->get('id')], $column->get_helper_joins());
        $this->assertSame(column::TYPE_BOOLEAN, $entity->get_column('customfield:check1')->get_type());
        $filter = $entity->get_filter('customfield:check1');
        $this->assertInstanceOf(filter\boolean::class, $filter);
        $this->assertSame('Extra', $filter->get_category());

        $join = $entity->get_helper_join('cohort_cf' . $text->get('id'));
        $this->assertStringContainsString('{customfield_data} cohort_cf' . $text->get('id'), $join->sql);
        $this->assertNull($entity->get_customfields()->get_helper_join('cohort_mc'));

        $this->assertCount(2, $entity->get_selector_columns('allcustomfields'));
        $this->assertCount(2, $entity->get_selector_filters('allcustomfields'));
        $definition = $this->create_entity(true);
        $placeholders = $definition->get_selector_columns('allcustomfields');
        $this->assertCount(1, $placeholders);
        $this->assertTrue(reset($placeholders)->is_placeholder());
        $placeholders = $definition->get_selector_filters('allcustomfields');
        $this->assertCount(1, $placeholders);
        $this->assertTrue(reset($placeholders)->is_placeholder());
    }

    public function test_types(): void {
        /** @var \core_customfield_generator $generator */
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category(['component' => 'core_cohort', 'area' => 'cohort']);
        $types = [
            'text' => [column::TYPE_TEXT, filter\text::class],
            'textarea' => [column::TYPE_TEXT, filter\text::class],
            'checkbox' => [column::TYPE_BOOLEAN, filter\boolean::class],
            'date' => [column::TYPE_TIMESTAMP, filter\date::class],
            'select' => [column::TYPE_ENUMERATION, filter\checkboxes::class],
            'number' => [column::TYPE_DECIMAL, filter\number::class],
        ];
        foreach ($types as $type => $unused) {
            $configdata = ($type === 'select') ? ['options' => "One\nTwo"] : [];
            $generator->create_field(['categoryid' => $category->get('id'), 'shortname' => "f$type", 'type' => $type,
                'configdata' => $configdata]);
        }
        $entity = $this->create_entity();
        $this->assertFalse($entity->get_column('customfield:ftext')->is_sortable());
        $this->assertFalse($entity->get_filter('customfield:ftext')->is_allowed());
        $entity = $this->create_entity();
        $entity->get_customfields()->set_unrestricted(fn() => true);
        foreach ($types as $type => [$columntype, $filterclass]) {
            $column = $entity->get_column("customfield:f$type");
            $this->assertSame($columntype, $column->get_type(), $type);
            $this->assertSame($type !== 'textarea', $column->is_sortable(), $type);
            $this->assertInstanceOf($filterclass, $entity->get_filter("customfield:f$type"), $type);
            $this->assertTrue($entity->get_filter("customfield:f$type")->is_allowed(), $type);
        }
        $this->assertSame('datetime', $entity->get_column('customfield:fdate')->get_default_formatter_id());
        $this->assertSame('customfield', $entity->get_column('customfield:ftext')->get_default_formatter_id());
        $this->assertSame('Two', $entity->get_column('customfield:fselect')->get_option_label(2));
    }
}
