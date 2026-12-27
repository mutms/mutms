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
 * Report shell: mounts the report view into the element rendered by tool_mureport/report_full template.
 *
 * @module     tool_mureport/report
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import config from '@moodle/lms/core/config';
import {mountReactApp} from '@moodle/lms/core/mount';
import View, {type ViewProps} from './report/view';
import type {Structure} from './state';

/**
 * Mount the report view.
 *
 * @param element shell element with data attributes
 */
export const initReport = (element: HTMLElement | null): void => {
    if (!element) {
        return;
    }
    const data = element.dataset;
    let props: ViewProps;
    try {
        props = {
            reportid: Number(data.reportId),
            constraints: JSON.parse(data.constraints ?? '{}') as Record<string, unknown>,
            structure: JSON.parse(data.structure ?? '') as Structure,
            strings: JSON.parse(data.strings ?? '{}') as ViewProps['strings'],
            userid: Number(data.userid),
            sesskey: String(config.sesskey ?? ''),
            pageowner: data.pageOwner === '1',
            savedfilterid: data.savedFilterId ? Number(data.savedFilterId) : null,
        };
    } catch {
        return;
    }
    mountReactApp(element, View, props, {id: 'tool_mureport/report'});
};
