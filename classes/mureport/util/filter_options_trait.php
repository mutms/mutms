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

namespace tool_mureport\mureport\util;

/**
 * Options of filters with fixed list of values.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait filter_options_trait {
    /** @var \Closure|null options */
    private ?\Closure $options = null;
    /** @var array|null resolved options */
    private ?array $resolvedoptions = null;
    /** @var bool offer only values present in report rows */
    private bool $presentonly = false;

    /**
     * Set options.
     *
     * @param \Closure $options function(): array value => label
     * @return self
     */
    public function set_options(\Closure $options): self {
        $this->options = $options;
        $this->resolvedoptions = null;
        return $this;
    }

    /**
     * Offer only values present in rows the viewer may see, loaded lazily through the filter options route.
     *
     * Meant for internal types and states (authentication, language, statuses), never for user entered values;
     * present values without label use the stored value as plain text label and may be selected.
     *
     * @param bool $presentonly
     * @return self
     */
    public function set_present_values_only(bool $presentonly = true): self {
        $this->presentonly = $presentonly;
        return $this;
    }

    /**
     * Are only present values offered?
     *
     * @return bool
     */
    public function is_present_values_only(): bool {
        return $this->presentonly;
    }

    /**
     * Is the option value acceptable?
     *
     * @param string $value
     * @return bool
     */
    protected function is_valid_option(string $value): bool {
        if ($this->presentonly) {
            return $value !== '' && \core_text::strlen($value) <= 255;
        }
        return array_key_exists($value, $this->get_options());
    }

    /**
     * Returns options.
     *
     * @return array value => label
     */
    public function get_options(): array {
        if ($this->resolvedoptions === null) {
            $this->resolvedoptions = [];
            if ($this->options) {
                foreach (($this->options)() as $value => $label) {
                    $this->resolvedoptions[(string)$value] = (string)$label;
                }
            }
        }
        return $this->resolvedoptions;
    }

    /**
     * Returns filter descriptor for UI including options, null options are loaded through the filter options route.
     *
     * @return array
     */
    #[\Override]
    public function export_for_ui(): array {
        $result = parent::export_for_ui();
        if ($this->presentonly) {
            $result['options'] = null;
            return $result;
        }
        $result['options'] = [];
        foreach ($this->get_options() as $value => $label) {
            $result['options'][] = ['value' => (string)$value, 'label' => clean_string($label)];
        }
        return $result;
    }
}
