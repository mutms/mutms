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
 * Saved filters button next to the count showing the selected saved filter, selecting and managing
 * is in the Saved filters tab of the quarter panel.
 *
 * @module     tool_mureport/report/savedfilters
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useState, type ReactNode} from 'react';
import type {SavedFilter} from '../state';

/** Localised texts used by saved filters. */
export interface SavedFiltersStrings {
    savedfilters: string;
    savedfiltersave: string;
    savedfiltername: string;
    savedfilternone: string;
    savedfilterproblems: string;
    save: string;
    cancel: string;
}

/** Button props. */
export interface SavedFiltersProps {
    selected: SavedFilter | null;
    /** Saved filters tab of the quarter panel is open. */
    expanded: boolean;
    strings: SavedFiltersStrings;
    onOpen: () => void;
}

/**
 * Plain text of HTML.
 *
 * @param html
 * @returns text
 */
export const plainText = (html: string): string => {
    const div = document.createElement('div');
    div.innerHTML = html;
    return div.textContent ?? '';
};

/**
 * Small form with one name field.
 *
 * @param props
 * @param props.label
 * @param props.value
 * @param props.strings
 * @param props.className
 * @param props.onSubmit
 * @param props.onCancel
 * @returns element
 */
export const NameForm = ({label, value, strings, className = 'px-3 py-2', onSubmit, onCancel}: {
    label: string;
    value: string;
    strings: {save: string; cancel: string};
    className?: string;
    onSubmit: (name: string) => void;
    onCancel: () => void;
}): ReactNode => {
    const [name, setName] = useState(value);
    return (
        <form className={className} onSubmit={(event) => {
            event.preventDefault();
            if (name.trim() !== '') {
                onSubmit(name.trim());
            }
        }} onKeyDown={(event) => {
            if (event.key === 'Escape') {
                event.stopPropagation();
                event.preventDefault();
                onCancel();
            }
        }}>
            <label className="form-label small mb-1 d-block">{label}
                <input type="text" className="form-control form-control-sm mt-1" autoFocus maxLength={254} value={name}
                    onChange={(event) => setName(event.target.value)} />
            </label>
            <div className="d-flex gap-2 justify-content-end">
                <button type="button" className="btn btn-sm btn-link" onClick={onCancel}>{strings.cancel}</button>
                <button type="submit" className="btn btn-sm btn-primary" disabled={name.trim() === ''}>{strings.save}</button>
            </div>
        </form>
    );
};

/**
 * Saved filters button, it opens the Saved filters tab of the quarter panel.
 *
 * @param props
 * @returns element
 */
const SavedFilters = ({selected, expanded, strings, onOpen}: SavedFiltersProps): ReactNode => (
    <button type="button" className="btn btn-sm btn-link tool_mureport-savedfilters-button" aria-haspopup="dialog"
        aria-expanded={expanded} onClick={onOpen}>
        {selected ? <span dangerouslySetInnerHTML={{__html: selected.name}} /> : strings.savedfilters}
        {selected && selected.problems.length > 0 && (
            <span className="text-warning ms-1" title={strings.savedfilterproblems}>⚠</span>
        )}
        {' ▾'}
    </button>
);

export default SavedFilters;
