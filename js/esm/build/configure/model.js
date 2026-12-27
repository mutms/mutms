/**
 * Data of the system report configuration editor and its pure helpers.
 *
 * @module     tool_mureport/configure/model
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const s=e=>{const n=new Map;for(const r of e){const o=r.group??"";n.set(o,[...n.get(o)??[],r])}return[...n.entries()]},a=(e,n,r)=>{const o=n.toLocaleLowerCase().split(/\s+/).filter(t=>t!=="");return o.length===0?e:e.filter(t=>{const i=`${r(t.title)} ${r(t.group??"")} ${t.selector}`.toLocaleLowerCase();return o.every(l=>i.includes(l))})},g=(e,n,r,o)=>{const t=e.indexOf(n),i=e.indexOf(r);if(t===-1||i===-1)return null;let l=o?i+1:i;return t<l&&l--,l===t?null:l};export{g as dropPosition,s as groupItems,a as searchItems};
