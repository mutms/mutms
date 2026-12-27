var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Configuration editor of system reports: columns, filters and settings for all users.
 *
 * Used in a card above the report, where every change reloads the report and only one section is open at a time
 * so that the report stays visible, and on the configuration page with all sections expanded.
 * Every change is saved at once with the revision it is based on.
 *
 * @module     tool_mureport/configure/editor
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useCallback, useEffect, useId, useRef, useState } from "react";
import Fetch from "@moodle/lms/core/fetch";
import Pending from "@moodle/lms/core/pending";
import Columns, { TitleInput } from "./columns";
import Filters from "./filters";
const post = /* @__PURE__ */ __name(async (path, body) => {
  const pending = new Pending(`tool_mureport/${path}`);
  try {
    const response = await Fetch.performPost("tool_mureport", `webui/${path}`, { body });
    return await response.json();
  } finally {
    pending.resolve();
  }
}, "post");
const Section = /* @__PURE__ */ __name(({ title, configured, reset, strings, open, onToggle, onReset, children }) => {
  const id = useId();
  return /* @__PURE__ */ jsxDEV("section", { className: "mb-3 tool_mureport-configure-section", children: [
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap align-items-center gap-2 mb-2", children: [
      /* @__PURE__ */ jsxDEV("h4", { className: "h5 mb-0", children: /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: "btn btn-link p-0 text-reset text-decoration-none fs-5",
          "aria-expanded": open,
          "aria-controls": `${id}content`,
          onClick: onToggle,
          children: [
            /* @__PURE__ */ jsxDEV("i", { className: `icon fa fa-fw ${open ? "fa-chevron-down" : "fa-chevron-right"}`, "aria-hidden": "true" }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
              lineNumber: 136,
              columnNumber: 25
            }),
            title
          ]
        },
        void 0,
        true,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
          lineNumber: 134,
          columnNumber: 21
        }
      ) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 133,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: "btn btn-sm btn-link ms-auto",
          disabled: !configured,
          onClick: (event) => onReset(event.currentTarget),
          children: reset
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
          lineNumber: 140,
          columnNumber: 17
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 132,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("div", { id: `${id}content`, hidden: !open, children: [
      !configured && /* @__PURE__ */ jsxDEV("p", { className: "tool_mureport-muted small mb-2", children: strings.report_defaultsused }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 144,
        columnNumber: 33
      }),
      children
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 143,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
    lineNumber: 131,
    columnNumber: 9
  });
}, "Section");
const BoolSetting = /* @__PURE__ */ __name(({ id, name, label, value, defaultValue, strings, onChange }) => {
  const values = { "true": "1", "false": "0" };
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV("label", { htmlFor: id, children: label }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 176,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV(
      "select",
      {
        id,
        className: "form-select form-select-sm w-auto",
        value: values[String(value)] ?? "",
        onChange: (event) => {
          const changed = event.target.value === "" ? null : event.target.value === "1";
          onChange("configure/setting", { name, value: changed }).catch(() => void 0);
        },
        children: [
          /* @__PURE__ */ jsxDEV("option", { value: "", children: strings.report_settingdefault.replace("{$a}", defaultValue ? strings.yes : strings.no) }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 182,
            columnNumber: 17
          }),
          /* @__PURE__ */ jsxDEV("option", { value: "1", children: strings.yes }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 183,
            columnNumber: 17
          }),
          /* @__PURE__ */ jsxDEV("option", { value: "0", children: strings.no }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 184,
            columnNumber: 17
          })
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 177,
        columnNumber: 13
      }
    )
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
    lineNumber: 175,
    columnNumber: 9
  });
}, "BoolSetting");
const Settings = /* @__PURE__ */ __name(({ settings, strings, onChange }) => {
  const id = useId();
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-configure-settings", children: [
    /* @__PURE__ */ jsxDEV(
      BoolSetting,
      {
        id: `${id}export`,
        name: "export",
        label: strings.report_setting_export,
        value: settings.export,
        defaultValue: settings.exportdefault,
        strings,
        onChange
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 207,
        columnNumber: 13
      }
    ),
    /* @__PURE__ */ jsxDEV(
      BoolSetting,
      {
        id: `${id}multisearch`,
        name: "multisearch",
        label: strings.report_setting_multisearch,
        value: settings.multisearch,
        defaultValue: true,
        strings,
        onChange
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 209,
        columnNumber: 13
      }
    ),
    /* @__PURE__ */ jsxDEV("label", { htmlFor: `${id}multisearchlabel`, children: strings.report_setting_multisearchlabel }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 211,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("div", { children: /* @__PURE__ */ jsxDEV(
      TitleInput,
      {
        id: `${id}multisearchlabel`,
        value: settings.multisearchlabel,
        placeholder: settings.multisearchlabeldefault,
        onSave: (text) => {
          onChange("configure/setting", { name: "multisearchlabel", text }).catch(() => void 0);
        }
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 213,
        columnNumber: 17
      }
    ) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 212,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
    lineNumber: 206,
    columnNumber: 9
  });
}, "Settings");
const Editor = /* @__PURE__ */ __name(({ reportid, strings, onChanged, onClose }) => {
  const [config, setConfig] = useState(null);
  const [error, setError] = useState(null);
  const revision = useRef(0);
  const queue = useRef(Promise.resolve());
  const [reload, setReload] = useState(true);
  const [sections, setSections] = useState(onChanged ? ["column"] : ["column", "filter", "setting"]);
  const sectionProps = /* @__PURE__ */ __name((name) => ({
    open: sections.includes(name),
    onToggle: /* @__PURE__ */ __name(() => setSections((previous) => {
      if (previous.includes(name)) {
        return previous.filter((item) => item !== name);
      }
      return onChanged ? [name] : [...previous, name];
    }), "onToggle")
  }), "sectionProps");
  const changed = useRef(void 0);
  changed.current = reload ? onChanged : void 0;
  const toggleReload = /* @__PURE__ */ __name((value) => {
    setReload(value);
    if (value) {
      onChanged?.();
    }
  }, "toggleReload");
  const apply = useCallback((data) => {
    revision.current = data.revision;
    setConfig(data);
    setError(data.error ?? null);
  }, []);
  const load = useCallback(async () => {
    try {
      apply(await post("configure/load", { reportid }));
    } catch {
      setError(strings.error);
    }
  }, [reportid, strings.error, apply]);
  useEffect(() => {
    load().catch(() => void 0);
  }, [load]);
  const change = useCallback((path, body) => {
    const run = /* @__PURE__ */ __name(async () => {
      try {
        const data = await post(path, { reportid, revision: revision.current, ...body });
        apply(data);
        if (!data.error) {
          changed.current?.();
        }
      } catch {
        setError(strings.error);
        await load();
      }
    }, "run");
    queue.current = queue.current.then(run, run);
    return queue.current;
  }, [reportid, strings.error, apply, load]);
  const loadFilter = useCallback(async (selector) => {
    const data = await post("configure/filter", { reportid, selector });
    return data.filter;
  }, [reportid]);
  const reset = /* @__PURE__ */ __name((type, title, trigger) => {
    if (!config) {
      return;
    }
    const submitted = /* @__PURE__ */ __name(() => {
      load().then(() => changed.current?.()).catch(() => void 0);
    }, "submitted");
    trigger.addEventListener("muform:dialog-submitted", submitted, { once: true });
    const url = new URL(config.reseturl);
    url.searchParams.set("type", type);
    const pending = new Pending("tool_mureport/configure:dialog");
    import("@moodle/lms/tool_mulib/muform/dialog").then(({ open }) => {
      const closed = open({ url: url.toString(), title, size: "sm", action: "nothing", trigger });
      pending.resolve();
      return closed;
    }).then(() => trigger.removeEventListener("muform:dialog-submitted", submitted)).catch(() => {
      pending.resolve();
      trigger.removeEventListener("muform:dialog-submitted", submitted);
    });
  }, "reset");
  const uid = useId();
  return /* @__PURE__ */ jsxDEV("div", { className: "card mb-3 tool_mureport-configure-card", children: [
    onClose && /* @__PURE__ */ jsxDEV("div", { className: "card-header d-flex align-items-center tool_mureport-configure-header", children: [
      /* @__PURE__ */ jsxDEV("h3", { className: "h5 mb-0", children: [
        /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-gear fa-fw", "aria-hidden": "true" }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
          lineNumber: 324,
          columnNumber: 45
        }),
        strings.configureall
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 324,
        columnNumber: 21
      }),
      onChanged && /* @__PURE__ */ jsxDEV("div", { className: "form-check form-switch mb-0 ms-auto me-3", children: [
        /* @__PURE__ */ jsxDEV(
          "input",
          {
            type: "checkbox",
            role: "switch",
            className: "form-check-input",
            id: `${uid}reload`,
            checked: reload,
            onChange: (event) => toggleReload(event.target.checked)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 327,
            columnNumber: 29
          }
        ),
        /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: `${uid}reload`, children: strings.reloadreport }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
          lineNumber: 329,
          columnNumber: 29
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 326,
        columnNumber: 25
      }),
      /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: `btn-close${onChanged ? "" : " ms-auto"}`,
          "aria-label": strings.close,
          title: strings.close,
          onClick: onClose
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
          lineNumber: 332,
          columnNumber: 21
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 323,
      columnNumber: 17
    }),
    /* @__PURE__ */ jsxDEV("div", { className: "card-body", children: [
      error && /* @__PURE__ */ jsxDEV("div", { className: "alert alert-danger", role: "alert", children: error }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 337,
        columnNumber: 27
      }),
      !config && !error && /* @__PURE__ */ jsxDEV("div", { className: "text-muted", children: strings.loading }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 338,
        columnNumber: 39
      }),
      config && /* @__PURE__ */ jsxDEV(Fragment, { children: [
        /* @__PURE__ */ jsxDEV(
          Section,
          {
            title: strings.report_settings,
            configured: config.settings.configured,
            ...sectionProps("setting"),
            reset: strings.report_resetsetting,
            strings,
            onReset: (trigger) => reset("setting", strings.report_resetsetting, trigger),
            children: /* @__PURE__ */ jsxDEV(Settings, { settings: config.settings, strings, onChange: change }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
              lineNumber: 345,
              columnNumber: 29
            })
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 341,
            columnNumber: 25
          }
        ),
        /* @__PURE__ */ jsxDEV(
          Section,
          {
            title: strings.report_columns,
            configured: config.columns.configured,
            ...sectionProps("column"),
            reset: strings.report_resetcolumn,
            strings,
            onReset: (trigger) => reset("column", strings.report_resetcolumn, trigger),
            children: /* @__PURE__ */ jsxDEV(
              Columns,
              {
                entries: config.columns.entries,
                addable: config.columns.addable,
                strings,
                onChange: change
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
                lineNumber: 350,
                columnNumber: 29
              }
            )
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 347,
            columnNumber: 25
          }
        ),
        /* @__PURE__ */ jsxDEV(
          Section,
          {
            title: strings.report_filters,
            configured: config.filters.configured,
            ...sectionProps("filter"),
            reset: strings.report_resetfilter,
            strings,
            onReset: (trigger) => reset("filter", strings.report_resetfilter, trigger),
            children: /* @__PURE__ */ jsxDEV(
              Filters,
              {
                items: config.filters.items,
                strings,
                onChange: change,
                loadFilter
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
                lineNumber: 356,
                columnNumber: 29
              }
            )
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
            lineNumber: 353,
            columnNumber: 25
          }
        )
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
        lineNumber: 340,
        columnNumber: 21
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
      lineNumber: 336,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/configure/editor.tsx",
    lineNumber: 321,
    columnNumber: 9
  });
}, "Editor");
var editor_default = Editor;
export {
  editor_default as default
};
//# sourceMappingURL=editor.dev.js.map
