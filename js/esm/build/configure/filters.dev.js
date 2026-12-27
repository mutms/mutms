var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Filters of the configuration editor: a grid of cards grouped by entity, the checkbox of a card offers the filter.
 *
 * Offered filters may be preset, preset values are edited with the same editors as filter chips.
 *
 * @module     tool_mureport/configure/filters
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useCallback, useId, useRef, useState } from "react";
import { hasOptions } from "../state";
import { Editor, Html, MultisearchIcon, plainText, summary } from "../report/filters";
import Menu from "../report/menu";
import { flagTitle, shownTitle, TitleInput } from "./columns";
import { groupItems, searchItems } from "./model";
const PresetValue = /* @__PURE__ */ __name(({ item, filter, strings, onOpen, onChange }) => {
  const [open, setOpen] = useState(false);
  const button = useRef(null);
  const close = useCallback(() => setOpen(false), []);
  const info = filter ?? { id: item.selector, type: item.type, title: item.title };
  const text = item.presetvalue === null ? strings.filterany : summary(info, item.presetvalue, info.options ?? null, strings);
  const editable = filter && !(hasOptions(filter) && !filter.options);
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        ref: button,
        type: "button",
        className: "btn btn-link btn-sm p-0 text-truncate tool_mureport-configure-presetvalue",
        "aria-haspopup": "true",
        "aria-expanded": open,
        "aria-label": `${strings.report_presetvalue}: ${plainText(item.title)}`,
        title: strings.report_presetvalue,
        onClick: () => {
          if (!open) {
            onOpen();
          }
          setOpen(!open);
        },
        children: text
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 68,
        columnNumber: 13
      }
    ),
    open && /* @__PURE__ */ jsxDEV(Menu, { anchor: button, className: "dropdown-menu show p-2 tool_mureport-popover", onClose: close, children: [
      filter === void 0 && /* @__PURE__ */ jsxDEV("div", { className: "text-muted small", children: strings.loading }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 78,
        columnNumber: 46
      }),
      filter !== void 0 && !editable && /* @__PURE__ */ jsxDEV("div", { className: "text-muted small", children: strings.filterany }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 79,
        columnNumber: 59
      }),
      filter && editable && /* @__PURE__ */ jsxDEV(
        Editor,
        {
          filter,
          value: item.presetvalue ?? void 0,
          options: filter.options ?? null,
          strings,
          onChange,
          onClose: close
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 81,
          columnNumber: 25
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
      lineNumber: 77,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
    lineNumber: 67,
    columnNumber: 9
  });
}, "PresetValue");
const FilterCard = /* @__PURE__ */ __name(({ item, filter, strings, onChange, onLoad }) => {
  const id = useId();
  const [details, setDetails] = useState(false);
  const update = /* @__PURE__ */ __name((values) => {
    onChange("configure/entry", { type: "filter", selector: item.selector, values }).catch(() => void 0);
  }, "update");
  const checkoff = item.flags.checkfilter === false;
  return /* @__PURE__ */ jsxDEV(
    "div",
    {
      className: `card tool_mureport-configure-filter${item.offered ? " tool_mureport-configure-offered" : ""}`,
      "data-selector": item.selector,
      children: /* @__PURE__ */ jsxDEV("div", { className: "card-body p-2", children: [
        /* @__PURE__ */ jsxDEV("div", { className: "form-check form-switch mb-0", children: [
          /* @__PURE__ */ jsxDEV(
            "input",
            {
              type: "checkbox",
              role: "switch",
              className: "form-check-input",
              id: `${id}offered`,
              checked: item.offered,
              onChange: (event) => {
                const path = event.target.checked ? "configure/add" : "configure/remove";
                onChange(path, { type: "filter", selector: item.selector }).catch(() => void 0);
              }
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
              lineNumber: 119,
              columnNumber: 21
            }
          ),
          /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: `${id}offered`, title: item.selector, children: [
            item.unknown && /* @__PURE__ */ jsxDEV(
              "i",
              {
                className: "icon fa fa-triangle-exclamation text-danger me-1",
                title: strings.unknownitem,
                "aria-label": strings.unknownitem
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
                lineNumber: 125,
                columnNumber: 42
              }
            ),
            checkoff && /* @__PURE__ */ jsxDEV(
              "i",
              {
                className: "icon fa fa-shield-halved text-warning me-1",
                title: strings.checkoff,
                "aria-label": strings.checkoff
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
                lineNumber: 127,
                columnNumber: 38
              }
            ),
            shownTitle(item.title, item.customtitle),
            item.offered && item.flags.multisearch && /* @__PURE__ */ jsxDEV(MultisearchIcon, { title: strings.multisearchused }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
              lineNumber: 130,
              columnNumber: 68
            })
          ] }, void 0, true, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
            lineNumber: 124,
            columnNumber: 21
          })
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 118,
          columnNumber: 17
        }),
        item.offered && !item.unknown && /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center gap-2 mt-1 small", children: [
          item.presetallowed && /* @__PURE__ */ jsxDEV("div", { className: "form-check form-switch mb-0", children: [
            /* @__PURE__ */ jsxDEV(
              "input",
              {
                type: "checkbox",
                role: "switch",
                className: "form-check-input",
                id: `${id}preset`,
                checked: item.preset,
                onChange: (event) => update({ preset: event.target.checked })
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
                lineNumber: 137,
                columnNumber: 33
              }
            ),
            /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: `${id}preset`, children: strings.report_preset }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
              lineNumber: 140,
              columnNumber: 33
            })
          ] }, void 0, true, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
            lineNumber: 136,
            columnNumber: 29
          }),
          item.preset && /* @__PURE__ */ jsxDEV(
            PresetValue,
            {
              item,
              filter,
              strings,
              onOpen: onLoad,
              onChange: (value) => update({ presetvalue: value })
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
              lineNumber: 144,
              columnNumber: 29
            }
          ),
          /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              className: "btn btn-icon btn-sm ms-auto",
              "aria-expanded": details,
              "aria-label": `${strings.settings}: ${plainText(item.title)}`,
              title: strings.settings,
              onClick: () => setDetails(!details),
              children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-gear fa-fw m-0", "aria-hidden": "true" }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
                lineNumber: 150,
                columnNumber: 29
              })
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
              lineNumber: 147,
              columnNumber: 25
            }
          )
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 134,
          columnNumber: 21
        }),
        item.offered && !item.unknown && details && /* @__PURE__ */ jsxDEV("div", { className: "mt-2 small", children: [
          /* @__PURE__ */ jsxDEV("label", { className: "form-label mb-1", htmlFor: `${id}title`, children: strings.report_customtitle }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
            lineNumber: 156,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV(TitleInput, { id: `${id}title`, value: item.customtitle, onSave: (title) => update({ title }) }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
            lineNumber: 157,
            columnNumber: 25
          }),
          Object.entries(item.flags).map(([flag, value]) => /* @__PURE__ */ jsxDEV("div", { className: "form-check form-switch mt-1", children: [
            /* @__PURE__ */ jsxDEV(
              "input",
              {
                type: "checkbox",
                role: "switch",
                className: "form-check-input",
                id: `${id}${flag}`,
                checked: value,
                "data-flag": flag,
                onChange: (event) => update({ [flag]: event.target.checked })
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
                lineNumber: 160,
                columnNumber: 33
              }
            ),
            /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: `${id}${flag}`, children: flagTitle(flag, strings) }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
              lineNumber: 163,
              columnNumber: 33
            })
          ] }, flag, true, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
            lineNumber: 159,
            columnNumber: 29
          }))
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 155,
          columnNumber: 21
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 117,
        columnNumber: 13
      })
    },
    void 0,
    false,
    {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
      lineNumber: 115,
      columnNumber: 9
    }
  );
}, "FilterCard");
const Filters = /* @__PURE__ */ __name(({ items, strings, onChange, loadFilter }) => {
  const [query, setQuery] = useState("");
  const [onlyoffered, setOnlyoffered] = useState(true);
  const [filters, setFilters] = useState({});
  const id = useId();
  const load = /* @__PURE__ */ __name((selector) => {
    if (selector in filters) {
      return;
    }
    loadFilter(selector).then((filter) => setFilters((previous) => ({ ...previous, [selector]: filter }))).catch(() => setFilters((previous) => ({ ...previous, [selector]: null })));
  }, "load");
  const shown = searchItems(items.filter((item) => item.offered || !onlyoffered), query, plainText);
  const groups = groupItems(shown);
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-configure-filters", children: [
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap align-items-center gap-3 mb-2", children: [
      /* @__PURE__ */ jsxDEV(
        "input",
        {
          type: "search",
          className: "form-control form-control-sm w-auto",
          value: query,
          placeholder: strings.filtersearch,
          "aria-label": strings.filtersearch,
          onChange: (event) => setQuery(event.target.value)
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 199,
          columnNumber: 17
        }
      ),
      /* @__PURE__ */ jsxDEV("div", { className: "form-check mb-0", children: [
        /* @__PURE__ */ jsxDEV(
          "input",
          {
            type: "checkbox",
            className: "form-check-input",
            id: `${id}onlyoffered`,
            checked: onlyoffered,
            onChange: (event) => setOnlyoffered(event.target.checked)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
            lineNumber: 203,
            columnNumber: 21
          }
        ),
        /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: `${id}onlyoffered`, children: strings.report_onlyoffered }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 205,
          columnNumber: 21
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 202,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
      lineNumber: 198,
      columnNumber: 13
    }),
    groups.length === 0 && /* @__PURE__ */ jsxDEV("p", { className: "tool_mureport-muted", children: strings.noresults }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
      lineNumber: 208,
      columnNumber: 37
    }),
    groups.map(([group, groupitems]) => /* @__PURE__ */ jsxDEV("div", { role: "group", "aria-label": group === "" ? strings.unknownitem : plainText(group), className: "mb-3", children: [
      /* @__PURE__ */ jsxDEV("div", { className: "small fw-semibold tool_mureport-muted mb-1", children: group === "" ? strings.unknownitem : /* @__PURE__ */ jsxDEV(Html, { html: group }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 212,
        columnNumber: 63
      }) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 211,
        columnNumber: 21
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-configure-grid", children: groupitems.map((item) => /* @__PURE__ */ jsxDEV(
        FilterCard,
        {
          item,
          filter: filters[item.selector],
          strings,
          onChange,
          onLoad: () => load(item.selector)
        },
        item.selector,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
          lineNumber: 216,
          columnNumber: 29
        }
      )) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
        lineNumber: 214,
        columnNumber: 21
      })
    ] }, group, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
      lineNumber: 210,
      columnNumber: 17
    }))
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/filters.tsx",
    lineNumber: 197,
    columnNumber: 9
  });
}, "Filters");
var filters_default = Filters;
export {
  filters_default as default
};
//# sourceMappingURL=filters.dev.js.map
