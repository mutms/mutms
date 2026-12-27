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
 * Columns of the configuration editor: one tab per column in report order, the selected tab shows its details.
 *
 * Tabs are moved by dragging or by the move buttons of the details, the last tab adds columns.
 *
 * @module     tool_mureport/configure/columns
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useEffect, useId, useRef, useState, type ReactNode} from 'react';
import {Html, plainText} from '../report/filters';
import {dropPosition, groupItems, searchItems, type ColumnEntry, type ConfigChange, type ConfigItem} from './model';
import type {EditorStrings} from './editor';

/** Columns props. */
export interface ColumnsProps {
    entries: ColumnEntry[];
    addable: ConfigItem[];
    strings: EditorStrings;
    onChange: ConfigChange;
}

/** Selected tab of the add picker. */
const ADD = '';

/**
 * Text input saved when it loses focus or on Enter.
 *
 * @param props
 * @param props.id
 * @param props.value
 * @param props.title tooltip
 * @param props.onSave
 * @returns element
 */
export const TitleInput = ({id, value, title, placeholder, onSave}: {
    id: string; value: string | null; title?: string; placeholder?: string; onSave: (value: string) => void;
}): ReactNode => {
    const [draft, setDraft] = useState(value ?? '');
    useEffect(() => setDraft(value ?? ''), [value]);
    const save = (): void => {
        if (draft.trim() !== (value ?? '')) {
            onSave(draft);
        }
    };
    return (
        <input type="text" id={id} className="form-control form-control-sm" value={draft} maxLength={255} title={title}
            placeholder={placeholder}
            onChange={(event) => setDraft(event.target.value)} onBlur={save}
            onKeyDown={(event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    save();
                }
            }} />
    );
};

/**
 * Title shown for column or filter, custom title template applied to the original title.
 *
 * @param title original title, HTML
 * @param customtitle custom title template, plain text
 * @returns element
 */
export const shownTitle = (title: string, customtitle: string | null): ReactNode => (
    customtitle ? customtitle.replace('{$a->title}', plainText(title)) : <Html html={title} />
);

/**
 * Picker of columns that may be added.
 *
 * @param props
 * @param props.addable
 * @param props.strings
 * @param props.onAdd
 * @returns element
 */
const AddPicker = ({addable, strings, onAdd}: {addable: ConfigItem[]; strings: EditorStrings; onAdd: (selector: string) => void},
): ReactNode => {
    const [query, setQuery] = useState('');
    const groups = groupItems(searchItems(addable, query, plainText));
    return (
        <div className="tool_mureport-configure-add">
            <input type="search" className="form-control form-control-sm mb-2" autoFocus value={query}
                placeholder={strings.filtersearch} aria-label={strings.filtersearch}
                onChange={(event) => setQuery(event.target.value)} />
            {groups.length === 0 && <p className="tool_mureport-muted mb-0">{strings.noresults}</p>}
            {groups.map(([group, items]) => (
                <div key={group} role="group" aria-label={plainText(group)} className="mb-2">
                    {group !== '' && <div className="small fw-semibold tool_mureport-muted mb-1"><Html html={group} /></div>}
                    <div className="d-flex flex-wrap gap-1">
                        {items.map((item) => (
                            <button type="button" key={item.selector} className="btn btn-sm btn-outline-secondary"
                                data-selector={item.selector} title={item.selector}
                                onClick={() => onAdd(item.selector)}><Html html={item.title} /></button>
                        ))}
                    </div>
                </div>
            ))}
        </div>
    );
};

/**
 * Details of one column.
 *
 * @param props
 * @param props.entry
 * @param props.index
 * @param props.count
 * @param props.strings
 * @param props.onChange
 * @returns element
 */
const Details = ({entry, index, count, strings, onChange}: {
    entry: ColumnEntry; index: number; count: number; strings: EditorStrings; onChange: ConfigChange;
}): ReactNode => {
    const id = useId();
    const update = (values: Record<string, unknown>): void => {
        onChange('configure/entry', {type: 'column', selector: entry.selector, values}).catch(() => undefined);
    };
    const move = (position: number): void => {
        onChange('configure/move', {selector: entry.selector, position}).catch(() => undefined);
    };
    return (
        <div className="tool_mureport-configure-details" data-selector={entry.selector}>
            {entry.unknown && <div className="alert alert-warning py-2">{strings.unknownitem}</div>}
            <div className="row g-3">
                <div className="col-md-4">
                    <dl className="row mb-2 small">
                        {entry.group !== null && (<>
                            <dt className="col-4">{strings.report_entity}</dt>
                            <dd className="col-8 mb-1"><Html html={entry.group} /></dd>
                        </>)}
                        <dt className="col-4">{strings.report_selector}</dt>
                        <dd className="col-8 mb-1"><code>{entry.selector}</code></dd>
                    </dl>
                    <div className="d-flex flex-wrap gap-2">
                        <button type="button" className="btn btn-sm btn-secondary" disabled={index === 0}
                            onClick={() => move(index - 1)}>{strings.moveleft}</button>
                        <button type="button" className="btn btn-sm btn-secondary" disabled={index === count - 1}
                            onClick={() => move(index + 1)}>{strings.moveright}</button>
                        <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => {
                            onChange('configure/remove', {type: 'column', selector: entry.selector}).catch(() => undefined);
                        }}>{strings.remove}</button>
                    </div>
                </div>
                <div className="col-md-4">
                    {!entry.unknown && (<>
                        <label className="form-label mb-1" htmlFor={`${id}title`}>{strings.report_customtitle}</label>
                        <TitleInput id={`${id}title`} value={entry.customtitle} title={strings.report_customtitle_help}
                            onSave={(title) => update({title})} />
                        <div className="form-text">{strings.customtitlehint}</div>
                    </>)}
                    {entry.formatters.length > 0 && (<>
                        <label className="form-label mb-1 mt-3" htmlFor={`${id}formatter`}>{strings.report_formatter}</label>
                        <select className="form-select form-select-sm" id={`${id}formatter`} value={entry.formatter ?? ''}
                            onChange={(event) => update({formatter: event.target.value === '' ? null : event.target.value})}>
                            <option value="">{strings.report_settingdefault.replace('{$a}', plainText(
                                entry.formatters.find((formatter) => formatter.id === entry.defaultformatter)?.title ?? ''
                            ))}</option>
                            {entry.formatters.map((formatter) => (
                                <option key={formatter.id} value={formatter.id}>{plainText(formatter.title)}</option>
                            ))}
                        </select>
                    </>)}
                    {entry.formatoptions.map((option) => (
                        <div key={option.name}>
                            <label className="form-label mb-1 mt-3" htmlFor={`${id}format${option.name}`}>
                                {plainText(option.title)}
                            </label>
                            <select className="form-select form-select-sm" id={`${id}format${option.name}`}
                                value={option.value ?? ''}
                                data-format={option.name} onChange={(event) => {
                                    const format: Record<string, string> = {};
                                    entry.formatoptions.forEach((other) => {
                                        if (other.name !== option.name && other.value !== null) {
                                            format[other.name] = other.value;
                                        }
                                    });
                                    if (event.target.value !== '') {
                                        format[option.name] = event.target.value;
                                    }
                                    update({format: Object.keys(format).length ? format : null});
                                }}>
                                <option value="">{strings.report_settingdefault.replace('{$a}', plainText(
                                    option.choices.find((choice) => choice.value === option.default)?.label ?? ''
                                ))}</option>
                                {option.choices.map((choice) => (
                                    <option key={choice.value} value={choice.value}>{plainText(choice.label)}</option>
                                ))}
                            </select>
                        </div>
                    ))}
                </div>
                <div className="col-md-4">
                    {Object.entries(entry.flags).map(([flag, value]) => (
                        <div className="form-check form-switch" key={flag}>
                            <input type="checkbox" role="switch" className="form-check-input" id={`${id}${flag}`}
                                checked={value} data-flag={flag} onChange={(event) => update({[flag]: event.target.checked})} />
                            <label className="form-check-label" htmlFor={`${id}${flag}`}>{flagTitle(flag, strings)}</label>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
};

/**
 * Title of flag.
 *
 * @param flag
 * @param strings
 * @returns title
 */
export const flagTitle = (flag: string, strings: EditorStrings): string => {
    switch (flag) {
        case 'checkcolumn':
            return strings.report_checkcolumn;
        case 'checkcell':
            return strings.report_checkcell;
        case 'checkfilter':
            return strings.report_checkfilter;
        case 'showtitle':
            return strings.report_showtitle;
        case 'multisearch':
            return strings.report_multisearch;
    }
    return flag;
};

/**
 * Column tabs with details of the selected column.
 *
 * @param props
 * @returns element
 */
const Columns = ({entries, addable, strings, onChange}: ColumnsProps): ReactNode => {
    const [selected, setSelected] = useState<string>(entries[0]?.selector ?? ADD);
    const dragged = useRef<string | null>(null);
    const [target, setTarget] = useState<{selector: string; after: boolean} | null>(null);
    const stopDrag = (): void => {
        dragged.current = null;
        setTarget(null);
    };
    const tabs = useRef<HTMLDivElement>(null);
    const id = useId();
    const selectors = entries.map((entry) => entry.selector);
    const current = entries.find((entry) => entry.selector === selected) ?? (selected === ADD ? null : entries[0] ?? null);
    const active = current ? current.selector : ADD;

    useEffect(() => {
        tabs.current?.querySelector('[aria-selected="true"]')?.scrollIntoView?.({block: 'nearest', inline: 'nearest'});
    }, [active]);

    const tabId = (selector: string): string => `${id}tab${selectors.indexOf(selector)}`;

    return (
        <div className="tool_mureport-configure-columns">
            <div ref={tabs} className="nav nav-tabs flex-nowrap tool_mureport-configure-tabs" role="tablist"
                onDragLeave={(event) => {
                    if (!event.currentTarget.contains(event.relatedTarget as Node | null)) {
                        setTarget(null);
                    }
                }}>
                {entries.map((entry) => {
                    const checkoff = entry.flags.checkcolumn === false || entry.flags.checkcell === false;
                    let drop = '';
                    if (target?.selector === entry.selector) {
                        drop = target.after ? ' tool_mureport-configure-dropafter' : ' tool_mureport-configure-dropbefore';
                    }
                    return (
                        <button type="button" role="tab" key={entry.selector} id={tabId(entry.selector)}
                            className={`nav-link text-nowrap${entry.selector === active ? ' active' : ''}${drop}`}
                            aria-selected={entry.selector === active} aria-controls={`${id}panel`}
                            data-selector={entry.selector} title={entry.selector} draggable
                            onClick={() => setSelected(entry.selector)}
                            onDragStart={(event) => {
                                dragged.current = entry.selector;
                                event.dataTransfer.effectAllowed = 'move';
                                event.dataTransfer.setData('text/plain', entry.selector);
                            }}
                            onDragOver={(event) => {
                                if (dragged.current === null) {
                                    return;
                                }
                                event.preventDefault();
                                const rect = event.currentTarget.getBoundingClientRect();
                                const after = event.clientX > rect.left + rect.width / 2;
                                if (target?.selector !== entry.selector || target.after !== after) {
                                    setTarget({selector: entry.selector, after});
                                }
                            }}
                            onDrop={(event) => {
                                event.preventDefault();
                                const source = dragged.current;
                                const after = target?.selector === entry.selector && target.after;
                                stopDrag();
                                const position = source === null ? null : dropPosition(selectors, source, entry.selector, after);
                                if (source !== null && position !== null) {
                                    setSelected(source);
                                    onChange('configure/move', {selector: source, position}).catch(() => undefined);
                                }
                            }}
                            onDragEnd={stopDrag}>
                            {entry.unknown && <i className="icon fa fa-triangle-exclamation text-danger me-1"
                                title={strings.unknownitem} aria-label={strings.unknownitem}></i>}
                            {checkoff && <i className="icon fa fa-shield-halved text-warning me-1"
                                title={strings.checkoff} aria-label={strings.checkoff}></i>}
                            {shownTitle(entry.title, entry.customtitle)}
                        </button>
                    );
                })}
                {addable.length > 0 && (
                    <button type="button" role="tab" id={`${id}tabadd`} aria-label={strings.report_addcolumn}
                        title={strings.report_addcolumn} aria-selected={active === ADD} aria-controls={`${id}panel`}
                        className={`nav-link tool_mureport-configure-addtab${active === ADD ? ' active' : ''}`}
                        onClick={() => setSelected(ADD)}>+</button>
                )}
            </div>
            <div className="border border-top-0 rounded-bottom p-3" role="tabpanel" id={`${id}panel`}
                aria-labelledby={current ? tabId(current.selector) : `${id}tabadd`}>
                {current ? (
                    <Details key={current.selector} entry={current} index={selectors.indexOf(current.selector)}
                        count={entries.length} strings={strings} onChange={onChange} />
                ) : (
                    <AddPicker addable={addable} strings={strings} onAdd={(selector) => {
                        setSelected(selector);
                        onChange('configure/add', {type: 'column', selector}).catch(() => undefined);
                    }} />
                )}
            </div>
        </div>
    );
};

export default Columns;
