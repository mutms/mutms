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
// phpcs:disable moodle.PHPUnit.TestCaseProvider.dataProviderSyntaxMethodNotFound

namespace tool_mulib\phpunit\route;

use core\router\route;
use core\router\scope\unscoped_resource;
use core\router\util;
use tool_mulib\local\router\webui_scope;
use tool_mulib\local\mulib;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Scope declarations of REST routes in all MuTMS plugins.
 *
 * Routes in <component>\route\api\webui serve the plugin's own JavaScript and require only
 * #[scopeset(new webui_scope())], which no access token can be granted. Other routes are public API
 * with real scopes; #[unscoped_resource] there must not use the session, because it accepts tokens
 * with any scope. See docs/rest.md.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[Group('MuTMS')]
#[CoversNothing]
final class scope_test extends \advanced_testcase {
    /**
     * Web UI routes require exactly the webui scope and the /webui path prefix, other routes never use either.
     *
     * @param string $classname
     * @param string $methodname
     */
    #[DataProvider('route_provider')]
    public function test_route_scopes(string $classname, string $methodname): void {
        $name = "{$classname}::{$methodname}()";
        $scopesets = util::get_all_required_scopes_for_method([$classname, $methodname]);
        $path = util::get_route_instance_for_method([$classname, $methodname])->get_path();
        $identifiers = array_map(
            fn($scopeset): array => array_map(fn($scope): string => $scope->get_identifier(), $scopeset->requiredscopes),
            $scopesets,
        );

        if (str_contains($classname, '\\route\\api\\webui\\')) {
            $this->assertSame([[webui_scope::get_identifier()]], $identifiers, "Use only #[scopeset(new webui_scope())] in $name");
            $this->assertStringStartsWith('/webui/', $path, "Add #[route(path: '/webui')] to $classname");
            return;
        }

        $this->assertStringStartsNotWith('/webui/', $path, "Move $name to route\\api\\webui");
        foreach ($identifiers as $scopeset) {
            $this->assertNotContains(webui_scope::get_identifier(), $scopeset, "Move $name to route\\api\\webui");
        }
        if ((new \ReflectionMethod($classname, $methodname))->getAttributes(unscoped_resource::class)) {
            $route = util::get_route_instance_for_method([$classname, $methodname]);
            $this->assertFalse($route->cookies, "Unscoped $name must not use the session");
        } else {
            $this->assertNotEmpty($scopesets, "Declare scopes of $name");
        }
    }

    public function test_routes_are_discovered(): void {
        $this->assertNotEmpty(iterator_to_array(static::route_provider()));
    }

    /**
     * All routes in route\api namespaces of MuTMS plugins.
     *
     * @return \Generator
     */
    public static function route_provider(): \Generator {
        $classes = \core_component::get_component_classes_in_namespace(namespace: 'route\api');
        foreach (array_keys($classes) as $classname) {
            $component = explode('\\', $classname)[0];
            if (!mulib::is_mutms_plugin($component)) {
                continue;
            }
            foreach ((new \ReflectionClass($classname))->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->getAttributes(route::class, \ReflectionAttribute::IS_INSTANCEOF)) {
                    yield "{$classname}::{$method->getName()}" => [$classname, $method->getName()];
                }
            }
        }
    }
}
