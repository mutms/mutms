var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Columns of the configuration editor: one tab per column in report order, the selected tab shows its details.
 *
 * Tabs are moved by dragging or by the move buttons of the details, the last tab adds columns.
 *
 * @module     tool_mureport/configure/columns
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useId, useRef, useState } from "react";
import { Html, plainText } from "../report/filters";
import { dropPosition, groupItems, searchItems } from "./model";
const ADD = "";
const TitleInput = /* @__PURE__ */ __name(({ id, value, title, placeholder, onSave }) => {
  const [draft, setDraft] = useState(value ?? "");
  useEffect(() => setDraft(value ?? ""), [value]);
  const save = /* @__PURE__ */ __name(() => {
    if (draft.trim() !== (value ?? "")) {
      onSave(draft);
    }
  }, "save");
  return /* @__PURE__ */ jsxDEV(
    "input",
    {
      type: "text",
      id,
      className: "form-control form-control-sm",
      value: draft,
      maxLength: 255,
      title,
      placeholder,
      onChange: (event) => setDraft(event.target.value),
      onBlur: save,
      onKeyDown: (event) => {
        if (event.key === "Enter") {
          event.preventDefault();
          save();
        }
      }
    },
    void 0,
    false,
    {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
      lineNumber: 62,
      columnNumber: 9
    }
  );
}, "TitleInput");
const shownTitle = /* @__PURE__ */ __name((title, customtitle) => customtitle ? customtitle.replace("{$a->title}", plainText(title)) : /* @__PURE__ */ jsxDEV(Html, { html: title }, void 0, false, {
  fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
  lineNumber: 82,
  columnNumber: 74
}), "shownTitle");
const AddPicker = /* @__PURE__ */ __name(({ addable, strings, onAdd }) => {
  const [query, setQuery] = useState("");
  const groups = groupItems(searchItems(addable, query, plainText));
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-configure-add", children: [
    /* @__PURE__ */ jsxDEV(
      "input",
      {
        type: "search",
        className: "form-control form-control-sm mb-2",
        autoFocus: true,
        value: query,
        placeholder: strings.filtersearch,
        "aria-label": strings.filtersearch,
        onChange: (event) => setQuery(event.target.value)
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 100,
        columnNumber: 13
      }
    ),
    groups.length === 0 && /* @__PURE__ */ jsxDEV("p", { className: "tool_mureport-muted mb-0", children: strings.noresults }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
      lineNumber: 103,
      columnNumber: 37
    }),
    groups.map(([group, items]) => /* @__PURE__ */ jsxDEV("div", { role: "group", "aria-label": plainText(group), className: "mb-2", children: [
      group !== "" && /* @__PURE__ */ jsxDEV("div", { className: "small fw-semibold tool_mureport-muted mb-1", children: /* @__PURE__ */ jsxDEV(Html, { html: group }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 106,
        columnNumber: 98
      }) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 106,
        columnNumber: 38
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap gap-1", children: items.map((item) => /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: "btn btn-sm btn-outline-secondary",
          "data-selector": item.selector,
          title: item.selector,
          onClick: () => onAdd(item.selector),
          children: /* @__PURE__ */ jsxDEV(Html, { html: item.title }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 111,
            columnNumber: 70
          })
        },
        item.selector,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 109,
          columnNumber: 29
        }
      )) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 107,
        columnNumber: 21
      })
    ] }, group, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
      lineNumber: 105,
      columnNumber: 17
    }))
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
    lineNumber: 99,
    columnNumber: 9
  });
}, "AddPicker");
const Details = /* @__PURE__ */ __name(({ entry, index, count, strings, onChange }) => {
  const id = useId();
  const update = /* @__PURE__ */ __name((values) => {
    onChange("configure/entry", { type: "column", selector: entry.selector, values }).catch(() => void 0);
  }, "update");
  const move = /* @__PURE__ */ __name((position) => {
    onChange("configure/move", { selector: entry.selector, position }).catch(() => void 0);
  }, "move");
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-configure-details", "data-selector": entry.selector, children: [
    entry.unknown && /* @__PURE__ */ jsxDEV("div", { className: "alert alert-warning py-2", children: strings.unknownitem }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
      lineNumber: 143,
      columnNumber: 31
    }),
    /* @__PURE__ */ jsxDEV("div", { className: "row g-3", children: [
      /* @__PURE__ */ jsxDEV("div", { className: "col-md-4", children: [
        /* @__PURE__ */ jsxDEV("dl", { className: "row mb-2 small", children: [
          entry.group !== null && /* @__PURE__ */ jsxDEV(Fragment, { children: [
            /* @__PURE__ */ jsxDEV("dt", { className: "col-4", children: strings.report_entity }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 148,
              columnNumber: 29
            }),
            /* @__PURE__ */ jsxDEV("dd", { className: "col-8 mb-1", children: /* @__PURE__ */ jsxDEV(Html, { html: entry.group }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 149,
              columnNumber: 56
            }) }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 149,
              columnNumber: 29
            })
          ] }, void 0, true, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 147,
            columnNumber: 51
          }),
          /* @__PURE__ */ jsxDEV("dt", { className: "col-4", children: strings.report_selector }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 151,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV("dd", { className: "col-8 mb-1", children: /* @__PURE__ */ jsxDEV("code", { children: entry.selector }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 152,
            columnNumber: 52
          }) }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 152,
            columnNumber: 25
          })
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 146,
          columnNumber: 21
        }),
        /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap gap-2", children: [
          /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              className: "btn btn-sm btn-secondary",
              disabled: index === 0,
              onClick: () => move(index - 1),
              children: strings.moveleft
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 155,
              columnNumber: 25
            }
          ),
          /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              className: "btn btn-sm btn-secondary",
              disabled: index === count - 1,
              onClick: () => move(index + 1),
              children: strings.moveright
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 157,
              columnNumber: 25
            }
          ),
          /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-outline-danger", onClick: () => {
            onChange("configure/remove", { type: "column", selector: entry.selector }).catch(() => void 0);
          }, children: strings.remove }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 159,
            columnNumber: 25
          })
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 154,
          columnNumber: 21
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 145,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "col-md-4", children: [
        !entry.unknown && /* @__PURE__ */ jsxDEV(Fragment, { children: [
          /* @__PURE__ */ jsxDEV("label", { className: "form-label mb-1", htmlFor: `${id}title`, children: strings.report_customtitle }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 166,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV(
            TitleInput,
            {
              id: `${id}title`,
              value: entry.customtitle,
              title: strings.report_customtitle_help,
              onSave: (title) => update({ title })
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 167,
              columnNumber: 25
            }
          ),
          /* @__PURE__ */ jsxDEV("div", { className: "form-text", children: strings.customtitlehint }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 169,
            columnNumber: 25
          })
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 165,
          columnNumber: 41
        }),
        entry.formatters.length > 0 && /* @__PURE__ */ jsxDEV(Fragment, { children: [
          /* @__PURE__ */ jsxDEV("label", { className: "form-label mb-1 mt-3", htmlFor: `${id}formatter`, children: strings.report_formatter }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 172,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV(
            "select",
            {
              className: "form-select form-select-sm",
              id: `${id}formatter`,
              value: entry.formatter ?? "",
              onChange: (event) => update({ formatter: event.target.value === "" ? null : event.target.value }),
              children: [
                /* @__PURE__ */ jsxDEV("option", { value: "", children: strings.report_settingdefault.replace("{$a}", plainText(
                  entry.formatters.find((formatter) => formatter.id === entry.defaultformatter)?.title ?? ""
                )) }, void 0, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                  lineNumber: 175,
                  columnNumber: 29
                }),
                entry.formatters.map((formatter) => /* @__PURE__ */ jsxDEV("option", { value: formatter.id, children: plainText(formatter.title) }, formatter.id, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                  lineNumber: 179,
                  columnNumber: 33
                }))
              ]
            },
            void 0,
            true,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 173,
              columnNumber: 25
            }
          )
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 171,
          columnNumber: 54
        }),
        entry.formatoptions.map((option) => /* @__PURE__ */ jsxDEV("div", { children: [
          /* @__PURE__ */ jsxDEV("label", { className: "form-label mb-1 mt-3", htmlFor: `${id}format${option.name}`, children: plainText(option.title) }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 185,
            columnNumber: 29
          }),
          /* @__PURE__ */ jsxDEV(
            "select",
            {
              className: "form-select form-select-sm",
              id: `${id}format${option.name}`,
              value: option.value ?? "",
              "data-format": option.name,
              onChange: (event) => {
                const format = {};
                entry.formatoptions.forEach((other) => {
                  if (other.name !== option.name && other.value !== null) {
                    format[other.name] = other.value;
                  }
                });
                if (event.target.value !== "") {
                  format[option.name] = event.target.value;
                }
                update({ format: Object.keys(format).length ? format : null });
              },
              children: [
                /* @__PURE__ */ jsxDEV("option", { value: "", children: strings.report_settingdefault.replace("{$a}", plainText(
                  option.choices.find((choice) => choice.value === option.default)?.label ?? ""
                )) }, void 0, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                  lineNumber: 202,
                  columnNumber: 33
                }),
                option.choices.map((choice) => /* @__PURE__ */ jsxDEV("option", { value: choice.value, children: plainText(choice.label) }, choice.value, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                  lineNumber: 206,
                  columnNumber: 37
                }))
              ]
            },
            void 0,
            true,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 188,
              columnNumber: 29
            }
          )
        ] }, option.name, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 184,
          columnNumber: 25
        }))
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 164,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "col-md-4", children: Object.entries(entry.flags).map(([flag, value]) => /* @__PURE__ */ jsxDEV("div", { className: "form-check form-switch", children: [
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
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 215,
            columnNumber: 29
          }
        ),
        /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: `${id}${flag}`, children: flagTitle(flag, strings) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 217,
          columnNumber: 29
        })
      ] }, flag, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 214,
        columnNumber: 25
      })) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 212,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
      lineNumber: 144,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
    lineNumber: 142,
    columnNumber: 9
  });
}, "Details");
const flagTitle = /* @__PURE__ */ __name((flag, strings) => {
  switch (flag) {
    case "checkcolumn":
      return strings.report_checkcolumn;
    case "checkcell":
      return strings.report_checkcell;
    case "checkfilter":
      return strings.report_checkfilter;
    case "showtitle":
      return strings.report_showtitle;
    case "multisearch":
      return strings.report_multisearch;
  }
  return flag;
}, "flagTitle");
const Columns = /* @__PURE__ */ __name(({ entries, addable, strings, onChange }) => {
  const [selected, setSelected] = useState(entries[0]?.selector ?? ADD);
  const dragged = useRef(null);
  const [target, setTarget] = useState(null);
  const stopDrag = /* @__PURE__ */ __name(() => {
    dragged.current = null;
    setTarget(null);
  }, "stopDrag");
  const tabs = useRef(null);
  const id = useId();
  const selectors = entries.map((entry) => entry.selector);
  const current = entries.find((entry) => entry.selector === selected) ?? (selected === ADD ? null : entries[0] ?? null);
  const active = current ? current.selector : ADD;
  useEffect(() => {
    tabs.current?.querySelector('[aria-selected="true"]')?.scrollIntoView?.({ block: "nearest", inline: "nearest" });
  }, [active]);
  const tabId = /* @__PURE__ */ __name((selector) => `${id}tab${selectors.indexOf(selector)}`, "tabId");
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-configure-columns", children: [
    /* @__PURE__ */ jsxDEV(
      "div",
      {
        ref: tabs,
        className: "nav nav-tabs flex-nowrap tool_mureport-configure-tabs",
        role: "tablist",
        onDragLeave: (event) => {
          if (!event.currentTarget.contains(event.relatedTarget)) {
            setTarget(null);
          }
        },
        children: [
          entries.map((entry) => {
            const checkoff = entry.flags.checkcolumn === false || entry.flags.checkcell === false;
            let drop = "";
            if (target?.selector === entry.selector) {
              drop = target.after ? " tool_mureport-configure-dropafter" : " tool_mureport-configure-dropbefore";
            }
            return /* @__PURE__ */ jsxDEV(
              "button",
              {
                type: "button",
                role: "tab",
                id: tabId(entry.selector),
                className: `nav-link text-nowrap${entry.selector === active ? " active" : ""}${drop}`,
                "aria-selected": entry.selector === active,
                "aria-controls": `${id}panel`,
                "data-selector": entry.selector,
                title: entry.selector,
                draggable: true,
                onClick: () => setSelected(entry.selector),
                onDragStart: (event) => {
                  dragged.current = entry.selector;
                  event.dataTransfer.effectAllowed = "move";
                  event.dataTransfer.setData("text/plain", entry.selector);
                },
                onDragOver: (event) => {
                  if (dragged.current === null) {
                    return;
                  }
                  event.preventDefault();
                  const rect = event.currentTarget.getBoundingClientRect();
                  const after = event.clientX > rect.left + rect.width / 2;
                  if (target?.selector !== entry.selector || target.after !== after) {
                    setTarget({ selector: entry.selector, after });
                  }
                },
                onDrop: (event) => {
                  event.preventDefault();
                  const source = dragged.current;
                  const after = target?.selector === entry.selector && target.after;
                  stopDrag();
                  const position = source === null ? null : dropPosition(selectors, source, entry.selector, after);
                  if (source !== null && position !== null) {
                    setSelected(source);
                    onChange("configure/move", { selector: source, position }).catch(() => void 0);
                  }
                },
                onDragEnd: stopDrag,
                children: [
                  entry.unknown && /* @__PURE__ */ jsxDEV(
                    "i",
                    {
                      className: "icon fa fa-triangle-exclamation text-danger me-1",
                      title: strings.unknownitem,
                      "aria-label": strings.unknownitem
                    },
                    void 0,
                    false,
                    {
                      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                      lineNumber: 323,
                      columnNumber: 47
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
                      fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                      lineNumber: 325,
                      columnNumber: 42
                    }
                  ),
                  shownTitle(entry.title, entry.customtitle)
                ]
              },
              entry.selector,
              true,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
                lineNumber: 290,
                columnNumber: 25
              }
            );
          }),
          addable.length > 0 && /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              role: "tab",
              id: `${id}tabadd`,
              "aria-label": strings.report_addcolumn,
              title: strings.report_addcolumn,
              "aria-selected": active === ADD,
              "aria-controls": `${id}panel`,
              className: `nav-link tool_mureport-configure-addtab${active === ADD ? " active" : ""}`,
              onClick: () => setSelected(ADD),
              children: "+"
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
              lineNumber: 332,
              columnNumber: 21
            }
          )
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 277,
        columnNumber: 13
      }
    ),
    /* @__PURE__ */ jsxDEV(
      "div",
      {
        className: "border border-top-0 rounded-bottom p-3",
        role: "tabpanel",
        id: `${id}panel`,
        "aria-labelledby": current ? tabId(current.selector) : `${id}tabadd`,
        children: current ? /* @__PURE__ */ jsxDEV(
          Details,
          {
            entry: current,
            index: selectors.indexOf(current.selector),
            count: entries.length,
            strings,
            onChange
          },
          current.selector,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
            lineNumber: 341,
            columnNumber: 21
          }
        ) : /* @__PURE__ */ jsxDEV(AddPicker, { addable, strings, onAdd: (selector) => {
          setSelected(selector);
          onChange("configure/add", { type: "column", selector }).catch(() => void 0);
        } }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
          lineNumber: 344,
          columnNumber: 21
        })
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
        lineNumber: 338,
        columnNumber: 13
      }
    )
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/columns.tsx",
    lineNumber: 276,
    columnNumber: 9
  });
}, "Columns");
var columns_default = Columns;
export {
  TitleInput,
  columns_default as default,
  flagTitle,
  shownTitle
};
//# sourceMappingURL=columns.dev.js.map
