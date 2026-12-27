var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Report preferences tab of the quarter panel, changes apply at once and are saved for the current user.
 *
 * @module     tool_mureport/report/preferences
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useId } from "react";
import { fillString } from "../state";
const Preferences = /* @__PURE__ */ __name(({ pagesizes, defaultpagesize, pagesize, strings, onPageSize }) => {
  const id = useId();
  const value = pagesize !== null && pagesizes.includes(pagesize) ? String(pagesize) : "";
  return /* @__PURE__ */ jsxDEV("div", { className: "mb-3", children: [
    /* @__PURE__ */ jsxDEV("label", { htmlFor: `${id}pagesize`, className: "form-label", children: strings.pagesize }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/preferences.tsx",
      lineNumber: 54,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV(
      "select",
      {
        id: `${id}pagesize`,
        className: "form-select form-select-sm",
        value,
        "aria-describedby": `${id}pagesizedesc`,
        onChange: (event) => onPageSize(event.target.value === "" ? null : Number(event.target.value)),
        children: [
          /* @__PURE__ */ jsxDEV("option", { value: "", children: fillString(strings.pagesizedefault, defaultpagesize) }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/preferences.tsx",
            lineNumber: 58,
            columnNumber: 17
          }),
          pagesizes.map((size) => /* @__PURE__ */ jsxDEV("option", { value: String(size), children: size }, size, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/preferences.tsx",
            lineNumber: 59,
            columnNumber: 42
          }))
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/preferences.tsx",
        lineNumber: 55,
        columnNumber: 13
      }
    ),
    /* @__PURE__ */ jsxDEV("div", { id: `${id}pagesizedesc`, className: "form-text", children: strings.pagesizedesc }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/preferences.tsx",
      lineNumber: 61,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/preferences.tsx",
    lineNumber: 53,
    columnNumber: 9
  });
}, "Preferences");
var preferences_default = Preferences;
export {
  preferences_default as default
};
//# sourceMappingURL=preferences.dev.js.map
