import{mountReactApp as o}from"@moodle/lms/core/mount";import i from"./configure/editor";/**
 * Configuration page shell: mounts the configuration editor into the element rendered by
 * tool_mureport/report_configure template.
 *
 * @module     tool_mureport/configure
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const d=r=>{if(!r)return;let t;try{t={reportid:Number(r.dataset.reportId),strings:JSON.parse(r.dataset.strings??"{}")}}catch{return}o(r,i,t,{id:"tool_mureport/configure"})};export{d as initConfigure};
