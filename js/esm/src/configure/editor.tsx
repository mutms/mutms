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
 * Configuration editor of system reports: columns, filters and settings for all users.
 *
 * Used in a card above the report, where every change reloads the report and only one section is open at a time
 * so that the report stays visible, and on the configuration page with all sections expanded.
 * Every change is saved at once with the revision it is based on.
 *
 * @module     tool_mureport/configure/editor
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useCallback, useEffect, useId, useRef, useState, type ReactNode} from 'react';
import Fetch from '@moodle/lms/core/fetch';
import Pending from '@moodle/lms/core/pending';
import type {FilterInfo} from '../state';
import type {FilterStrings} from '../report/filters';
import Columns, {TitleInput} from './columns';
import Filters from './filters';
import type {ConfigChange, Configuration} from './model';

/** Localised texts of the editor. */
export interface EditorStrings extends FilterStrings {
    configure: string;
    configureall: string;
    customtitlehint: string;
    checkoff: string;
    close: string;
    default: string;
    error: string;
    moveleft: string;
    moveright: string;
    reloadreport: string;
    remove: string;
    settings: string;
    unknownitem: string;
    report_addcolumn: string;
    report_checkcell: string;
    report_checkcolumn: string;
    report_checkfilter: string;
    report_columns: string;
    report_customtitle: string;
    report_customtitle_help: string;
    report_defaultsused: string;
    report_entity: string;
    report_filters: string;
    report_offered: string;
    report_onlyoffered: string;
    report_multisearch: string;
    report_preset: string;
    report_presetvalue: string;
    report_resetcolumn: string;
    report_resetfilter: string;
    report_resetsetting: string;
    report_selector: string;
    report_setting_export: string;
    report_setting_multisearch: string;
    report_setting_multisearchlabel: string;
    report_settingdefault: string;
    report_formatter: string;
    report_settings: string;
    report_showtitle: string;
}

/** Editor props. */
export interface EditorProps {
    reportid: number;
    strings: EditorStrings;
    /** Called after every saved change. */
    onChanged?: () => void;
    /** Close button in the heading, the heading is shown only with it. */
    onClose?: () => void;
}

/**
 * Post JSON to a configure route.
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
 * Collapsible section with reset button.
 *
 * @param props
 * @param props.title
 * @param props.configured
 * @param props.reset
 * @param props.strings
 * @param props.open
 * @param props.onToggle
 * @param props.onReset
 * @returns element
 */
const Section = ({title, configured, reset, strings, open, onToggle, onReset, children}: {
    title: string;
    configured: boolean;
    reset: string;
    strings: EditorStrings;
    open: boolean;
    onToggle: () => void;
    onReset: (trigger: HTMLElement) => void;
    children: ReactNode;
}): ReactNode => {
    const id = useId();
    return (
        <section className="mb-3 tool_mureport-configure-section">
            <div className="d-flex flex-wrap align-items-center gap-2 mb-2">
                <h4 className="h5 mb-0">
                    <button type="button" className="btn btn-link p-0 text-reset text-decoration-none fs-5"
                        aria-expanded={open} aria-controls={`${id}content`} onClick={onToggle}>
                        <i className={`icon fa fa-fw ${open ? 'fa-chevron-down' : 'fa-chevron-right'}`} aria-hidden="true"></i>
                        {title}
                    </button>
                </h4>
                <button type="button" className="btn btn-sm btn-link ms-auto" disabled={!configured}
                    onClick={(event) => onReset(event.currentTarget)}>{reset}</button>
            </div>
            <div id={`${id}content`} hidden={!open}>
                {!configured && <p className="tool_mureport-muted small mb-2">{strings.report_defaultsused}</p>}
                {children}
            </div>
        </section>
    );
};

/**
 * Select of a boolean setting with default from code.
 *
 * @param props
 * @param props.id
 * @param props.name
 * @param props.label
 * @param props.value
 * @param props.defaultValue
 * @param props.strings
 * @param props.onChange
 * @returns element
 */
const BoolSetting = ({id, name, label, value, defaultValue, strings, onChange}: {
    id: string;
    name: string;
    label: string;
    value: boolean | null;
    defaultValue: boolean;
    strings: EditorStrings;
    onChange: ConfigChange;
}): ReactNode => {
    const values: Record<string, string> = {'true': '1', 'false': '0'};
    return (
        <>
            <label htmlFor={id}>{label}</label>
            <select id={id} className="form-select form-select-sm w-auto" value={values[String(value)] ?? ''}
                onChange={(event) => {
                    const changed = event.target.value === '' ? null : event.target.value === '1';
                    onChange('configure/setting', {name, value: changed}).catch(() => undefined);
                }}>
                <option value="">{strings.report_settingdefault.replace('{$a}', defaultValue ? strings.yes : strings.no)}</option>
                <option value="1">{strings.yes}</option>
                <option value="0">{strings.no}</option>
            </select>
        </>
    );
};

/**
 * Report settings.
 *
 * @param props
 * @param props.settings
 * @param props.strings
 * @param props.onChange
 * @returns element
 */
const Settings = ({settings, strings, onChange}: {
    settings: Configuration['settings'];
    strings: EditorStrings;
    onChange: ConfigChange;
}): ReactNode => {
    const id = useId();
    return (
        <div className="tool_mureport-configure-settings">
            <BoolSetting id={`${id}export`} name="export" label={strings.report_setting_export} value={settings.export}
                defaultValue={settings.exportdefault} strings={strings} onChange={onChange} />
            <BoolSetting id={`${id}multisearch`} name="multisearch" label={strings.report_setting_multisearch}
                value={settings.multisearch} defaultValue={true} strings={strings} onChange={onChange} />
            <label htmlFor={`${id}multisearchlabel`}>{strings.report_setting_multisearchlabel}</label>
            <div>
                <TitleInput id={`${id}multisearchlabel`} value={settings.multisearchlabel}
                    placeholder={settings.multisearchlabeldefault} onSave={(text) => {
                        onChange('configure/setting', {name: 'multisearchlabel', text}).catch(() => undefined);
                    }} />
            </div>
        </div>
    );
};

/**
 * Configuration editor.
 *
 * @param props
 * @returns element
 */
const Editor = ({reportid, strings, onChanged, onClose}: EditorProps): ReactNode => {
    const [config, setConfig] = useState<Configuration | null>(null);
    const [error, setError] = useState<string | null>(null);
    const revision = useRef(0);
    const queue = useRef<Promise<void>>(Promise.resolve());
    const [reload, setReload] = useState(true);
    const [sections, setSections] = useState<string[]>(onChanged ? ['column'] : ['column', 'filter', 'setting']);
    const sectionProps = (name: string): {open: boolean; onToggle: () => void} => ({
        open: sections.includes(name),
        onToggle: () => setSections((previous) => {
            if (previous.includes(name)) {
                return previous.filter((item) => item !== name);
            }
            return onChanged ? [name] : [...previous, name];
        }),
    });
    const changed = useRef<(() => void) | undefined>(undefined);
    changed.current = reload ? onChanged : undefined;

    const toggleReload = (value: boolean): void => {
        setReload(value);
        if (value) {
            onChanged?.();
        }
    };

    const apply = useCallback((data: Configuration): void => {
        revision.current = data.revision;
        setConfig(data);
        setError(data.error ?? null);
    }, []);

    const load = useCallback(async(): Promise<void> => {
        try {
            apply(await post<Configuration>('configure/load', {reportid}));
        } catch {
            setError(strings.error);
        }
    }, [reportid, strings.error, apply]);

    useEffect(() => {
        load().catch(() => undefined);
    }, [load]);

    const change = useCallback((path: string, body: Record<string, unknown>): Promise<void> => {
        const run = async(): Promise<void> => {
            try {
                const data = await post<Configuration>(path, {reportid, revision: revision.current, ...body});
                apply(data);
                if (!data.error) {
                    changed.current?.();
                }
            } catch {
                setError(strings.error);
                await load();
            }
        };
        queue.current = queue.current.then(run, run);
        return queue.current;
    }, [reportid, strings.error, apply, load]);

    const loadFilter = useCallback(async(selector: string): Promise<FilterInfo | null> => {
        const data = await post<{filter: FilterInfo | null}>('configure/filter', {reportid, selector});
        return data.filter;
    }, [reportid]);

    const reset = (type: string, title: string, trigger: HTMLElement): void => {
        if (!config) {
            return;
        }
        const submitted = (): void => {
            load().then(() => changed.current?.()).catch(() => undefined);
        };
        trigger.addEventListener('muform:dialog-submitted', submitted, {once: true});
        const url = new URL(config.reseturl);
        url.searchParams.set('type', type);
        const pending = new Pending('tool_mureport/configure:dialog');
        import('@moodle/lms/tool_mulib/muform/dialog')
            .then(({open}) => {
                const closed = open({url: url.toString(), title, size: 'sm', action: 'nothing', trigger});
                pending.resolve();
                return closed;
            })
            .then(() => trigger.removeEventListener('muform:dialog-submitted', submitted))
            .catch(() => {
                pending.resolve();
                trigger.removeEventListener('muform:dialog-submitted', submitted);
            });
    };

    const uid = useId();

    return (
        <div className="card mb-3 tool_mureport-configure-card">
            {onClose && (
                <div className="card-header d-flex align-items-center tool_mureport-configure-header">
                    <h3 className="h5 mb-0"><i className="icon fa fa-gear fa-fw" aria-hidden="true"></i>{strings.configureall}</h3>
                    {onChanged && (
                        <div className="form-check form-switch mb-0 ms-auto me-3">
                            <input type="checkbox" role="switch" className="form-check-input" id={`${uid}reload`}
                                checked={reload} onChange={(event) => toggleReload(event.target.checked)} />
                            <label className="form-check-label" htmlFor={`${uid}reload`}>{strings.reloadreport}</label>
                        </div>
                    )}
                    <button type="button" className={`btn-close${onChanged ? '' : ' ms-auto'}`} aria-label={strings.close}
                        title={strings.close} onClick={onClose}></button>
                </div>
            )}
            <div className="card-body">
                {error && <div className="alert alert-danger" role="alert">{error}</div>}
                {!config && !error && <div className="text-muted">{strings.loading}</div>}
                {config && (
                    <>
                        <Section title={strings.report_settings} configured={config.settings.configured}
                            {...sectionProps('setting')}
                            reset={strings.report_resetsetting} strings={strings}
                            onReset={(trigger) => reset('setting', strings.report_resetsetting, trigger)}>
                            <Settings settings={config.settings} strings={strings} onChange={change} />
                        </Section>
                        <Section title={strings.report_columns} configured={config.columns.configured} {...sectionProps('column')}
                            reset={strings.report_resetcolumn} strings={strings}
                            onReset={(trigger) => reset('column', strings.report_resetcolumn, trigger)}>
                            <Columns entries={config.columns.entries} addable={config.columns.addable} strings={strings}
                                onChange={change} />
                        </Section>
                        <Section title={strings.report_filters} configured={config.filters.configured} {...sectionProps('filter')}
                            reset={strings.report_resetfilter} strings={strings}
                            onReset={(trigger) => reset('filter', strings.report_resetfilter, trigger)}>
                            <Filters items={config.filters.items} strings={strings} onChange={change}
                                loadFilter={loadFilter} />
                        </Section>
                    </>
                )}
            </div>
        </div>
    );
};

export default Editor;
