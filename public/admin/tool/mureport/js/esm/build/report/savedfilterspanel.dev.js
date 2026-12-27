var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Saved filters tab of the quarter panel: a small report of saved filters, a click applies one, the kebab of own
 * saved filters renames, updates with current filters and deletes.
 *
 * @module     tool_mureport/report/savedfilterspanel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { requireAsync } from "@moodle/lms/core/amd";
import { useCallback, useRef, useState } from "react";
import { fillString } from "../state";
import Menu from "./menu";
import { NameForm, plainText } from "./savedfilters";
const problemTexts = /* @__PURE__ */ __name((saved, filters, strings) => {
  const result = [];
  const missing = [];
  for (const id of saved.problems) {
    if (id === "") {
      result.push(strings.savedfilterbroken);
    } else {
      const filter = filters.find((item) => item.id === id);
      missing.push(filter ? plainText(filter.title) : id);
    }
  }
  if (missing.length > 0) {
    result.push(fillString(strings.savedfiltermissing, missing.join(", ")));
  }
  return result;
}, "problemTexts");
const Actions = /* @__PURE__ */ __name(({ label, title, actions }) => {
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
        className: "btn btn-icon",
        "aria-label": label,
        title,
        "aria-haspopup": "true",
        "aria-expanded": open,
        onClick: () => setOpen(!open),
        children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-ellipsis-v fa-fw m-0", "aria-hidden": "true" }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
          lineNumber: 123,
          columnNumber: 17
        })
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
        lineNumber: 121,
        columnNumber: 13
      }
    ),
    open && /* @__PURE__ */ jsxDEV(Menu, { anchor: button, alignEnd: true, onClose: close, children: actions.map((action) => /* @__PURE__ */ jsxDEV("button", { type: "button", className: "dropdown-item", onClick: () => {
      close();
      Promise.resolve(action.run()).catch(() => void 0);
    }, children: action.label }, action.label, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
      lineNumber: 128,
      columnNumber: 25
    })) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
      lineNumber: 126,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
    lineNumber: 120,
    columnNumber: 9
  });
}, "Actions");
const SavedFiltersPanel = /* @__PURE__ */ __name((props) => {
  const { savedfilters, selected, matching, strings } = props;
  const [editing, setEditing] = useState(null);
  const remove = /* @__PURE__ */ __name(async (saved) => {
    const notification = await requireAsync("core/notification");
    try {
      await notification.deleteCancelPromise(
        strings.savedfilterdelete,
        fillString(strings.deleteconfirm, plainText(saved.name)),
        strings.delete
      );
    } catch {
      return;
    }
    await props.onDelete(saved);
  }, "remove");
  const update = /* @__PURE__ */ __name(async (saved) => {
    const notification = await requireAsync("core/notification");
    try {
      await notification.saveCancelPromise(
        strings.savedfilterupdate,
        fillString(strings.savedfilterupdateconfirm, plainText(saved.name)),
        strings.update
      );
    } catch {
      return;
    }
    await props.onUpdate(saved);
  }, "update");
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-savedfilters-panel", children: [
    props.cansave && editing !== "new" && /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-secondary mb-3", onClick: () => setEditing("new"), children: strings.savedfiltersave }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
      lineNumber: 174,
      columnNumber: 17
    }),
    props.cansave && editing === "new" && /* @__PURE__ */ jsxDEV(
      NameForm,
      {
        label: strings.savedfiltername,
        value: "",
        strings,
        className: "mb-3",
        onCancel: () => setEditing(null),
        onSubmit: (name) => props.onSave(name).then(() => setEditing(null)).catch(() => void 0)
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
        lineNumber: 179,
        columnNumber: 17
      }
    ),
    /* @__PURE__ */ jsxDEV("table", { className: "table table-hover tool_mureport-savedfilters-table", children: [
      /* @__PURE__ */ jsxDEV("caption", { className: "visually-hidden", children: strings.savedfilters }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
        lineNumber: 184,
        columnNumber: 25
      }),
      /* @__PURE__ */ jsxDEV("tbody", { children: [
        /* @__PURE__ */ jsxDEV(
          "tr",
          {
            className: `tool_mureport-savedfilter-item tool_mureport-savedfilter-default${props.presetMatching && selected === null ? " tool_mureport-current" : ""}${props.presetMatching ? " tool_mureport-matching" : ""}`,
            onClick: (event) => {
              if (!event.target.closest("button")) {
                props.onApplyPreset();
              }
            },
            onDoubleClick: () => {
              props.onApplyPreset();
              props.onClose();
            },
            children: [
              /* @__PURE__ */ jsxDEV("td", { className: "tool_mureport-savedfilter-check", "aria-hidden": "true", children: props.presetMatching && selected === null ? "\u2713" : "" }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                lineNumber: 198,
                columnNumber: 33
              }),
              /* @__PURE__ */ jsxDEV("td", { colSpan: 2, children: /* @__PURE__ */ jsxDEV(
                "button",
                {
                  type: "button",
                  className: "btn p-0 text-start tool_mureport-savedfilter-name",
                  "aria-current": props.presetMatching && selected === null ? "true" : void 0,
                  onClick: props.onApplyPreset,
                  children: strings.savedfilterpreset
                },
                void 0,
                false,
                {
                  fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                  lineNumber: 202,
                  columnNumber: 37
                }
              ) }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                lineNumber: 201,
                columnNumber: 33
              })
            ]
          },
          void 0,
          true,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
            lineNumber: 186,
            columnNumber: 29
          }
        ),
        savedfilters.map((saved) => {
          const current = saved === selected;
          const matches = matching.includes(saved);
          const problems = problemTexts(saved, props.filters, strings);
          const actions = [];
          if (saved.own) {
            actions.push({ label: strings.rename, run: /* @__PURE__ */ __name(() => setEditing(saved.id), "run") });
            if (props.cansave && !matches) {
              actions.push({ label: strings.savedfilterupdate, run: /* @__PURE__ */ __name(() => update(saved), "run") });
            }
            actions.push({ label: strings.delete, run: /* @__PURE__ */ __name(() => remove(saved), "run") });
          }
          return /* @__PURE__ */ jsxDEV(
            "tr",
            {
              onClick: (event) => {
                if (editing !== saved.id && !event.target.closest("button, a, input, form")) {
                  props.onApply(saved);
                }
              },
              onDoubleClick: (event) => {
                const inside = event.target.closest(
                  ".tool_mureport-savedfilter-actions, a, input, form"
                );
                if (editing === saved.id || inside) {
                  return;
                }
                props.onApply(saved);
                props.onClose();
              },
              className: `tool_mureport-savedfilter-item${current ? " tool_mureport-current" : ""}${matches ? " tool_mureport-matching" : ""}`,
              children: [
                /* @__PURE__ */ jsxDEV("td", { className: "tool_mureport-savedfilter-check", "aria-hidden": "true", children: current ? "\u2713" : "" }, void 0, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                  lineNumber: 237,
                  columnNumber: 41
                }),
                editing === saved.id ? /* @__PURE__ */ jsxDEV("td", { colSpan: 2, children: /* @__PURE__ */ jsxDEV(
                  NameForm,
                  {
                    label: strings.savedfiltername,
                    value: plainText(saved.name),
                    strings,
                    className: "",
                    onCancel: () => setEditing(null),
                    onSubmit: (name) => props.onRename(saved, name).then(() => setEditing(null)).catch(() => void 0)
                  },
                  void 0,
                  false,
                  {
                    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                    lineNumber: 242,
                    columnNumber: 49
                  }
                ) }, void 0, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                  lineNumber: 241,
                  columnNumber: 45
                }) : /* @__PURE__ */ jsxDEV(Fragment, { children: [
                  /* @__PURE__ */ jsxDEV("td", { children: [
                    /* @__PURE__ */ jsxDEV(
                      "button",
                      {
                        type: "button",
                        className: "btn p-0 text-start tool_mureport-savedfilter-name",
                        "aria-current": current ? "true" : void 0,
                        onClick: () => props.onApply(saved),
                        children: /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: saved.name } }, void 0, false, {
                          fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                          lineNumber: 254,
                          columnNumber: 57
                        })
                      },
                      void 0,
                      false,
                      {
                        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                        lineNumber: 250,
                        columnNumber: 53
                      }
                    ),
                    problems.map((text) => /* @__PURE__ */ jsxDEV("div", { className: "small text-warning-emphasis", children: [
                      "\u26A0 ",
                      text
                    ] }, text, true, {
                      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                      lineNumber: 257,
                      columnNumber: 57
                    }))
                  ] }, void 0, true, {
                    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                    lineNumber: 249,
                    columnNumber: 49
                  }),
                  /* @__PURE__ */ jsxDEV("td", { className: "text-end tool_mureport-savedfilter-actions", children: /* @__PURE__ */ jsxDEV(
                    Actions,
                    {
                      label: `${strings.actions}: ${plainText(saved.name)}`,
                      title: strings.actions,
                      actions
                    },
                    void 0,
                    false,
                    {
                      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                      lineNumber: 261,
                      columnNumber: 53
                    }
                  ) }, void 0, false, {
                    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                    lineNumber: 260,
                    columnNumber: 49
                  })
                ] }, void 0, true, {
                  fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
                  lineNumber: 248,
                  columnNumber: 45
                })
              ]
            },
            saved.id,
            true,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
              lineNumber: 220,
              columnNumber: 37
            }
          );
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
        lineNumber: 185,
        columnNumber: 25
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
      lineNumber: 183,
      columnNumber: 13
    }),
    savedfilters.length === 0 && /* @__PURE__ */ jsxDEV("p", { className: "tool_mureport-muted mt-2", children: strings.savedfilternone }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
      lineNumber: 271,
      columnNumber: 43
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/savedfilterspanel.tsx",
    lineNumber: 172,
    columnNumber: 9
  });
}, "SavedFiltersPanel");
var savedfilterspanel_default = SavedFiltersPanel;
export {
  savedfilterspanel_default as default
};
//# sourceMappingURL=savedfilterspanel.dev.js.map
