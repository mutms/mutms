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

import {
    actionStart,
    applyPresetFilters, applySavedFilter, filtersKey, hasPresetFilters, matchingSavedFilters, selectedSavedFilter,
    togglePageSelected, toggleSelected,
    type SavedFilter,
    compactPages, defaultState, dispositionFilename, emptyState, fillString, hash, hideFilter, isDefaultState, isFilterActive,
    loadState,
    parseState, rangeText, saveState, setFilter, showFilter, storageKey, toggleSort, visibleFilters,
    type FilterInfo, type Sort, type Structure,
} from '../src/state';

const text: FilterInfo = {id: 'auser:city', type: 'text', title: 'City'};
const checkboxes: FilterInfo = {id: 'auser:auth', type: 'checkboxes', title: 'Auth', options: null};
const boolean: FilterInfo = {id: 'auser:suspended', type: 'boolean', title: 'Suspended'};
const date: FilterInfo = {id: 'auser:lastaccess', type: 'date', title: 'Last access'};

test('storageKey', () => {
    expect(storageKey(5, {b: 2, a: 1}, 3, 'abc')).toBe(storageKey(5, {a: 1, b: 2}, 3, 'abc'));
    expect(storageKey(5, {}, 3, 'abc')).not.toBe(storageKey(5, {}, 3, 'abd'));
    expect(storageKey(5, {programid: 1}, 3, 'abc')).not.toBe(storageKey(5, {programid: 2}, 3, 'abc'));
    expect(storageKey(5, {}, 3, 'secretkey')).not.toContain('secretkey');
    expect(hash('abc')).toBe(hash('abc'));
});

test('parseState', () => {
    expect(parseState(null)).toEqual(emptyState());
    expect(parseState('nonsense')).toEqual(emptyState());
    expect(parseState('[1]')).toEqual(emptyState());
    const state = parseState(JSON.stringify({
        filters: {'auser:city': {value: 'Prague'}, 'bad': 5},
        sorting: [{column: 'auser:fullname', sort: 'firstname', direction: 'desc'}, {direction: 'asc'}, {column: 'x'}],
        shown: ['auser:city', 7],
        page: 2,
        multisearch: 'petr',
    }));
    expect(state.shown).toEqual(['auser:city']);
    expect(state.filters).toEqual({'auser:city': {value: 'Prague'}});
    expect(state.sorting).toEqual([
        {column: 'auser:fullname', sort: 'firstname', direction: 'desc'},
        {column: 'x', sort: null, direction: 'asc'},
    ]);
    expect(state.page).toBe(2);
    expect(state.multisearch).toBe('petr');
});

test('loadState and saveState', () => {
    const key = 'tool_mureport:test';
    window.sessionStorage.clear();
    expect(loadState(window.sessionStorage, key)).toEqual(emptyState());
    const state = {...emptyState(), multisearch: 'x'};
    saveState(window.sessionStorage, key, state);
    expect(loadState(window.sessionStorage, key)).toEqual(state);
    saveState(window.sessionStorage, key, emptyState());
    expect(window.sessionStorage.getItem(key)).toBeNull();
});

test('isFilterActive', () => {
    expect(isFilterActive(text, undefined)).toBe(false);
    expect(isFilterActive(text, {value: ' '})).toBe(false);
    expect(isFilterActive(text, {value: 'a'})).toBe(true);
    expect(isFilterActive(checkboxes, {values: []})).toBe(false);
    expect(isFilterActive(checkboxes, {values: ['manual']})).toBe(true);
    expect(isFilterActive(boolean, {value: 0})).toBe(true);
    expect(isFilterActive(boolean, {})).toBe(false);
    expect(isFilterActive(date, {from: 1767222000})).toBe(true);
    expect(isFilterActive(date, {to: 0})).toBe(true);
    expect(isFilterActive(date, {})).toBe(false);
});

test('setFilter and isDefaultState', () => {
    let state = {...emptyState(), page: 3};
    expect(isDefaultState(state)).toBe(false);
    state = setFilter(state, text, {value: 'Brno'});
    expect(state.filters).toEqual({'auser:city': {value: 'Brno'}});
    expect(state.page).toBe(0);
    state = setFilter(state, text, {value: ''});
    expect(state.filters).toEqual({});
    expect(isDefaultState(state)).toBe(true);
    expect(isDefaultState({...emptyState(), multisearch: '  '})).toBe(true);
    expect(isDefaultState({...emptyState(), sorting: []})).toBe(false);
});

test('toggleSort', () => {
    const name: Sort = {column: 'auser:fullname', sort: 'lastname', direction: 'asc'};
    expect(toggleSort([], 'auser:city', null, false)).toEqual([{column: 'auser:city', sort: null, direction: 'asc'}]);
    expect(toggleSort([name], 'auser:fullname', 'lastname', false)).toEqual([{...name, direction: 'desc'}]);
    expect(toggleSort([name], 'auser:fullname', 'firstname', false))
        .toEqual([{column: 'auser:fullname', sort: 'firstname', direction: 'asc'}]);
    expect(toggleSort([name], 'auser:city', null, false)).toEqual([{column: 'auser:city', sort: null, direction: 'asc'}]);
    expect(toggleSort([name], 'auser:city', null, false, 'desc'))
        .toEqual([{column: 'auser:city', sort: null, direction: 'desc'}]);

    let sorting = toggleSort([name], 'auser:city', null, true);
    expect(sorting).toEqual([name, {column: 'auser:city', sort: null, direction: 'asc'}]);
    sorting = toggleSort(sorting, 'auser:city', null, true);
    expect(sorting[1].direction).toBe('desc');
    sorting = toggleSort(sorting, 'auser:city', null, true);
    expect(sorting).toEqual([name]);
    expect(toggleSort([name], 'auser:fullname', 'firstname', true))
        .toEqual([{column: 'auser:fullname', sort: 'firstname', direction: 'asc'}]);

    let many: Sort[] = [];
    for (let i = 0; i < 7; i++) {
        many = toggleSort(many, `c${i}`, null, true);
    }
    expect(many).toHaveLength(5);
});

test('fillString', () => {
    expect(fillString('{$a} rows', 5)).toBe('5 rows');
    expect(fillString('Page {$a}', '2 / 3')).toBe('Page 2 / 3');
});

test('visibleFilters, showFilter and hideFilter', () => {
    const structure: Structure = {
        columns: [], filters: [text, checkboxes, boolean, date], multisearch: 'Search',
        presetfilters: [{id: 'auser:suspended', value: null}, {id: 'auser:auth', value: {values: ['manual']}}],
        sorting: [], pagesizes: [20], pagesize: 20,
    };
    const defaults = defaultState(structure);
    expect(defaults.shown).toEqual(['auser:suspended', 'auser:auth']);
    expect(defaults.filters).toEqual({'auser:auth': {values: ['manual']}});
    let state = defaults;
    expect(isDefaultState(state, defaults)).toBe(true);
    expect(isDefaultState(state)).toBe(false);
    expect(visibleFilters(structure, state).map((filter) => filter.id)).toEqual(['auser:suspended', 'auser:auth']);
    state = hideFilter(state, boolean);
    state = hideFilter(state, checkboxes);
    expect(isDefaultState(state, defaults)).toBe(false);
    expect(isDefaultState(state)).toBe(true);
    expect(visibleFilters(structure, state)).toEqual([]);

    state = defaults;
    state = showFilter(state, 'auser:lastaccess');
    state = showFilter(state, 'auser:lastaccess');
    expect(state.shown).toEqual(['auser:suspended', 'auser:auth', 'auser:lastaccess']);
    expect(isDefaultState(state, defaults)).toBe(false);
    state = setFilter(state, text, {value: 'Brno'});
    expect(visibleFilters(structure, state).map((filter) => filter.id))
        .toEqual(['auser:suspended', 'auser:auth', 'auser:lastaccess', 'auser:city']);
    state = hideFilter(state, text);
    state = hideFilter(state, date);
    expect(isDefaultState(state, defaults)).toBe(true);

    window.sessionStorage.clear();
    expect(loadState(window.sessionStorage, 'k', defaults)).toEqual(defaults);
    saveState(window.sessionStorage, 'k', emptyState(), defaults);
    expect(loadState(window.sessionStorage, 'k', defaults)).toEqual(emptyState());
    saveState(window.sessionStorage, 'k', defaults, defaults);
    expect(window.sessionStorage.getItem('k')).toBeNull();
});

test('compactPages and rangeText', () => {
    expect(compactPages(1, 1)).toEqual([1]);
    expect(compactPages(1, 6)).toEqual([1, 2, 3, 4, 5, 6]);
    expect(compactPages(5, 9)).toEqual([1, 2, 3, 4, 5, 6, 7, 8, 9]);
    expect(compactPages(1, 50)).toEqual([1, 2, 3, 4, 5, 6, 7, null, 50]);
    expect(compactPages(5, 50)).toEqual([1, 2, 3, 4, 5, 6, 7, null, 50]);
    expect(compactPages(6, 50)).toEqual([1, null, 4, 5, 6, 7, 8, null, 50]);
    expect(compactPages(25, 50)).toEqual([1, null, 23, 24, 25, 26, 27, null, 50]);
    expect(compactPages(45, 50)).toEqual([1, null, 43, 44, 45, 46, 47, null, 50]);
    expect(compactPages(46, 50)).toEqual([1, null, 44, 45, 46, 47, 48, 49, 50]);
    expect(compactPages(50, 50)).toEqual([1, null, 44, 45, 46, 47, 48, 49, 50]);
    for (let current = 1; current <= 50; current++) {
        expect(compactPages(current, 50)).toHaveLength(9);
        expect(compactPages(current, 50)).toContain(current);
    }
    expect(rangeText('{$a->from}–{$a->to} of {$a->total}', 21, 40, 101)).toBe('21–40 of 101');
});

test('dispositionFilename', () => {
    expect(dispositionFilename(null)).toBeNull();
    expect(dispositionFilename('attachment')).toBeNull();
    expect(dispositionFilename('attachment; filename="Users 2026-11-23.csv"')).toBe('Users 2026-11-23.csv');
    expect(dispositionFilename(`attachment; filename="U_ivatel_.xlsx"; filename*=UTF-8''U%C5%BEivatel%C3%A9.xlsx`))
        .toBe('Uživatelé.xlsx');
    expect(dispositionFilename(`attachment; filename="a.ods"; filename*=UTF-8''%E0%A4%A.ods`)).toBe('a.ods');
});

test('saved filters', () => {
    const structure: Structure = {
        columns: [], filters: [text, checkboxes, boolean, date], multisearch: 'Search', presetfilters: [],
        sorting: [], pagesizes: [20], pagesize: 20, defaultpagesize: 20, pagesizepreference: null, exportformats: [],
    };
    const saved: SavedFilter[] = [
        {id: 1, name: 'Manual', filters: {'auser:auth': {values: ['nologin', 'manual']}}, problems: [], own: true},
        {id: 2, name: 'Active Brno', filters: {'auser:suspended': {value: 0}, 'auser:city': {value: 'Brno'}},
            problems: [], own: true},
        {id: 3, name: 'Active Brno again', filters: {'auser:suspended': {value: 0}, 'auser:city': {value: 'Brno'}},
            problems: [], own: true},
    ];
    expect(filtersKey(structure, {'auser:auth': {values: ['manual', 'nologin', 'manual']}}))
        .toBe(filtersKey(structure, {'auser:auth': {values: ['nologin', 'manual']}}));
    expect(filtersKey(structure, {'auser:city': {value: ' Brno '}, 'auser:lastaccess': {}}))
        .toBe(filtersKey(structure, {'auser:city': {value: 'Brno'}}));
    expect(filtersKey(structure, {'auser:city': {mode: 'exact', value: 'Brno'}}))
        .not.toBe(filtersKey(structure, {'auser:city': {value: 'Brno'}}));

    let state = {...emptyState(), multisearch: 'novak', sorting: [{column: 'auser:city', direction: 'desc' as const}]};
    expect(selectedSavedFilter(structure, state, saved)).toBeNull();
    state = applySavedFilter(state, saved[2]);
    expect(state.multisearch).toBe('novak');
    expect(state.sorting).toEqual([{column: 'auser:city', direction: 'desc'}]);
    expect(state.shown).toEqual(['auser:suspended', 'auser:city']);
    expect(matchingSavedFilters(structure, state, saved).map((item) => item.id)).toEqual([2, 3]);
    expect(selectedSavedFilter(structure, state, saved)?.id).toBe(3);
    expect(parseState(JSON.stringify(state)).savedfilter).toBe(3);
    state = setFilter(state, boolean, {value: 1});
    expect(matchingSavedFilters(structure, state, saved)).toEqual([]);
    expect(selectedSavedFilter(structure, state, saved)).toBeNull();
    state = setFilter(state, boolean, {value: 0});
    expect(selectedSavedFilter(structure, state, saved)?.id).toBe(3);
    state = applySavedFilter(state, saved[1]);
    expect(selectedSavedFilter(structure, state, saved)?.id).toBe(2);
    state = setFilter(emptyState(), checkboxes, {values: ['manual', 'nologin']});
    expect(selectedSavedFilter(structure, state, saved)?.id).toBe(1);
    expect(selectedSavedFilter(structure, {...state, savedfilter: 99}, saved)?.id).toBe(1);

    const defaults = {...emptyState(), filters: {'auser:suspended': {value: 0}}, shown: ['auser:suspended']};
    const all = [...saved, {id: 4, name: 'Active', filters: {'auser:suspended': {value: 0}}, problems: [], own: true}];
    state = applyPresetFilters({...state, multisearch: 'x', savedfilter: 1}, defaults);
    expect(state.multisearch).toBe('x');
    expect(state.savedfilter).toBeNull();
    expect(state.shown).toEqual(['auser:suspended']);
    expect(hasPresetFilters(structure, state, defaults)).toBe(true);
    expect(matchingSavedFilters(structure, state, all).map((item) => item.id)).toEqual([4]);
    expect(selectedSavedFilter(structure, state, all, defaults)).toBeNull();
    state = applySavedFilter(state, all[3]);
    expect(selectedSavedFilter(structure, state, all, defaults)?.id).toBe(4);
});

test('toggleSelected and togglePageSelected', () => {
    expect(toggleSelected([], '1', 2)).toEqual(['1']);
    expect(toggleSelected(['1', '2'], '3', 2)).toEqual(['1', '2']);
    expect(toggleSelected(['1', '2'], '1', 2)).toEqual(['2']);
    expect(togglePageSelected(['9'], ['1', '2', '3'], 3)).toEqual(['9', '1', '2']);
    expect(togglePageSelected(['1', '2'], ['1', '2'], 5)).toEqual([]);
    expect(togglePageSelected(['1'], ['1', '2'], 5)).toEqual(['1', '2']);
    expect(togglePageSelected(['9'], [], 5)).toEqual(['9']);
});

describe('actionStart', () => {
    const today = {year: 2026, month: 11, day: 26};
    test('start of day, week, month and year', () => {
        expect(actionStart('today', today, 1)).toEqual(today);
        expect(actionStart('thisweek', today, 1)).toEqual({year: 2026, month: 11, day: 23});
        expect(actionStart('thisweek', today, 0)).toEqual({year: 2026, month: 11, day: 22});
        expect(actionStart('thisweek', {year: 2026, month: 3, day: 1}, 1)).toEqual({year: 2026, month: 2, day: 23});
        expect(actionStart('thismonth', today, 1)).toEqual({year: 2026, month: 11, day: 1});
        expect(actionStart('thisyear', today, 1)).toEqual({year: 2026, month: 1, day: 1});
    });
});
