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

namespace tool_mulib\phpunit\muform\element;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../muform_testcase.php');

use tool_mulib\phpunit\muform\fixtures\collapsible_form;
use tool_mulib\phpunit\muform\muform_testcase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Collapsible and section elements with header elements, button confirmation and icon tests.
 *
 * @package     tool_mulib
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\tool_mulib\muform\element\collapsible::class)]
#[CoversClass(\tool_mulib\muform\element\button::class)]
#[CoversClass(\tool_mulib\muform\element\section::class)]
#[CoversClass(\tool_mulib\muform\util\header_elements_trait::class)]
#[Group('MuTMS')]
final class collapsible_test extends muform_testcase {
    public function test_render(): void {
        $form = new collapsible_form($this->get_url(), []);
        $this->assertFalse($form->get_element('first')->returns_data());
        $html = $this->render($form);
        $suffix = $form->get_idsuffix();
        $this->assertStringContainsString(
            '<details id="fitem_id_first' . $suffix . '" class="accordion accordion-item muform-collapsible" open'
            . ' data-muform-element="collapsible" data-muform-component="tool_mulib" data-muform-name="first"'
            . ' data-muform-statekey="key-first">',
            $html
        );
        $this->assertStringContainsString(
            '<details id="fitem_id_second' . $suffix . '" class="accordion accordion-item muform-collapsible" open'
            . ' data-muform-element="collapsible" data-muform-component="tool_mulib" data-muform-name="second">',
            $html
        );
        $this->assertStringContainsString('Summary &#60;b&#62;one&#60;/b&#62;</span>', $html);
        $this->assertStringNotContainsString('data-muform-collapsible-errors', $html);
        $this->assertStringContainsString(' data-muform-confirm="Really?"', $html);
        $this->assertStringContainsString('name="remove" value="1" class="btn btn-link btn-sm"', $html);
    }

    public function test_header_elements_and_icons(): void {
        $form = new collapsible_form($this->get_url(), []);
        $html = $this->render($form);

        // Icon buttons show the icon, the label is the tooltip and hidden text.
        $this->assertMatchesRegularExpression(
            '~name="up" value="1" class="btn btn-icon" title="Move up"[^>]*>'
            . '<i class="icon fa-fw fa-solid fa-arrow-up" aria-hidden="true"></i>'
            . '<span class="visually-hidden">Move up</span></button>~',
            $html
        );
        $this->assertMatchesRegularExpression(
            '~name="delete" value="1" class="btn btn-icon" title="Delete row"[^>]*>'
            . '.*?<span class="visually-hidden">Delete row</span>~s',
            $html
        );

        // Header elements are rendered in the summary or legend, not in the body.
        $second = substr($html, strpos($html, 'data-muform-name="second"'));
        $this->assertLessThan(strpos($second, '</summary>'), strpos($second, 'name="up"'));
        $this->assertStringContainsString('<span class="muform-collapsible-header ms-auto me-2">', $second);
        $third = substr($html, strpos($html, 'data-muform-name="third"'));
        $this->assertLessThan(strpos($third, '</legend>'), strpos($third, 'name="delete"'));
        $this->assertGreaterThan(strpos($third, '</legend>'), strpos($third, 'name="city"'));
        // The first collapsible has no header elements.
        $start = strpos($html, 'data-muform-name="first"');
        $first = substr($html, $start, strpos($html, 'data-muform-name="second"') - $start);
        $this->assertStringNotContainsString('muform-collapsible-header', $first);

        // Header buttons work like other buttons.
        $this->simulate_post(collapsible_form::class, ['name' => 'Jane', 'nick' => 'JD', 'up' => '1']);
        $form = new collapsible_form($this->get_url(), []);
        $this->assertTrue($form->get_element('up')->get_value());
    }

    public function test_invalid_icon(): void {
        $this->expectException(\core\exception\coding_exception::class);
        (new \tool_mulib\muform\element\reload('x', 'X'))->set_icon('<b>');
    }

    public function test_submit_and_errors(): void {
        $this->simulate_post(collapsible_form::class, ['name' => 'Jane', 'nick' => 'JD', 'submit' => '1']);
        $form = new collapsible_form($this->get_url(), []);
        $data = $form->get_data();
        $this->assertSame('Jane', $data->name);
        $this->assertSame('JD', $data->nick);
        $this->assertObjectNotHasProperty('first', $data);

        $this->simulate_post(collapsible_form::class, ['name' => 'Jane', 'nick' => '', 'submit' => '1']);
        $form = new collapsible_form($this->get_url(), []);
        $this->assertNull($form->get_data());
        $html = $this->render($form);
        $this->assertSame(1, substr_count($html, 'data-muform-collapsible-errors="1"'));
        $this->assertStringContainsString('data-muform-name="second" data-muform-collapsible-errors="1"', $html);
    }
}
