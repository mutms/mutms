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
 * Footer of report cards: export menu on the left, range of shown rows (opens report preferences with the page size)
 * and compact page numbers aligned to the right.
 *
 * @module     tool_mureport/report/pager
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useCallback, useRef, useState, type ReactNode} from 'react';
import {compactPages, fillString, rangeText} from '../state';
import Menu from './menu';

/** Localised texts used by the pager. */
export interface PagerStrings {
    export: string;
    loading: string;
    next: string;
    page: string;
    pages: string;
    pagesize: string;
    previous: string;
    range: string;
    reporttools?: string;
}

/** Report tool in the footer menu, title is plain text. */
export interface ReportTool {
    name: string;
    title: string;
    /** Page link, otherwise the click handler is used. */
    url?: string;
    onClick?: () => void;
}

/** Pager props. */
export interface PagerProps {
    count: number;
    /** Current page starting with 0. */
    page: number;
    pagesize: number;
    strings: PagerStrings;
    onPage: (page: number) => void;
    /** Open report preferences with the page size. */
    onSettings?: () => void;
    /** Export file formats, no export menu when empty. */
    exportFormats?: {format: string; name: string}[];
    exporting?: boolean;
    onExport?: (format: string) => void;
    /** Tools for administrators and developers, no menu when empty. */
    tools?: ReportTool[];
    /** Performance info, developer debugging only. */
    performance?: string;
}

/**
 * Export menu.
 *
 * @param props
 * @param props.formats
 * @param props.exporting
 * @param props.strings
 * @param props.onExport
 * @returns element
 */
const Export = ({formats, exporting, strings, onExport}: {
    formats: {format: string; name: string}[];
    exporting: boolean;
    strings: PagerStrings;
    onExport: (format: string) => void;
}): ReactNode => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setOpen(false), []);
    return (
        <div className="d-flex align-items-center gap-2">
            <button ref={button} type="button" className="btn btn-link tool_mureport-export" aria-haspopup="true"
                aria-expanded={open} disabled={exporting} onClick={() => setOpen(!open)}>{strings.export} ▾</button>
            {exporting && (
                <div className="spinner-border spinner-border-sm text-secondary" role="status">
                    <span className="visually-hidden">{strings.loading}</span>
                </div>
            )}
            {open && (
                <Menu anchor={button} onClose={close}>
                    {formats.map((item) => (
                        <button type="button" key={item.format} className="dropdown-item" data-format={item.format}
                            onClick={() => {
                                setOpen(false);
                                onExport(item.format);
                            }}>{item.name}</button>
                    ))}
                </Menu>
            )}
        </div>
    );
};

/**
 * Menu of report tools.
 *
 * @param props
 * @param props.tools
 * @param props.strings
 * @returns element
 */
const Tools = ({tools, strings}: {tools: ReportTool[]; strings: PagerStrings}): ReactNode => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setOpen(false), []);
    return (
        <>
            <button ref={button} type="button" className="btn btn-link tool_mureport-tools" aria-haspopup="true"
                aria-expanded={open} onClick={() => setOpen(!open)}>
                <i className="icon fa fa-gear fa-fw" aria-hidden="true"></i>{strings.reporttools} ▾
            </button>
            {open && (
                <Menu anchor={button} onClose={close}>
                    {tools.map((tool) => (tool.url ? (
                        <a key={tool.name} className="dropdown-item" href={tool.url} data-tool={tool.name}>{tool.title}</a>
                    ) : (
                        <button type="button" key={tool.name} className="dropdown-item" data-tool={tool.name} onClick={() => {
                            setOpen(false);
                            tool.onClick?.();
                        }}>{tool.title}</button>
                    )))}
                </Menu>
            )}
        </>
    );
};

/**
 * Pager.
 *
 * @param props
 * @returns element
 */
const Pager = ({
    count, page, pagesize, strings, onPage, onSettings, exportFormats = [], exporting = false, onExport, tools = [], performance,
}: PagerProps): ReactNode => {
    const last = Math.max(1, Math.ceil(count / pagesize));
    const from = page * pagesize + 1;
    const to = Math.min(count, (page + 1) * pagesize);
    const range = rangeText(strings.range, from, to, count);
    const item = (key: string, target: number, label: ReactNode, aria: string, current = false): ReactNode => (
        <li key={key}>
            <button type="button" className={`btn btn-link tool_mureport-page${current ? ' tool_mureport-page-current' : ''}`}
                aria-label={aria} aria-current={current ? 'page' : undefined} onClick={() => onPage(target)}>{label}</button>
        </li>
    );
    return (
        <div className="card-footer d-flex flex-wrap align-items-center justify-content-end gap-3 tool_mureport-pager">
            <div className="me-auto d-flex flex-wrap align-items-center gap-3">
                {onExport && exportFormats.length > 0 && (
                    <Export formats={exportFormats} exporting={exporting} strings={strings} onExport={onExport} />
                )}
                {tools.length > 0 && <Tools tools={tools} strings={strings} />}
                {performance && <span className="tool_mureport-muted small tool_mureport-performance">{performance}</span>}
            </div>
            {count > 0 && onSettings && (
                <button type="button" className="btn btn-link tool_mureport-range" title={strings.pagesize}
                    aria-label={`${range} – ${strings.pagesize}`} onClick={onSettings}>{range}</button>
            )}
            {count > 0 && !onSettings && <div className="tool_mureport-muted">{range}</div>}
            {last > 1 && (
                <nav aria-label={strings.pages}>
                    <ul className="list-unstyled d-flex flex-wrap align-items-center mb-0 tool_mureport-pages">
                        {page > 0 && item('previous', page - 1, '‹', strings.previous)}
                        {compactPages(page + 1, last).map((number, i) => (number === null
                            ? <li key={`gap${i}`} className="tool_mureport-page text-muted" aria-hidden="true">…</li>
                            : item(`p${number}`, number - 1, number, fillString(strings.page, number), number === page + 1)
                        ))}
                        {page + 1 < last && item('next', page + 1, '›', strings.next)}
                    </ul>
                </nav>
            )}
        </div>
    );
};

export default Pager;
