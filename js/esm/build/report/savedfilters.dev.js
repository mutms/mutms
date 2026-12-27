var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Saved filters button next to the count showing the selected saved filter, selecting and managing
 * is in the Saved filters tab of the quarter panel.
 *
 * @module     tool_mureport/report/savedfilters
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useState } from "react";
const plainText = /* @__PURE__ */ __name((html) => {
  const div = document.createElement("div");
  div.innerHTML = html;
  return div.textContent ?? "";
}, "plainText");
const NameForm = /* @__PURE__ */ __name(({ label, value, strings, className = "px-3 py-2", onSubmit, onCancel }) => {
  const [name, setName] = useState(value);
  return /* @__PURE__ */ jsxDEV("form", { className, onSubmit: (event) => {
    event.preventDefault();
    if (name.trim() !== "") {
      onSubmit(name.trim());
    }
  }, onKeyDown: (event) => {
    if (event.key === "Escape") {
      event.stopPropagation();
      event.preventDefault();
      onCancel();
    }
  }, children: [
    /* @__PURE__ */ jsxDEV("label", { className: "form-label small mb-1 d-block", children: [
      label,
      /* @__PURE__ */ jsxDEV(
        "input",
        {
          type: "text",
          className: "form-control form-control-sm mt-1",
          autoFocus: true,
          maxLength: 254,
          value: name,
          onChange: (event) => setName(event.target.value)
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
          lineNumber: 94,
          columnNumber: 17
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
      lineNumber: 93,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex gap-2 justify-content-end", children: [
      /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-link", onClick: onCancel, children: strings.cancel }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
        lineNumber: 98,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("button", { type: "submit", className: "btn btn-sm btn-primary", disabled: name.trim() === "", children: strings.save }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
        lineNumber: 99,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
      lineNumber: 97,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
    lineNumber: 81,
    columnNumber: 9
  });
}, "NameForm");
const SavedFilters = /* @__PURE__ */ __name(({ selected, expanded, strings, onOpen }) => /* @__PURE__ */ jsxDEV(
  "button",
  {
    type: "button",
    className: "btn btn-sm btn-link tool_mureport-savedfilters-button",
    "aria-haspopup": "dialog",
    "aria-expanded": expanded,
    onClick: onOpen,
    children: [
      selected ? /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: selected.name } }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
        lineNumber: 114,
        columnNumber: 21
      }) : strings.savedfilters,
      selected && selected.problems.length > 0 && /* @__PURE__ */ jsxDEV("span", { className: "text-warning ms-1", title: strings.savedfilterproblems, children: "\u26A0" }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
        lineNumber: 116,
        columnNumber: 13
      }),
      " \u25BE"
    ]
  },
  void 0,
  true,
  {
    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilters.tsx",
    lineNumber: 112,
    columnNumber: 5
  }
), "SavedFilters");
var savedfilters_default = SavedFilters;
export {
  NameForm,
  savedfilters_default as default,
  plainText
};
//# sourceMappingURL=savedfilters.dev.js.map
