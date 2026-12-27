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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../../lib/behat/behat_base.php');

use Behat\Gherkin\Node\TableNode;
use Behat\Mink\Element\NodeElement;
use Behat\Mink\Exception\ExpectationException;

/**
 * Report steps for tests of all plugins with reports.
 *
 * Steps work with the only report on the page, they do not depend on the language of the interface
 * except for names of filters, columns, options, actions and saved filters.
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_tool_mureport extends behat_base {
    /**
     * Convert page names to URLs for steps like
     * 'When I am on the "tool_muprog:test_fixture_programs" "tool_mureport > System report" page'.
     *
     * System report identifier is component and class name in the mureport\system_report namespace,
     * the report is shown by the Behat fixture page without constraints.
     *
     * @param string $type
     * @param string $identifier
     * @return moodle_url
     */
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        switch (strtolower($type)) {
            case 'system report':
                [$component, $report] = array_pad(explode(':', $identifier, 2), 2, '');
                return new moodle_url(
                    '/admin/tool/mureport/tests/behat/fixtures/report.php',
                    ['component' => $component, 'report' => $report]
                );
            default:
                throw new Exception('Unrecognised tool_mureport page type "' . $type . '."');
        }
    }

    /**
     * Sets the value of a report filter, the filter is added if not shown yet.
     *
     * Text and email filters take the text, option filters the option label, filters with several options
     * and picker filters a comma separated list of labels, date filters "from..to" typed as in date inputs with optional parts,
     * number filters "from..to" with optional parts; an empty value clears the filter.
     *
     * @When I set the :filter mureport filter to :value
     * @param string $filter filter title
     * @param string $value
     */
    public function i_set_mureport_filter_to(string $filter, string $value): void {
        $this->open_filter_editor($filter);
        $editor = $this->find_visible('.tool_mureport-popover form.tool_mureport-editor');
        $type = $editor->getAttribute('data-type');
        if ($type === 'text' || $type === 'email') {
            $field = behat_field_manager::get_form_field($editor->find('css', 'input'), $this->getSession());
            $field->set_value($value);
        } else if ($type === 'date') {
            $this->set_dates($editor, $value);
        } else if ($type === 'number') {
            $this->set_numbers($editor, $value);
        } else if ($type === 'picker') {
            $this->set_picker($editor, $filter, $value);
        } else if ($type === 'checkboxes') {
            $labels = $value === '' ? [] : array_map('trim', explode(',', $value));
            $found = [];
            foreach ($editor->findAll('css', 'label.tool_mureport-option') as $label) {
                $text = trim($label->getText());
                $input = $label->find('css', 'input');
                $wanted = in_array($text, $labels, true);
                if ($wanted) {
                    $found[] = $text;
                }
                if ($wanted !== $input->isChecked()) {
                    $input->click();
                    $this->wait_for_pending_js();
                }
            }
            $missing = array_diff($labels, $found);
            if ($missing) {
                throw new ExpectationException('Options not found in "' . $filter . '" report filter: "'
                    . implode('", "', $missing) . '"', $this->getSession());
            }
        } else {
            $labels = $editor->findAll('css', 'label.tool_mureport-option');
            $label = $value === '' ? reset($labels) : $this->find_by_text($labels, $value);
            if (!$label) {
                $message = 'Option "' . $value . '" not found in "' . $filter . '" report filter';
                throw new ExpectationException($message, $this->getSession());
            }
            $label->find('css', 'input')->click();
        }
        $this->wait_for_pending_js();
        behat_base::type_keys($this->getSession(), [behat_keys::ESCAPE]);
        $this->wait_for_pending_js();
        $this->ensure_element_does_not_exist('.tool_mureport-popover', 'css_element');
    }

    /**
     * Sets values of several report filters.
     *
     * @When I set the following mureport filters:
     * @param TableNode $data rows with filter title and value
     */
    public function i_set_the_following_mureport_filters(TableNode $data): void {
        foreach ($data->getRowsHash() as $filter => $value) {
            $this->i_set_mureport_filter_to($filter, $value);
        }
    }

    /**
     * Removes a filter from the report, the value is cleared too.
     *
     * @When I remove the :filter mureport filter
     * @param string $filter filter title
     */
    public function i_remove_mureport_filter(string $filter): void {
        $pill = $this->find_filter_pill($filter);
        if (!$pill) {
            throw new ExpectationException('Report filter "' . $filter . '" is not shown', $this->getSession());
        }
        $pill->find('css', '.tool_mureport-chip-remove')->click();
        $this->wait_for_pending_js();
    }

    /**
     * Searches the report.
     *
     * @When I search the mureport for :text
     * @param string $text empty string clears the search
     */
    public function i_search_mureport_for(string $text): void {
        $input = $this->find('css', '.tool_mureport-search input');
        behat_field_manager::get_form_field($input, $this->getSession())->set_value($text);
        $this->wait_for_pending_js();
    }

    /**
     * Returns to the report preset filters, search and sorting.
     *
     * @When I reset the mureport filters
     */
    public function i_reset_mureport_filters(): void {
        $this->wait_for_pending_js();
        $reset = $this->getSession()->getPage()->find('css', '.tool_mureport-reset');
        if ($reset) {
            $reset->click();
            $this->wait_for_pending_js();
        }
    }

    /**
     * Sorts the report by a column.
     *
     * @When /^I sort the mureport by "(?P<column_string>(?:[^"]|\\")*)" (?P<direction_string>ascending|descending)$/
     * @param string $column column title
     * @param string $direction
     */
    public function i_sort_mureport_by(string $column, string $direction): void {
        $index = array_search($column, $this->get_column_titles(), true);
        if ($index === false) {
            throw new ExpectationException('Report column "' . $column . '" not found', $this->getSession());
        }
        $selector = '.tool_mureport-table thead th:nth-child(' . ($index + 1) . ')';
        for ($i = 0; $i < 3; $i++) {
            $th = $this->find('css', $selector);
            if ($th->getAttribute('aria-sort') === $direction) {
                return;
            }
            $button = $th->find('css', '.tool_mureport-sort');
            if (!$button) {
                throw new ExpectationException('Report column "' . $column . '" is not sortable', $this->getSession());
            }
            $button->click();
            $this->wait_for_pending_js();
        }
        throw new ExpectationException('Report column "' . $column . '" cannot be sorted ' . $direction, $this->getSession());
    }

    /**
     * Clicks an action in the row actions menu.
     *
     * @When I click on :action action in the :row mureport row
     * @param string $action action title
     * @param string $row text in the row
     */
    public function i_click_mureport_row_action(string $action, string $row): void {
        $tr = $this->find_row($row);
        foreach ($tr->findAll('css', 'td.tool_mureport-actions button[aria-haspopup]') as $button) {
            $button->click();
            $this->wait_for_pending_js();
            $this->find_visible('.tool_mureport-menu');
            $item = $this->find_by_text($this->find_all('css', '.tool_mureport-menu .dropdown-item'), $action);
            if ($item) {
                $item->click();
                $this->wait_for_pending_js();
                return;
            }
            $button->click();
            $this->wait_for_pending_js();
        }
        $message = 'Action "' . $action . '" not found in the "' . $row . '" mureport row';
        throw new ExpectationException($message, $this->getSession());
    }

    /**
     * Changes data behind an open report without reloading the page, for tests of row refreshes.
     *
     * @Given the city of the :username user is changed to :city
     * @param string $username
     * @param string $city
     */
    public function user_city_is_changed(string $username, string $city): void {
        global $DB;
        $DB->set_field('user', 'city', $city, ['username' => $username]);
    }

    /**
     * Dispatches the changed event of row content (tool_mureport:changed) from the first cell of a row,
     * as row templates do after changing data without a row action dialog.
     *
     * @When the :row mureport row reports :changed changes
     * @param string $row text in the row
     * @param string $changed rows, page or reload
     */
    public function mureport_row_reports_changes(string $row, string $changed): void {
        $this->find_row($row);
        $rowtext = json_encode($row);
        $detail = json_encode(['changed' => $changed]);
        $this->execute_script(<<<JS
            const tr = [...document.querySelectorAll('.tool_mureport-table tbody tr')]
                .find((item) => item.textContent.includes({$rowtext}));
            tr.querySelector('td').dispatchEvent(new CustomEvent('tool_mureport:changed', {bubbles: true, detail: {$detail}}));
        JS);
        $this->wait_for_pending_js();
    }

    /**
     * Checks an action is offered in the row actions menu.
     *
     * @Then the :action action should exist in the :row mureport row
     * @param string $action action title
     * @param string $row text in the row
     */
    public function mureport_row_action_should_exist(string $action, string $row): void {
        if (!$this->has_mureport_row_action($action, $row)) {
            $message = 'Action "' . $action . '" not found in the "' . $row . '" mureport row';
            throw new ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Checks an action is not offered in the row actions menu.
     *
     * @Then the :action action should not exist in the :row mureport row
     * @param string $action action title
     * @param string $row text in the row
     */
    public function mureport_row_action_should_not_exist(string $action, string $row): void {
        if ($this->has_mureport_row_action($action, $row)) {
            $message = 'Action "' . $action . '" found in the "' . $row . '" mureport row';
            throw new ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Is the action in the row actions menus? Menus are closed again.
     *
     * @param string $action action title
     * @param string $row text in the row
     * @return bool
     */
    private function has_mureport_row_action(string $action, string $row): bool {
        $tr = $this->find_row($row);
        foreach ($tr->findAll('css', 'td.tool_mureport-actions button[aria-haspopup]') as $button) {
            $button->click();
            $this->wait_for_pending_js();
            $this->find_visible('.tool_mureport-menu');
            $item = $this->find_by_text($this->find_all('css', '.tool_mureport-menu .dropdown-item'), $action);
            $button->click();
            $this->wait_for_pending_js();
            if ($item) {
                return true;
            }
        }
        return false;
    }

    /**
     * Applies saved filters by name, "Preset filters" applies the report preset filters.
     *
     * @When I apply the :name saved mureport filters
     * @param string $name
     */
    public function i_apply_saved_mureport_filters(string $name): void {
        $this->open_saved_filters();
        $button = $this->find_by_text($this->find_all('css', '.tool_mureport-panel .tool_mureport-savedfilter-name'), $name);
        if (!$button) {
            throw new ExpectationException('Saved report filters "' . $name . '" not found', $this->getSession());
        }
        $button->click();
        $this->wait_for_pending_js();
        $this->close_panel();
    }

    /**
     * Saves current report filters, search is not saved.
     *
     * @When I save the mureport filters as :name
     * @param string $name
     */
    public function i_save_mureport_filters_as(string $name): void {
        $this->open_saved_filters();
        $this->find('css', '.tool_mureport-savedfilters-panel > button')->click();
        $input = $this->find('css', '.tool_mureport-savedfilters-panel form input[type=text]');
        behat_field_manager::get_form_field($input, $this->getSession())->set_value($name);
        $this->find('css', '.tool_mureport-savedfilters-panel form button[type=submit]')->click();
        $this->wait_for_pending_js();
        $this->ensure_element_does_not_exist('.tool_mureport-savedfilters-panel form', 'css_element');
        $this->close_panel();
    }

    /**
     * Checks the total number of report rows matching filters and search.
     *
     * @Then the mureport should have :count rows
     * @param int $count
     */
    public function mureport_should_have_rows(int $count): void {
        $this->wait_for_pending_js();
        $actual = $this->find('css', '.tool_mureport-count[data-count]')->getAttribute('data-count');
        if ((int)$actual !== $count) {
            throw new ExpectationException("Report has $actual rows instead of $count", $this->getSession());
        }
    }

    /**
     * Checks rows are shown on the current report page.
     *
     * The first table row lists column titles, cells must contain the given texts.
     *
     * @Then the following should exist in the mureport:
     * @param TableNode $data
     */
    public function following_should_exist_in_mureport(TableNode $data): void {
        $rows = $this->get_rows();
        foreach ($this->expected_rows($data) as $expected) {
            if (!$this->find_matching_row($rows, $expected)) {
                $message = 'Report row not found: ' . json_encode($expected, JSON_UNESCAPED_UNICODE);
                throw new ExpectationException($message, $this->getSession());
            }
        }
    }

    /**
     * Checks rows are not shown on the current report page.
     *
     * @Then the following should not exist in the mureport:
     * @param TableNode $data
     */
    public function following_should_not_exist_in_mureport(TableNode $data): void {
        $rows = $this->get_rows();
        foreach ($this->expected_rows($data) as $expected) {
            if ($this->find_matching_row($rows, $expected)) {
                $message = 'Report row found: ' . json_encode($expected, JSON_UNESCAPED_UNICODE);
                throw new ExpectationException($message, $this->getSession());
            }
        }
    }

    /**
     * Opens the value editor of a filter, the filter is added from the "+ Filter" menu when not shown.
     *
     * @param string $filter
     */
    protected function open_filter_editor(string $filter): void {
        $this->wait_for_pending_js();
        if ($this->getSession()->getPage()->find('css', '.tool_mureport-popover')) {
            behat_base::type_keys($this->getSession(), [behat_keys::ESCAPE]);
            $this->wait_for_pending_js();
        }
        $pill = $this->find_filter_pill($filter);
        if ($pill) {
            $pill->find('css', '.tool_mureport-chip-main')->click();
        } else {
            $this->find('css', '.tool_mureport-chip-add')->click();
            $this->wait_for_pending_js();
            $search = $this->find_visible('.tool_mureport-filter-menu input[type=search]');
            behat_field_manager::get_form_field($search, $this->getSession())->set_value($filter);
            $literal = behat_context_helper::escape($filter);
            $xpath = "//div[contains(concat(' ', @class, ' '), ' tool_mureport-filter-menu ')]"
                . "//button[contains(concat(' ', @class, ' '), ' dropdown-item ')][span[1][normalize-space(.) = $literal]]";
            $this->spin(function () use ($xpath): bool {
                $item = $this->getSession()->getPage()->find('xpath', $xpath);
                if (!$item) {
                    return false;
                }
                $item->click();
                return true;
            }, [], false, new ExpectationException('Report filter "' . $filter . '" not found', $this->getSession()));
        }
        $this->wait_for_pending_js();
    }

    /**
     * Returns the pill of a shown filter.
     *
     * @param string $filter
     * @return NodeElement|null
     */
    protected function find_filter_pill(string $filter): ?NodeElement {
        foreach ($this->getSession()->getPage()->findAll('css', '.tool_mureport-filters [data-filter]') as $pill) {
            $title = $pill->find('css', '.tool_mureport-chip-label > span:first-child');
            if ($title && trim($title->getText()) === $filter) {
                return $pill;
            }
        }
        return null;
    }

    /**
     * Sets dates of a date filter.
     *
     * @param NodeElement $editor
     * @param string $value "from..to"
     */
    protected function set_dates(NodeElement $editor, string $value): void {
        $parts = explode('..', $value);
        if ($value !== '' && count($parts) !== 2) {
            throw new ExpectationException('Date filter value must be "from..to", got "' . $value . '"', $this->getSession());
        }
        $inputs = $editor->findAll('css', '.muform-datetime input[type=text]');
        if (count($inputs) !== 2) {
            throw new ExpectationException('Date filter inputs not found', $this->getSession());
        }
        foreach ($inputs as $i => $input) {
            behat_field_manager::get_form_field($input, $this->getSession())->set_value(trim($parts[$i] ?? ''));
            $input->focus();
            behat_base::type_keys($this->getSession(), [behat_keys::ENTER]);
            $this->wait_for_pending_js();
        }
    }

    /**
     * Sets range of a number filter.
     *
     * @param NodeElement $editor
     * @param string $value "from..to"
     */
    protected function set_numbers(NodeElement $editor, string $value): void {
        $parts = explode('..', $value);
        if ($value !== '' && count($parts) !== 2) {
            throw new ExpectationException('Number filter value must be "from..to", got "' . $value . '"', $this->getSession());
        }
        $inputs = $editor->findAll('css', 'input[type=text]');
        foreach ($inputs as $i => $input) {
            behat_field_manager::get_form_field($input, $this->getSession())->set_value(trim($parts[$i] ?? ''));
        }
    }

    /**
     * Sets values of a picker filter, values are picked in the picker panel.
     *
     * @param NodeElement $editor
     * @param string $filter
     * @param string $value comma separated labels
     */
    protected function set_picker(NodeElement $editor, string $filter, string $value): void {
        while ($button = $editor->find('css', '.tool_mureport-picker [data-picker-value] button')) {
            $button->click();
            $this->wait_for_pending_js();
        }
        $labels = $value === '' ? [] : array_map('trim', explode(',', $value));
        if (!$labels) {
            return;
        }
        $editor->find('css', '.tool_mureport-picker > button')->click();
        $this->wait_for_pending_js();
        $panel = $this->find_visible('dialog.tool_mulib-picker-panel[open]');
        foreach ($labels as $label) {
            $search = $panel->find('css', '[data-filtervalue-search]');
            behat_field_manager::get_form_field($search, $this->getSession())->set_value($label);
            $literal = behat_context_helper::escape($label);
            $xpath = "//label[@data-filtervalue-row][normalize-space(.) = $literal]//input";
            $message = 'Value "' . $label . '" not found in "' . $filter . '" report filter picker';
            $this->spin(function () use ($panel, $xpath): bool {
                $this->wait_for_pending_js();
                $input = $panel->find('xpath', $xpath);
                if (!$input) {
                    return false;
                }
                if (!$input->isChecked()) {
                    $input->click();
                }
                return true;
            }, [], false, new ExpectationException($message, $this->getSession()));
        }
        $panel->find('css', '[data-filtervalue-add]')->click();
        $this->wait_for_pending_js();
        $this->ensure_element_does_not_exist('dialog.tool_mulib-picker-panel[open]', 'css_element');
    }

    /**
     * Opens the Saved filters tab of the quarter panel.
     */
    protected function open_saved_filters(): void {
        $this->wait_for_pending_js();
        if (!$this->getSession()->getPage()->find('css', '.tool_mureport-panel .tool_mureport-savedfilters-panel')) {
            $this->find('css', '.tool_mureport-savedfilters-button')->click();
            $this->wait_for_pending_js();
        }
        $this->find_visible('.tool_mureport-panel .tool_mureport-savedfilters-panel');
    }

    /**
     * Returns an element once it is visible, menus and the panel are invisible while positioned or animated
     * and texts of invisible elements are empty.
     *
     * @param string $css
     * @return NodeElement
     */
    protected function find_visible(string $css): NodeElement {
        return $this->spin(function () use ($css) {
            $node = $this->getSession()->getPage()->find('css', $css);
            return $node && $node->isVisible() ? $node : false;
        }, [], false, new ExpectationException('Element "' . $css . '" is not visible', $this->getSession()));
    }

    /**
     * Closes the quarter panel.
     */
    protected function close_panel(): void {
        $this->find('css', '.tool_mureport-panel .btn-close')->click();
        $this->wait_for_pending_js();
        $this->ensure_element_does_not_exist('.tool_mureport-panel', 'css_element');
    }

    /**
     * Returns the element with exact text.
     *
     * @param NodeElement[] $nodes
     * @param string $text
     * @return NodeElement|null
     */
    protected function find_by_text(array $nodes, string $text): ?NodeElement {
        foreach ($nodes as $node) {
            if (trim($node->getText()) === $text) {
                return $node;
            }
        }
        return null;
    }

    /**
     * Returns the first table row containing text.
     *
     * @param string $text
     * @return NodeElement
     */
    protected function find_row(string $text): NodeElement {
        $this->wait_for_pending_js();
        foreach ($this->find_all('css', '.tool_mureport-table tbody tr') as $tr) {
            if (str_contains($tr->getText(), $text)) {
                return $tr;
            }
        }
        throw new ExpectationException('Report row "' . $text . '" not found', $this->getSession());
    }

    /**
     * Returns plain titles of report columns.
     *
     * @return string[]
     */
    protected function get_column_titles(): array {
        $this->wait_for_pending_js();
        $this->find('css', '.tool_mureport-table');
        return $this->evaluate_script(<<<JS
            return [...document.querySelectorAll('.tool_mureport-table thead th')]
                .map((th) => (th.querySelector('span')?.textContent ?? '').trim())
        JS);
    }

    /**
     * Returns texts of cells of all rows on the current page, keyed by column titles.
     *
     * @return array[]
     */
    protected function get_rows(): array {
        $titles = $this->get_column_titles();
        $cells = $this->evaluate_script(<<<JS
            return [...document.querySelectorAll('.tool_mureport-table tbody tr')]
                .map((tr) => [...tr.querySelectorAll('td')].map((td) => td.innerText.replace(/\\s+/g, ' ').trim()))
        JS);
        $rows = [];
        foreach ($cells as $row) {
            $item = [];
            foreach ($titles as $i => $title) {
                $item[$title] = $row[$i] ?? '';
            }
            $rows[] = $item;
        }
        return $rows;
    }

    /**
     * Expected rows keyed by column titles, unknown columns are reported.
     *
     * @param TableNode $data
     * @return array[]
     */
    protected function expected_rows(TableNode $data): array {
        $titles = $this->get_column_titles();
        $expected = $data->getHash();
        foreach (array_keys($expected[0] ?? []) as $column) {
            if (!in_array($column, $titles, true)) {
                throw new ExpectationException('Report column "' . $column . '" not found', $this->getSession());
            }
        }
        return $expected;
    }

    /**
     * Is there a row whose cells contain all expected texts?
     *
     * @param array $rows
     * @param array $expected
     * @return bool
     */
    protected function find_matching_row(array $rows, array $expected): bool {
        foreach ($rows as $row) {
            $matching = true;
            foreach ($expected as $column => $text) {
                if (!str_contains($row[$column], $text)) {
                    $matching = false;
                    break;
                }
            }
            if ($matching) {
                return true;
            }
        }
        return false;
    }
}
