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
 * Dialog with SQL of the report for administrators with developer debugging, the SQL is never executed.
 *
 * @module     tool_mureport/report/debugsql
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useEffect, useId, useRef, useState, type ReactNode} from 'react';
import {requireAsync} from '@moodle/lms/core/amd';
import {createPortal} from 'react-dom';

/** Localised texts of the dialog. */
export interface DebugSqlStrings {
    close: string;
    copytoclipboard: string;
    debugsql: string;
    loading: string;
    textcopiedtoclipboard: string;
}

/** Answer of the debug SQL route. */
export interface DebugSqlAnswer {
    /** Executable SQL with real table names, parameters as comments. */
    queries: {name: string; sql: string}[];
    error: string | null;
}

/** Toast module of core. */
interface Toast {
    addToastRegion: (parent: HTMLElement) => Promise<void>;
}

/** Dialog props. */
export interface DebugSqlProps {
    /** Load SQL of the current report state. */
    load: () => Promise<DebugSqlAnswer>;
    /** Database error of the last rows request. */
    dberror: string | null;
    strings: DebugSqlStrings;
    onClose: () => void;
}

/**
 * SQL dialog.
 *
 * @param props
 * @returns element
 */
const DebugSql = ({load, dberror, strings, onClose}: DebugSqlProps): ReactNode => {
    const dialog = useRef<HTMLDialogElement>(null);
    const [answer, setAnswer] = useState<DebugSqlAnswer | null>(null);
    const id = useId().replace(/:/g, '');

    useEffect(() => {
        dialog.current?.showModal();
        const element = dialog.current;
        requireAsync<Toast>('core/toast')
            .then((toast) => (element ? toast.addToastRegion(element) : undefined))
            .then(() => requireAsync('core/copy_to_clipboard'))
            .catch(() => undefined);
        load().then(setAnswer).catch((e: unknown) => setAnswer({queries: [], error: String(e)}));
    }, [load]);

    return createPortal(
        <dialog ref={dialog} className="tool_mureport-debugsql" aria-label={strings.debugsql} onClose={onClose}>
            <div className="d-flex align-items-center mb-2">
                <h3 className="h5 mb-0">{strings.debugsql}</h3>
                <button type="button" className="btn-close ms-auto" aria-label={strings.close} title={strings.close}
                    onClick={() => dialog.current?.close()}></button>
            </div>
            {dberror && <pre className="alert alert-danger small">{dberror}</pre>}
            {!answer && <div className="text-muted">{strings.loading}</div>}
            {answer?.error && <pre className="alert alert-danger small">{answer.error}</pre>}
            {answer?.queries.map((query) => (
                <section key={query.name} className="mb-3" data-query={query.name}>
                    <div className="d-flex align-items-center mb-1">
                        <h4 className="h6 mb-0">{query.name}</h4>
                        <button type="button" className="btn btn-sm btn-link ms-auto" data-action="copytoclipboard"
                            data-clipboard-target={`#${id}${query.name}`}
                            data-clipboard-success-message={strings.textcopiedtoclipboard}>
                            <i className="icon fa fa-copy fa-fw" aria-hidden="true"></i>{strings.copytoclipboard}
                        </button>
                    </div>
                    <pre id={`${id}${query.name}`} className="border rounded p-2 small tool_mureport-debugsql-sql">
                        {query.sql.trim()}
                    </pre>
                </section>
            ))}
        </dialog>,
        document.body,
    );
};

export default DebugSql;
