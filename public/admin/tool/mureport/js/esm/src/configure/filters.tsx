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
 * Filters of the configuration editor: a grid of cards grouped by entity, the checkbox of a card offers the filter.
 *
 * Offered filters may be preset, preset values are edited with the same editors as filter chips.
 *
 * @module     tool_mureport/configure/filters
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useCallback, useId, useRef, useState, type ReactNode} from 'react';
import {hasOptions, type FilterInfo, type FilterValue} from '../state';
import {Editor, Html, MultisearchIcon, plainText, summary} from '../report/filters';
import Menu from '../report/menu';
import {flagTitle, shownTitle, TitleInput} from './columns';
import {groupItems, searchItems, type ConfigChange, type FilterItem} from './model';
import type {EditorStrings} from './editor';

/** Filters props. */
export interface FiltersProps {
    items: FilterItem[];
    strings: EditorStrings;
    onChange: ConfigChange;
    /** Load filter descriptor for preset value editor, null when the filter has no preset value. */
    loadFilter: (selector: string) => Promise<FilterInfo | null>;
}

/**
 * Preset value button with value editor.
 *
 * @param props
 * @param props.item
 * @param props.filter loaded filter descriptor, undefined while not loaded
 * @param props.strings
 * @param props.onOpen
 * @param props.onChange
 * @returns element
 */
const PresetValue = ({item, filter, strings, onOpen, onChange}: {
    item: FilterItem;
    filter: FilterInfo | null | undefined;
    strings: EditorStrings;
    onOpen: () => void;
    onChange: (value: FilterValue | null) => void;
}): ReactNode => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setOpen(false), []);
    const info: FilterInfo = filter ?? {id: item.selector, type: item.type as FilterInfo['type'], title: item.title};
    const text = item.presetvalue === null ? strings.filterany : summary(info, item.presetvalue, info.options ?? null, strings);
    const editable = filter && !(hasOptions(filter) && !filter.options);
    return (
        <>
            <button ref={button} type="button" className="btn btn-link btn-sm p-0 text-truncate tool_mureport-configure-presetvalue"
                aria-haspopup="true" aria-expanded={open} aria-label={`${strings.report_presetvalue}: ${plainText(item.title)}`}
                title={strings.report_presetvalue} onClick={() => {
                    if (!open) {
                        onOpen();
                    }
                    setOpen(!open);
                }}>{text}</button>
            {open && (
                <Menu anchor={button} className="dropdown-menu show p-2 tool_mureport-popover" onClose={close}>
                    {filter === undefined && <div className="text-muted small">{strings.loading}</div>}
                    {filter !== undefined && !editable && <div className="text-muted small">{strings.filterany}</div>}
                    {filter && editable && (
                        <Editor filter={filter} value={item.presetvalue ?? undefined} options={filter.options ?? null}
                            strings={strings} onChange={onChange} onClose={close} />
                    )}
                </Menu>
            )}
        </>
    );
};

/**
 * Card of one filter.
 *
 * @param props
 * @param props.item
 * @param props.filter
 * @param props.strings
 * @param props.onChange
 * @param props.onLoad
 * @returns element
 */
const FilterCard = ({item, filter, strings, onChange, onLoad}: {
    item: FilterItem;
    filter: FilterInfo | null | undefined;
    strings: EditorStrings;
    onChange: ConfigChange;
    onLoad: () => void;
}): ReactNode => {
    const id = useId();
    const [details, setDetails] = useState(false);
    const update = (values: Record<string, unknown>): void => {
        onChange('configure/entry', {type: 'filter', selector: item.selector, values}).catch(() => undefined);
    };
    const checkoff = item.flags.checkfilter === false;
    return (
        <div className={`card tool_mureport-configure-filter${item.offered ? ' tool_mureport-configure-offered' : ''}`}
            data-selector={item.selector}>
            <div className="card-body p-2">
                <div className="form-check form-switch mb-0">
                    <input type="checkbox" role="switch" className="form-check-input" id={`${id}offered`} checked={item.offered}
                        onChange={(event) => {
                            const path = event.target.checked ? 'configure/add' : 'configure/remove';
                            onChange(path, {type: 'filter', selector: item.selector}).catch(() => undefined);
                        }} />
                    <label className="form-check-label" htmlFor={`${id}offered`} title={item.selector}>
                        {item.unknown && <i className="icon fa fa-triangle-exclamation text-danger me-1"
                            title={strings.unknownitem} aria-label={strings.unknownitem}></i>}
                        {checkoff && <i className="icon fa fa-shield-halved text-warning me-1"
                            title={strings.checkoff} aria-label={strings.checkoff}></i>}
                        {shownTitle(item.title, item.customtitle)}
                        {item.offered && item.flags.multisearch && <MultisearchIcon title={strings.multisearchused} />}
                    </label>
                </div>
                {item.offered && !item.unknown && (
                    <div className="d-flex align-items-center gap-2 mt-1 small">
                        {item.presetallowed && (
                            <div className="form-check form-switch mb-0">
                                <input type="checkbox" role="switch" className="form-check-input" id={`${id}preset`}
                                    checked={item.preset}
                                    onChange={(event) => update({preset: event.target.checked})} />
                                <label className="form-check-label" htmlFor={`${id}preset`}>{strings.report_preset}</label>
                            </div>
                        )}
                        {item.preset && (
                            <PresetValue item={item} filter={filter} strings={strings} onOpen={onLoad}
                                onChange={(value) => update({presetvalue: value})} />
                        )}
                        <button type="button" className="btn btn-icon btn-sm ms-auto" aria-expanded={details}
                            aria-label={`${strings.settings}: ${plainText(item.title)}`} title={strings.settings}
                            onClick={() => setDetails(!details)}>
                            <i className="icon fa fa-gear fa-fw m-0" aria-hidden="true"></i>
                        </button>
                    </div>
                )}
                {item.offered && !item.unknown && details && (
                    <div className="mt-2 small">
                        <label className="form-label mb-1" htmlFor={`${id}title`}>{strings.report_customtitle}</label>
                        <TitleInput id={`${id}title`} value={item.customtitle} onSave={(title) => update({title})} />
                        {Object.entries(item.flags).map(([flag, value]) => (
                            <div className="form-check form-switch mt-1" key={flag}>
                                <input type="checkbox" role="switch" className="form-check-input" id={`${id}${flag}`}
                                    checked={value}
                                    data-flag={flag} onChange={(event) => update({[flag]: event.target.checked})} />
                                <label className="form-check-label" htmlFor={`${id}${flag}`}>{flagTitle(flag, strings)}</label>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
};

/**
 * Filter cards grouped by entity.
 *
 * @param props
 * @returns element
 */
const Filters = ({items, strings, onChange, loadFilter}: FiltersProps): ReactNode => {
    const [query, setQuery] = useState('');
    const [onlyoffered, setOnlyoffered] = useState(true);
    const [filters, setFilters] = useState<Record<string, FilterInfo | null>>({});
    const id = useId();

    const load = (selector: string): void => {
        if (selector in filters) {
            return;
        }
        loadFilter(selector)
            .then((filter) => setFilters((previous) => ({...previous, [selector]: filter})))
            .catch(() => setFilters((previous) => ({...previous, [selector]: null})));
    };

    const shown = searchItems(items.filter((item) => item.offered || !onlyoffered), query, plainText);
    const groups = groupItems(shown);
    return (
        <div className="tool_mureport-configure-filters">
            <div className="d-flex flex-wrap align-items-center gap-3 mb-2">
                <input type="search" className="form-control form-control-sm w-auto" value={query}
                    placeholder={strings.filtersearch} aria-label={strings.filtersearch}
                    onChange={(event) => setQuery(event.target.value)} />
                <div className="form-check mb-0">
                    <input type="checkbox" className="form-check-input" id={`${id}onlyoffered`} checked={onlyoffered}
                        onChange={(event) => setOnlyoffered(event.target.checked)} />
                    <label className="form-check-label" htmlFor={`${id}onlyoffered`}>{strings.report_onlyoffered}</label>
                </div>
            </div>
            {groups.length === 0 && <p className="tool_mureport-muted">{strings.noresults}</p>}
            {groups.map(([group, groupitems]) => (
                <div key={group} role="group" aria-label={group === '' ? strings.unknownitem : plainText(group)} className="mb-3">
                    <div className="small fw-semibold tool_mureport-muted mb-1">
                        {group === '' ? strings.unknownitem : <Html html={group} />}
                    </div>
                    <div className="tool_mureport-configure-grid">
                        {groupitems.map((item) => (
                            <FilterCard key={item.selector} item={item} filter={filters[item.selector]} strings={strings}
                                onChange={onChange} onLoad={() => load(item.selector)} />
                        ))}
                    </div>
                </div>
            ))}
        </div>
    );
};

export default Filters;
