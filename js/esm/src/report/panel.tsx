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
 * Quarter panel: report settings in a non-modal native dialog on the right, below the navbar.
 *
 * The page stays usable, changes apply live, closing only hides the panel. Header with live count
 * stays fixed, only the tab content scrolls. The header shows the current tab, other tabs are in the menu
 * next to the close button, like navigation of small screens.
 *
 * @module     tool_mureport/report/panel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useCallback, useEffect, useRef, useState, type KeyboardEvent, type ReactNode} from 'react';
import {createPortal} from 'react-dom';
import Menu from './menu';

/** Localised texts used by the panel. */
export interface PanelStrings {
    panel: string;
    close: string;
}

/** One tab of the panel. */
export interface PanelTab {
    id: string;
    label: string;
    content: ReactNode;
}

/** Panel props. */
export interface PanelProps {
    tabs: PanelTab[];
    tab: string;
    /** Live count text. */
    count: ReactNode;
    strings: PanelStrings;
    onTab: (tab: string) => void;
    onClose: () => void;
}

/**
 * Quarter panel.
 *
 * @param props
 * @returns element
 */
const Panel = ({tabs, tab, count, strings, onTab, onClose}: PanelProps): ReactNode => {
    const dialog = useRef<HTMLDialogElement>(null);
    const heading = useRef<HTMLHeadingElement>(null);
    const menuButton = useRef<HTMLButtonElement>(null);
    const opener = useRef<Element | null>(null);
    const [menu, setMenu] = useState(false);
    const closeMenu = useCallback(() => setMenu(false), []);
    const current = tabs.find((item) => item.id === tab) ?? tabs[0];

    useEffect(() => {
        opener.current = document.activeElement;
        const element = dialog.current;
        if (element && !element.open) {
            element.show();
        }
        heading.current?.focus();
        return () => {
            const previous = opener.current;
            if (previous instanceof HTMLElement && previous.isConnected) {
                previous.focus();
            }
        };
    }, []);

    useEffect(() => {
        heading.current?.focus();
    }, [current.id]);

    const keydown = (event: KeyboardEvent<HTMLDialogElement>): void => {
        if (event.key === 'Escape' && dialog.current?.contains(event.target as Node)) {
            event.preventDefault();
            if (menu) {
                closeMenu();
            } else {
                onClose();
            }
        }
    };

    return createPortal(
        <dialog ref={dialog} className="tool_mureport-panel" aria-label={strings.panel} onKeyDown={keydown}>
            <div className="tool_mureport-panel-header">
                <div className="flex-grow-1 min-width-0">
                    <h2 ref={heading} className="h5 mb-0" tabIndex={-1}>{current.label}</h2>
                    <div className="small" aria-live="polite">{count}</div>
                </div>
                <button ref={menuButton} type="button" className="btn btn-sm btn-link tool_mureport-panel-menubutton"
                    aria-label={strings.panel} title={strings.panel} aria-haspopup="true" aria-expanded={menu}
                    onClick={() => setMenu(!menu)}>
                    <i className="icon fa fa-bars m-0" aria-hidden="true"></i>
                </button>
                <button type="button" className="btn-close" aria-label={strings.close} onClick={onClose}></button>
                {menu && (
                    <Menu anchor={menuButton} alignEnd onClose={closeMenu}>
                        {tabs.map((item) => (
                            <button key={item.id} type="button"
                                className={`dropdown-item${item.id === current.id ? ' dropdown-item-active' : ''}`}
                                aria-current={item.id === current.id ? 'true' : undefined} onClick={() => {
                                    closeMenu();
                                    onTab(item.id);
                                }}>
                                {item.label}
                            </button>
                        ))}
                    </Menu>
                )}
            </div>
            <div className="tool_mureport-panel-content">
                {current.content}
            </div>
        </dialog>,
        document.body,
    );
};

export default Panel;
