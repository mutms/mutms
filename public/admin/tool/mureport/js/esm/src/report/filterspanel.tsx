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

/**
 * Filters tab of the quarter panel: editors of current filters (the same as pills, with room for advanced modes later)
 * and the grouped list of filters that may be added.
 *
 * @module     tool_mureport/report/filterspanel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useEffect, useRef, useState, type ReactNode} from 'react';
import {hasOptions, type FilterInfo, type FilterValue, type Option} from '../state';
import {
    Editor, groupFilters, Html, matchingFilters, mergeOptions, MultisearchIcon, plainText, selectedValues, usePickerLabels,
    type FilterStrings,
} from './filters';

/** Localised texts used by the tab. */
export interface FiltersPanelStrings extends FilterStrings {
    filtersadd: string;
    filterscurrent: string;
    filtersnone: string;
}

/** Tab props. */
export interface FiltersPanelProps {
    filters: FilterInfo[];
    /** Filters shown as pills, in display order. */
    visible: FilterInfo[];
    values: Record<string, FilterValue>;
    strings: FiltersPanelStrings;
    onChange: (filter: FilterInfo, value: FilterValue | null) => void;
    onShow: (filter: FilterInfo) => void;
    onHide: (filter: FilterInfo) => void;
    loadOptions: (filter: FilterInfo, selected: string[]) => Promise<Option[]>;
}

/**
 * Filters tab.
 *
 * @param props
 * @returns element
 */
const FiltersPanel = (props: FiltersPanelProps): ReactNode => {
    const {filters, visible, values, strings} = props;
    const [options, setOptions] = useState<Record<string, Option[]>>({});
    const [added, setAdded] = useState<string | null>(null);
    const [query, setQuery] = useState('');
    const requested = useRef(new Set<string>());
    const {loadOptions} = props;

    const visibleids = visible.map((filter) => filter.id);
    const available = filters.filter((filter) => !visibleids.includes(filter.id));
    const groups = groupFilters(matchingFilters(available, query));
    const missing = visible.filter((filter) => filter.options === null && !options[filter.id]
        && hasOptions(filter) && filter.type !== 'picker').map((filter) => filter.id).join(',');
    usePickerLabels(visible, values, options, setOptions, loadOptions);

    useEffect(() => {
        for (const id of missing.split(',').filter((item) => item !== '')) {
            const filter = filters.find((item) => item.id === id);
            if (!filter || requested.current.has(id)) {
                continue;
            }
            requested.current.add(id);
            loadOptions(filter, selectedValues(values[id]))
                .then((loaded) => setOptions((previous) => ({...previous, [id]: loaded})))
                .catch(() => setOptions((previous) => ({...previous, [id]: []})));
        }
    }, [missing, filters, values, loadOptions]);

    return (
        <div className="tool_mureport-filters-panel">
            <h3 className="h6">{strings.filterscurrent}</h3>
            {visible.length === 0 && <p className="tool_mureport-muted">{strings.filtersnone}</p>}
            {visible.map((filter) => (
                <div key={filter.id} className="tool_mureport-panelfilter" data-filter={filter.id}>
                    <div className="flex-grow-1 min-w-0">
                        <Editor filter={filter} value={values[filter.id]} strings={strings} autoFocus={filter.id === added}
                            options={filter.options ?? options[filter.id] ?? null}
                            onChange={(value) => props.onChange(filter, value)} onClose={() => undefined}
                            onOptions={(added) => setOptions((previous) => ({
                                ...previous, [filter.id]: mergeOptions(previous[filter.id], added),
                            }))} />
                        {filter.description && (
                            <div className="form-text"><Html html={filter.description} /></div>
                        )}
                    </div>
                    <button type="button" className="btn-close" aria-label={`${strings.filterremove}: ${plainText(filter.title)}`}
                        title={strings.filterremove} onClick={() => props.onHide(filter)}></button>
                </div>
            ))}
            {available.length > 0 && (
                <>
                    <h3 className="h6 mt-4">{strings.filtersadd}</h3>
                    <input type="search" className="form-control form-control-sm mb-2" value={query}
                        placeholder={strings.filtersearch} aria-label={strings.filtersearch}
                        onChange={(event) => setQuery(event.target.value)} />
                    {groups.length === 0 && <p className="tool_mureport-muted">{strings.noresults}</p>}
                    {groups.map(([group, items]) => (
                        <div key={group} role="group" aria-label={plainText(group)} className="mb-2">
                            {group !== '' && (
                                <div className="small fw-semibold tool_mureport-muted mb-1"><Html html={group} /></div>
                            )}
                            <div className="list-group">
                                {items.map((filter) => (
                                    <button type="button" key={filter.id} className="list-group-item list-group-item-action"
                                        onClick={() => {
                                            setAdded(filter.id);
                                            setQuery('');
                                            props.onShow(filter);
                                        }}>
                                        <Html html={filter.title} />
                                        {filter.multisearch && <MultisearchIcon title={strings.multisearchused} />}
                                        {filter.description && (
                                            <div className="small tool_mureport-muted"><Html html={filter.description} /></div>
                                        )}
                                    </button>
                                ))}
                            </div>
                        </div>
                    ))}
                </>
            )}
        </div>
    );
};

export default FiltersPanel;
