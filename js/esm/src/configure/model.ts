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
 * Data of the system report configuration editor and its pure helpers.
 *
 * @module     tool_mureport/configure/model
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import type {FilterValue} from '../state';

/** Column or filter of the configuration, titles are HTML. */
export interface ConfigItem {
    selector: string;
    title: string;
    /** Entity title, HTML, null for unknown selectors. */
    group: string | null;
    unknown: boolean;
    /** Actions column. */
    actions: boolean;
}

/** Column in the report. */
export interface ColumnEntry extends ConfigItem {
    customtitle: string | null;
    /** Flags that apply to the column. */
    flags: Record<string, boolean>;
    /** Formatters administrators may choose, empty when there is no choice; titles are HTML. */
    formatters: {id: string; title: string}[];
    /** Chosen formatter, null means the column default. */
    formatter: string | null;
    /** Default formatter of the column, null when there is no choice. */
    defaultformatter: string | null;
    /** Options of the shown formatter, titles and labels are HTML, null value means the default. */
    formatoptions: FormatOption[];
}

/** Option of column formatter, title and labels are HTML. */
export interface FormatOption {
    name: string;
    title: string;
    /** Chosen value, null means the default. */
    value: string | null;
    default: string;
    choices: {value: string; label: string}[];
}

/** Filter that is offered or may be offered. */
export interface FilterItem extends ConfigItem {
    offered: boolean;
    customtitle: string | null;
    flags: Record<string, boolean>;
    /** Filter type, null for groups and unknown selectors. */
    type: string | null;
    presetallowed: boolean;
    preset: boolean;
    presetvalue: FilterValue | null;
}

/** Answer of configure routes. */
export interface Configuration {
    reportid: number;
    revision: number;
    title: string;
    columns: {configured: boolean; entries: ColumnEntry[]; addable: ConfigItem[]};
    filters: {configured: boolean; items: FilterItem[]};
    settings: {
        configured: boolean;
        export: boolean | null;
        exportdefault: boolean;
        multisearch: boolean | null;
        multisearchlabel: string | null;
        /** Plain text. */
        multisearchlabeldefault: string;
    };
    reseturl: string;
    /** Change was refused because somebody else changed the report. */
    error?: string | null;
}

/** Change of configuration, path of configure route and body without report id and revision. */
export type ConfigChange = (path: string, body: Record<string, unknown>) => Promise<void>;

/**
 * Group items by entity in their order, groups in the order of their first item.
 *
 * @param items
 * @returns list of [group, items]
 */
export const groupItems = <T extends ConfigItem>(items: T[]): [string, T[]][] => {
    const groups = new Map<string, T[]>();
    for (const item of items) {
        const group = item.group ?? '';
        groups.set(group, [...(groups.get(group) ?? []), item]);
    }
    return [...groups.entries()];
};

/**
 * Items matching search text in title, entity or selector.
 *
 * @param items
 * @param query
 * @param plain plain text of HTML
 * @returns items
 */
export const searchItems = <T extends ConfigItem>(items: T[], query: string, plain: (html: string) => string): T[] => {
    const words = query.toLocaleLowerCase().split(/\s+/).filter((word) => word !== '');
    if (words.length === 0) {
        return items;
    }
    return items.filter((item) => {
        const text = `${plain(item.title)} ${plain(item.group ?? '')} ${item.selector}`.toLocaleLowerCase();
        return words.every((word) => text.includes(word));
    });
};

/**
 * New index of dragged column dropped before or after another column.
 *
 * @param selectors column selectors in order
 * @param dragged
 * @param target
 * @param after dropped on the right half of the target
 * @returns new index of dragged column, null when nothing moves
 */
export const dropPosition = (selectors: string[], dragged: string, target: string, after: boolean): number | null => {
    const from = selectors.indexOf(dragged);
    const to = selectors.indexOf(target);
    if (from === -1 || to === -1) {
        return null;
    }
    let position = after ? to + 1 : to;
    if (from < position) {
        position--;
    }
    return position === from ? null : position;
};
