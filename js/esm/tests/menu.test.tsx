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

import {act, useRef, useState} from 'react';
import {createRoot, type Root} from 'react-dom/client';
import Menu from '../src/report/menu';

jest.mock('@moodle/lms/tool_mulib/picker/panel', () => ({
    __esModule: true,
    PANEL_CLASS: 'tool_mulib-picker-panel',
}));

(globalThis as unknown as {IS_REACT_ACT_ENVIRONMENT: boolean}).IS_REACT_ACT_ENVIRONMENT = true;

/** Mounted root. */
let root: Root | null = null;

/** Container of the root. */
let container: HTMLElement;

/**
 * Button with a menu of three items, a search popover when requested.
 *
 * @param props
 * @param props.search
 * @returns element
 */
const Example = ({search = false}: {search?: boolean}) => {
    const [open, setOpen] = useState(false);
    const button = useRef<HTMLButtonElement>(null);
    return (
        <>
            <button ref={button} type="button" id="anchor" onClick={() => setOpen(!open)}>Open</button>
            <button type="button" id="after">After</button>
            {open && (
                <Menu anchor={button} onClose={() => setOpen(false)}>
                    {search && <input type="search" id="search" autoFocus />}
                    <button type="button" className="dropdown-item" id="one">One</button>
                    <button type="button" className="dropdown-item" id="two">Two</button>
                    <button type="button" className="dropdown-item" id="three">Three</button>
                </Menu>
            )}
        </>
    );
};

/**
 * Mount the example and open the menu.
 *
 * @param search
 */
const openMenu = (search = false): void => {
    act(() => {
        root!.render(<Example search={search} />);
    });
    act(() => {
        document.getElementById('anchor')!.click();
    });
};

/**
 * Press key on the focused element.
 *
 * @param key
 * @param shiftKey
 * @returns true when the default action was not prevented
 */
const press = (key: string, shiftKey = false): boolean => {
    let result = true;
    act(() => {
        const event = new KeyboardEvent('keydown', {key, shiftKey, bubbles: true, cancelable: true});
        result = document.activeElement!.dispatchEvent(event);
    });
    return result;
};

beforeEach(() => {
    container = document.createElement('div');
    document.body.append(container);
    root = createRoot(container);
});

afterEach(() => {
    act(() => root?.unmount());
    root = null;
    container.remove();
});

describe('report menu keyboard', () => {
    test('first item is focused and arrows move between items', () => {
        openMenu();
        expect(document.activeElement?.id).toBe('one');
        expect(press('ArrowDown')).toBe(false);
        expect(document.activeElement?.id).toBe('two');
        press('End');
        expect(document.activeElement?.id).toBe('three');
        press('ArrowDown');
        expect(document.activeElement?.id).toBe('one');
        press('ArrowUp');
        expect(document.activeElement?.id).toBe('three');
        press('Home');
        expect(document.activeElement?.id).toBe('one');
    });

    test('Tab and Escape close the menu and return to the button', () => {
        openMenu();
        expect(press('Tab')).toBe(true);
        expect(document.querySelector('.tool_mureport-menu')).toBeNull();
        expect(document.activeElement?.id).toBe('anchor');

        act(() => {
            document.getElementById('anchor')!.click();
        });
        expect(press('Tab', true)).toBe(false);
        expect(document.querySelector('.tool_mureport-menu')).toBeNull();
        expect(document.activeElement?.id).toBe('anchor');

        act(() => {
            document.getElementById('anchor')!.click();
        });
        press('Escape');
        expect(document.querySelector('.tool_mureport-menu')).toBeNull();
        expect(document.activeElement?.id).toBe('anchor');
    });

    test('focused search stays focused and ArrowDown moves to the first item', () => {
        openMenu(true);
        expect(document.activeElement?.id).toBe('search');
        press('ArrowDown');
        expect(document.activeElement?.id).toBe('one');
    });
});
