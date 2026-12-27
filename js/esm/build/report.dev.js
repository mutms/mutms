var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * Report shell: mounts the report view into the element rendered by tool_mureport/report_full template.
 *
 * @module     tool_mureport/report
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import config from "@moodle/lms/core/config";
import { mountReactApp } from "@moodle/lms/core/mount";
import View from "./report/view";
const initReport = /* @__PURE__ */ __name((element) => {
  if (!element) {
    return;
  }
  const data = element.dataset;
  let props;
  try {
    props = {
      reportid: Number(data.reportId),
      constraints: JSON.parse(data.constraints ?? "{}"),
      structure: JSON.parse(data.structure ?? ""),
      strings: JSON.parse(data.strings ?? "{}"),
      userid: Number(data.userid),
      sesskey: String(config.sesskey ?? ""),
      pageowner: data.pageOwner === "1",
      savedfilterid: data.savedFilterId ? Number(data.savedFilterId) : null
    };
  } catch {
    return;
  }
  mountReactApp(element, View, props, { id: "tool_mureport/report" });
}, "initReport");
export {
  initReport
};
//# sourceMappingURL=report.dev.js.map
