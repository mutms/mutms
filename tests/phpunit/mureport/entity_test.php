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

namespace tool_mureport\phpunit\mureport;

use tool_mureport\mureport\entity;
use tool_mulib\local\profilefield_cache;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Entity tests.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(entity::class)]
#[CoversClass(\tool_mureport\mureport\entity\user::class)]
#[Group('MuTMS')]
final class entity_test extends \advanced_testcase {
    public function test_all_names_define(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $generator->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'a', 'name' => 'A']);
        $generator->create_custom_profile_field(['datatype' => 'menu', 'shortname' => 'b', 'name' => 'B', 'param1' => "X\nY"]);
        $generator->create_custom_profile_field(['datatype' => 'checkbox', 'shortname' => 'c', 'name' => 'C']);
        $generator->create_custom_profile_field(['datatype' => 'datetime', 'shortname' => 'd', 'name' => 'D']);
        profilefield_cache::add_supported_fields();
        profilefield_cache::populate_pending_fields(new \null_progress_trace());

        $classes = \core_component::get_component_classes_in_namespace('tool_mureport', 'mureport\entity');
        $this->assertNotEmpty($classes);
        foreach (array_keys($classes) as $classname) {
            /** @var entity $definition */
            $definition = new $classname('x');
            $definition->set_definition_only(true);
            foreach ($definition->get_column_names() as $name) {
                $columns = $definition->get_selector_columns($name);
                $this->assertSame(['x:' . $name], array_keys($columns));
                $this->assertSame($columns['x:' . $name], $definition->get_column($name));
            }
            foreach ($definition->get_filter_names() as $name) {
                $filters = $definition->get_selector_filters($name);
                $this->assertSame(['x:' . $name], array_keys($filters));
                $this->assertSame($filters['x:' . $name], $definition->get_filter($name));
            }

            /** @var entity $entity */
            $entity = new $classname('x');
            $entity->set_definition_only(false);
            foreach ($entity->get_column_names() as $name) {
                $columns = $entity->get_selector_columns($name);
                foreach ($columns as $id => $column) {
                    $this->assertFalse($column->is_placeholder());
                    $this->assertSame($id, $column->get_id());
                }
                if (!$definition->get_column($name)->is_placeholder()) {
                    $this->assertSame(['x:' . $name], array_keys($columns));
                    $this->assertSame($columns['x:' . $name], $entity->get_column($name));
                }
            }
            foreach ($entity->get_filter_names() as $name) {
                $filters = $entity->get_selector_filters($name);
                foreach ($filters as $id => $filter) {
                    $this->assertFalse($filter->is_placeholder());
                    $this->assertSame($id, $filter->get_id());
                }
                if (!$definition->get_filter($name)->is_placeholder()) {
                    $this->assertSame(['x:' . $name], array_keys($filters));
                    $this->assertSame($filters['x:' . $name], $entity->get_filter($name));
                }
            }
            $this->assertSame([], $entity->get_selector_columns('unknown'));
            if (in_array('actions', $entity->get_column_names(), true)) {
                $this->assertTrue($entity->get_column('actions')->is_actions());
                $this->assertNotEmpty($entity->get_column('actions')->get_actions());
            }
            $this->assertSame([], $entity->get_selector_filters('unknown'));
            if ($entity instanceof \tool_mureport\mureport\entity\user) {
                $expected = ['x:profilefield:a', 'x:profilefield:b', 'x:profilefield:c', 'x:profilefield:d'];
                $this->assertSame($expected, array_keys($entity->get_selector_columns('allprofilefields')));
                $this->assertSame($expected, array_keys($entity->get_selector_filters('allprofilefields')));
                $all = $entity->get_selector_columns('allprofilefields');
                $this->assertSame($entity->get_column('profilefield:a'), $all['x:profilefield:a']);
                $this->assertTrue($definition->get_column('allprofilefields')->is_placeholder());
                $this->assertTrue($definition->get_filter('allprofilefields')->is_placeholder());
            }
            try {
                $entity->get_column('unknown');
                $this->fail('Exception expected');
            } catch (\core\exception\coding_exception $e) {
                $this->assertStringContainsString('Unknown column: x:unknown', $e->getMessage());
            }
            try {
                $entity->get_filter('profilefield:unknown');
                $this->fail('Exception expected');
            } catch (\core\exception\coding_exception $e) {
                $this->assertStringContainsString('Unknown filter: x:profilefield:unknown', $e->getMessage());
            }
            try {
                $entity->set_definition_only(true);
                $this->fail('Exception expected');
            } catch (\core\exception\coding_exception $e) {
                $this->assertStringContainsString('Entity is already in a report', $e->getMessage());
            }
        }
    }
}
