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
 * Report table: sortable headers, rows with HTML cells rendered on the server and row action menus.
 *
 * A header click sorts by the column default sort, shift+click adds the column to the sorting.
 * Columns with more sorts have a menu with sorts and directions.
 *
 * @module     tool_mureport/report/table
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {Fragment, useCallback, useRef, useState, type ReactNode} from 'react';
import type {ColumnInfo, Row, RowAction, Sort} from '../state';
import Menu from './menu';

/** Localised texts used by the table. */
export interface TableStrings {
    actions: string;
    bulkselectpage: string;
    bulkselectrow: string;
    noresults: string;
    sortascending: string;
    sortby: string;
    sortdescending: string;
}

/** Table props. */
export interface TableProps {
    columns: ColumnInfo[];
    rows: Row[];
    /** Rows rendered by the report template, one tbody per row, no actions or selection. */
    rowtemplate?: boolean;
    sorting: Sort[];
    strings: TableStrings;
    onSort: (column: ColumnInfo, sort: string | null, additive: boolean, direction?: 'asc' | 'desc') => void;
    onAction: (row: Row, action: RowAction, trigger: HTMLElement) => void;
    /** Selection of the active bulk action, checkboxes are shown only with it. */
    bulk?: {
        selected: string[];
        max: number;
        onToggle: (id: string) => void;
        onTogglePage: (ids: string[]) => void;
    } | null;
}

/**
 * Column header with sort indicator.
 *
 * @param props
 * @param props.column
 * @param props.sorting
 * @param props.strings
 * @param props.onSort
 * @returns element
 */
const Header = ({column, sorting, strings, onSort}: {
    column: ColumnInfo;
    sorting: Sort[];
    strings: TableStrings;
    onSort: TableProps['onSort'];
}): ReactNode => {
    const [menu, setMenu] = useState(false);
    const toggle = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setMenu(false), []);
    const index = sorting.findIndex((sort) => sort.column === column.id);
    const current = index >= 0 ? sorting[index] : null;
    const title = <span className={column.titlevisible ? undefined : 'visually-hidden'}
        dangerouslySetInnerHTML={{__html: column.title}} />;
    if (column.sorts.length === 0) {
        return <th scope="col">{title}</th>;
    }
    const sortTitle = column.sorts.length > 1 && current
        ? column.sorts.find((sort) => sort.name === current.sort)?.title ?? null : null;
    const ascending = current?.direction === 'asc';
    let arrow = '';
    let ariasort: 'ascending' | 'descending' | undefined;
    if (current) {
        arrow = ascending ? '\u00a0↑' : '\u00a0↓';
        if (sorting.length === 1) {
            ariasort = ascending ? 'ascending' : 'descending';
        }
    }
    return (
        <th scope="col" aria-sort={ariasort}>
            <div className="d-flex align-items-center gap-1">
                <button type="button" className="btn btn-link p-0 text-start text-decoration-none tool_mureport-sort"
                    onClick={(event) => onSort(column, current?.sort ?? null, event.shiftKey)}>
                    {title}
                    {arrow !== '' && (
                        <span className="text-nowrap">{arrow}{sorting.length > 1 && <sup>{index + 1}</sup>}</span>
                    )}
                    {sortTitle !== null && (
                        <span className="visually-hidden">, <span dangerouslySetInnerHTML={{__html: sortTitle}} /></span>
                    )}
                </button>
                {column.sorts.length > 1 && (
                    <button ref={toggle} type="button" className="btn btn-link btn-sm p-0 tool_mureport-sortmenu"
                        aria-label={strings.sortby} title={strings.sortby} aria-haspopup="true" aria-expanded={menu}
                        onClick={() => setMenu(!menu)}>▾</button>
                )}
                {menu && (
                    <Menu anchor={toggle} onClose={close}>
                        {column.sorts.flatMap((sort) => (['asc', 'desc'] as const).map((direction) => (
                            <button type="button" key={`${sort.name}-${direction}`} className="dropdown-item"
                                onClick={(event) => {
                                    setMenu(false);
                                    onSort(column, sort.name, event.shiftKey, direction);
                                }}>
                                <span dangerouslySetInnerHTML={{__html: sort.title}} />
                                {' '}({direction === 'asc' ? strings.sortascending : strings.sortdescending})
                            </button>
                        )))}
                    </Menu>
                )}
            </div>
        </th>
    );
};

/**
 * Menu of row actions.
 *
 * @param props
 * @param props.row
 * @param props.actions
 * @param props.strings
 * @param props.onAction
 * @returns element
 */
const Actions = ({row, actions, strings, onAction}: {
    row: Row;
    actions: RowAction[];
    strings: TableStrings;
    onAction: TableProps['onAction'];
}): ReactNode => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setOpen(false), []);
    if (actions.length === 0) {
        return null;
    }
    const items = [
        ...actions.filter((action) => !action.destructive),
        ...actions.filter((action) => action.destructive),
    ];
    return (
        <>
            <button ref={button} type="button" className="btn btn-icon" aria-label={strings.actions}
                title={strings.actions} aria-haspopup="true" aria-expanded={open} onClick={() => setOpen(!open)}>
                <i className="icon fa fa-ellipsis-v fa-fw m-0" aria-hidden="true"></i>
            </button>
            {open && (
                <Menu anchor={button} alignEnd onClose={close}>
                    {items.map((action, i) => (
                        <Fragment key={action.name}>
                            {action.destructive && i > 0 && !items[i - 1].destructive && (
                                <div className="dropdown-divider"></div>
                            )}
                            <a href={action.url} data-action={action.name}
                                className={'dropdown-item tool_mureport-action'
                                    + (action.destructive ? ' tool_mureport-action-destructive' : '')}
                                onClick={(event) => {
                                    if (action.dialog) {
                                        event.preventDefault();
                                        setOpen(false);
                                        onAction(row, action, button.current ?? event.currentTarget);
                                    }
                                }}>
                                <span className="tool_mureport-action-icon" aria-hidden="true"
                                    dangerouslySetInnerHTML={{__html: action.iconhtml ?? ''}} />
                                <span dangerouslySetInnerHTML={{__html: action.title}} />
                            </a>
                        </Fragment>
                    ))}
                </Menu>
            )}
        </>
    );
};

/**
 * Report table.
 *
 * @param props
 * @returns element
 */
const Table = ({columns, rows, rowtemplate = false, sorting, strings, onSort, onAction, bulk = null}: TableProps): ReactNode => {
    const selectable = (row: Row): string | null => (row.bulk?.selectable && row.bulk.id !== null ? row.bulk.id : null);
    const pageids = rows.map(selectable).filter((id): id is string => id !== null);
    const allselected = pageids.length > 0 && pageids.every((id) => bulk?.selected.includes(id));
    const extra = bulk ? 1 : 0;
    return (
        <div className="table-responsive">
            <table className="table table-hover mb-0 tool_mureport-table">
                <thead>
                    <tr>
                        {bulk && (
                            <th scope="col" className="tool_mureport-select">
                                <label className="m-0" title={strings.bulkselectpage}>
                                    <input type="checkbox" className="form-check-input" checked={allselected}
                                        disabled={pageids.length === 0} onChange={() => bulk.onTogglePage(pageids)} />
                                    <span className="visually-hidden">{strings.bulkselectpage}</span>
                                </label>
                            </th>
                        )}
                        {columns.map((column) => (
                            <Header key={column.id} column={column} sorting={sorting} strings={strings} onSort={onSort} />
                        ))}
                    </tr>
                </thead>
                {rowtemplate && rows.length === 0 && (
                    <tbody>
                        <tr><td colSpan={columns.length} className="text-muted text-center py-4">{strings.noresults}</td></tr>
                    </tbody>
                )}
                {rowtemplate && rows.map((row) => (
                    <tbody key={row.key} data-key={row.key} className={row.muted ? 'tool_mureport-row-muted' : undefined}
                        dangerouslySetInnerHTML={{__html: row.html ?? ''}} />
                ))}
                {!rowtemplate && <tbody>
                    {rows.length === 0 && (
                        <tr><td colSpan={columns.length + extra} className="text-muted text-center py-4">
                            {strings.noresults}</td></tr>
                    )}
                    {rows.map((row) => (
                        <tr key={row.key} data-key={row.key} className={row.muted ? 'tool_mureport-row-muted' : undefined}>
                            {bulk && (
                                <td className="tool_mureport-select">
                                    {selectable(row) !== null && (
                                        <label className="m-0">
                                            <input type="checkbox" className="form-check-input"
                                                checked={bulk.selected.includes(selectable(row) ?? '')}
                                                disabled={!bulk.selected.includes(selectable(row) ?? '')
                                                    && bulk.selected.length >= bulk.max}
                                                onChange={() => bulk.onToggle(selectable(row) ?? '')} />
                                            <span className="visually-hidden">{strings.bulkselectrow}</span>
                                        </label>
                                    )}
                                </td>
                            )}
                            {columns.map((column) => (column.type === 'actions'
                                ? (
                                    <td key={column.id} className="tool_mureport-actions">
                                        <Actions row={row} actions={row.actions[column.id] ?? []} strings={strings}
                                            onAction={onAction} />
                                    </td>
                                )
                                : <td key={column.id} dangerouslySetInnerHTML={{__html: row.cells[column.id] ?? ''}} />
                            ))}
                        </tr>
                    ))}
                </tbody>}
            </table>
        </div>
    );
};

export default Table;
