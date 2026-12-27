/**
 * Find where each slide sits in the Markdown. The rules match
 * `mod_mudeck\local\part::count_slides()` on the server; keep the two in step.
 *
 * @module     mod_mudeck/source
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const f=/^\s*---\r?\n[\s\S]*?\r?\n---[ \t]*(\r?\n|$)/,g=/^[ \t]{0,3}(\x60{3,}|~{3,})/,h=/^[ \t]{0,3}(-{3,}|_{3,}|\*{3,})[ \t]*$/,b=/^[ \t]{0,3}([#>|]|[-*+][ \t]|\d+[.)][ \t])/;function m(n,e,t){return t===null&&e&&h.test(n)}function p(n){return n.trim()===""||b.test(n)}function c(n,e){const t=n.match(g);if(!t)return e;const r=t[1].slice(0,3);return e===null?r:e===r?null:e}function k(n){let e=null;return n.map(t=>{const r=c(t,e),l=e!==null||r!==null;return e=r,l})}function d(n){const e=n.match(f);let t=e?e[0].length:0;const r=[];let l=null,s=!0;for(;t<=n.length;){const o=n.indexOf(`
`,t),a=o===-1?n.length:o,i=n.slice(t,a).replace(/\r$/,""),u=c(i,l);if(u!==l?(l=u,s=!1):m(i,s,l)?(r.push(t),s=!1):s=p(i),o===-1)break;t=o+1}return r}function E(n,e){const t=d(n),r=Math.min(Math.max(e,1),t.length+1);if(r>t.length)return n.length;const l=t[r-1];return l>0&&n.charAt(l-1)===`
`?l-1:l}export{k as fencedLines,m as isBreak,p as opensBreak,d as slideBreaks,E as slideEnd};
