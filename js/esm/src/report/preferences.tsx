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
 * Report preferences tab of the quarter panel, changes apply at once and are saved for the current user.
 *
 * @module     tool_mureport/report/preferences
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useId, type ReactNode} from 'react';
import {fillString} from '../state';

/** Localised texts used by the tab. */
export interface PreferencesStrings {
    pagesize: string;
    pagesizedefault: string;
    pagesizedesc: string;
}

/** Tab props. */
export interface PreferencesProps {
    pagesizes: number[];
    defaultpagesize: number;
    /** Page size preference, null means report default. */
    pagesize: number | null;
    strings: PreferencesStrings;
    onPageSize: (pagesize: number | null) => void;
}

/**
 * Report preferences tab.
 *
 * @param props
 * @returns element
 */
const Preferences = ({pagesizes, defaultpagesize, pagesize, strings, onPageSize}: PreferencesProps): ReactNode => {
    const id = useId();
    const value = pagesize !== null && pagesizes.includes(pagesize) ? String(pagesize) : '';
    return (
        <div className="mb-3">
            <label htmlFor={`${id}pagesize`} className="form-label">{strings.pagesize}</label>
            <select id={`${id}pagesize`} className="form-select form-select-sm" value={value}
                aria-describedby={`${id}pagesizedesc`}
                onChange={(event) => onPageSize(event.target.value === '' ? null : Number(event.target.value))}>
                <option value="">{fillString(strings.pagesizedefault, defaultpagesize)}</option>
                {pagesizes.map((size) => <option key={size} value={String(size)}>{size}</option>)}
            </select>
            <div id={`${id}pagesizedesc`} className="form-text">{strings.pagesizedesc}</div>
        </div>
    );
};

export default Preferences;
