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
 * Picker filters of a report: values picked in the report filter values picker panel, labels of selected values.
 *
 * @module     tool_mureport/report/picker
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Fetch from '@moodle/lms/core/fetch';
import {mountReactApp} from '@moodle/lms/core/mount';
import Pending from '@moodle/lms/core/pending';
import {openPanel, type PickerSource} from '@moodle/lms/tool_mulib/picker/panel';
import Panel, {type Strings as PanelStrings} from '../picker/filtervalue/panel';
import type {FilterInfo, Option} from '../state';
import type {PickerOpener} from './filters';

/** Localised texts of picker panels. */
export interface PickerStrings {
    close: string;
    loading: string;
    next: string;
    noresults: string;
    optionsearch: string;
    pickeraddselected: string;
    pickerfound: string;
    pickeroverflow: string;
    pickerselectrow: string;
    previous: string;
}

/**
 * Picker source of a report filter, the server makes the report again from its address.
 *
 * @param reportid
 * @param constraints
 * @param filter
 * @returns source
 */
export const pickerSource = (reportid: number, constraints: Record<string, unknown>, filter: FilterInfo): PickerSource => ({
    'class': 'tool_mureport\\picker\\filtervalue\\report_filter',
    args: [reportid, JSON.stringify(constraints), filter.id],
});

/**
 * Plain text of label HTML.
 *
 * @param html
 * @returns text
 */
const text = (html: string): string => {
    const div = document.createElement('div');
    div.innerHTML = html;
    return div.textContent ?? '';
};

/**
 * Opener of picker panels of a report.
 *
 * @param reportid
 * @param constraints
 * @param strings
 * @returns opener resolving picked values with labels
 */
export const createPickerOpener = (
    reportid: number, constraints: Record<string, unknown>, strings: PickerStrings,
): PickerOpener => (filter, selected) => new Promise<Option[]>((resolve) => {
    let picked: Option[] = [];
    const panelStrings: PanelStrings = {
        addselected: strings.pickeraddselected,
        close: strings.close,
        found: strings.pickerfound,
        next: strings.next,
        noresults: strings.noresults,
        overflow: strings.pickeroverflow,
        previous: strings.previous,
        search: strings.optionsearch,
        searching: strings.loading,
        selectrow: strings.pickerselectrow,
        title: text(filter.title),
    };
    openPanel({
        label: panelStrings.title,
        mount: (dialog, close) => mountReactApp(dialog, Panel, {
            source: pickerSource(reportid, constraints, filter),
            multiple: true,
            selected,
            strings: panelStrings,
            onPick: (items) => {
                picked = items;
                close();
            },
            onClose: close,
        }, {id: 'tool_mureport-picker'}),
        onClosed: () => resolve(picked),
    });
});

/**
 * Labels of selected values of a picker filter, values the viewer may not pick are left out.
 *
 * @param reportid
 * @param constraints
 * @param filter
 * @param values
 * @returns options
 */
export const loadPickerLabels = async(
    reportid: number, constraints: Record<string, unknown>, filter: FilterInfo, values: string[],
): Promise<Option[]> => {
    if (!values.length) {
        return [];
    }
    const source = pickerSource(reportid, constraints, filter);
    const pending = new Pending('tool_mureport/picker/filtervalue/labels');
    try {
        const response = await Fetch.performPost('tool_mureport', 'webui/picker/filtervalue/labels', {
            body: {source: source.class, args: source.args, values},
        });
        const data = await response.json() as {labels: Record<string, string>};
        return Object.entries(data.labels).map(([value, label]) => ({value, label}));
    } finally {
        pending.resolve();
    }
};
