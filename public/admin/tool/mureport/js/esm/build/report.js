import s from"@moodle/lms/core/config";import{mountReactApp as o}from"@moodle/lms/core/mount";import i from"./report/view";/**
 * Report shell: mounts the report view into the element rendered by tool_mureport/report_full template.
 *
 * @module     tool_mureport/report
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const u=t=>{if(!t)return;const r=t.dataset;let e;try{e={reportid:Number(r.reportId),constraints:JSON.parse(r.constraints??"{}"),structure:JSON.parse(r.structure??""),strings:JSON.parse(r.strings??"{}"),userid:Number(r.userid),sesskey:String(s.sesskey??""),pageowner:r.pageOwner==="1",savedfilterid:r.savedFilterId?Number(r.savedFilterId):null}}catch{return}o(t,i,e,{id:"tool_mureport/report"})};export{u as initReport};
