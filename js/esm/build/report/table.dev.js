var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Report table: sortable headers, rows with HTML cells rendered on the server and row action menus.
 *
 * A header click sorts by the column default sort, shift+click adds the column to the sorting.
 * Columns with more sorts have a menu with sorts and directions.
 *
 * @module     tool_mureport/report/table
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { Fragment as Fragment2, useCallback, useRef, useState } from "react";
import Menu from "./menu";
const Header = /* @__PURE__ */ __name(({ column, sorting, strings, onSort }) => {
  const [menu, setMenu] = useState(false);
  const toggle = useRef(null);
  const close = useCallback(() => setMenu(false), []);
  const index = sorting.findIndex((sort) => sort.column === column.id);
  const current = index >= 0 ? sorting[index] : null;
  const title = /* @__PURE__ */ jsxDEV(
    "span",
    {
      className: column.titlevisible ? void 0 : "visually-hidden",
      dangerouslySetInnerHTML: { __html: column.title }
    },
    void 0,
    false,
    {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 81,
      columnNumber: 19
    }
  );
  if (column.sorts.length === 0) {
    return /* @__PURE__ */ jsxDEV("th", { scope: "col", children: title }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 84,
      columnNumber: 16
    });
  }
  const sortTitle = column.sorts.length > 1 && current ? column.sorts.find((sort) => sort.name === current.sort)?.title ?? null : null;
  const ascending = current?.direction === "asc";
  let arrow = "";
  let ariasort;
  if (current) {
    arrow = ascending ? "\xA0\u2191" : "\xA0\u2193";
    if (sorting.length === 1) {
      ariasort = ascending ? "ascending" : "descending";
    }
  }
  return /* @__PURE__ */ jsxDEV("th", { scope: "col", "aria-sort": ariasort, children: /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center gap-1", children: [
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        className: "btn btn-link p-0 text-start text-decoration-none tool_mureport-sort",
        onClick: (event) => onSort(column, current?.sort ?? null, event.shiftKey),
        children: [
          title,
          arrow !== "" && /* @__PURE__ */ jsxDEV("span", { className: "text-nowrap", children: [
            arrow,
            sorting.length > 1 && /* @__PURE__ */ jsxDEV("sup", { children: index + 1 }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
              lineNumber: 104,
              columnNumber: 85
            })
          ] }, void 0, true, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
            lineNumber: 104,
            columnNumber: 25
          }),
          sortTitle !== null && /* @__PURE__ */ jsxDEV("span", { className: "visually-hidden", children: [
            ", ",
            /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: sortTitle } }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
              lineNumber: 107,
              columnNumber: 61
            })
          ] }, void 0, true, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
            lineNumber: 107,
            columnNumber: 25
          })
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 100,
        columnNumber: 17
      }
    ),
    column.sorts.length > 1 && /* @__PURE__ */ jsxDEV(
      "button",
      {
        ref: toggle,
        type: "button",
        className: "btn btn-link btn-sm p-0 tool_mureport-sortmenu",
        "aria-label": strings.sortby,
        title: strings.sortby,
        "aria-haspopup": "true",
        "aria-expanded": menu,
        onClick: () => setMenu(!menu),
        children: "\u25BE"
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 111,
        columnNumber: 21
      }
    ),
    menu && /* @__PURE__ */ jsxDEV(Menu, { anchor: toggle, onClose: close, children: column.sorts.flatMap((sort) => ["asc", "desc"].map((direction) => /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        className: "dropdown-item",
        onClick: (event) => {
          setMenu(false);
          onSort(column, sort.name, event.shiftKey, direction);
        },
        children: [
          /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: sort.title } }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
            lineNumber: 123,
            columnNumber: 33
          }),
          " ",
          "(",
          direction === "asc" ? strings.sortascending : strings.sortdescending,
          ")"
        ]
      },
      `${sort.name}-${direction}`,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 118,
        columnNumber: 29
      }
    ))) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 116,
      columnNumber: 21
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
    lineNumber: 99,
    columnNumber: 13
  }) }, void 0, false, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
    lineNumber: 98,
    columnNumber: 9
  });
}, "Header");
const Actions = /* @__PURE__ */ __name(({ row, actions, strings, onAction }) => {
  const [open, setOpen] = useState(false);
  const button = useRef(null);
  const close = useCallback(() => setOpen(false), []);
  if (actions.length === 0) {
    return null;
  }
  const items = [
    ...actions.filter((action) => !action.destructive),
    ...actions.filter((action) => action.destructive)
  ];
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV(
      "button",
      {
        ref: button,
        type: "button",
        className: "btn btn-icon",
        "aria-label": strings.actions,
        title: strings.actions,
        "aria-haspopup": "true",
        "aria-expanded": open,
        onClick: () => setOpen(!open),
        children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-ellipsis-v fa-fw m-0", "aria-hidden": "true" }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 164,
          columnNumber: 17
        })
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 162,
        columnNumber: 13
      }
    ),
    open && /* @__PURE__ */ jsxDEV(Menu, { anchor: button, alignEnd: true, onClose: close, children: items.map((action, i) => /* @__PURE__ */ jsxDEV(Fragment2, { children: [
      action.destructive && i > 0 && !items[i - 1].destructive && /* @__PURE__ */ jsxDEV("div", { className: "dropdown-divider" }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 171,
        columnNumber: 33
      }),
      /* @__PURE__ */ jsxDEV(
        "a",
        {
          href: action.url,
          "data-action": action.name,
          className: "dropdown-item tool_mureport-action" + (action.destructive ? " tool_mureport-action-destructive" : ""),
          onClick: (event) => {
            if (action.dialog) {
              event.preventDefault();
              setOpen(false);
              onAction(row, action, button.current ?? event.currentTarget);
            }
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
                fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
                lineNumber: 183,
                columnNumber: 33
              }
            ),
            /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: action.title } }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
              lineNumber: 185,
              columnNumber: 33
            })
          ]
        },
        void 0,
        true,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 173,
          columnNumber: 29
        }
      )
    ] }, action.name, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 169,
      columnNumber: 25
    })) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 167,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
    lineNumber: 161,
    columnNumber: 9
  });
}, "Actions");
const Table = /* @__PURE__ */ __name(({ columns, rows, rowtemplate = false, sorting, strings, onSort, onAction, bulk = null }) => {
  const selectable = /* @__PURE__ */ __name((row) => row.bulk?.selectable && row.bulk.id !== null ? row.bulk.id : null, "selectable");
  const pageids = rows.map(selectable).filter((id) => id !== null);
  const allselected = pageids.length > 0 && pageids.every((id) => bulk?.selected.includes(id));
  const extra = bulk ? 1 : 0;
  return /* @__PURE__ */ jsxDEV("div", { className: "table-responsive", children: /* @__PURE__ */ jsxDEV("table", { className: "table table-hover mb-0 tool_mureport-table", children: [
    /* @__PURE__ */ jsxDEV("thead", { children: /* @__PURE__ */ jsxDEV("tr", { children: [
      bulk && /* @__PURE__ */ jsxDEV("th", { scope: "col", className: "tool_mureport-select", children: /* @__PURE__ */ jsxDEV("label", { className: "m-0", title: strings.bulkselectpage, children: [
        /* @__PURE__ */ jsxDEV(
          "input",
          {
            type: "checkbox",
            className: "form-check-input",
            checked: allselected,
            disabled: pageids.length === 0,
            onChange: () => bulk.onTogglePage(pageids)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
            lineNumber: 214,
            columnNumber: 37
          }
        ),
        /* @__PURE__ */ jsxDEV("span", { className: "visually-hidden", children: strings.bulkselectpage }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 216,
          columnNumber: 37
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 213,
        columnNumber: 33
      }) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 212,
        columnNumber: 29
      }),
      columns.map((column) => /* @__PURE__ */ jsxDEV(Header, { column, sorting, strings, onSort }, column.id, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 221,
        columnNumber: 29
      }))
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 210,
      columnNumber: 21
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 209,
      columnNumber: 17
    }),
    rowtemplate && rows.length === 0 && /* @__PURE__ */ jsxDEV("tbody", { children: /* @__PURE__ */ jsxDEV("tr", { children: /* @__PURE__ */ jsxDEV("td", { colSpan: columns.length, className: "text-muted text-center py-4", children: strings.noresults }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 227,
      columnNumber: 29
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 227,
      columnNumber: 25
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 226,
      columnNumber: 21
    }),
    rowtemplate && rows.map((row) => /* @__PURE__ */ jsxDEV(
      "tbody",
      {
        "data-key": row.key,
        className: row.muted ? "tool_mureport-row-muted" : void 0,
        dangerouslySetInnerHTML: { __html: row.html ?? "" }
      },
      row.key,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 231,
        columnNumber: 21
      }
    )),
    !rowtemplate && /* @__PURE__ */ jsxDEV("tbody", { children: [
      rows.length === 0 && /* @__PURE__ */ jsxDEV("tr", { children: /* @__PURE__ */ jsxDEV("td", { colSpan: columns.length + extra, className: "text-muted text-center py-4", children: strings.noresults }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 236,
        columnNumber: 29
      }) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 236,
        columnNumber: 25
      }),
      rows.map((row) => /* @__PURE__ */ jsxDEV("tr", { "data-key": row.key, className: row.muted ? "tool_mureport-row-muted" : void 0, children: [
        bulk && /* @__PURE__ */ jsxDEV("td", { className: "tool_mureport-select", children: selectable(row) !== null && /* @__PURE__ */ jsxDEV("label", { className: "m-0", children: [
          /* @__PURE__ */ jsxDEV(
            "input",
            {
              type: "checkbox",
              className: "form-check-input",
              checked: bulk.selected.includes(selectable(row) ?? ""),
              disabled: !bulk.selected.includes(selectable(row) ?? "") && bulk.selected.length >= bulk.max,
              onChange: () => bulk.onToggle(selectable(row) ?? "")
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
              lineNumber: 245,
              columnNumber: 45
            }
          ),
          /* @__PURE__ */ jsxDEV("span", { className: "visually-hidden", children: strings.bulkselectrow }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
            lineNumber: 250,
            columnNumber: 45
          })
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 244,
          columnNumber: 41
        }) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 242,
          columnNumber: 33
        }),
        columns.map((column) => column.type === "actions" ? /* @__PURE__ */ jsxDEV("td", { className: "tool_mureport-actions", children: /* @__PURE__ */ jsxDEV(
          Actions,
          {
            row,
            actions: row.actions[column.id] ?? [],
            strings,
            onAction
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
            lineNumber: 258,
            columnNumber: 41
          }
        ) }, column.id, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 257,
          columnNumber: 37
        }) : /* @__PURE__ */ jsxDEV("td", { dangerouslySetInnerHTML: { __html: row.cells[column.id] ?? "" } }, column.id, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
          lineNumber: 262,
          columnNumber: 35
        }))
      ] }, row.key, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
        lineNumber: 240,
        columnNumber: 25
      }))
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
      lineNumber: 234,
      columnNumber: 34
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
    lineNumber: 208,
    columnNumber: 13
  }) }, void 0, false, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/table.tsx",
    lineNumber: 207,
    columnNumber: 9
  });
}, "Table");
var table_default = Table;
export {
  table_default as default
};
//# sourceMappingURL=table.dev.js.map
