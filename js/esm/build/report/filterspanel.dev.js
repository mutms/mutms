var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Filters tab of the quarter panel: editors of current filters (the same as pills, with room for advanced modes later)
 * and the grouped list of filters that may be added.
 *
 * @module     tool_mureport/report/filterspanel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useRef, useState } from "react";
import { hasOptions } from "../state";
import {
  Editor,
  groupFilters,
  Html,
  matchingFilters,
  mergeOptions,
  MultisearchIcon,
  plainText,
  selectedValues,
  usePickerLabels
} from "./filters";
const FiltersPanel = /* @__PURE__ */ __name((props) => {
  const { filters, visible, values, strings } = props;
  const [options, setOptions] = useState({});
  const [added, setAdded] = useState(null);
  const [query, setQuery] = useState("");
  const requested = useRef(/* @__PURE__ */ new Set());
  const { loadOptions } = props;
  const visibleids = visible.map((filter) => filter.id);
  const available = filters.filter((filter) => !visibleids.includes(filter.id));
  const groups = groupFilters(matchingFilters(available, query));
  const missing = visible.filter((filter) => filter.options === null && !options[filter.id] && hasOptions(filter) && filter.type !== "picker").map((filter) => filter.id).join(",");
  usePickerLabels(visible, values, options, setOptions, loadOptions);
  useEffect(() => {
    for (const id of missing.split(",").filter((item) => item !== "")) {
      const filter = filters.find((item) => item.id === id);
      if (!filter || requested.current.has(id)) {
        continue;
      }
      requested.current.add(id);
      loadOptions(filter, selectedValues(values[id])).then((loaded) => setOptions((previous) => ({ ...previous, [id]: loaded }))).catch(() => setOptions((previous) => ({ ...previous, [id]: [] })));
    }
  }, [missing, filters, values, loadOptions]);
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-filters-panel", children: [
    /* @__PURE__ */ jsxDEV("h3", { className: "h6", children: strings.filterscurrent }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
      lineNumber: 87,
      columnNumber: 13
    }),
    visible.length === 0 && /* @__PURE__ */ jsxDEV("p", { className: "tool_mureport-muted", children: strings.filtersnone }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
      lineNumber: 88,
      columnNumber: 38
    }),
    visible.map((filter) => /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-panelfilter", "data-filter": filter.id, children: [
      /* @__PURE__ */ jsxDEV("div", { className: "flex-grow-1 min-w-0", children: [
        /* @__PURE__ */ jsxDEV(
          Editor,
          {
            filter,
            value: values[filter.id],
            strings,
            autoFocus: filter.id === added,
            options: filter.options ?? options[filter.id] ?? null,
            onChange: (value) => props.onChange(filter, value),
            onClose: () => void 0,
            onOptions: (added2) => setOptions((previous) => ({
              ...previous,
              [filter.id]: mergeOptions(previous[filter.id], added2)
            }))
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
            lineNumber: 92,
            columnNumber: 25
          }
        ),
        filter.description && /* @__PURE__ */ jsxDEV("div", { className: "form-text", children: /* @__PURE__ */ jsxDEV(Html, { html: filter.description }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 99,
          columnNumber: 56
        }) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 99,
          columnNumber: 29
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
        lineNumber: 91,
        columnNumber: 21
      }),
      /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: "btn-close",
          "aria-label": `${strings.filterremove}: ${plainText(filter.title)}`,
          title: strings.filterremove,
          onClick: () => props.onHide(filter)
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 102,
          columnNumber: 21
        }
      )
    ] }, filter.id, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
      lineNumber: 90,
      columnNumber: 17
    })),
    available.length > 0 && /* @__PURE__ */ jsxDEV(Fragment, { children: [
      /* @__PURE__ */ jsxDEV("h3", { className: "h6 mt-4", children: strings.filtersadd }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
        lineNumber: 108,
        columnNumber: 21
      }),
      /* @__PURE__ */ jsxDEV(
        "input",
        {
          type: "search",
          className: "form-control form-control-sm mb-2",
          value: query,
          placeholder: strings.filtersearch,
          "aria-label": strings.filtersearch,
          onChange: (event) => setQuery(event.target.value)
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 109,
          columnNumber: 21
        }
      ),
      groups.length === 0 && /* @__PURE__ */ jsxDEV("p", { className: "tool_mureport-muted", children: strings.noresults }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
        lineNumber: 112,
        columnNumber: 45
      }),
      groups.map(([group, items]) => /* @__PURE__ */ jsxDEV("div", { role: "group", "aria-label": plainText(group), className: "mb-2", children: [
        group !== "" && /* @__PURE__ */ jsxDEV("div", { className: "small fw-semibold tool_mureport-muted mb-1", children: /* @__PURE__ */ jsxDEV(Html, { html: group }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 116,
          columnNumber: 93
        }) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 116,
          columnNumber: 33
        }),
        /* @__PURE__ */ jsxDEV("div", { className: "list-group", children: items.map((filter) => /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: "list-group-item list-group-item-action",
            onClick: () => {
              setAdded(filter.id);
              setQuery("");
              props.onShow(filter);
            },
            children: [
              /* @__PURE__ */ jsxDEV(Html, { html: filter.title }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
                lineNumber: 126,
                columnNumber: 41
              }),
              filter.multisearch && /* @__PURE__ */ jsxDEV(MultisearchIcon, { title: strings.multisearchused }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
                lineNumber: 127,
                columnNumber: 64
              }),
              filter.description && /* @__PURE__ */ jsxDEV("div", { className: "small tool_mureport-muted", children: /* @__PURE__ */ jsxDEV(Html, { html: filter.description }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
                lineNumber: 129,
                columnNumber: 88
              }) }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
                lineNumber: 129,
                columnNumber: 45
              })
            ]
          },
          filter.id,
          true,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
            lineNumber: 120,
            columnNumber: 37
          }
        )) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
          lineNumber: 118,
          columnNumber: 29
        })
      ] }, group, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
        lineNumber: 114,
        columnNumber: 25
      }))
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
      lineNumber: 107,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filterspanel.tsx",
    lineNumber: 86,
    columnNumber: 9
  });
}, "FiltersPanel");
var filterspanel_default = FiltersPanel;
export {
  filterspanel_default as default
};
//# sourceMappingURL=filterspanel.dev.js.map
