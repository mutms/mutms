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
 * Panel of the report filter values picker family: values of a picker filter present in report rows.
 *
 * Search field, one page of values with ticks and paging. Enter ticks the highlighted value and clears the search,
 * Enter with an empty search adds the ticked values, the footer button adds all ticked.
 *
 * @module     tool_mureport/picker/filtervalue/panel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Fetch from '@moodle/lms/core/fetch';
import {useEffect, useRef, useState, type ReactNode} from 'react';
import type {PickerItem, PickerPanelProps} from '@moodle/lms/tool_mulib/picker/panel';

/** Localised texts. */
export interface Strings {
    addselected: string;
    close: string;
    found: string;
    next: string;
    noresults: string;
    overflow: string;
    previous: string;
    search: string;
    searching: string;
    selectrow: string;
    title: string;
}

/** Answer of the search endpoint. */
export interface Answer {
    rows: PickerItem[];
    total: number;
    page: number;
    perpage: number;
    overflow: boolean;
}

/** Delay of searches while typing. */
const TYPING_DELAY = 250;

/**
 * Plain text of label HTML.
 *
 * @param html
 * @returns text
 */
const text = (html: string): string => {
    const div = document.createElement('div');
    div.innerHTML = html;
    return div.textContent ?? '';
};

/**
 * Panel.
 *
 * @param props
 * @returns element
 */
export default function Panel({source, selected, strings, onPick, onClose}: PickerPanelProps<Strings>): ReactNode {
    const [query, setQuery] = useState('');
    const [page, setPage] = useState(0);
    const [answer, setAnswer] = useState<Answer | null>(null);
    const [loading, setLoading] = useState(true);
    const [active, setActive] = useState(0);
    const [ticked, setTicked] = useState<PickerItem[]>([]);
    const searchRef = useRef<HTMLInputElement>(null);
    const request = useRef(0);
    const delay = useRef(0);

    useEffect(() => {
        searchRef.current?.focus();
    }, []);

    useEffect(() => {
        setLoading(true);
        const id = ++request.current;
        const timer = setTimeout(async() => {
            const body = {source: source.class, args: source.args, query, exclude: selected, page};
            let data: Answer = {rows: [], total: 0, page: 0, perpage: 1, overflow: false};
            try {
                const response = await Fetch.performPost('tool_mureport', 'webui/picker/filtervalue/search', {body});
                data = await response.json() as Answer;
            } catch {
                data = {rows: [], total: 0, page: 0, perpage: 1, overflow: false};
            }
            if (id !== request.current) {
                return;
            }
            setAnswer(data);
            setActive(0);
            setLoading(false);
        }, delay.current);
        delay.current = 0;
        return () => clearTimeout(timer);
    }, [query, page, source, selected]);

    const rows = answer?.rows ?? [];
    const pages = answer ? Math.max(1, Math.ceil(answer.total / answer.perpage)) : 1;
    const isTicked = (item: PickerItem): boolean => ticked.some((value) => value.value === item.value);
    const toggle = (item: PickerItem): void => {
        setTicked(isTicked(item) ? ticked.filter((value) => value.value !== item.value) : [...ticked, item]);
    };

    const onSearchKeyDown = (event: React.KeyboardEvent<HTMLInputElement>): void => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setActive(Math.min(active + 1, Math.max(0, rows.length - 1)));
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setActive(Math.max(active - 1, 0));
        } else if (event.key === 'Enter') {
            event.preventDefault();
            if (query.trim() === '' && ticked.length) {
                onPick(ticked);
            } else if (rows[active]) {
                if (!isTicked(rows[active])) {
                    setTicked([...ticked, rows[active]]);
                }
                setQuery('');
                setPage(0);
            }
        }
    };

    return (
        <div className="d-flex flex-column h-100" data-filtervalue-panel>
            <div className="d-flex align-items-center gap-2 p-3 border-bottom">
                <h2 className="h5 mb-0 flex-grow-1">{strings.title}</h2>
                <button type="button" className="btn-close" aria-label={strings.close} title={strings.close}
                    onClick={onClose}></button>
            </div>
            <div className="p-3 border-bottom">
                <input ref={searchRef} type="search" className="form-control" autoComplete="off"
                    placeholder={strings.search} aria-label={strings.search} value={query} data-filtervalue-search
                    onChange={(event) => {
                        delay.current = TYPING_DELAY;
                        setQuery(event.target.value);
                        setPage(0);
                    }}
                    onKeyDown={onSearchKeyDown} />
            </div>
            <div className="flex-grow-1 overflow-auto py-2" aria-busy={loading}>
                {rows.map((item, i) => (
                    <label key={item.value}
                        className={`d-flex align-items-center gap-2 px-3 py-1 mb-0${i === active ? ' bg-body-secondary' : ''}`}
                        data-filtervalue-row={item.value}>
                        <input type="checkbox" className="form-check-input mt-0" checked={isTicked(item)}
                            aria-label={`${strings.selectrow}: ${text(item.label)}`} onChange={() => toggle(item)} />
                        <span dangerouslySetInnerHTML={{__html: item.label}}></span>
                    </label>
                ))}
                {!rows.length && (
                    <p className="text-muted px-3 mb-0" data-filtervalue-empty>
                        {loading ? strings.searching : strings.noresults}
                    </p>
                )}
            </div>
            <div className="d-flex flex-wrap align-items-center gap-2 p-3 border-top">
                <span className="text-muted small" data-filtervalue-total={answer ? answer.total : undefined}>
                    {answer ? strings.found.replace('{$a}', String(answer.total)) : ''}
                </span>
                {pages > 1 && (
                    <span className="d-inline-flex align-items-center gap-1">
                        <button type="button" className="btn btn-link px-1" disabled={page === 0} aria-label={strings.previous}
                            onClick={() => setPage(page - 1)}>‹</button>
                        <span className="small">{page + 1} / {pages}</span>
                        <button type="button" className="btn btn-link px-1" disabled={page + 1 >= pages}
                            aria-label={strings.next} onClick={() => setPage(page + 1)}>›</button>
                    </span>
                )}
                {answer?.overflow && <span className="text-warning-emphasis small">{strings.overflow}</span>}
                <span className="ms-auto d-inline-flex gap-2">
                    <button type="button" className="btn btn-primary" disabled={!ticked.length} data-filtervalue-add
                        onClick={() => onPick(ticked)}>
                        {strings.addselected.replace('{$a}', String(ticked.length))}
                    </button>
                    <button type="button" className="btn btn-secondary" onClick={onClose}>{strings.close}</button>
                </span>
            </div>
        </div>
    );
}
