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
 * Marp's MathJax setup with MathJax's safe extension, as Moodle's own MathJax filter loads it.
 *
 * The safe extension filters what the TeX html commands (\href, \class, \cssId, \style, \data)
 * produce, the slide sanitiser checks the result again.
 */

import {SafeHandler} from '@mathjax/src/mjs/ui/safe/SafeHandler.js';
import {mathjax as marpMathjax} from '../../../node_modules/@marp-team/marp-core/lib/internals/mathjax.mjs';

let safe = false;

export const mathjax = () => {
    const setup = marpMathjax();
    if (!safe) {
        // The handler is shared and changed in place, before Marp creates its document.
        SafeHandler(setup.handler);
        safe = true;
    }
    return setup;
};
