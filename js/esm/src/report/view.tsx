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
 * Report view: filter row, count, table and pager, rows loaded through tool_mureport report routes.
 *
 * Actions with dialogs open muform dialogs, their scripts answer {changed: 'rows'} to refresh the row
 * the action started from, {changed: 'page'} to reload the page of rows and the count, or {changed: 'reload'}
 * to reload the whole browser page when the action changes page content outside of the report. A refreshed row
 * that does not match the report any more reloads the page. Content of rows (row templates, cell HTML) that changes
 * data in its own way dispatches the bubbling event CHANGED_EVENT with the same {changed} detail from an element
 * inside the row.
 *
 * @module     tool_mureport/report/view
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Fetch from '@moodle/lms/core/fetch';
import Pending from '@moodle/lms/core/pending';
import {lazy, Suspense, useCallback, useEffect, useMemo, useRef, useState, type ReactNode} from 'react';
import {
    applyPresetFilters, applySavedFilter, defaultState, dispositionFilename, fillString, hasPresetFilters, hideFilter,
    isDefaultState, loadState,
    matchingSavedFilters, saveState, selectedSavedFilter, setFilter, showFilter, storageKey, toggleSort, visibleFilters,
    type FilterInfo, type Option, type PreferencesAnswer, type RefreshAnswer, type Row, type RowAction, type RowsAnswer,
    type RowsError, type SavedFilter, type SavedFiltersAnswer, type State, type Structure,
} from '../state';
import {BulkBar, BulkMenu, openBulkDialog, showNotifications, useBulk, type BulkStrings} from './bulk';
import Filters, {PickerContext} from './filters';
import FiltersPanel, {type FiltersPanelStrings} from './filterspanel';
import Pager, {type PagerStrings, type ReportTool} from './pager';
import {createPickerOpener, loadPickerLabels, type PickerStrings} from './picker';
import DebugSql, {type DebugSqlAnswer, type DebugSqlStrings} from './debugsql';
import Panel, {type PanelStrings} from './panel';
import Preferences, {type PreferencesStrings} from './preferences';
import SavedFilters, {plainText} from './savedfilters';
import SavedFiltersPanel, {type SavedFiltersPanelStrings} from './savedfilterspanel';
import Table, {type TableStrings} from './table';
import type {EditorStrings} from '../configure/editor';

/** Configuration editor, loaded only when an administrator opens it. */
const ConfigureEditor = lazy(() => import('../configure/editor'));

/** Localised texts. */
export interface ViewStrings extends FiltersPanelStrings, TableStrings, PagerStrings, PanelStrings, PreferencesStrings,
    SavedFiltersPanelStrings, BulkStrings, DebugSqlStrings, PickerStrings {
    configurepage: string;
    performance: string;
    count: string;
    filters: string;
    error: string;
    exporterror: string;
    preferences: string;
    /** Present when the viewer may configure the report. */
    configure?: string;
}

/** View props. */
export interface ViewProps {
    reportid: number;
    constraints: Record<string, unknown>;
    structure: Structure;
    strings: ViewStrings;
    userid: number;
    sesskey: string;
    pageowner: boolean;
    savedfilterid: number | null;
}

/** Answer of the filter options route. */
interface OptionsAnswer {
    options: Option[];
}

/** Changes reported by action scripts. */
interface ActionResult {
    changed?: 'rows' | 'page' | 'reload';
}

/**
 * Post JSON to a report route.
 *
 * @param path route path
 * @param body
 * @returns decoded answer
 */
const post = async<T, >(path: string, body: Record<string, unknown>): Promise<T> => {
    const pending = new Pending(`tool_mureport/${path}`);
    try {
        const response = await Fetch.performPost('tool_mureport', `webui/${path}`, {body});
        return await response.json() as T;
    } finally {
        pending.resolve();
    }
};

/**
 * State sent to routes, null sorting means report default.
 *
 * @param state
 * @param pagesize
 * @returns request state
 */
const requestState = (state: State, pagesize: number): Record<string, unknown> => {
    const result: Record<string, unknown> = {filters: state.filters, page: state.page, pagesize, multisearch: state.multisearch};
    if (state.sorting !== null) {
        result.sorting = state.sorting;
    }
    return result;
};

/**
 * Tools of the report footer menu.
 *
 * @param structure
 * @param configuring
 * @param strings
 * @param showSql
 * @returns tools
 */
const reportTools = (structure: Structure, configuring: Configuring, strings: ViewStrings, showSql: () => void): ReportTool[] => {
    const tools: ReportTool[] = [];
    if (configuring.show) {
        tools.push({name: 'configure', title: strings.configure ?? '', onClick: configuring.show});
    }
    if (structure.configureurl) {
        tools.push({name: 'configurepage', title: strings.configurepage, url: structure.configureurl});
    }
    if (structure.debugsql) {
        tools.push({name: 'debugsql', title: strings.debugsql, onClick: showSql});
    }
    return tools;
};

/**
 * Is the report footer shown, reports with tools have it also without rows.
 *
 * @param answer
 * @param tools
 * @returns true when shown
 */
const hasFooter = (answer: RowsAnswer | null, tools: ReportTool[]): boolean => (
    answer !== null && (answer.count > 0 || tools.length > 0)
);

/**
 * Performance info of rows answer.
 *
 * @param answer
 * @param template
 * @returns text or undefined
 */
const performanceText = (answer: RowsAnswer | null, template: string): string | undefined => {
    const info = answer?.performance;
    if (!info) {
        return undefined;
    }
    return template.replace('{$a->query}', String(info.query)).replace('{$a->format}', String(info.format))
        .replace('{$a->reads}', String(info.reads)).replace('{$a->memory}', String(info.memory));
};

/**
 * Error of rows request, administrators with developer debugging get the database error and SQL.
 *
 * @param props
 * @param props.error
 * @param props.dberror
 * @param props.strings
 * @param props.onSql
 * @returns element
 */
const RowsErrorAlert = ({error, dberror, strings, onSql}: {
    error: boolean; dberror: string | null; strings: ViewStrings; onSql: () => void;
}): ReactNode => (error ? (
    <div className="alert alert-danger m-2 tool_mureport-error">
        {strings.error}
        {dberror && (<>
            <pre className="small my-2">{dberror}</pre>
            <button type="button" className="btn btn-sm btn-secondary" onClick={onSql}>{strings.debugsql}</button>
        </>)}
    </div>
) : null);

/** Configuration editor state. */
interface Configuring {
    /** Editor is shown. */
    open: boolean;
    /** Show the editor, undefined when it is shown or not allowed. */
    show: (() => void) | undefined;
    close: () => void;
}

/**
 * Configuration editor above the report card, loaded when shown, closing it reloads the report.
 *
 * @param props
 * @param props.configuring
 * @param props.reportid
 * @param props.strings
 * @param props.onChanged
 * @returns element
 */
const ConfigureSlot = ({configuring, reportid, strings, onChanged}: {
    configuring: Configuring; reportid: number; strings: ViewStrings; onChanged: () => void;
}): ReactNode => (configuring.open ? (
    <Suspense fallback={<div className="spinner-border spinner-border-sm text-secondary mb-3" role="status">
        <span className="visually-hidden">{strings.loading}</span></div>}>
        <ConfigureEditor reportid={reportid} strings={strings as unknown as EditorStrings}
            onChanged={onChanged} onClose={() => {
                configuring.close();
                onChanged();
            }} />
    </Suspense>
) : null);

/**
 * Configuration editor state, remembered in the browser tab.
 *
 * @param reportid
 * @param configurable may the viewer configure the report
 * @returns state
 */
const useConfiguring = (reportid: number, configurable: boolean): Configuring => {
    const key = `tool_mureport_configure_${reportid}`;
    const [open, setOpen] = useState<boolean>(() => {
        try {
            return window.sessionStorage.getItem(key) === '1';
        } catch {
            return false;
        }
    });
    const change = (value: boolean): void => {
        setOpen(value);
        try {
            if (value) {
                window.sessionStorage.setItem(key, '1');
            } else {
                window.sessionStorage.removeItem(key);
            }
        } catch {
            return;
        }
    };
    return {
        open: configurable && open,
        show: configurable && !open ? () => change(true) : undefined,
        close: () => change(false),
    };
};

/** URL parameter with id of the selected saved filter. */
const SAVED_FILTER_PARAM = 'sfid';

/**
 * Report view.
 *
 * @param props
 * @returns element
 */
/** Event dispatched from row content after it changed data, detail {changed: 'rows' | 'page' | 'reload'}. */
export const CHANGED_EVENT = 'tool_mureport:changed';

const View = (props: ViewProps): ReactNode => {
    const {reportid, constraints, strings, pageowner, savedfilterid} = props;
    const [structure, setStructure] = useState<Structure>(props.structure);
    const configuring = useConfiguring(reportid, structure.configurable);
    const key = storageKey(reportid, constraints, props.userid, props.sesskey);
    const defaults = useMemo(() => defaultState(structure), [structure]);
    const [state, setState] = useState<State>(() => loadState(window.sessionStorage, key, defaults));
    const [answer, setAnswer] = useState<RowsAnswer | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(false);
    const [dberror, setDberror] = useState<string | null>(null);
    const [sqlOpen, setSqlOpen] = useState(false);
    const [exporting, setExporting] = useState(false);
    const [exportError, setExportError] = useState(false);
    const [reload, setReload] = useState(0);
    const [saved, setSaved] = useState<SavedFiltersAnswer | null>(null);
    const [panel, setPanel] = useState<string | null>(null);
    const [pagesize, setPagesize] = useState(structure.pagesize);
    const [pagesizepreference, setPagesizepreference] = useState(structure.pagesizepreference);
    const request = useRef(0);
    const viewRef = useRef<HTMLDivElement>(null);
    const bulk = useBulk(structure.maxselected);

    useEffect(() => saveState(window.sessionStorage, key, state, defaults), [key, state, defaults]);

    const routeState = useCallback((current: State): Record<string, unknown> => ({
        ...requestState(current, pagesize), ...(bulk.action ? {bulkaction: bulk.action.name} : {}),
    }), [pagesize, bulk.action]);
    const query = JSON.stringify(routeState(state));

    useEffect(() => {
        const id = ++request.current;
        setLoading(true);
        post<RowsAnswer | RowsError>('report/rows', {reportid, constraints, state: JSON.parse(query)})
            .then((data) => {
                if (id !== request.current) {
                    return data;
                }
                setLoading(false);
                if ('dberror' in data) {
                    setDberror(data.dberror);
                    setError(true);
                    setAnswer(null);
                    return data;
                }
                setDberror(null);
                setAnswer(data);
                setError(false);
                showNotifications(data.notifications);
                return data;
            })
            .catch(() => {
                if (id === request.current) {
                    setError(true);
                    setLoading(false);
                }
            });
    }, [reportid, constraints, query, reload]);

    useEffect(() => {
        post<SavedFiltersAnswer>('report/savedfilters', {reportid, constraints})
            .then((data) => {
                setSaved(data);
                const initial = data.savedfilters.find((item) => item.id === savedfilterid);
                if (initial) {
                    setState((previous) => applySavedFilter(previous, initial));
                }
                return data;
            })
            .catch(() => setSaved({cansave: false, savedfilters: []}));
    }, [reportid, constraints, savedfilterid]);

    const matching = saved ? matchingSavedFilters(structure, state, saved.savedfilters) : [];
    const selected = saved ? selectedSavedFilter(structure, state, saved.savedfilters, defaults) : null;
    const presetMatching = hasPresetFilters(structure, state, defaults);

    useEffect(() => {
        if (!saved || !pageowner) {
            return;
        }
        const url = new URL(window.location.href);
        if (selected) {
            url.searchParams.set(SAVED_FILTER_PARAM, String(selected.id));
        } else {
            url.searchParams.delete(SAVED_FILTER_PARAM);
        }
        if (url.href !== window.location.href) {
            window.history.replaceState(window.history.state, '', url.href);
        }
    }, [saved, selected, pageowner]);

    const savedFilterAction = useCallback(async(path: string, body: Record<string, unknown>): Promise<SavedFiltersAnswer> => {
        const data = await post<SavedFiltersAnswer>(path, {reportid, constraints, ...body});
        setSaved(data);
        return data;
    }, [reportid, constraints]);

    const refreshRow = useCallback(async(row: Row): Promise<void> => {
        try {
            const data = await post<RefreshAnswer>('report/refresh', {
                reportid, constraints, state: routeState(state), keys: [row.key],
            });
            showNotifications(data.notifications);
            if (data.missing.includes(row.key) || data.rows.length === 0) {
                setReload((value) => value + 1);
                return;
            }
            const fresh = data.rows[0];
            setAnswer((previous) => previous && {
                ...previous, rows: previous.rows.map((item) => (item.key === fresh.key ? fresh : item)),
            });
        } catch {
            setReload((value) => value + 1);
        }
    }, [reportid, constraints, state, routeState]);

    const onAction = useCallback((row: Row, action: RowAction, trigger: HTMLElement): void => {
        const submitted = (event: Event): void => {
            const result = ((event as CustomEvent<{data: unknown}>).detail?.data ?? {}) as ActionResult;
            if (result.changed === 'rows') {
                refreshRow(row).catch(() => undefined);
            } else if (result.changed === 'reload') {
                window.location.reload();
            } else {
                setReload((value) => value + 1);
            }
        };
        trigger.addEventListener('muform:dialog-submitted', submitted, {once: true});
        const pending = new Pending('tool_mureport/report:dialog');
        import('@moodle/lms/tool_mulib/muform/dialog')
            .then(({open}) => {
                const closed = open({
                    url: action.url,
                    title: action.title,
                    size: (action.dialog ?? 'lg') as 'sm' | 'lg' | 'xl',
                    action: 'nothing',
                    trigger,
                });
                pending.resolve();
                return closed;
            })
            .then(() => trigger.removeEventListener('muform:dialog-submitted', submitted))
            .catch(() => {
                pending.resolve();
                trigger.removeEventListener('muform:dialog-submitted', submitted);
            });
    }, [refreshRow]);

    useEffect(() => {
        const element = viewRef.current;
        if (!element) {
            return undefined;
        }
        const changed = (event: Event): void => {
            const result = ((event as CustomEvent<ActionResult>).detail ?? {}) as ActionResult;
            const target = event.target instanceof Element ? event.target.closest<HTMLElement>('[data-key]') : null;
            const key = target?.dataset.key;
            const row = answer?.rows.find((item) => item.key === key);
            if (result.changed === 'rows' && row) {
                refreshRow(row).catch(() => undefined);
            } else if (result.changed === 'reload') {
                window.location.reload();
            } else {
                setReload((value) => value + 1);
            }
        };
        element.addEventListener(CHANGED_EVENT, changed);
        return () => element.removeEventListener(CHANGED_EVENT, changed);
    }, [answer, refreshRow]);


    const reloadStructure = useCallback((): void => {
        post<{structure: Structure}>('report/structure', {reportid, constraints})
            .then((data) => {
                setStructure(data.structure);
                setReload((value) => value + 1);
                return data;
            })
            .catch(() => setError(true));
    }, [reportid, constraints]);

    const tools = reportTools(structure, configuring, strings, () => setSqlOpen(true));
    const loadSql = useCallback(
        () => post<DebugSqlAnswer>('report/debugsql', {reportid, constraints, state: JSON.parse(query)}),
        [reportid, constraints, query],
    );

    const openPicker = useMemo(() => createPickerOpener(reportid, constraints, strings), [reportid, constraints, strings]);
    const loadOptions = useCallback(async(filter: FilterInfo, selected: string[]): Promise<Option[]> => {
        if (filter.type === 'picker') {
            return loadPickerLabels(reportid, constraints, filter, selected);
        }
        const data = await post<OptionsAnswer>('report/filteroptions', {reportid, constraints, filter: filter.id, selected});
        return data.options;
    }, [reportid, constraints]);

    const sorting = answer?.sorting ?? state.sorting ?? structure.sorting;
    const page = answer?.page ?? state.page;

    const changePageSize = (preference: number | null): void => {
        const size = preference !== null && structure.pagesizes.includes(preference) ? preference : structure.defaultpagesize;
        const first = page * (answer?.pagesize ?? pagesize);
        setPagesizepreference(preference);
        setPagesize(size);
        setState((previous) => ({...previous, page: Math.floor(first / size)}));
        post<PreferencesAnswer>('report/preferences', {reportid, constraints, pagesize: preference ?? 0})
            .then((data) => {
                setPagesizepreference(data.pagesizepreference);
                return data;
            })
            .catch(() => undefined);
    };

    const countText = answer ? fillString(strings.count, answer.count) : '\u00a0';
    const applySaved = (item: SavedFilter): void => setState((previous) => applySavedFilter(previous, item));
    const select = (id: number | null): void => setState((previous) => ({...previous, savedfilter: id}));
    const saveCurrent = async(name: string): Promise<void> => {
        const data = await savedFilterAction('report/savedfilters/save', {name, filters: state.filters});
        select(data.id ?? null);
    };
    const showReset = !isDefaultState(state, defaults);

    const exportRows = async(format: string): Promise<void> => {
        const pending = new Pending('tool_mureport/report/export');
        setExporting(true);
        setExportError(false);
        try {
            const response = await Fetch.performPost('tool_mureport', 'webui/report/export', {
                body: {reportid, constraints, state: requestState(state, pagesize), format},
            });
            const blob = await response.blob();
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = dispositionFilename(response.headers.get('Content-Disposition')) ?? `export.${format}`;
            document.body.append(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(link.href), 60000);
        } catch {
            setExportError(true);
        } finally {
            setExporting(false);
            pending.resolve();
        }
    };

    return (
        <PickerContext.Provider value={openPicker}>
        <div className="tool_mureport-view" ref={viewRef}>
            <ConfigureSlot configuring={configuring} reportid={reportid} strings={strings} onChanged={reloadStructure} />
            <Filters filters={structure.filters} visible={visibleFilters(structure, state)}
                values={state.filters} strings={strings} multisearch={structure.multisearch}
                multisearchText={state.multisearch} showReset={showReset}
                onMultisearch={(multisearch) => setState((previous) => ({...previous, multisearch, page: 0}))}
                onChange={(filter, value) => setState((previous) => setFilter(previous, filter, value))}
                onShow={(filter) => setState((previous) => showFilter(previous, filter.id))}
                onHide={(filter) => setState((previous) => hideFilter(previous, filter))}
                onReset={() => setState(defaults)} onAll={() => setPanel('filters')}
                loadOptions={loadOptions} />
            <div className="d-flex align-items-center gap-2 mb-2 tool_mureport-count" data-count={answer?.count}>
                <div className="tool_mureport-muted small" aria-live="polite">
                    {countText}
                </div>
                {bulk.action ? (
                    <BulkBar action={bulk.action} selected={bulk.selected} rows={answer?.rows}
                        max={structure.maxselected} strings={strings} onCancel={bulk.cancel}
                        onRun={(action, trigger) => openBulkDialog(action, bulk.selected, trigger, () => {
                            bulk.clear();
                            setReload((value) => value + 1);
                        })} />
                ) : (
                    <BulkMenu actions={structure.bulkactions} strings={strings} onPick={bulk.start} />
                )}
                {loading && <div className="spinner-border spinner-border-sm text-secondary" role="status">
                    <span className="visually-hidden">{strings.loading}</span></div>}
                <div className="ms-auto">
                    {saved && (
                        <SavedFilters selected={selected} expanded={panel === 'savedfilters'} strings={strings}
                            onOpen={() => setPanel(panel === 'savedfilters' ? null : 'savedfilters')} />
                    )}
                </div>
            </div>
            <div className="card tool_mureport-card">
                <RowsErrorAlert error={error} dberror={dberror} strings={strings} onSql={() => setSqlOpen(true)} />
                {exportError && <div className="alert alert-danger m-2" role="alert">{strings.exporterror}</div>}
                {answer && (
                    <div className={loading ? 'tool_mureport-loading' : ''}>
                        <Table columns={structure.columns} rows={answer.rows} rowtemplate={structure.rowtemplate} sorting={sorting}
                            strings={strings}
                            onSort={(column, sort, additive, direction) => setState((previous) => ({
                                ...previous,
                                sorting: toggleSort(
                                    previous.sorting ?? sorting, column.id, sort ?? column.defaultsort, additive, direction,
                                ),
                                page: 0,
                            }))}
                            onAction={onAction}
                            bulk={bulk.action ? {
                                selected: bulk.selected, max: structure.maxselected,
                                onToggle: bulk.toggle, onTogglePage: bulk.togglePage,
                            } : null} />
                    </div>
                )}
                {hasFooter(answer, tools) && answer && (
                    <Pager count={answer.count} page={page} pagesize={answer.pagesize} strings={strings}
                        onPage={(next) => setState((previous) => ({...previous, page: next}))}
                        onSettings={saved ? () => setPanel('preferences') : undefined}
                        exportFormats={structure.exportformats} exporting={exporting} onExport={exportRows}
                        tools={tools} performance={performanceText(answer, strings.performance)} />
                )}
            </div>
            {sqlOpen && <DebugSql load={loadSql} dberror={dberror} strings={strings} onClose={() => setSqlOpen(false)} />}
            {panel && saved && (
                <Panel tab={panel} count={countText} strings={strings}
                    onTab={setPanel} onClose={() => setPanel(null)}
                    tabs={[{
                        id: 'filters',
                        label: strings.filters,
                        content: (
                            <FiltersPanel filters={structure.filters} visible={visibleFilters(structure, state)}
                                values={state.filters} strings={strings} loadOptions={loadOptions}
                                onChange={(filter, value) => setState((previous) => setFilter(previous, filter, value))}
                                onShow={(filter) => setState((previous) => showFilter(previous, filter.id))}
                                onHide={(filter) => setState((previous) => hideFilter(previous, filter))} />
                        ),
                    }, {
                        id: 'savedfilters',
                        label: strings.savedfilters,
                        content: (
                            <SavedFiltersPanel savedfilters={saved.savedfilters} selected={selected} matching={matching}
                                presetMatching={presetMatching} onClose={() => setPanel(null)}
                                onApplyPreset={() => setState((previous) => applyPresetFilters(previous, defaults))}
                                cansave={saved.cansave}
                                filters={structure.filters} strings={strings} onApply={applySaved} onSave={saveCurrent}
                                onUpdate={(item) => savedFilterAction('report/savedfilters/save', {
                                    id: item.id, name: plainText(item.name), filters: state.filters,
                                }).then(() => select(item.id))}
                                onRename={async(item, name) => {
                                    await savedFilterAction('report/savedfilters/rename', {id: item.id, name});
                                }}
                                onDelete={(item) => savedFilterAction('report/savedfilters/delete', {id: item.id})
                                    .then(() => select(item.id === state.savedfilter ? null : state.savedfilter))} />
                        ),
                    }, {
                        id: 'preferences',
                        label: strings.preferences,
                        content: (
                            <Preferences pagesizes={structure.pagesizes} defaultpagesize={structure.defaultpagesize}
                                pagesize={pagesizepreference} strings={strings} onPageSize={changePageSize} />
                        ),
                    }]} />
            )}
        </div>
        </PickerContext.Provider>
    );
};

export default View;
