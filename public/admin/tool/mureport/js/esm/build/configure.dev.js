var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * Configuration page shell: mounts the configuration editor into the element rendered by
 * tool_mureport/report_configure template.
 *
 * @module     tool_mureport/configure
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { mountReactApp } from "@moodle/lms/core/mount";
import Editor from "./configure/editor";
const initConfigure = /* @__PURE__ */ __name((element) => {
  if (!element) {
    return;
  }
  let props;
  try {
    props = {
      reportid: Number(element.dataset.reportId),
      strings: JSON.parse(element.dataset.strings ?? "{}")
    };
  } catch {
    return;
  }
  mountReactApp(element, Editor, props, { id: "tool_mureport/configure" });
}, "initConfigure");
export {
  initConfigure
};
//# sourceMappingURL=configure.dev.js.map
