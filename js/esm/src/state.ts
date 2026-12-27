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
 * Report state kept in the browser: types of the report structure and routes, session storage and sorting.
 *
 * State is kept in sessionStorage only, per report, constraint values, user and login session,
 * so it disappears with the browser tab and after logout. The server is stateless, every request carries
 * the full state.
 *
 * @module     tool_mureport/state
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** One sort of the report. */
export interface Sort {
    column: string;
    sort?: string | null;
    direction: 'asc' | 'desc';
}

/** Option of filters with fixed values, label is HTML. */
export interface Option {
    value: string;
    label: string;
}

/** Column descriptor, titles are HTML. */
export interface ColumnInfo {
    id: string;
    title: string;
    type: string;
    /** False for actions columns with title for screen readers only. */
    titlevisible: boolean;
    sorts: {name: string; title: string}[];
    defaultsort: string | null;
}

/** Filter descriptor, title is HTML, null options are loaded through the filter options route. */
export interface FilterInfo {
    id: string;
    type: 'text' | 'email' | 'number' | 'select' | 'checkboxes' | 'picker' | 'boolean' | 'date';
    title: string;
    /** Group in filter menus, HTML. */
    group?: string;
    /** Short explanation, HTML. */
    description?: string | null;
    options?: Option[] | null;
    /** Number filters allow decimal values. */
    decimal?: boolean;
    /** Date input settings of date filters. */
    datetime?: DateTimeSettings;
    /** Used in multi-search. */
    multisearch?: boolean;
}

/** Date input settings, see tool_mulib\muform\util\calendar::get_picker_settings(). */
export interface DateTimeSettings {
    timezone: string;
    lang: string;
    dateformat: string;
    step: number;
    firstday: number | null;
    hour12: boolean;
}

/** Report structure from the server. */
export interface Structure {
    columns: ColumnInfo[];
    /** Rows are rendered by a template of the report, each report row is a tbody with the template HTML. */
    rowtemplate: boolean;
    filters: FilterInfo[];
    /** Label of the multi-search box, HTML, null means no multi-search. */
    multisearch: string | null;
    /** Filters shown by default with optional default values, the state after Reset. */
    presetfilters: {id: string; value: FilterValue | null}[];
    sorting: Sort[];
    pagesizes: number[];
    /** Page size of the current user. */
    pagesize: number;
    defaultpagesize: number;
    /** Page size preference of the current user for all reports, null means report default. */
    pagesizepreference: number | null;
    /** Export file formats with names. */
    exportformats: {format: string; name: string}[];
    /** Bulk actions offered by the report. */
    bulkactions: BulkAction[];
    /** Maximum number of selected rows. */
    maxselected: number;
    /** May the viewer configure the report for all users? */
    configurable: boolean;
    /** Configuration page of configurable reports. */
    configureurl: string | null;
    /** May the viewer see SQL and database errors of the report? */
    debugsql: boolean;
}

/** Bulk action, title and icon are HTML. */
export interface BulkAction {
    name: string;
    title: string;
    iconhtml: string | null;
    url: string;
    /** Name of the posted parameter with comma separated ids. */
    parameter: string;
    dialog: 'sm' | 'lg' | 'xl' | 'xxl';
    destructive: boolean;
}

/** Notification queued by an action, message is HTML. */
export interface ActionNotification {
    message: string;
    type: string;
}

/** Value of one filter, operands have the same meaning in all filter types, missing mode means the default mode. */
export interface FilterValue {
    mode?: string;
    value?: string | number;
    values?: string[];
    /** Timestamp. */
    from?: number;
    /** Timestamp. */
    to?: number;
}

/** Report state. */
export interface State {
    filters: Record<string, FilterValue>;
    /** Ids of filters added to the filter row by the user, in order of adding. */
    shown: string[];
    sorting: Sort[] | null;
    page: number;
    multisearch: string;
    /** Id of the last applied saved filter, it is selected while its values match the current filter values. */
    savedfilter: number | null;
}

/** Action of a row, title is HTML. */
export interface RowAction {
    name: string;
    title: string;
    /** Icon HTML, null means a spacer. */
    iconhtml: string | null;
    url: string;
    dialog: string | null;
    /** Red at the end of the menu. */
    destructive: boolean;
}

/** One row, cells are HTML. */
export interface Row {
    key: string;
    cells: Record<string, string>;
    /** Available actions of each actions column, column id => actions. */
    actions: Record<string, RowAction[]>;
    /** Selection info while a bulk action is active. */
    bulk: {id: string | null; selectable: boolean} | null;
    /** Muted row, for example an archived record. */
    muted: boolean;
    /** Table rows of the row template, null without it. */
    html: string | null;
}

/** Answer of the rows route. */
export interface RowsAnswer {
    count: number;
    page: number;
    pagesize: number;
    sorting: Sort[];
    rows: Row[];
    notifications: ActionNotification[];
    /** Timings in ms, database reads and peak memory in MB, developer debugging only. */
    performance?: {query: number; format: number; reads: number; memory: number};
}

/** Database error of the rows route, administrators with developer debugging only. */
export interface RowsError {
    dberror: string;
}

/** Answer of the preferences route. */
export interface PreferencesAnswer {
    pagesize: number;
    pagesizepreference: number | null;
}

/** Answer of the refresh route. */
export interface RefreshAnswer {
    rows: Row[];
    missing: string[];
    notifications: ActionNotification[];
}

/** Maximum number of sorted columns, must match tool_mureport\mureport\query::MAX_SORTING. */
export const MAX_SORTING = 5;

/**
 * Empty state without filters, sorting from report defaults.
 *
 * @returns state
 */
export const emptyState = (): State => ({filters: {}, shown: [], sorting: null, page: 0, multisearch: '', savedfilter: null});

/**
 * Default state of report: default filters and their values.
 *
 * @param structure
 * @returns state
 */
export const defaultState = (structure: Structure): State => {
    const state = emptyState();
    for (const item of structure.presetfilters) {
        state.shown.push(item.id);
        if (item.value !== null) {
            state.filters[item.id] = item.value;
        }
    }
    return state;
};

/**
 * Short hash of a text, the session key is never stored.
 *
 * @param text
 * @returns hash
 */
export const hash = (text: string): string => {
    let result = 5381;
    for (let i = 0; i < text.length; i++) {
        result = (result * 33 + text.charCodeAt(i)) % 4294967296;
    }
    return result.toString(36);
};

/**
 * Storage key of report state.
 *
 * @param reportid
 * @param constraints constraint values
 * @param userid
 * @param sesskey login session key
 * @returns key
 */
export const storageKey = (
    reportid: number,
    constraints: Record<string, unknown>,
    userid: number,
    sesskey: string,
): string => {
    const sorted = Object.keys(constraints).sort().map((name) => [name, constraints[name]]);
    return `tool_mureport:${reportid}:${userid}:${hash(sesskey)}:${JSON.stringify(sorted)}`;
};

/**
 * Is the value an object?
 *
 * @param value
 * @returns true for plain objects
 */
const isObject = (value: unknown): value is Record<string, unknown> =>
    typeof value === 'object' && value !== null && !Array.isArray(value);

/**
 * Parse stored state, anything unexpected means empty state; the server cleans values again.
 *
 * @param json stored text
 * @returns state
 */
export const parseState = (json: string | null, fallback: State = emptyState()): State => {
    const state = emptyState();
    if (!json) {
        return fallback;
    }
    let data: unknown;
    try {
        data = JSON.parse(json);
    } catch {
        return fallback;
    }
    if (!isObject(data)) {
        return fallback;
    }
    if (isObject(data.filters)) {
        for (const [id, value] of Object.entries(data.filters)) {
            if (isObject(value)) {
                state.filters[id] = value as FilterValue;
            }
        }
    }
    if (Array.isArray(data.shown)) {
        state.shown = data.shown.filter((id): id is string => typeof id === 'string');
    }
    if (Array.isArray(data.sorting)) {
        state.sorting = data.sorting.filter((sort): sort is Sort => isObject(sort) && typeof sort.column === 'string')
            .map((sort) => ({column: sort.column, sort: sort.sort ?? null, direction: sort.direction === 'desc' ? 'desc' : 'asc'}));
    }
    if (typeof data.page === 'number' && data.page >= 0) {
        state.page = Math.floor(data.page);
    }
    if (typeof data.multisearch === 'string') {
        state.multisearch = data.multisearch;
    }
    if (typeof data.savedfilter === 'number' && data.savedfilter > 0) {
        state.savedfilter = Math.floor(data.savedfilter);
    }
    return state;
};

/**
 * Load state from storage.
 *
 * @param storage
 * @param key
 * @param fallback state when nothing is stored
 * @returns state
 */
export const loadState = (storage: Storage, key: string, fallback: State = emptyState()): State => {
    try {
        return parseState(storage.getItem(key), fallback);
    } catch {
        return fallback;
    }
};

/**
 * Store state, default state removes the stored value.
 *
 * @param storage
 * @param key
 * @param state
 * @param defaults default state of report
 */
export const saveState = (storage: Storage, key: string, state: State, defaults: State = emptyState()): void => {
    try {
        if (isDefaultState(state, defaults)) {
            storage.removeItem(key);
        } else {
            storage.setItem(key, JSON.stringify(state));
        }
    } catch {
        // Storage may be full or disabled, the state then lives only in the page.
    }
};

/**
 * Does the filter value filter anything?
 *
 * @param filter
 * @param value
 * @returns true if active
 */
export const isFilterActive = (filter: FilterInfo, value: FilterValue | undefined): boolean => {
    if (!value) {
        return false;
    }
    switch (filter.type) {
        case 'text':
        case 'email':
            return typeof value.value === 'string' && value.value.trim() !== '';
        case 'select':
            return value.value !== undefined && value.value !== '';
        case 'checkboxes':
        case 'picker':
            return Array.isArray(value.values) && value.values.length > 0;
        case 'boolean':
            return value.value === 0 || value.value === 1;
        case 'number':
        case 'date':
            return typeof value.from === 'number' || typeof value.to === 'number';
    }
    return false;
};

/**
 * Does the filter offer options?
 *
 * @param filter
 * @returns true for select, checkboxes and picker filters, picker filters have labels of selected values only
 */
export const hasOptions = (filter: FilterInfo): boolean => (
    filter.type === 'select' || filter.type === 'checkboxes' || filter.type === 'picker'
);

/**
 * JSON of object with sorted keys, for comparing values.
 *
 * @param value
 * @returns text
 */
const canonical = (value: unknown): string => JSON.stringify(value, (_key, item: unknown) => (
    isObject(item) ? Object.fromEntries(Object.entries(item).sort(([a], [b]) => a.localeCompare(b))) : item
));

/**
 * Is the state the same as report defaults?
 *
 * @param state
 * @param defaults default state of report
 * @returns true when nothing differs from defaults
 */
export const isDefaultState = (state: State, defaults: State = emptyState()): boolean =>
    canonical(state.filters) === canonical(defaults.filters)
    && canonical([...state.shown].sort()) === canonical([...defaults.shown].sort())
    && state.sorting === null && state.page === 0 && state.multisearch.trim() === '';

/**
 * Set or remove filter value, filtering always starts on the first page.
 *
 * @param state
 * @param filter
 * @param value null removes the filter
 * @returns new state
 */
export const setFilter = (state: State, filter: FilterInfo, value: FilterValue | null): State => {
    const filters = {...state.filters};
    if (value && isFilterActive(filter, value)) {
        filters[filter.id] = value;
    } else {
        delete filters[filter.id];
    }
    return {...state, filters, page: 0};
};

/**
 * Filters shown as pills: shown in order of adding, then other filters with values.
 *
 * @param structure
 * @param state
 * @returns filters in display order
 */
export const visibleFilters = (structure: Structure, state: State): FilterInfo[] => {
    const byid = new Map(structure.filters.map((filter) => [filter.id, filter]));
    const ids = [...state.shown];
    for (const filter of structure.filters) {
        if (isFilterActive(filter, state.filters[filter.id])) {
            ids.push(filter.id);
        }
    }
    return [...new Set(ids)].map((id) => byid.get(id)).filter((filter): filter is FilterInfo => filter !== undefined);
};

/**
 * Add filter pill without value.
 *
 * @param state
 * @param id filter id
 * @returns new state
 */
export const showFilter = (state: State, id: string): State =>
    (state.shown.includes(id) ? state : {...state, shown: [...state.shown, id]});

/**
 * Remove filter pill and its value.
 *
 * @param state
 * @param filter
 * @returns new state
 */
export const hideFilter = (state: State, filter: FilterInfo): State => ({
    ...setFilter(state, filter, null),
    shown: state.shown.filter((id) => id !== filter.id),
});

/**
 * Change sorting after click on column header or sort menu.
 *
 * Plain click sorts by the column alone and flips the direction when it is the only sort already;
 * additive click (shift) adds the column, flips its direction, or removes it after descending.
 *
 * @param current current sorting
 * @param column column id
 * @param sort sort name, null means column default
 * @param additive keep other sorts
 * @param direction explicit direction from sort menu
 * @returns new sorting
 */
export const toggleSort = (
    current: Sort[],
    column: string,
    sort: string | null,
    additive: boolean,
    direction?: 'asc' | 'desc',
): Sort[] => {
    const index = current.findIndex((item) => item.column === column);
    const existing = index >= 0 ? current[index] : null;
    const same = existing !== null && (sort === null || (existing.sort ?? null) === sort);
    if (!additive) {
        if (direction) {
            return [{column, sort, direction}];
        }
        if (current.length === 1 && same) {
            return [{...existing, direction: existing.direction === 'asc' ? 'desc' : 'asc'}];
        }
        return [{column, sort, direction: 'asc'}];
    }
    if (!existing) {
        return [...current, {column, sort, direction: direction ?? 'asc'}].slice(0, MAX_SORTING);
    }
    const result = [...current];
    if (direction) {
        result[index] = {column, sort: sort ?? existing.sort ?? null, direction};
    } else if (!same) {
        result[index] = {column, sort, direction: 'asc'};
    } else if (existing.direction === 'asc') {
        result[index] = {...existing, direction: 'desc'};
    } else {
        result.splice(index, 1);
    }
    return result;
};

/**
 * Text with {$a} placeholder replaced.
 *
 * @param text
 * @param value
 * @returns text
 */
export const fillString = (text: string, value: string | number): string => text.replace('{$a}', String(value));

/** Number of slots of page numbers including ellipses. */
export const PAGE_SLOTS = 9;

/**
 * Compact list of page numbers with a constant number of slots: first and last page,
 * pages around the current one, null means an ellipsis.
 *
 * @param current current page starting with 1
 * @param last number of pages
 * @returns page numbers
 */
export const compactPages = (current: number, last: number): (number | null)[] => {
    const range = (from: number, to: number): number[] => Array.from({length: to - from + 1}, (_, i) => from + i);
    if (last <= PAGE_SLOTS) {
        return range(1, last);
    }
    const side = PAGE_SLOTS - 2;
    if (current <= side - 2) {
        return [...range(1, side), null, last];
    }
    if (current >= last - side + 3) {
        return [1, null, ...range(last - side + 1, last)];
    }
    const around = (PAGE_SLOTS - 5) / 2;
    return [1, null, ...range(current - around, current + around), null, last];
};

/**
 * Text with the range of shown rows, such as "21–40 of 101".
 *
 * @param template string with {$a->from}, {$a->to} and {$a->total} placeholders
 * @param from first shown row
 * @param to last shown row
 * @param total number of rows
 * @returns text
 */
export const rangeText = (template: string, from: number, to: number, total: number): string => template
    .replace('{$a->from}', () => String(from))
    .replace('{$a->to}', () => String(to))
    .replace('{$a->total}', () => String(total));

/**
 * Decode URI component.
 *
 * @param text
 * @returns decoded text or null if invalid
 */
const decodeText = (text: string): string | null => {
    try {
        return decodeURIComponent(text);
    } catch {
        return null;
    }
};

/**
 * File name from Content-Disposition header, the UTF-8 variant is preferred.
 *
 * @param header
 * @returns file name or null
 */
export const dispositionFilename = (header: string | null): string | null => {
    if (!header) {
        return null;
    }
    const encoded = /filename\*=UTF-8''([^;]+)/i.exec(header);
    const decoded = encoded ? decodeText(encoded[1].trim()) : null;
    if (decoded !== null) {
        return decoded;
    }
    const plain = /filename="([^"]*)"/i.exec(header);
    return plain ? plain[1] : null;
};

/** Saved filter of the current user, name is HTML. */
export interface SavedFilter {
    id: number;
    name: string;
    filters: Record<string, FilterValue>;
    problems: string[];
    own: boolean;
}

/** Answer of saved filter routes. */
export interface SavedFiltersAnswer {
    cansave: boolean;
    savedfilters: SavedFilter[];
    id?: number;
}

/**
 * Canonical text of active filter values for comparing, the same for client state and values cleaned by the server.
 *
 * @param structure
 * @param filters filter id => value
 * @returns text
 */
export const filtersKey = (structure: Structure, filters: Record<string, FilterValue>): string => {
    const result: [string, string, unknown][] = [];
    for (const filter of [...structure.filters].sort((a, b) => a.id.localeCompare(b.id))) {
        const value = filters[filter.id];
        if (!isFilterActive(filter, value)) {
            continue;
        }
        switch (filter.type) {
            case 'text':
            case 'email':
                result.push([filter.id, value.mode ?? '', String(value.value).trim()]);
                break;
            case 'select':
                result.push([filter.id, value.mode ?? '', String(value.value)]);
                break;
            case 'checkboxes':
            case 'picker':
                result.push([filter.id, value.mode ?? '', [...new Set((value.values ?? []).map(String))].sort()]);
                break;
            case 'boolean':
                result.push([filter.id, value.mode ?? '', Number(value.value)]);
                break;
            case 'number':
            case 'date':
                result.push([filter.id, value.mode ?? '', [value.from ?? '', value.to ?? '']]);
                break;
        }
    }
    return JSON.stringify(result);
};

/**
 * Saved filters with the current filter values, multi-search text and sorting do not matter.
 *
 * @param structure
 * @param state
 * @param savedfilters
 * @returns matching saved filters
 */
export const matchingSavedFilters = (structure: Structure, state: State, savedfilters: SavedFilter[]): SavedFilter[] => {
    const current = filtersKey(structure, state.filters);
    return savedfilters.filter((saved) => filtersKey(structure, saved.filters) === current);
};

/**
 * Are current filter values the default filter values of the report?
 *
 * @param structure
 * @param state
 * @param defaults default state of report
 * @returns true if values match
 */
export const hasPresetFilters = (structure: Structure, state: State, defaults: State): boolean =>
    filtersKey(structure, state.filters) === filtersKey(structure, defaults.filters);

/**
 * Selected saved filter: the last applied one while it matches the current filter values, otherwise the first matching;
 * default filter values come first, they select no saved filter.
 *
 * @param structure
 * @param state
 * @param savedfilters
 * @param defaults default state of report
 * @returns selected saved filter or null
 */
export const selectedSavedFilter = (
    structure: Structure, state: State, savedfilters: SavedFilter[], defaults: State = emptyState(),
): SavedFilter | null => {
    const matching = matchingSavedFilters(structure, state, savedfilters);
    const applied = matching.find((saved) => saved.id === state.savedfilter);
    if (applied) {
        return applied;
    }
    return hasPresetFilters(structure, state, defaults) ? null : matching[0] ?? null;
};

/**
 * Apply default filters of the report, multi-search text and sorting are kept.
 *
 * @param state
 * @param defaults default state of report
 * @returns new state
 */
export const applyPresetFilters = (state: State, defaults: State): State => ({
    ...state,
    filters: {...defaults.filters},
    shown: [...defaults.shown],
    page: 0,
    savedfilter: null,
});

/**
 * Apply saved filter: its values replace all filter values, multi-search text, sorting and page size are kept.
 *
 * @param state
 * @param saved
 * @returns new state
 */
export const applySavedFilter = (state: State, saved: SavedFilter): State => ({
    ...state,
    filters: {...saved.filters},
    shown: Object.keys(saved.filters),
    page: 0,
    savedfilter: saved.id,
});

/**
 * Select or unselect one id, nothing is added over the maximum.
 *
 * @param selected selected ids in selection order
 * @param id
 * @param max maximum number of selected ids
 * @returns new selection
 */
export const toggleSelected = (selected: string[], id: string, max: number): string[] => {
    if (selected.includes(id)) {
        return selected.filter((item) => item !== id);
    }
    return selected.length >= max ? selected : [...selected, id];
};

/**
 * Select all ids of a page up to the maximum, or unselect them all when they are all selected.
 *
 * @param selected selected ids in selection order
 * @param ids selectable ids of the page
 * @param max maximum number of selected ids
 * @returns new selection
 */
export const togglePageSelected = (selected: string[], ids: string[], max: number): string[] => {
    if (ids.length > 0 && ids.every((id) => selected.includes(id))) {
        return selected.filter((id) => !ids.includes(id));
    }
    const result = [...selected];
    for (const id of ids) {
        if (result.length >= max) {
            break;
        }
        if (!result.includes(id)) {
            result.push(id);
        }
    }
    return result;
};

/** Periods set by the action buttons of date filters. */
export type DateAction = 'today' | 'thisweek' | 'thismonth' | 'thisyear';

/** Day without time. */
export interface DateDay {
    year: number;
    month: number;
    day: number;
}

/**
 * First day of the current day, week, month or year, date filters are open ended so that they never get outdated.
 *
 * @param action
 * @param today today in the timezone of the user
 * @param firstday first day of week from Moodle, 0 is Sunday, null means Monday
 * @returns first day
 */
export const actionStart = (action: DateAction, today: DateDay, firstday: number | null): DateDay => {
    const date = new Date(today.year, today.month - 1, today.day);
    if (action === 'thisweek') {
        date.setDate(date.getDate() - (date.getDay() - (firstday ?? 1) + 7) % 7);
    } else if (action === 'thismonth') {
        date.setDate(1);
    } else if (action === 'thisyear') {
        date.setMonth(0, 1);
    }
    return {year: date.getFullYear(), month: date.getMonth() + 1, day: date.getDate()};
};
