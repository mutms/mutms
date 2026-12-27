var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Dialog with SQL of the report for administrators with developer debugging, the SQL is never executed.
 *
 * @module     tool_mureport/report/debugsql
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useId, useRef, useState } from "react";
import { requireAsync } from "@moodle/lms/core/amd";
import { createPortal } from "react-dom";
const DebugSql = /* @__PURE__ */ __name(({ load, dberror, strings, onClose }) => {
  const dialog = useRef(null);
  const [answer, setAnswer] = useState(null);
  const id = useId().replace(/:/g, "");
  useEffect(() => {
    dialog.current?.showModal();
    const element = dialog.current;
    requireAsync("core/toast").then((toast) => element ? toast.addToastRegion(element) : void 0).then(() => requireAsync("core/copy_to_clipboard")).catch(() => void 0);
    load().then(setAnswer).catch((e) => setAnswer({ queries: [], error: String(e) }));
  }, [load]);
  return createPortal(
    /* @__PURE__ */ jsxDEV("dialog", { ref: dialog, className: "tool_mureport-debugsql", "aria-label": strings.debugsql, onClose, children: [
      /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center mb-2", children: [
        /* @__PURE__ */ jsxDEV("h3", { className: "h5 mb-0", children: strings.debugsql }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
          lineNumber: 82,
          columnNumber: 17
        }),
        /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: "btn-close ms-auto",
            "aria-label": strings.close,
            title: strings.close,
            onClick: () => dialog.current?.close()
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
            lineNumber: 83,
            columnNumber: 17
          }
        )
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
        lineNumber: 81,
        columnNumber: 13
      }),
      dberror && /* @__PURE__ */ jsxDEV("pre", { className: "alert alert-danger small", children: dberror }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
        lineNumber: 86,
        columnNumber: 25
      }),
      !answer && /* @__PURE__ */ jsxDEV("div", { className: "text-muted", children: strings.loading }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
        lineNumber: 87,
        columnNumber: 25
      }),
      answer?.error && /* @__PURE__ */ jsxDEV("pre", { className: "alert alert-danger small", children: answer.error }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
        lineNumber: 88,
        columnNumber: 31
      }),
      answer?.queries.map((query) => /* @__PURE__ */ jsxDEV("section", { className: "mb-3", "data-query": query.name, children: [
        /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center mb-1", children: [
          /* @__PURE__ */ jsxDEV("h4", { className: "h6 mb-0", children: query.name }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
            lineNumber: 92,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              className: "btn btn-sm btn-link ms-auto",
              "data-action": "copytoclipboard",
              "data-clipboard-target": `#${id}${query.name}`,
              "data-clipboard-success-message": strings.textcopiedtoclipboard,
              children: [
                /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-copy fa-fw", "aria-hidden": "true" }, void 0, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
                  lineNumber: 96,
                  columnNumber: 29
                }),
                strings.copytoclipboard
              ]
            },
            void 0,
            true,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
              lineNumber: 93,
              columnNumber: 25
            }
          )
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
          lineNumber: 91,
          columnNumber: 21
        }),
        /* @__PURE__ */ jsxDEV("pre", { id: `${id}${query.name}`, className: "border rounded p-2 small tool_mureport-debugsql-sql", children: query.sql.trim() }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
          lineNumber: 99,
          columnNumber: 21
        })
      ] }, query.name, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
        lineNumber: 90,
        columnNumber: 17
      }))
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/debugsql.tsx",
      lineNumber: 80,
      columnNumber: 9
    }),
    document.body
  );
}, "DebugSql");
var debugsql_default = DebugSql;
export {
  debugsql_default as default
};
//# sourceMappingURL=debugsql.dev.js.map
