import i from"@moodle/lms/core/pending";/**
 * Shell of picker panels: a native modal dialog over the right half of the screen, the page stays visible on the left.
 *
 * It is not a muform dialog, so it also works over forms shown in muform dialogs: modal dialogs are in the
 * top layer and only the top one closes with Escape. Families of pickers render their panel component into it,
 * see tool_mulib\picker\base.
 *
 * @module     tool_mulib/picker/panel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const s="tool_mulib-picker-panel",a=n=>{const e=document.createElement("dialog");e.className=s,e.setAttribute("aria-label",n.label),document.body.append(e);let o=null,t=null;const l=()=>{t??=new i("tool_mulib/picker:close"),e.close()};return e.addEventListener("cancel",()=>{t??=new i("tool_mulib/picker:close")}),e.addEventListener("close",()=>{o?.(),e.remove(),n.onClosed?.(),t?.resolve(),t=null}),e.addEventListener("mousedown",r=>{r.target===e&&l()}),o=n.mount(e,l),e.showModal(),e},d=n=>{const e=document.createElement("div");return e.innerHTML=n,(e.textContent??"").replace(/\s+/g," ").trim()};export{s as PANEL_CLASS,d as labelText,a as openPanel};
