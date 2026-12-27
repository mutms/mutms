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

import {dropPosition, groupItems, searchItems, type ConfigItem} from '../src/configure/model';

const item = (selector: string, title: string, group: string | null): ConfigItem => ({
    selector, title, group, unknown: group === null, actions: false,
});

const plain = (html: string): string => html.replace(/<[^>]*>/g, '');

describe('configure model', () => {
    const items = [
        item('auser:email', 'Email address', 'User'),
        item('creator:email', 'Email address', 'Creator'),
        item('auser:city', '<b>City</b>/town', 'User'),
        item('auser:gone', 'Unknown: auser:gone', null),
    ];

    test('groupItems keeps order of first items', () => {
        expect(groupItems(items).map(([group, list]) => [group, list.map((entry) => entry.selector)])).toEqual([
            ['User', ['auser:email', 'auser:city']],
            ['Creator', ['creator:email']],
            ['', ['auser:gone']],
        ]);
    });

    test('searchItems matches all words in title, group or selector', () => {
        expect(searchItems(items, '', plain)).toBe(items);
        expect(searchItems(items, 'email creator', plain).map((entry) => entry.selector)).toEqual(['creator:email']);
        expect(searchItems(items, 'CITY/town', plain).map((entry) => entry.selector)).toEqual(['auser:city']);
        expect(searchItems(items, 'auser:gone', plain).map((entry) => entry.selector)).toEqual(['auser:gone']);
        expect(searchItems(items, 'nothing', plain)).toEqual([]);
    });

    test('dropPosition inserts dragged column before or after target', () => {
        const selectors = ['a', 'b', 'c', 'd'];
        expect(dropPosition(selectors, 'a', 'c', false)).toBe(1);
        expect(dropPosition(selectors, 'a', 'c', true)).toBe(2);
        expect(dropPosition(selectors, 'a', 'd', true)).toBe(3);
        expect(dropPosition(selectors, 'd', 'b', false)).toBe(1);
        expect(dropPosition(selectors, 'd', 'a', false)).toBe(0);
        expect(dropPosition(selectors, 'd', 'b', true)).toBe(2);
        expect(dropPosition(selectors, 'b', 'b', true)).toBeNull();
        expect(dropPosition(selectors, 'b', 'a', true)).toBeNull();
        expect(dropPosition(selectors, 'b', 'c', false)).toBeNull();
        expect(dropPosition(selectors, 'x', 'b', false)).toBeNull();
    });
});
