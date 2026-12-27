var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Panel of the report filter values picker family: values of a picker filter present in report rows.
 *
 * Search field, one page of values with ticks and paging. Enter ticks the highlighted value and clears the search,
 * Enter with an empty search adds the ticked values, the footer button adds all ticked.
 *
 * @module     tool_mureport/picker/filtervalue/panel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Fetch from "@moodle/lms/core/fetch";
import { useEffect, useRef, useState } from "react";
const TYPING_DELAY = 250;
const text = /* @__PURE__ */ __name((html) => {
  const div = document.createElement("div");
  div.innerHTML = html;
  return div.textContent ?? "";
}, "text");
function Panel({ source, selected, strings, onPick, onClose }) {
  const [query, setQuery] = useState("");
  const [page, setPage] = useState(0);
  const [answer, setAnswer] = useState(null);
  const [loading, setLoading] = useState(true);
  const [active, setActive] = useState(0);
  const [ticked, setTicked] = useState([]);
  const searchRef = useRef(null);
  const request = useRef(0);
  const delay = useRef(0);
  useEffect(() => {
    searchRef.current?.focus();
  }, []);
  useEffect(() => {
    setLoading(true);
    const id = ++request.current;
    const timer = setTimeout(async () => {
      const body = { source: source.class, args: source.args, query, exclude: selected, page };
      let data = { rows: [], total: 0, page: 0, perpage: 1, overflow: false };
      try {
        const response = await Fetch.performPost("tool_mureport", "webui/picker/filtervalue/search", { body });
        data = await response.json();
      } catch {
        data = { rows: [], total: 0, page: 0, perpage: 1, overflow: false };
      }
      if (id !== request.current) {
        return;
      }
      setAnswer(data);
      setActive(0);
      setLoading(false);
    }, delay.current);
    delay.current = 0;
    return () => clearTimeout(timer);
  }, [query, page, source, selected]);
  const rows = answer?.rows ?? [];
  const pages = answer ? Math.max(1, Math.ceil(answer.total / answer.perpage)) : 1;
  const isTicked = /* @__PURE__ */ __name((item) => ticked.some((value) => value.value === item.value), "isTicked");
  const toggle = /* @__PURE__ */ __name((item) => {
    setTicked(isTicked(item) ? ticked.filter((value) => value.value !== item.value) : [...ticked, item]);
  }, "toggle");
  const onSearchKeyDown = /* @__PURE__ */ __name((event) => {
    if (event.key === "ArrowDown") {
      event.preventDefault();
      setActive(Math.min(active + 1, Math.max(0, rows.length - 1)));
    } else if (event.key === "ArrowUp") {
      event.preventDefault();
      setActive(Math.max(active - 1, 0));
    } else if (event.key === "Enter") {
      event.preventDefault();
      if (query.trim() === "" && ticked.length) {
        onPick(ticked);
      } else if (rows[active]) {
        if (!isTicked(rows[active])) {
          setTicked([...ticked, rows[active]]);
        }
        setQuery("");
        setPage(0);
      }
    }
  }, "onSearchKeyDown");
  return /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-column h-100", "data-filtervalue-panel": true, children: [
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center gap-2 p-3 border-bottom", children: [
      /* @__PURE__ */ jsxDEV("h2", { className: "h5 mb-0 flex-grow-1", children: strings.title }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 144,
        columnNumber: 17
      }, this),
      /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: "btn-close",
          "aria-label": strings.close,
          title: strings.close,
          onClick: onClose
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
          lineNumber: 145,
          columnNumber: 17
        },
        this
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
      lineNumber: 143,
      columnNumber: 13
    }, this),
    /* @__PURE__ */ jsxDEV("div", { className: "p-3 border-bottom", children: /* @__PURE__ */ jsxDEV(
      "input",
      {
        ref: searchRef,
        type: "search",
        className: "form-control",
        autoComplete: "off",
        placeholder: strings.search,
        "aria-label": strings.search,
        value: query,
        "data-filtervalue-search": true,
        onChange: (event) => {
          delay.current = TYPING_DELAY;
          setQuery(event.target.value);
          setPage(0);
        },
        onKeyDown: onSearchKeyDown
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 149,
        columnNumber: 17
      },
      this
    ) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
      lineNumber: 148,
      columnNumber: 13
    }, this),
    /* @__PURE__ */ jsxDEV("div", { className: "flex-grow-1 overflow-auto py-2", "aria-busy": loading, children: [
      rows.map((item, i) => /* @__PURE__ */ jsxDEV(
        "label",
        {
          className: `d-flex align-items-center gap-2 px-3 py-1 mb-0${i === active ? " bg-body-secondary" : ""}`,
          "data-filtervalue-row": item.value,
          children: [
            /* @__PURE__ */ jsxDEV(
              "input",
              {
                type: "checkbox",
                className: "form-check-input mt-0",
                checked: isTicked(item),
                "aria-label": `${strings.selectrow}: ${text(item.label)}`,
                onChange: () => toggle(item)
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
                lineNumber: 163,
                columnNumber: 25
              },
              this
            ),
            /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: item.label } }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
              lineNumber: 165,
              columnNumber: 25
            }, this)
          ]
        },
        item.value,
        true,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
          lineNumber: 160,
          columnNumber: 21
        },
        this
      )),
      !rows.length && /* @__PURE__ */ jsxDEV("p", { className: "text-muted px-3 mb-0", "data-filtervalue-empty": true, children: loading ? strings.searching : strings.noresults }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 169,
        columnNumber: 21
      }, this)
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
      lineNumber: 158,
      columnNumber: 13
    }, this),
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap align-items-center gap-2 p-3 border-top", children: [
      /* @__PURE__ */ jsxDEV("span", { className: "text-muted small", "data-filtervalue-total": answer ? answer.total : void 0, children: answer ? strings.found.replace("{$a}", String(answer.total)) : "" }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 175,
        columnNumber: 17
      }, this),
      pages > 1 && /* @__PURE__ */ jsxDEV("span", { className: "d-inline-flex align-items-center gap-1", children: [
        /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: "btn btn-link px-1",
            disabled: page === 0,
            "aria-label": strings.previous,
            onClick: () => setPage(page - 1),
            children: "\u2039"
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
            lineNumber: 180,
            columnNumber: 25
          },
          this
        ),
        /* @__PURE__ */ jsxDEV("span", { className: "small", children: [
          page + 1,
          " / ",
          pages
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
          lineNumber: 182,
          columnNumber: 25
        }, this),
        /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: "btn btn-link px-1",
            disabled: page + 1 >= pages,
            "aria-label": strings.next,
            onClick: () => setPage(page + 1),
            children: "\u203A"
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
            lineNumber: 183,
            columnNumber: 25
          },
          this
        )
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 179,
        columnNumber: 21
      }, this),
      answer?.overflow && /* @__PURE__ */ jsxDEV("span", { className: "text-warning-emphasis small", children: strings.overflow }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 187,
        columnNumber: 38
      }, this),
      /* @__PURE__ */ jsxDEV("span", { className: "ms-auto d-inline-flex gap-2", children: [
        /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: "btn btn-primary",
            disabled: !ticked.length,
            "data-filtervalue-add": true,
            onClick: () => onPick(ticked),
            children: strings.addselected.replace("{$a}", String(ticked.length))
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
            lineNumber: 189,
            columnNumber: 21
          },
          this
        ),
        /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-secondary", onClick: onClose, children: strings.close }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
          lineNumber: 193,
          columnNumber: 21
        }, this)
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
        lineNumber: 188,
        columnNumber: 17
      }, this)
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
      lineNumber: 174,
      columnNumber: 13
    }, this)
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/picker/filtervalue/panel.tsx",
    lineNumber: 142,
    columnNumber: 9
  }, this);
}
__name(Panel, "Panel");
export {
  Panel as default
};
//# sourceMappingURL=panel.dev.js.map
