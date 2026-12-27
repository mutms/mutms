var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Footer of report cards: export menu on the left, range of shown rows (opens report preferences with the page size)
 * and compact page numbers aligned to the right.
 *
 * @module     tool_mureport/report/pager
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useCallback, useRef, useState } from "react";
import { compactPages, fillString, rangeText } from "../state";
import Menu from "./menu";
const Export = /* @__PURE__ */ __name(({ formats, exporting, strings, onExport }) => {
  const [open, setOpen] = useState(false);
  const button = useRef(null);
  const close = useCallback(() => setOpen(false), []);
  return /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center gap-2", children: [
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        ref: button,
        type: "button",
        className: "btn btn-link tool_mureport-export",
        "aria-haspopup": "true",
        "aria-expanded": open,
        disabled: exporting,
        onClick: () => setOpen(!open),
        children: [
          strings.export,
          " \u25BE"
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 91,
        columnNumber: 13
      }
    ),
    exporting && /* @__PURE__ */ jsxDEV("div", { className: "spinner-border spinner-border-sm text-secondary", role: "status", children: /* @__PURE__ */ jsxDEV("span", { className: "visually-hidden", children: strings.loading }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 95,
      columnNumber: 21
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 94,
      columnNumber: 17
    }),
    open && /* @__PURE__ */ jsxDEV(Menu, { anchor: button, onClose: close, children: formats.map((item) => /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        className: "dropdown-item",
        "data-format": item.format,
        onClick: () => {
          setOpen(false);
          onExport(item.format);
        },
        children: item.name
      },
      item.format,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 101,
        columnNumber: 25
      }
    )) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 99,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
    lineNumber: 90,
    columnNumber: 9
  });
}, "Export");
const Tools = /* @__PURE__ */ __name(({ tools, strings }) => {
  const [open, setOpen] = useState(false);
  const button = useRef(null);
  const close = useCallback(() => setOpen(false), []);
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        ref: button,
        type: "button",
        className: "btn btn-link tool_mureport-tools",
        "aria-haspopup": "true",
        "aria-expanded": open,
        onClick: () => setOpen(!open),
        children: [
          /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-gear fa-fw", "aria-hidden": "true" }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
            lineNumber: 129,
            columnNumber: 17
          }),
          strings.reporttools,
          " \u25BE"
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 127,
        columnNumber: 13
      }
    ),
    open && /* @__PURE__ */ jsxDEV(Menu, { anchor: button, onClose: close, children: tools.map((tool) => tool.url ? /* @__PURE__ */ jsxDEV("a", { className: "dropdown-item", href: tool.url, "data-tool": tool.name, children: tool.title }, tool.name, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 134,
      columnNumber: 25
    }) : /* @__PURE__ */ jsxDEV("button", { type: "button", className: "dropdown-item", "data-tool": tool.name, onClick: () => {
      setOpen(false);
      tool.onClick?.();
    }, children: tool.title }, tool.name, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 136,
      columnNumber: 25
    })) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 132,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
    lineNumber: 126,
    columnNumber: 9
  });
}, "Tools");
const Pager = /* @__PURE__ */ __name(({
  count,
  page,
  pagesize,
  strings,
  onPage,
  onSettings,
  exportFormats = [],
  exporting = false,
  onExport,
  tools = [],
  performance
}) => {
  const last = Math.max(1, Math.ceil(count / pagesize));
  const from = page * pagesize + 1;
  const to = Math.min(count, (page + 1) * pagesize);
  const range = rangeText(strings.range, from, to, count);
  const item = /* @__PURE__ */ __name((key, target, label, aria, current = false) => /* @__PURE__ */ jsxDEV("li", { children: /* @__PURE__ */ jsxDEV(
    "button",
    {
      type: "button",
      className: `btn btn-link tool_mureport-page${current ? " tool_mureport-page-current" : ""}`,
      "aria-label": aria,
      "aria-current": current ? "page" : void 0,
      onClick: () => onPage(target),
      children: label
    },
    void 0,
    false,
    {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 162,
      columnNumber: 13
    }
  ) }, key, false, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
    lineNumber: 161,
    columnNumber: 9
  }), "item");
  return /* @__PURE__ */ jsxDEV("div", { className: "card-footer d-flex flex-wrap align-items-center justify-content-end gap-3 tool_mureport-pager", children: [
    /* @__PURE__ */ jsxDEV("div", { className: "me-auto d-flex flex-wrap align-items-center gap-3", children: [
      onExport && exportFormats.length > 0 && /* @__PURE__ */ jsxDEV(Export, { formats: exportFormats, exporting, strings, onExport }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 170,
        columnNumber: 21
      }),
      tools.length > 0 && /* @__PURE__ */ jsxDEV(Tools, { tools, strings }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 172,
        columnNumber: 38
      }),
      performance && /* @__PURE__ */ jsxDEV("span", { className: "tool_mureport-muted small tool_mureport-performance", children: performance }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 173,
        columnNumber: 33
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 168,
      columnNumber: 13
    }),
    count > 0 && onSettings && /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        className: "btn btn-link tool_mureport-range",
        title: strings.pagesize,
        "aria-label": `${range} \u2013 ${strings.pagesize}`,
        onClick: onSettings,
        children: range
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 176,
        columnNumber: 17
      }
    ),
    count > 0 && !onSettings && /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-muted", children: range }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 179,
      columnNumber: 42
    }),
    last > 1 && /* @__PURE__ */ jsxDEV("nav", { "aria-label": strings.pages, children: /* @__PURE__ */ jsxDEV("ul", { className: "list-unstyled d-flex flex-wrap align-items-center mb-0 tool_mureport-pages", children: [
      page > 0 && item("previous", page - 1, "\u2039", strings.previous),
      compactPages(page + 1, last).map((number, i) => number === null ? /* @__PURE__ */ jsxDEV("li", { className: "tool_mureport-page text-muted", "aria-hidden": "true", children: "\u2026" }, `gap${i}`, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
        lineNumber: 185,
        columnNumber: 31
      }) : item(`p${number}`, number - 1, number, fillString(strings.page, number), number === page + 1)),
      page + 1 < last && item("next", page + 1, "\u203A", strings.next)
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 182,
      columnNumber: 21
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
      lineNumber: 181,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/pager.tsx",
    lineNumber: 167,
    columnNumber: 9
  });
}, "Pager");
var pager_default = Pager;
export {
  pager_default as default
};
//# sourceMappingURL=pager.dev.js.map
