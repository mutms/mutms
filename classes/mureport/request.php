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

namespace tool_mureport\mureport;

/**
 * Report state sent by client: filters, sorting and paging.
 *
 * Values are validated against the report definition by query.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class request {
    /**
     * Constructor.
     *
     * @param array $filters filter id => raw value
     * @param array|null $sorting list of ['column' => id, 'sort' => ?name, 'direction' => 'asc'|'desc'], null means default
     * @param int $page page number starting with 0
     * @param int|null $pagesize null means default
     * @param string $multisearch multi-search text
     * @param string|null $bulkaction name of active bulk action
     */
    public function __construct(
        /** @var array filter values */
        public readonly array $filters = [],
        /** @var array|null sorting */
        public readonly ?array $sorting = null,
        /** @var int page number */
        public readonly int $page = 0,
        /** @var int|null page size */
        public readonly ?int $pagesize = null,
        /** @var string multi-search text */
        public readonly string $multisearch = '',
        /** @var string|null active bulk action */
        public readonly ?string $bulkaction = null,
    ) {
    }

    /**
     * Create request from decoded JSON data.
     *
     * @param array $data
     * @return self
     */
    public static function from_array(array $data): self {
        $filters = [];
        if (isset($data['filters']) && is_array($data['filters'])) {
            foreach ($data['filters'] as $id => $value) {
                if (is_string($id) && is_array($value)) {
                    $filters[$id] = $value;
                }
            }
        }
        $sorting = null;
        if (isset($data['sorting']) && is_array($data['sorting'])) {
            $sorting = [];
            foreach ($data['sorting'] as $sort) {
                if (is_array($sort) && isset($sort['column']) && is_string($sort['column'])) {
                    $sorting[] = [
                        'column' => $sort['column'],
                        'sort' => (isset($sort['sort']) && is_string($sort['sort'])) ? $sort['sort'] : null,
                        'direction' => (($sort['direction'] ?? 'asc') === 'desc') ? 'desc' : 'asc',
                    ];
                }
            }
        }
        $page = isset($data['page']) && is_numeric($data['page']) ? max(0, (int)$data['page']) : 0;
        $pagesize = isset($data['pagesize']) && is_numeric($data['pagesize']) ? (int)$data['pagesize'] : null;
        $multisearch = (isset($data['multisearch']) && is_string($data['multisearch'])) ? $data['multisearch'] : '';
        $bulkaction = (isset($data['bulkaction']) && is_string($data['bulkaction'])) ? $data['bulkaction'] : null;
        return new self($filters, $sorting, $page, $pagesize, $multisearch, $bulkaction);
    }
}
