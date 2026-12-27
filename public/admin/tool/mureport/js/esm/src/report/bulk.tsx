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
 * Bulk actions: menu that starts bulk mode for one action, selection bar, leaving page warning
 * and toasts of notifications queued by actions.
 *
 * The action is picked first, only rows where it applies get a checkbox. The selection is kept
 * in memory only, it accumulates across paging, sorting and filtering.
 *
 * @module     tool_mureport/report/bulk
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import config from '@moodle/lms/core/config';
import Pending from '@moodle/lms/core/pending';
import {requireAsync} from '@moodle/lms/core/amd';
import {useCallback, useEffect, useRef, useState, type ReactNode} from 'react';
import {fillString, togglePageSelected, toggleSelected, type ActionNotification, type BulkAction, type Row} from '../state';
import Menu from './menu';
import {plainText} from './savedfilters';

/** Localised texts. */
export interface BulkStrings {
    bulkactions: string;
    bulkcancel: string;
    bulkmaximum: string;
    bulknotshown: string;
    bulkselected: string;
}

/** Subset of core/toast. */
interface Toast {
    add(message: string, configuration: {type: string}): Promise<void>;
}

/**
 * Show notifications as toasts.
 *
 * @param notifications
 */
export const showNotifications = (notifications: ActionNotification[] | undefined): void => {
    if (!notifications?.length) {
        return;
    }
    requireAsync<Toast>('core/toast')
        .then((toast) => Promise.all(notifications.map((item) => toast.add(item.message, {
            type: item.type === 'error' ? 'danger' : item.type,
        }))))
        .catch(() => undefined);
};

/**
 * Ask before leaving the page while something is selected, like forms with unsaved changes.
 *
 * @param active
 */
export const useLeaveWarning = (active: boolean): void => {
    useEffect(() => {
        if (!active || (config as unknown as {behatsiterunning?: boolean}).behatsiterunning) {
            return undefined;
        }
        const warn = (event: BeforeUnloadEvent): void => {
            event.preventDefault();
        };
        window.addEventListener('beforeunload', warn);
        return () => window.removeEventListener('beforeunload', warn);
    }, [active]);
};

/** Bulk mode of a report. */
export interface BulkMode {
    /** Active bulk action, null when not in bulk mode. */
    action: BulkAction | null;
    /** Selected ids in selection order. */
    selected: string[];
    start: (action: BulkAction) => void;
    cancel: () => void;
    clear: () => void;
    toggle: (id: string) => void;
    togglePage: (ids: string[]) => void;
}

/**
 * Bulk mode state, asks before leaving the page while something is selected.
 *
 * @param max maximum number of selected ids
 * @returns bulk mode
 */
export const useBulk = (max: number): BulkMode => {
    const [action, setAction] = useState<BulkAction | null>(null);
    const [selected, setSelected] = useState<string[]>([]);
    useLeaveWarning(selected.length > 0);
    return {
        action,
        selected,
        start: setAction,
        cancel: () => {
            setSelected([]);
            setAction(null);
        },
        clear: () => setSelected([]),
        toggle: (id) => setSelected((previous) => toggleSelected(previous, id, max)),
        togglePage: (ids) => setSelected((previous) => togglePageSelected(previous, ids, max)),
    };
};

/**
 * Open the dialog of a bulk action with the selected ids posted as initial values.
 *
 * @param action
 * @param selected
 * @param trigger element receiving the dialog events
 * @param onSubmitted called after successful submit
 */
export const openBulkDialog = (action: BulkAction, selected: string[], trigger: HTMLElement, onSubmitted: () => void): void => {
    trigger.addEventListener('muform:dialog-submitted', onSubmitted, {once: true});
    const pending = new Pending('tool_mureport/report:bulkdialog');
    import('@moodle/lms/tool_mulib/muform/dialog')
        .then(({open}) => {
            const closed = open({
                url: action.url,
                title: plainText(action.title),
                size: action.dialog,
                action: 'nothing',
                trigger,
                data: {[action.parameter]: selected.join(',')},
            });
            pending.resolve();
            return closed;
        })
        .then(() => trigger.removeEventListener('muform:dialog-submitted', onSubmitted))
        .catch(() => {
            pending.resolve();
            trigger.removeEventListener('muform:dialog-submitted', onSubmitted);
        });
};

/**
 * Menu of bulk actions.
 *
 * @param props
 * @param props.actions
 * @param props.strings
 * @param props.onPick
 * @returns element
 */
export const BulkMenu = ({actions, strings, onPick}: {
    actions: BulkAction[]; strings: BulkStrings; onPick: (action: BulkAction) => void;
}): ReactNode => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    const close = useCallback(() => setOpen(false), []);
    if (actions.length === 0) {
        return null;
    }
    return (
        <>
            <button ref={button} type="button" className="btn btn-link btn-sm tool_mureport-bulkmenu" aria-haspopup="true"
                aria-expanded={open} onClick={() => setOpen(!open)}>
                {strings.bulkactions} <span aria-hidden="true">▾</span>
            </button>
            {open && (
                <Menu anchor={button} onClose={close}>
                    {actions.map((action) => (
                        <button key={action.name} type="button" data-bulkaction={action.name}
                            className={'dropdown-item tool_mureport-action'
                                + (action.destructive ? ' tool_mureport-action-destructive' : '')}
                            onClick={() => {
                                setOpen(false);
                                onPick(action);
                            }}>
                            <span className="tool_mureport-action-icon" aria-hidden="true"
                                dangerouslySetInnerHTML={{__html: action.iconhtml ?? ''}} />
                            <span dangerouslySetInnerHTML={{__html: action.title}} />
                        </button>
                    ))}
                </Menu>
            )}
        </>
    );
};

/**
 * Selection bar of the active bulk action.
 *
 * @param props
 * @param props.action
 * @param props.selected selected ids
 * @param props.rows current rows, selected ids outside them are not shown
 * @param props.max maximum number of selected rows
 * @param props.strings
 * @param props.onRun
 * @param props.onCancel
 * @returns element
 */
export const BulkBar = ({action, selected: ids, rows = [], max, strings, onRun, onCancel}: {
    action: BulkAction; selected: string[]; rows?: Row[]; max: number; strings: BulkStrings;
    onRun: (action: BulkAction, trigger: HTMLElement) => void; onCancel: () => void;
}): ReactNode => {
    const shown = rows.map((row) => row.bulk?.id ?? null);
    const notshown = ids.filter((id) => !shown.includes(id)).length;
    const selected = ids.length;
    return (
        <div className="d-flex flex-wrap align-items-center gap-2 tool_mureport-bulkbar" data-bulkaction={action.name}>
            <span aria-live="polite">
                {fillString(strings.bulkselected, selected)}
                {selected >= max && <> <small className="tool_mureport-muted">{strings.bulkmaximum}</small></>}
                {notshown > 0 && <> <small className="tool_mureport-muted">{fillString(strings.bulknotshown, notshown)}</small></>}
            </span>
            <button type="button" className={`btn btn-sm ${action.destructive ? 'btn-danger' : 'btn-primary'}`}
                disabled={selected === 0} onClick={(event) => onRun(action, event.currentTarget)}
                dangerouslySetInnerHTML={{__html: action.title}} />
            <button type="button" className="btn btn-sm btn-secondary" onClick={onCancel}>{strings.bulkcancel}</button>
        </div>
    );
};
