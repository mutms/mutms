var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Bulk actions: menu that starts bulk mode for one action, selection bar, leaving page warning
 * and toasts of notifications queued by actions.
 *
 * The action is picked first, only rows where it applies get a checkbox. The selection is kept
 * in memory only, it accumulates across paging, sorting and filtering.
 *
 * @module     tool_mureport/report/bulk
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import config from "@moodle/lms/core/config";
import Pending from "@moodle/lms/core/pending";
import { requireAsync } from "@moodle/lms/core/amd";
import { useCallback, useEffect, useRef, useState } from "react";
import { fillString, togglePageSelected, toggleSelected } from "../state";
import Menu from "./menu";
import { plainText } from "./savedfilters";
const showNotifications = /* @__PURE__ */ __name((notifications) => {
  if (!notifications?.length) {
    return;
  }
  requireAsync("core/toast").then((toast) => Promise.all(notifications.map((item) => toast.add(item.message, {
    type: item.type === "error" ? "danger" : item.type
  })))).catch(() => void 0);
}, "showNotifications");
const useLeaveWarning = /* @__PURE__ */ __name((active) => {
  useEffect(() => {
    if (!active || config.behatsiterunning) {
      return void 0;
    }
    const warn = /* @__PURE__ */ __name((event) => {
      event.preventDefault();
    }, "warn");
    window.addEventListener("beforeunload", warn);
    return () => window.removeEventListener("beforeunload", warn);
  }, [active]);
}, "useLeaveWarning");
const useBulk = /* @__PURE__ */ __name((max) => {
  const [action, setAction] = useState(null);
  const [selected, setSelected] = useState([]);
  useLeaveWarning(selected.length > 0);
  return {
    action,
    selected,
    start: setAction,
    cancel: /* @__PURE__ */ __name(() => {
      setSelected([]);
      setAction(null);
    }, "cancel"),
    clear: /* @__PURE__ */ __name(() => setSelected([]), "clear"),
    toggle: /* @__PURE__ */ __name((id) => setSelected((previous) => toggleSelected(previous, id, max)), "toggle"),
    togglePage: /* @__PURE__ */ __name((ids) => setSelected((previous) => togglePageSelected(previous, ids, max)), "togglePage")
  };
}, "useBulk");
const openBulkDialog = /* @__PURE__ */ __name((action, selected, trigger, onSubmitted) => {
  trigger.addEventListener("muform:dialog-submitted", onSubmitted, { once: true });
  const pending = new Pending("tool_mureport/report:bulkdialog");
  import("@moodle/lms/tool_mulib/muform/dialog").then(({ open }) => {
    const closed = open({
      url: action.url,
      title: plainText(action.title),
      size: action.dialog,
      action: "nothing",
      trigger,
      data: { [action.parameter]: selected.join(",") }
    });
    pending.resolve();
    return closed;
  }).then(() => trigger.removeEventListener("muform:dialog-submitted", onSubmitted)).catch(() => {
    pending.resolve();
    trigger.removeEventListener("muform:dialog-submitted", onSubmitted);
  });
}, "openBulkDialog");
const BulkMenu = /* @__PURE__ */ __name(({ actions, strings, onPick }) => {
  const [open, setOpen] = useState(false);
  const button = useRef(null);
  const close = useCallback(() => setOpen(false), []);
  if (actions.length === 0) {
    return null;
  }
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        ref: button,
        type: "button",
        className: "btn btn-link btn-sm tool_mureport-bulkmenu",
        "aria-haspopup": "true",
        "aria-expanded": open,
        onClick: () => setOpen(!open),
        children: [
          strings.bulkactions,
          " ",
          /* @__PURE__ */ jsxDEV("span", { "aria-hidden": "true", children: "\u25BE" }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
            lineNumber: 173,
            columnNumber: 39
          })
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
        lineNumber: 171,
        columnNumber: 13
      }
    ),
    open && /* @__PURE__ */ jsxDEV(Menu, { anchor: button, onClose: close, children: actions.map((action) => /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        "data-bulkaction": action.name,
        className: "dropdown-item tool_mureport-action" + (action.destructive ? " tool_mureport-action-destructive" : ""),
        onClick: () => {
          setOpen(false);
          onPick(action);
        },
        children: [
          /* @__PURE__ */ jsxDEV(
            "span",
            {
              className: "tool_mureport-action-icon",
              "aria-hidden": "true",
              dangerouslySetInnerHTML: { __html: action.iconhtml ?? "" }
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
              lineNumber: 185,
              columnNumber: 29
            }
          ),
          /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: action.title } }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
            lineNumber: 187,
            columnNumber: 29
          })
        ]
      },
      action.name,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
        lineNumber: 178,
        columnNumber: 25
      }
    )) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
      lineNumber: 176,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
    lineNumber: 170,
    columnNumber: 9
  });
}, "BulkMenu");
const BulkBar = /* @__PURE__ */ __name(({ action, selected: ids, rows = [], max, strings, onRun, onCancel }) => {
  const shown = rows.map((row) => row.bulk?.id ?? null);
  const notshown = ids.filter((id) => !shown.includes(id)).length;
  const selected = ids.length;
  return /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap align-items-center gap-2 tool_mureport-bulkbar", "data-bulkaction": action.name, children: [
    /* @__PURE__ */ jsxDEV("span", { "aria-live": "polite", children: [
      fillString(strings.bulkselected, selected),
      selected >= max && /* @__PURE__ */ jsxDEV(Fragment, { children: [
        " ",
        /* @__PURE__ */ jsxDEV("small", { className: "tool_mureport-muted", children: strings.bulkmaximum }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
          lineNumber: 220,
          columnNumber: 40
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
        lineNumber: 220,
        columnNumber: 37
      }),
      notshown > 0 && /* @__PURE__ */ jsxDEV(Fragment, { children: [
        " ",
        /* @__PURE__ */ jsxDEV("small", { className: "tool_mureport-muted", children: fillString(strings.bulknotshown, notshown) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
          lineNumber: 221,
          columnNumber: 37
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
        lineNumber: 221,
        columnNumber: 34
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
      lineNumber: 218,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        className: `btn btn-sm ${action.destructive ? "btn-danger" : "btn-primary"}`,
        disabled: selected === 0,
        onClick: (event) => onRun(action, event.currentTarget),
        dangerouslySetInnerHTML: { __html: action.title }
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
        lineNumber: 223,
        columnNumber: 13
      }
    ),
    /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-secondary", onClick: onCancel, children: strings.bulkcancel }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
      lineNumber: 226,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/bulk.tsx",
    lineNumber: 217,
    columnNumber: 9
  });
}, "BulkBar");
export {
  BulkBar,
  BulkMenu,
  openBulkDialog,
  showNotifications,
  useBulk,
  useLeaveWarning
};
//# sourceMappingURL=bulk.dev.js.map
