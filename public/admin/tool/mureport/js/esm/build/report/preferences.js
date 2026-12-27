import{useId as p}from"react";import{fillString as d}from"../state";import{jsx as r,jsxs as l}from"react/jsx-runtime";/**
 * Report preferences tab of the quarter panel, changes apply at once and are saved for the current user.
 *
 * @module     tool_mureport/report/preferences
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const g=({pagesizes:i,defaultpagesize:n,pagesize:s,strings:t,onPageSize:o})=>{const a=p(),c=s!==null&&i.includes(s)?String(s):"";return l("div",{className:"mb-3",children:[r("label",{htmlFor:`${a}pagesize`,className:"form-label",children:t.pagesize}),l("select",{id:`${a}pagesize`,className:"form-select form-select-sm",value:c,"aria-describedby":`${a}pagesizedesc`,onChange:e=>o(e.target.value===""?null:Number(e.target.value)),children:[r("option",{value:"",children:d(t.pagesizedefault,n)}),i.map(e=>r("option",{value:String(e),children:e},e))]}),r("div",{id:`${a}pagesizedesc`,className:"form-text",children:t.pagesizedesc})]})};var f=g;export{f as default};
