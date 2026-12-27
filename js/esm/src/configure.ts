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
 * Configuration page shell: mounts the configuration editor into the element rendered by
 * tool_mureport/report_configure template.
 *
 * @module     tool_mureport/configure
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {mountReactApp} from '@moodle/lms/core/mount';
import Editor, {type EditorProps} from './configure/editor';

/**
 * Mount the configuration editor.
 *
 * @param element shell element with data attributes
 */
export const initConfigure = (element: HTMLElement | null): void => {
    if (!element) {
        return;
    }
    let props: EditorProps;
    try {
        props = {
            reportid: Number(element.dataset.reportId),
            strings: JSON.parse(element.dataset.strings ?? '{}') as EditorProps['strings'],
        };
    } catch {
        return;
    }
    mountReactApp(element, Editor, props, {id: 'tool_mureport/configure'});
};
