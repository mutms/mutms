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
namespace tool_mulib\muform\util;

/**
 * Child elements of a container rendered in its header next to the label - usually small icon buttons acting
 * on the container, such as removing or moving a row.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait header_elements_trait {
    /** @var string[] names of child elements rendered in the header */
    private array $headerelements = [];

    /**
     * Render the child elements in the header instead of the body, in the given order.
     *
     * @param string[] $names names of child elements
     * @return static
     */
    public function set_header_elements(array $names): static {
        $this->headerelements = array_values(array_map('strval', $names));
        return $this;
    }

    /**
     * Move header elements from the body list of the template context to header_elements.
     *
     * @param array $context template context with elements
     * @return array
     */
    private function split_header_elements(array $context): array {
        $context['header_elements'] = [];
        foreach ($this->headerelements as $name) {
            if (isset($context['elements_byname'][$name])) {
                $context['header_elements'][] = $context['elements_byname'][$name];
            }
        }
        $context['elements'] = array_values(array_filter(
            $context['elements'],
            fn(array $element): bool => !in_array($element['name'], $this->headerelements, true)
        ));
        return $context;
    }
}
