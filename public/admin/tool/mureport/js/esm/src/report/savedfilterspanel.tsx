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
 * Saved filters tab of the quarter panel: a small report of saved filters, a click applies one, the kebab of own
 * saved filters renames, updates with current filters and deletes.
 *
 * @module     tool_mureport/report/savedfilterspanel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {requireAsync} from '@moodle/lms/core/amd';
import {useCallback, useRef, useState, type ReactNode} from 'react';
import {fillString, type FilterInfo, type SavedFilter} from '../state';
import Menu from './menu';
import {NameForm, plainText, type SavedFiltersStrings} from './savedfilters';

/** Localised texts used by the tab. */
export interface SavedFiltersPanelStrings extends SavedFiltersStrings {
    actions: string;
    rename: string;
    delete: string;
    deleteconfirm: string;
    savedfilterbroken: string;
    savedfilterpreset: string;
    savedfilterdelete: string;
    savedfiltermissing: string;
    savedfilterupdate: string;
    savedfilterupdateconfirm: string;
    update: string;
}

/** Tab props. */
export interface SavedFiltersPanelProps {
    savedfilters: SavedFilter[];
    selected: SavedFilter | null;
    /** Saved filters with the current filter values. */
    matching: SavedFilter[];
    /** Current filter values are the default ones. */
    presetMatching: boolean;
    cansave: boolean;
    filters: FilterInfo[];
    strings: SavedFiltersPanelStrings;
    onApply: (saved: SavedFilter) => void;
    onApplyPreset: () => void;
    onSave: (name: string) => Promise<void>;
    onUpdate: (saved: SavedFilter) => Promise<void>;
    onRename: (saved: SavedFilter, name: string) => Promise<void>;
    onDelete: (saved: SavedFilter) => Promise<void>;
    /** Closes the side panel, double click applies and closes. */
    onClose: () => void;
}

/** Action in the menu of a saved filter. */
interface SavedFilterAction {
    label: string;
    run: () => unknown;
}

/** Subset of core/notification. */
interface Notification {
    deleteCancelPromise(title: string, question: string, deleteLabel: string): Promise<void>;
    saveCancelPromise(title: string, question: string, saveLabel: string): Promise<void>;
}

/**
 * Texts of problems of a saved filter.
 *
 * @param saved
 * @param filters
 * @param strings
 * @returns list of texts
 */
const problemTexts = (saved: SavedFilter, filters: FilterInfo[], strings: SavedFiltersPanelStrings): string[] => {
    const result: string[] = [];
    const missing: string[] = [];
    for (const id of saved.problems) {
        if (id === '') {
            result.push(strings.savedfilterbroken);
        } else {
            const filter = filters.find((item) => item.id === id);
            missing.push(filter ? plainText(filter.title) : id);
        }
    }
    if (missing.length > 0) {
        result.push(fillString(strings.savedfiltermissing, missing.join(', ')));
    }
    return result;
};

/**
 * Kebab menu of saved filter actions.
 *
 * @param props
 * @param props.label accessible name of the button
 * @param props.title
 * @param props.actions
 * @returns element
 */
const Actions = ({label, title, actions}: {label: string; title: string; actions: SavedFilterAction[]}): ReactNode => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setOpen(false), []);
    if (actions.length === 0) {
        return null;
    }
    return (
        <>
            <button ref={button} type="button" className="btn btn-icon" aria-label={label} title={title}
                aria-haspopup="true" aria-expanded={open} onClick={() => setOpen(!open)}>
                <i className="icon fa fa-ellipsis-v fa-fw m-0" aria-hidden="true"></i>
            </button>
            {open && (
                <Menu anchor={button} alignEnd onClose={close}>
                    {actions.map((action) => (
                        <button key={action.label} type="button" className="dropdown-item" onClick={() => {
                            close();
                            Promise.resolve(action.run()).catch(() => undefined);
                        }}>{action.label}</button>
                    ))}
                </Menu>
            )}
        </>
    );
};

/**
 * Saved filters tab.
 *
 * @param props
 * @returns element
 */
const SavedFiltersPanel = (props: SavedFiltersPanelProps): ReactNode => {
    const {savedfilters, selected, matching, strings} = props;
    const [editing, setEditing] = useState<number | 'new' | null>(null);

    const remove = async(saved: SavedFilter): Promise<void> => {
        const notification = await requireAsync<Notification>('core/notification');
        try {
            await notification.deleteCancelPromise(strings.savedfilterdelete,
                fillString(strings.deleteconfirm, plainText(saved.name)), strings.delete);
        } catch {
            return;
        }
        await props.onDelete(saved);
    };

    const update = async(saved: SavedFilter): Promise<void> => {
        const notification = await requireAsync<Notification>('core/notification');
        try {
            await notification.saveCancelPromise(strings.savedfilterupdate,
                fillString(strings.savedfilterupdateconfirm, plainText(saved.name)), strings.update);
        } catch {
            return;
        }
        await props.onUpdate(saved);
    };

    return (
        <div className="tool_mureport-savedfilters-panel">
            {props.cansave && editing !== 'new' && (
                <button type="button" className="btn btn-sm btn-secondary mb-3" onClick={() => setEditing('new')}>
                    {strings.savedfiltersave}
                </button>
            )}
            {props.cansave && editing === 'new' && (
                <NameForm label={strings.savedfiltername} value="" strings={strings} className="mb-3"
                    onCancel={() => setEditing(null)}
                    onSubmit={(name) => props.onSave(name).then(() => setEditing(null)).catch(() => undefined)} />
            )}
            <table className="table table-hover tool_mureport-savedfilters-table">
                        <caption className="visually-hidden">{strings.savedfilters}</caption>
                        <tbody>
                            <tr className={`tool_mureport-savedfilter-item tool_mureport-savedfilter-default${
                                props.presetMatching && selected === null ? ' tool_mureport-current' : ''}${
                                props.presetMatching ? ' tool_mureport-matching' : ''}`}
                                onClick={(event) => {
                                    if (!(event.target as Element).closest('button')) {
                                        props.onApplyPreset();
                                    }
                                }}
                                onDoubleClick={() => {
                                    props.onApplyPreset();
                                    props.onClose();
                                }}>
                                <td className="tool_mureport-savedfilter-check" aria-hidden="true">
                                    {props.presetMatching && selected === null ? '✓' : ''}
                                </td>
                                <td colSpan={2}>
                                    <button type="button" className="btn p-0 text-start tool_mureport-savedfilter-name"
                                        aria-current={props.presetMatching && selected === null ? 'true' : undefined}
                                        onClick={props.onApplyPreset}>{strings.savedfilterpreset}</button>
                                </td>
                            </tr>
                            {savedfilters.map((saved) => {
                                const current = saved === selected;
                                const matches = matching.includes(saved);
                                const problems = problemTexts(saved, props.filters, strings);
                                const actions: SavedFilterAction[] = [];
                                if (saved.own) {
                                    actions.push({label: strings.rename, run: () => setEditing(saved.id)});
                                    if (props.cansave && !matches) {
                                        actions.push({label: strings.savedfilterupdate, run: () => update(saved)});
                                    }
                                    actions.push({label: strings.delete, run: () => remove(saved)});
                                }
                                return (
                                    <tr key={saved.id} onClick={(event) => {
                                        if (editing !== saved.id && !(event.target as Element).closest('button, a, input, form')) {
                                            props.onApply(saved);
                                        }
                                    }}
                                    onDoubleClick={(event) => {
                                        const inside = (event.target as Element).closest(
                                            '.tool_mureport-savedfilter-actions, a, input, form'
                                        );
                                        if (editing === saved.id || inside) {
                                            return;
                                        }
                                        props.onApply(saved);
                                        props.onClose();
                                    }}
                                        className={`tool_mureport-savedfilter-item${current ? ' tool_mureport-current' : ''}${
                                            matches ? ' tool_mureport-matching' : ''}`}>
                                        <td className="tool_mureport-savedfilter-check" aria-hidden="true">
                                            {current ? '✓' : ''}
                                        </td>
                                        {editing === saved.id ? (
                                            <td colSpan={2}>
                                                <NameForm label={strings.savedfiltername} value={plainText(saved.name)}
                                                    strings={strings} className="" onCancel={() => setEditing(null)}
                                                    onSubmit={(name) => props.onRename(saved, name)
                                                        .then(() => setEditing(null)).catch(() => undefined)} />
                                            </td>
                                        ) : (
                                            <>
                                                <td>
                                                    <button type="button"
                                                        className="btn p-0 text-start tool_mureport-savedfilter-name"
                                                        aria-current={current ? 'true' : undefined}
                                                        onClick={() => props.onApply(saved)}>
                                                        <span dangerouslySetInnerHTML={{__html: saved.name}} />
                                                    </button>
                                                    {problems.map((text) => (
                                                        <div key={text} className="small text-warning-emphasis">⚠ {text}</div>
                                                    ))}
                                                </td>
                                                <td className="text-end tool_mureport-savedfilter-actions">
                                                    <Actions label={`${strings.actions}: ${plainText(saved.name)}`}
                                                        title={strings.actions} actions={actions} />
                                                </td>
                                            </>
                                        )}
                                    </tr>
                                );
                            })}
                        </tbody>
            </table>
            {savedfilters.length === 0 && <p className="tool_mureport-muted mt-2">{strings.savedfilternone}</p>}
        </div>
    );
};

export default SavedFiltersPanel;
