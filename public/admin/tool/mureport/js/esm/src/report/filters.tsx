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
 * Filter row of reports: multi-search box, chips of active filters and "+ Filter" menu.
 *
 * A chip opens a small editor of its value under the chip. Short option lists are radios or checkboxes,
 * long lists get a search field. Labels and titles from the server are HTML, typed values are plain text.
 *
 * @module     tool_mureport/report/filters
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {createContext, createRef, useCallback, useContext, useEffect, useId, useRef, useState, type ReactNode, type RefObject}
    from 'react';
import {flushSync} from 'react-dom';
import Pending from '@moodle/lms/core/pending';
import {formatComponents, formatDate, normaliseText, todayIn, type Components} from '@moodle/lms/tool_mulib/date/api';
import DateTimeInput from '@moodle/lms/tool_mulib/date/input';
import {
    actionStart, fillString, hasOptions, isFilterActive, type DateAction, type FilterInfo, type FilterValue, type Option,
} from '../state';
import Menu from './menu';

/** Localised texts used by filters. */
export interface FilterStrings {
    filteradd: string;
    filtersall: string;
    filterany: string;
    filterfrom: string;
    filterafter: string;
    filterbefore: string;
    datetoday: string;
    dateafter: string;
    datebefore: string;
    datethisweek: string;
    datethismonth: string;
    datethisyear: string;
    filterremove: string;
    filtersearch: string;
    filterto: string;
    loading: string;
    multisearchused: string;
    noresults: string;
    optionsearch: string;
    pickerselect: string;
    reset: string;
    searchclear: string;
    yes: string;
    no: string;
}

/** Filter row props. */
export interface FiltersProps {
    /** All report filters. */
    filters: FilterInfo[];
    /** Filters shown as pills, in display order. */
    visible: FilterInfo[];
    values: Record<string, FilterValue>;
    strings: FilterStrings;
    /** Label of the multi-search box, null means no multi-search box. */
    multisearch: string | null;
    multisearchText: string;
    showReset: boolean;
    onMultisearch: (text: string) => void;
    onChange: (filter: FilterInfo, value: FilterValue | null) => void;
    onShow: (filter: FilterInfo) => void;
    onHide: (filter: FilterInfo) => void;
    onReset: () => void;
    /** Open the Filters tab of the quarter panel. */
    onAll: () => void;
    loadOptions: (filter: FilterInfo, selected: string[]) => Promise<Option[]>;
}

/**
 * Icon of filters used in multi-search.
 *
 * @param props
 * @param props.title
 * @returns element
 */
export const MultisearchIcon = ({title}: {title: string}): ReactNode => (
    <i className="icon fa fa-magnifying-glass fa-fw ms-1 tool_mureport-muted tool_mureport-multisearchicon" role="img"
        title={title} aria-label={title}></i>
);

/** Number of options shown without search field. */
const SHORT_LIST = 10;

/** Radios with up to this many options (without "Any") and short labels are shown in one line. */
const INLINE_OPTIONS = 3;

/** Maximum label length of radios shown in one line. */
const INLINE_LABEL = 12;

/** Delay of requests while typing. */
const TYPING_DELAY = 300;

/** Delayed change after typing. */
interface TypingTimer {
    start: (callback: () => void) => void;
    cancel: () => void;
    active: () => boolean;
}

/**
 * Timer of changes applied after typing, registered as pending JS until the change is rendered
 * and its request started, so that Behat waits for it.
 *
 * @returns timer
 */
const useTypingTimer = (): TypingTimer => {
    const current = useRef<{timeout: ReturnType<typeof setTimeout>; pending: Pending} | null>(null);
    const [timer] = useState<TypingTimer>(() => {
        const cancel = (): void => {
            if (current.current) {
                clearTimeout(current.current.timeout);
                current.current.pending.resolve();
                current.current = null;
            }
        };
        return {
            start: (callback) => {
                cancel();
                const pending = new Pending('tool_mureport/typing');
                const timeout = setTimeout(() => {
                    current.current = null;
                    flushSync(callback);
                    pending.resolve();
                }, TYPING_DELAY);
                current.current = {timeout, pending};
            },
            cancel,
            active: () => current.current !== null,
        };
    });
    useEffect(() => timer.cancel, [timer]);
    return timer;
};

/**
 * HTML from the server.
 *
 * @param props
 * @param props.html
 * @returns element
 */
export const Html = ({html}: {html: string}): ReactNode => <span dangerouslySetInnerHTML={{__html: html}} />;

/**
 * Plain text of HTML.
 *
 * @param html
 * @returns text
 */
export const plainText = (html: string | null | undefined): string => {
    const div = document.createElement('div');
    div.innerHTML = html ?? '';
    return div.textContent ?? '';
};

/**
 * Selected values of a filter value.
 *
 * @param value
 * @returns values
 */
export const selectedValues = (value: FilterValue | undefined): string[] => {
    if (!value) {
        return [];
    }
    if (Array.isArray(value.values)) {
        return value.values;
    }
    return value.value !== undefined ? [String(value.value)] : [];
};

/**
 * Summary of date filter value, open ended values say after or before.
 *
 * @param filter
 * @param value
 * @param strings
 * @returns summary
 */
const dateSummary = (filter: FilterInfo, value: FilterValue, strings: FilterStrings): string => {
    const settings = filter.datetime;
    const date = (timestamp: number | undefined): string => (timestamp === undefined || !settings
        ? '' : formatDate(timestamp, settings.timezone, settings.lang, settings.dateformat));
    if (value.to === undefined) {
        return fillString(strings.dateafter, date(value.from));
    }
    if (value.from === undefined) {
        return fillString(strings.datebefore, date(value.to));
    }
    return `${date(value.from)} – ${date(value.to)}`;
};

/**
 * Summary of filter value shown in the chip.
 *
 * @param filter
 * @param value
 * @param options known options
 * @param strings
 * @returns summary
 */
export const summary = (filter: FilterInfo, value: FilterValue, options: Option[] | null, strings: FilterStrings): ReactNode => {
    const label = (option: string): ReactNode => {
        const found = options?.find((item) => item.value === option);
        return found ? <Html html={found.label} /> : option;
    };
    const number = (item: number | undefined): string => (
        item === undefined ? '' : item.toLocaleString(document.documentElement.lang || undefined)
    );
    switch (filter.type) {
        case 'text':
        case 'email':
            return `"${String(value.value ?? '')}"`;
        case 'number':
            if (value.from !== undefined && value.from === value.to) {
                return `= ${number(value.from)}`;
            }
            if (value.to === undefined) {
                return `≥ ${number(value.from)}`;
            }
            if (value.from === undefined) {
                return `≤ ${number(value.to)}`;
            }
            return `${number(value.from)} – ${number(value.to)}`;
        case 'boolean':
            return value.value === 1 ? strings.yes : strings.no;
        case 'date':
            return dateSummary(filter, value, strings);
        case 'select':
            return label(String(value.value ?? ''));
        case 'checkboxes':
        case 'picker': {
            const values = value.values ?? [];
            return <>{label(values[0] ?? '')}{values.length > 1 ? `, +${values.length - 1}` : ''}</>;
        }
    }
    return null;
};

/** Icons of filter types. */
const ICONS: Record<string, string> = {
    text: 'fa-font',
    email: 'fa-at',
    number: 'fa-hashtag',
    select: 'fa-list',
    checkboxes: 'fa-list-check',
    picker: 'fa-tags',
    'boolean': 'fa-toggle-on',
    date: 'fa-calendar',
};

/**
 * Opens the picker panel of a picker filter, resolves picked values with their labels, nothing when cancelled.
 */
export type PickerOpener = (filter: FilterInfo, selected: string[]) => Promise<Option[]>;

/** Picker panels are available only where the report address is known. */
export const PickerContext = createContext<PickerOpener | null>(null);

/**
 * Options with labels of more values.
 *
 * @param previous
 * @param added
 * @returns options
 */
export const mergeOptions = (previous: Option[] | undefined, added: Option[]): Option[] => {
    const result = [...(previous ?? [])];
    for (const option of added) {
        if (!result.some((item) => item.value === option.value)) {
            result.push(option);
        }
    }
    return result;
};

/**
 * Load labels of picker filter values that are not known yet, for example from saved filters or presets.
 *
 * @param filters shown filters
 * @param values
 * @param options known options of filters
 * @param setOptions
 * @param loadOptions
 */
export const usePickerLabels = (
    filters: FilterInfo[],
    values: Record<string, FilterValue>,
    options: Record<string, Option[]>,
    setOptions: (update: (previous: Record<string, Option[]>) => Record<string, Option[]>) => void,
    loadOptions: (filter: FilterInfo, selected: string[]) => Promise<Option[]>,
): void => {
    const requested = useRef(new Set<string>());
    const missing: [FilterInfo, string[]][] = [];
    for (const filter of filters) {
        if (filter.type !== 'picker') {
            continue;
        }
        const unknown = selectedValues(values[filter.id]).filter((value) => !requested.current.has(`${filter.id} ${value}`)
            && !options[filter.id]?.some((option) => option.value === value));
        if (unknown.length) {
            missing.push([filter, unknown]);
        }
    }
    const key = missing.map(([filter, unknown]) => `${filter.id}=${unknown.join(',')}`).join(';');
    useEffect(() => {
        for (const [filter, unknown] of missing) {
            unknown.forEach((value) => requested.current.add(`${filter.id} ${value}`));
            loadOptions(filter, unknown)
                .then((loaded) => setOptions((previous) => ({...previous, [filter.id]: mergeOptions(previous[filter.id], loaded)})))
                .catch(() => undefined);
        }
    }, [key]);
};

/**
 * Number input accepting typed numbers with decimal point or comma.
 *
 * @param props
 * @param props.id
 * @param props.value
 * @param props.decimal decimal values allowed
 * @param props.autoFocus
 * @param props.onChange receives undefined for empty text
 * @returns element
 */
const NumberInput = (
    props: {
        id: string; value: number | undefined; decimal: boolean; autoFocus?: boolean;
        onChange: (value: number | undefined) => void;
    }
): ReactNode => {
    const [text, setText] = useState(props.value === undefined ? '' : String(props.value));
    const parse = (input: string): number | undefined | null => {
        const trimmed = input.trim().replace(',', '.');
        if (trimmed === '') {
            return undefined;
        }
        if (!(props.decimal ? /^-?\d+(\.\d+)?$/ : /^-?\d+$/).test(trimmed)) {
            return null;
        }
        return Number(trimmed);
    };
    useEffect(() => {
        if (parse(text) !== props.value) {
            setText(props.value === undefined ? '' : String(props.value));
        }
    }, [props.value]);
    const invalid = parse(text) === null;
    return (
        <input type="text" inputMode={props.decimal ? 'decimal' : 'numeric'} id={props.id} autoFocus={props.autoFocus}
            className={`form-control form-control-sm${invalid ? ' is-invalid' : ''}`} aria-invalid={invalid || undefined}
            value={text} onChange={(event) => {
                setText(event.target.value);
                const parsed = parse(event.target.value);
                if (parsed !== null) {
                    props.onChange(parsed);
                }
            }} />
    );
};

/**
 * Picked values of a picker filter with the button opening the picker panel.
 *
 * @param props
 * @param props.filter
 * @param props.options labels of known values
 * @param props.selected
 * @param props.strings
 * @param props.onOptions labels of picked values
 * @param props.onChange
 * @returns element
 */
const PickerInput = (props: {
    filter: FilterInfo; options: Option[] | null; selected: string[]; strings: FilterStrings;
    onOptions?: (options: Option[]) => void; onChange: (values: string[]) => void;
}): ReactNode => {
    const {filter, options, selected, strings} = props;
    const opener = useContext(PickerContext);
    const label = (value: string): ReactNode => {
        const found = options?.find((option) => option.value === value);
        return found ? <Html html={found.label} /> : value;
    };
    return (
        <div className="tool_mureport-picker">
            {selected.length > 0 && (
                <ul className="list-unstyled mb-2">
                    {selected.map((value) => (
                        <li key={value} className="d-flex align-items-center gap-2" data-picker-value={value}>
                            <span className="flex-grow-1">{label(value)}</span>
                            <button type="button" className="btn-close btn-sm" aria-label={`${strings.filterremove}: ${value}`}
                                title={strings.filterremove}
                                onClick={() => props.onChange(selected.filter((item) => item !== value))}></button>
                        </li>
                    ))}
                </ul>
            )}
            {opener && (
                <button type="button" className="btn btn-sm btn-secondary" onClick={() => {
                    opener(filter, selected).then((picked) => {
                        if (picked.length) {
                            props.onOptions?.(picked);
                            props.onChange([...selected, ...picked.map((item) => item.value)]);
                        }
                        return picked;
                    }).catch(() => undefined);
                }}>{strings.pickerselect}</button>
            )}
        </div>
    );
};

/**
 * Editor of number and date ranges.
 *
 * @param props
 * @param props.filter
 * @param props.draft current value
 * @param props.name id prefix of inputs
 * @param props.strings
 * @param props.autoFocus
 * @param props.update
 * @returns element
 */
const RangeEditor = ({filter, draft, name, strings, autoFocus, update}: {
    filter: FilterInfo; draft: FilterValue; name: string; strings: FilterStrings; autoFocus: boolean;
    update: (next: FilterValue, typed?: boolean) => void;
}): ReactNode => {
    if (filter.type === 'number') {
        return (
            <div className="d-flex gap-2">
                <div>
                    <label className="small d-block" htmlFor={`${name}-from`}>{strings.filterfrom}</label>
                    <NumberInput id={`${name}-from`} value={draft.from} decimal={!!filter.decimal} autoFocus={autoFocus}
                        onChange={(from) => update({...draft, from}, true)} />
                </div>
                <div>
                    <label className="small d-block" htmlFor={`${name}-to`}>{strings.filterto}</label>
                    <NumberInput id={`${name}-to`} value={draft.to} decimal={!!filter.decimal}
                        onChange={(to) => update({...draft, to}, true)} />
                </div>
            </div>
        );
    }
    if (!filter.datetime) {
        return null;
    }
    const settings = filter.datetime;
    return (
        <div className="d-flex flex-column gap-2">
            <div>
                <label className="small d-block" htmlFor={`${name}-from`}>{strings.filterafter}</label>
                <DateTimeInput id={`${name}-from`} value={draft.from ?? null} settings={settings} small
                    label={`${plainText(filter.title)}: ${strings.filterafter}`}
                    autoFocus={autoFocus} onChange={(from: number | null) => update({...draft, from: from ?? undefined})} />
            </div>
            <div>
                <label className="small d-block" htmlFor={`${name}-to`}>{strings.filterbefore}</label>
                <DateTimeInput id={`${name}-to`} value={draft.to ?? null} settings={settings} small
                    label={`${plainText(filter.title)}: ${strings.filterbefore}`}
                    defaultHour={23} defaultMinute={59} onChange={(to: number | null) => update({...draft, to: to ?? undefined})} />
            </div>
            <DateActions settings={settings} strings={strings} onChange={(from, to) => update({...draft, from, to})} />
        </div>
    );
};

/**
 * Buttons setting After to the start of the current day, week, month or year, Before is cleared.
 *
 * @param props
 * @param props.settings
 * @param props.strings
 * @param props.onChange
 * @returns element
 */
const DateActions = ({settings, strings, onChange}: {
    settings: NonNullable<FilterInfo['datetime']>; strings: FilterStrings; onChange: (from?: number, to?: number) => void;
}): ReactNode => {
    const timestamp = async(parts: Components): Promise<number | undefined> => {
        const answer = await normaliseText(formatComponents(parts), {timezone: settings.timezone, lang: settings.lang,
            defaultHour: 0, defaultMinute: 0});
        return answer.valid && answer.timestamp !== null ? answer.timestamp : undefined;
    };
    const apply = async(action: DateAction): Promise<void> => {
        const first = actionStart(action, todayIn(settings.timezone), settings.firstday);
        onChange(await timestamp({...first, hour: 0, minute: 0, second: 0}), undefined);
    };
    const actions: [DateAction, string][] = [['today', strings.datetoday], ['thisweek', strings.datethisweek],
        ['thismonth', strings.datethismonth], ['thisyear', strings.datethisyear]];
    return (
        <div className="d-flex flex-wrap gap-1">
            {actions.map(([action, label]) => (
                <button key={action} type="button" className="btn btn-sm btn-outline-secondary" data-tool-mureport-date={action}
                    onClick={() => {
                        void apply(action);
                    }}>{label}</button>
            ))}
        </div>
    );
};

/** Editor props. */
interface EditorProps {
    filter: FilterInfo;
    value: FilterValue | undefined;
    options: Option[] | null;
    strings: FilterStrings;
    onChange: (value: FilterValue | null) => void;
    onClose: () => void;
    /** Focus the first field, default true. */
    autoFocus?: boolean;
    /** Labels of values picked in a picker panel. */
    onOptions?: (options: Option[]) => void;
}

/**
 * List of options, long lists get a search field.
 *
 * @param props
 * @param props.options
 * @param props.multiple checkboxes instead of radios
 * @param props.selected
 * @param props.any label of "no value" radio, null for checkboxes
 * @param props.name input name
 * @param props.strings
 * @param props.onToggle
 * @returns element
 */
const OptionList = ({options, multiple, selected, any, name, strings, onToggle}: {
    options: Option[];
    multiple: boolean;
    selected: string[];
    any: string | null;
    name: string;
    strings: FilterStrings;
    onToggle: (value: string | null) => void;
}): ReactNode => {
    const [query, setQuery] = useState('');
    const long = options.length > SHORT_LIST;
    const inline = !multiple && options.length <= INLINE_OPTIONS
        && options.every((option) => plainText(option.label).length <= INLINE_LABEL);
    const check = `form-check tool_mureport-option${inline ? ' form-check-inline' : ''}`;
    const lower = query.toLowerCase();
    const visible = query === '' ? options
        : options.filter((option) => selected.includes(option.value) || plainText(option.label).toLowerCase().includes(lower));
    return (
        <div>
            {long && (
                <input type="search" className="form-control form-control-sm mb-2" value={query} aria-label={strings.optionsearch}
                    placeholder={strings.optionsearch} onChange={(event) => setQuery(event.target.value)} />
            )}
            <div className={long ? 'tool_mureport-filter-options' : ''}>
                {any !== null && !multiple && (
                    <label className={check}>
                        <input className="form-check-input" type="radio" name={name}
                            checked={selected.length === 0} onChange={() => onToggle(null)} />
                        <span className="form-check-label">{any}</span>
                    </label>
                )}
                {visible.map((option) => (
                    <label className={check} key={option.value}>
                        <input className="form-check-input" type={multiple ? 'checkbox' : 'radio'} name={name}
                            checked={selected.includes(option.value)} onChange={() => onToggle(option.value)} />
                        <span className="form-check-label"><Html html={option.label} /></span>
                    </label>
                ))}
            </div>
        </div>
    );
};

/**
 * Filters matching all words of a query in title, group or description.
 *
 * @param filters
 * @param query
 * @returns matching filters
 */
export const matchingFilters = (filters: FilterInfo[], query: string): FilterInfo[] => {
    const words = query.toLowerCase().split(/\s+/).filter((word) => word !== '');
    return filters.filter((filter) => {
        const text = `${plainText(filter.title)} ${plainText(filter.group)} ${plainText(filter.description)}`.toLowerCase();
        return words.every((word) => text.includes(word));
    });
};

/**
 * Filters grouped by entity or family, in order of first appearance.
 *
 * @param filters
 * @returns list of [group HTML, filters]
 */
export const groupFilters = (filters: FilterInfo[]): [string, FilterInfo[]][] => {
    const groups: [string, FilterInfo[]][] = [];
    for (const filter of filters) {
        const group = filter.group ?? '';
        const found = groups.find(([name]) => name === group);
        if (found) {
            found[1].push(filter);
        } else {
            groups.push([group, [filter]]);
        }
    }
    return groups;
};

/**
 * Menu of filters that may be added: search field and filters grouped by entity or family.
 *
 * Enter adds the first matching filter.
 *
 * @param props
 * @param props.filters
 * @param props.strings
 * @param props.onPick
 * @returns element
 */
const FilterMenu = ({filters, strings, onPick}: {
    filters: FilterInfo[];
    strings: FilterStrings;
    onPick: (filter: FilterInfo) => void;
}): ReactNode => {
    const [query, setQuery] = useState('');
    const matching = matchingFilters(filters, query);
    const groups = groupFilters(matching);
    return (
        <>
            <div className="px-2 pb-2">
                <input type="search" className="form-control form-control-sm" autoFocus value={query}
                    placeholder={strings.filtersearch} aria-label={strings.filtersearch}
                    onChange={(event) => setQuery(event.target.value)}
                    onKeyDown={(event) => {
                        if (event.key === 'Enter' && matching.length > 0) {
                            event.preventDefault();
                            onPick(matching[0]);
                        }
                    }} />
            </div>
            <div className="tool_mureport-filter-options">
                {matching.length === 0 && <div className="dropdown-item-text text-muted">{strings.noresults}</div>}
                {groups.map(([group, items]) => (
                    <div key={group} role="group" aria-label={plainText(group)}>
                        {groups.length > 1 && group !== '' && <h6 className="dropdown-header"><Html html={group} /></h6>}
                        {items.map((filter) => (
                            <button type="button" key={filter.id}
                                className={`dropdown-item${groups.length > 1 ? ' tool_mureport-grouped' : ''}`}
                                onClick={() => onPick(filter)}>
                                <Html html={filter.title} />
                                {filter.description && (
                                    <div className="small text-muted text-wrap"><Html html={filter.description} /></div>
                                )}
                            </button>
                        ))}
                    </div>
                ))}
            </div>
        </>
    );
};

/**
 * Editor of one filter value, changes are applied at once, typed values after a short pause.
 *
 * Enter closes the editor, values typed just before closing are applied too. Values changed elsewhere
 * (pill and panel editors of the same filter) are taken over when nothing is being typed.
 *
 * @param props
 * @returns element
 */
export const Editor = (
    {filter, value, options, strings, onChange, onClose, autoFocus = true, onOptions}: EditorProps,
): ReactNode => {
    const [draft, setDraft] = useState<FilterValue>(value ?? {});
    const name = `${useId()}filter`;
    const change = useRef(onChange);
    change.current = onChange;
    const timer = useTypingTimer();
    const pending = useRef<FilterValue | null>(null);

    const flush = useCallback((): void => {
        timer.cancel();
        if (pending.current !== null) {
            const next = pending.current;
            pending.current = null;
            change.current(isFilterActive(filter, next) ? next : null);
        }
    }, [filter, timer]);

    useEffect(() => flush, [flush]);

    useEffect(() => {
        if (!timer.active() && pending.current === null) {
            setDraft(value ?? {});
        }
    }, [value]);

    const update = (next: FilterValue, typed = false): void => {
        setDraft(next);
        pending.current = next;
        if (typed) {
            timer.start(flush);
        } else {
            flush();
        }
    };

    let content: ReactNode = null;
    switch (filter.type) {
        case 'text':
        case 'email':
            content = (
                <input type="text" className="form-control form-control-sm" autoFocus={autoFocus} id={name}
                    inputMode={filter.type === 'email' ? 'email' : undefined}
                    value={String(draft.value ?? '')} onChange={(event) => update({value: event.target.value}, true)} />
            );
            break;
        case 'picker':
            content = (
                <PickerInput filter={filter} options={options} selected={selectedValues(draft)} strings={strings}
                    onOptions={onOptions} onChange={(values) => update({values})} />
            );
            break;
        case 'boolean':
            content = (
                <OptionList options={[{value: '1', label: strings.yes}, {value: '0', label: strings.no}]} multiple={false}
                    selected={draft.value === undefined ? [] : [String(draft.value)]} any={strings.filterany} name={name}
                    strings={strings} onToggle={(option) => update(option === null ? {} : {value: Number(option)})} />
            );
            break;
        case 'number':
        case 'date':
            content = (
                <RangeEditor filter={filter} draft={draft} name={name} strings={strings} autoFocus={autoFocus}
                    update={update} />
            );
            break;
        case 'select':
        case 'checkboxes': {
            if (options === null) {
                content = <div className="text-muted small">{strings.loading}</div>;
                break;
            }
            const multiple = filter.type === 'checkboxes';
            const selected = selectedValues(draft);
            content = (
                <OptionList options={options} multiple={multiple} selected={selected}
                    any={multiple ? null : strings.filterany}
                    name={name} strings={strings} onToggle={(option) => {
                        if (option === null) {
                            update({});
                        } else if (multiple) {
                            const values = selected.includes(option)
                                ? selected.filter((item) => item !== option) : [...selected, option];
                            update({values});
                        } else {
                            update({value: option});
                        }
                    }} />
            );
            break;
        }
    }

    return (
        <form className="tool_mureport-editor" data-type={filter.type} onSubmit={(event) => {
            event.preventDefault();
            flush();
            onClose();
        }}>
            {filter.type === 'text' || filter.type === 'email' ? (
                <>
                    <label className="fw-bold mb-2 d-block" htmlFor={name}><Html html={filter.title} /></label>
                    {content}
                </>
            ) : (
                <fieldset>
                    <legend className="fw-bold mb-2 fs-6"><Html html={filter.title} /></legend>
                    {content}
                </fieldset>
            )}
        </form>
    );
};

/**
 * Filter row.
 *
 * Report default filters are shown first, more pills are added from the "+ Filter" menu,
 * all pills stay until removed; pills without value show "Any". Reset returns to the report default filters.
 *
 * @param props
 * @returns element
 */
const Filters = (props: FiltersProps): ReactNode => {
    const {filters, visible, values, strings} = props;
    const [open, setOpen] = useState<string | null>(null);
    const [adding, setAdding] = useState(false);
    const [options, setOptions] = useState<Record<string, Option[]>>({});
    const [text, setText] = useState(props.multisearchText);
    const timer = useTypingTimer();
    const addButton = useRef<HTMLButtonElement>(null);
    const searchInput = useRef<HTMLInputElement>(null);
    const pills = useRef<Record<string, RefObject<HTMLButtonElement | null>>>({});
    const pill = (id: string): RefObject<HTMLButtonElement | null> => {
        pills.current[id] ??= createRef<HTMLButtonElement>();
        return pills.current[id];
    };

    useEffect(() => setText(props.multisearchText), [props.multisearchText]);

    const knownOptions = (filter: FilterInfo): Option[] | null => options[filter.id] ?? filter.options ?? null;
    usePickerLabels(visible, values, options, setOptions, props.loadOptions);
    const addOptions = (filter: FilterInfo, added: Option[]): void => {
        setOptions((previous) => ({...previous, [filter.id]: mergeOptions(previous[filter.id], added)}));
    };

    const openEditor = (filter: FilterInfo): void => {
        setAdding(false);
        setOpen(filter.id);
        props.onShow(filter);
        if (filter.options === null && !options[filter.id] && hasOptions(filter) && filter.type !== 'picker') {
            props.loadOptions(filter, selectedValues(values[filter.id]))
                .then((loaded) => setOptions((previous) => ({...previous, [filter.id]: loaded})))
                .catch(() => setOptions((previous) => ({...previous, [filter.id]: []})));
        }
    };

    const close = useCallback(() => setOpen(null), []);
    const closeAdding = useCallback(() => setAdding(false), []);
    const visibleids = visible.map((filter) => filter.id);
    const available = filters.filter((filter) => !visibleids.includes(filter.id));
    const multisearchTitles = filters.filter((filter) => filter.multisearch).map((filter) => plainText(filter.title)).join(', ');

    return (
        <div className="tool_mureport-filters d-flex flex-wrap align-items-center gap-2 mb-3">
            {props.multisearch !== null && (
                <div className="form-control form-control-sm tool_mureport-adorn tool_mureport-search"
                    onMouseDown={(event) => {
                        if (event.target === event.currentTarget) {
                            event.preventDefault();
                            searchInput.current?.focus();
                        }
                    }}>
                    <span className="tool_mureport-adorn-icon" aria-hidden="true">
                        <i className="icon fa fa-magnifying-glass fa-fw m-0"></i>
                    </span>
                    <input ref={searchInput} type="search" className="tool_mureport-ghost" value={text}
                        placeholder={plainText(props.multisearch)} aria-label={plainText(props.multisearch)}
                        title={multisearchTitles} onChange={(event) => {
                            const value = event.target.value;
                            setText(value);
                            timer.start(() => props.onMultisearch(value));
                        }} />
                    <button type="button" className={`tool_mureport-adorn-clear${text === '' ? ' invisible' : ''}`}
                        aria-label={strings.searchclear} title={strings.searchclear} aria-hidden={text === '' || undefined}
                        tabIndex={text === '' ? -1 : undefined} onClick={() => {
                            timer.cancel();
                            setText('');
                            props.onMultisearch('');
                            searchInput.current?.focus();
                        }}>
                        <i className="icon fa fa-xmark fa-fw m-0" aria-hidden="true"></i>
                    </button>
                </div>
            )}
            {visible.map((filter) => {
                const active = isFilterActive(filter, values[filter.id]);
                return (
                    <div key={filter.id} className={`tool_mureport-chip${active ? ' tool_mureport-chip-active' : ''}`}
                        data-filter={filter.id}>
                        <button ref={pill(filter.id)} type="button" className="tool_mureport-chip-main"
                            aria-haspopup="true" aria-expanded={open === filter.id}
                            onMouseEnter={(event) => {
                                event.currentTarget.title = event.currentTarget.textContent ?? '';
                            }}
                            onClick={() => (open === filter.id ? close() : openEditor(filter))}>
                            <i className={`icon fa ${ICONS[filter.type] ?? 'fa-filter'} fa-fw m-0`} aria-hidden="true"></i>
                            <span className="tool_mureport-chip-label"><Html html={filter.title} />: <span
                                className="tool_mureport-chip-value">{active
                                    ? summary(filter, values[filter.id], knownOptions(filter), strings)
                                    : strings.filterany}</span></span>
                        </button>
                        <button type="button" className="tool_mureport-chip-remove" aria-label={strings.filterremove}
                            title={strings.filterremove} onClick={() => props.onHide(filter)}>
                            <i className="icon fa fa-xmark fa-fw m-0" aria-hidden="true"></i>
                        </button>
                        {open === filter.id && (
                            <Menu anchor={pill(filter.id)} className="dropdown-menu show p-2 tool_mureport-popover" onClose={close}>
                                <Editor filter={filter} value={values[filter.id]} options={knownOptions(filter)} strings={strings}
                                    onChange={(value) => props.onChange(filter, value)} onClose={close}
                                    onOptions={(added) => addOptions(filter, added)} />
                            </Menu>
                        )}
                    </div>
                );
            })}
            {available.length > 0 && (
                <div>
                    <button ref={addButton} type="button" className="tool_mureport-chip-add" aria-haspopup="true"
                        aria-expanded={adding} onClick={() => {
                            setOpen(null);
                            setAdding(!adding);
                        }}>+ {strings.filteradd}</button>
                    {adding && (
                        <Menu anchor={addButton} className="dropdown-menu show tool_mureport-filter-menu" onClose={closeAdding}>
                            <button type="button" className="dropdown-item" onClick={() => {
                                setAdding(false);
                                props.onAll();
                            }}>{strings.filtersall}</button>
                            <div className="dropdown-divider"></div>
                            <FilterMenu filters={available} strings={strings} onPick={openEditor} />
                        </Menu>
                    )}
                </div>
            )}
            {props.showReset && (
                <button type="button" className="btn btn-sm btn-link tool_mureport-reset" onClick={() => {
                    timer.cancel();
                    setText('');
                    props.onReset();
                }}>{strings.reset}</button>
            )}
        </div>
    );
};

export default Filters;
