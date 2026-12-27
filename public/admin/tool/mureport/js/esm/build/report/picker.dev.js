var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * Picker filters of a report: values picked in the report filter values picker panel, labels of selected values.
 *
 * @module     tool_mureport/report/picker
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Fetch from "@moodle/lms/core/fetch";
import { mountReactApp } from "@moodle/lms/core/mount";
import Pending from "@moodle/lms/core/pending";
import { openPanel } from "@moodle/lms/tool_mulib/picker/panel";
import Panel from "../picker/filtervalue/panel";
const pickerSource = /* @__PURE__ */ __name((reportid, constraints, filter) => ({
  "class": "tool_mureport\\picker\\filtervalue\\report_filter",
  args: [reportid, JSON.stringify(constraints), filter.id]
}), "pickerSource");
const text = /* @__PURE__ */ __name((html) => {
  const div = document.createElement("div");
  div.innerHTML = html;
  return div.textContent ?? "";
}, "text");
const createPickerOpener = /* @__PURE__ */ __name((reportid, constraints, strings) => (filter, selected) => new Promise((resolve) => {
  let picked = [];
  const panelStrings = {
    addselected: strings.pickeraddselected,
    close: strings.close,
    found: strings.pickerfound,
    next: strings.next,
    noresults: strings.noresults,
    overflow: strings.pickeroverflow,
    previous: strings.previous,
    search: strings.optionsearch,
    searching: strings.loading,
    selectrow: strings.pickerselectrow,
    title: text(filter.title)
  };
  openPanel({
    label: panelStrings.title,
    mount: /* @__PURE__ */ __name((dialog, close) => mountReactApp(dialog, Panel, {
      source: pickerSource(reportid, constraints, filter),
      multiple: true,
      selected,
      strings: panelStrings,
      onPick: /* @__PURE__ */ __name((items) => {
        picked = items;
        close();
      }, "onPick"),
      onClose: close
    }, { id: "tool_mureport-picker" }), "mount"),
    onClosed: /* @__PURE__ */ __name(() => resolve(picked), "onClosed")
  });
}), "createPickerOpener");
const loadPickerLabels = /* @__PURE__ */ __name(async (reportid, constraints, filter, values) => {
  if (!values.length) {
    return [];
  }
  const source = pickerSource(reportid, constraints, filter);
  const pending = new Pending("tool_mureport/picker/filtervalue/labels");
  try {
    const response = await Fetch.performPost("tool_mureport", "webui/picker/filtervalue/labels", {
      body: { source: source.class, args: source.args, values }
    });
    const data = await response.json();
    return Object.entries(data.labels).map(([value, label]) => ({ value, label }));
  } finally {
    pending.resolve();
  }
}, "loadPickerLabels");
export {
  createPickerOpener,
  loadPickerLabels,
  pickerSource
};
//# sourceMappingURL=picker.dev.js.map
