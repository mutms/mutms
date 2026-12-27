var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Report view: filter row, count, table and pager, rows loaded through tool_mureport report routes.
 *
 * Actions with dialogs open muform dialogs, their scripts answer {changed: 'rows'} to refresh the row
 * the action started from, {changed: 'page'} to reload the page of rows and the count, or {changed: 'reload'}
 * to reload the whole browser page when the action changes page content outside of the report. A refreshed row
 * that does not match the report any more reloads the page. Content of rows (row templates, cell HTML) that changes
 * data in its own way dispatches the bubbling event CHANGED_EVENT with the same {changed} detail from an element
 * inside the row.
 *
 * @module     tool_mureport/report/view
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Fetch from "@moodle/lms/core/fetch";
import Pending from "@moodle/lms/core/pending";
import { lazy, Suspense, useCallback, useEffect, useMemo, useRef, useState } from "react";
import {
  applyPresetFilters,
  applySavedFilter,
  defaultState,
  dispositionFilename,
  fillString,
  hasPresetFilters,
  hideFilter,
  isDefaultState,
  loadState,
  matchingSavedFilters,
  saveState,
  selectedSavedFilter,
  setFilter,
  showFilter,
  storageKey,
  toggleSort,
  visibleFilters
} from "../state";
import { BulkBar, BulkMenu, openBulkDialog, showNotifications, useBulk } from "./bulk";
import Filters, { PickerContext } from "./filters";
import FiltersPanel from "./filterspanel";
import Pager from "./pager";
import { createPickerOpener, loadPickerLabels } from "./picker";
import DebugSql from "./debugsql";
import Panel from "./panel";
import Preferences from "./preferences";
import SavedFilters, { plainText } from "./savedfilters";
import SavedFiltersPanel from "./savedfilterspanel";
import Table from "./table";
const ConfigureEditor = lazy(() => import("../configure/editor"));
const post = /* @__PURE__ */ __name(async (path, body) => {
  const pending = new Pending(`tool_mureport/${path}`);
  try {
    const response = await Fetch.performPost("tool_mureport", `webui/${path}`, { body });
    return await response.json();
  } finally {
    pending.resolve();
  }
}, "post");
const requestState = /* @__PURE__ */ __name((state, pagesize) => {
  const result = { filters: state.filters, page: state.page, pagesize, multisearch: state.multisearch };
  if (state.sorting !== null) {
    result.sorting = state.sorting;
  }
  return result;
}, "requestState");
const reportTools = /* @__PURE__ */ __name((structure, configuring, strings, showSql) => {
  const tools = [];
  if (configuring.show) {
    tools.push({ name: "configure", title: strings.configure ?? "", onClick: configuring.show });
  }
  if (structure.configureurl) {
    tools.push({ name: "configurepage", title: strings.configurepage, url: structure.configureurl });
  }
  if (structure.debugsql) {
    tools.push({ name: "debugsql", title: strings.debugsql, onClick: showSql });
  }
  return tools;
}, "reportTools");
const hasFooter = /* @__PURE__ */ __name((answer, tools) => answer !== null && (answer.count > 0 || tools.length > 0), "hasFooter");
const performanceText = /* @__PURE__ */ __name((answer, template) => {
  const info = answer?.performance;
  if (!info) {
    return void 0;
  }
  return template.replace("{$a->query}", String(info.query)).replace("{$a->format}", String(info.format)).replace("{$a->reads}", String(info.reads)).replace("{$a->memory}", String(info.memory));
}, "performanceText");
const RowsErrorAlert = /* @__PURE__ */ __name(({ error, dberror, strings, onSql }) => error ? /* @__PURE__ */ jsxDEV("div", { className: "alert alert-danger m-2 tool_mureport-error", children: [
  strings.error,
  dberror && /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV("pre", { className: "small my-2", children: dberror }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
      lineNumber: 190,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-secondary", onClick: onSql, children: strings.debugsql }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
      lineNumber: 191,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
    lineNumber: 189,
    columnNumber: 22
  })
] }, void 0, true, {
  fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
  lineNumber: 187,
  columnNumber: 5
}) : null, "RowsErrorAlert");
const ConfigureSlot = /* @__PURE__ */ __name(({ configuring, reportid, strings, onChanged }) => configuring.open ? /* @__PURE__ */ jsxDEV(Suspense, { fallback: /* @__PURE__ */ jsxDEV("div", { className: "spinner-border spinner-border-sm text-secondary mb-3", role: "status", children: /* @__PURE__ */ jsxDEV("span", { className: "visually-hidden", children: strings.loading }, void 0, false, {
  fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
  lineNumber: 219,
  columnNumber: 9
}) }, void 0, false, {
  fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
  lineNumber: 218,
  columnNumber: 25
}), children: /* @__PURE__ */ jsxDEV(
  ConfigureEditor,
  {
    reportid,
    strings,
    onChanged,
    onClose: () => {
      configuring.close();
      onChanged();
    }
  },
  void 0,
  false,
  {
    fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
    lineNumber: 220,
    columnNumber: 9
  }
) }, void 0, false, {
  fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
  lineNumber: 218,
  columnNumber: 5
}) : null, "ConfigureSlot");
const useConfiguring = /* @__PURE__ */ __name((reportid, configurable) => {
  const key = `tool_mureport_configure_${reportid}`;
  const [open, setOpen] = useState(() => {
    try {
      return window.sessionStorage.getItem(key) === "1";
    } catch {
      return false;
    }
  });
  const change = /* @__PURE__ */ __name((value) => {
    setOpen(value);
    try {
      if (value) {
        window.sessionStorage.setItem(key, "1");
      } else {
        window.sessionStorage.removeItem(key);
      }
    } catch {
      return;
    }
  }, "change");
  return {
    open: configurable && open,
    show: configurable && !open ? () => change(true) : void 0,
    close: /* @__PURE__ */ __name(() => change(false), "close")
  };
}, "useConfiguring");
const SAVED_FILTER_PARAM = "sfid";
const CHANGED_EVENT = "tool_mureport:changed";
const View = /* @__PURE__ */ __name((props) => {
  const { reportid, constraints, strings, pageowner, savedfilterid } = props;
  const [structure, setStructure] = useState(props.structure);
  const configuring = useConfiguring(reportid, structure.configurable);
  const key = storageKey(reportid, constraints, props.userid, props.sesskey);
  const defaults = useMemo(() => defaultState(structure), [structure]);
  const [state, setState] = useState(() => loadState(window.sessionStorage, key, defaults));
  const [answer, setAnswer] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(false);
  const [dberror, setDberror] = useState(null);
  const [sqlOpen, setSqlOpen] = useState(false);
  const [exporting, setExporting] = useState(false);
  const [exportError, setExportError] = useState(false);
  const [reload, setReload] = useState(0);
  const [saved, setSaved] = useState(null);
  const [panel, setPanel] = useState(null);
  const [pagesize, setPagesize] = useState(structure.pagesize);
  const [pagesizepreference, setPagesizepreference] = useState(structure.pagesizepreference);
  const request = useRef(0);
  const viewRef = useRef(null);
  const bulk = useBulk(structure.maxselected);
  useEffect(() => saveState(window.sessionStorage, key, state, defaults), [key, state, defaults]);
  const routeState = useCallback((current) => ({
    ...requestState(current, pagesize),
    ...bulk.action ? { bulkaction: bulk.action.name } : {}
  }), [pagesize, bulk.action]);
  const query = JSON.stringify(routeState(state));
  useEffect(() => {
    const id = ++request.current;
    setLoading(true);
    post("report/rows", { reportid, constraints, state: JSON.parse(query) }).then((data) => {
      if (id !== request.current) {
        return data;
      }
      setLoading(false);
      if ("dberror" in data) {
        setDberror(data.dberror);
        setError(true);
        setAnswer(null);
        return data;
      }
      setDberror(null);
      setAnswer(data);
      setError(false);
      showNotifications(data.notifications);
      return data;
    }).catch(() => {
      if (id === request.current) {
        setError(true);
        setLoading(false);
      }
    });
  }, [reportid, constraints, query, reload]);
  useEffect(() => {
    post("report/savedfilters", { reportid, constraints }).then((data) => {
      setSaved(data);
      const initial = data.savedfilters.find((item) => item.id === savedfilterid);
      if (initial) {
        setState((previous) => applySavedFilter(previous, initial));
      }
      return data;
    }).catch(() => setSaved({ cansave: false, savedfilters: [] }));
  }, [reportid, constraints, savedfilterid]);
  const matching = saved ? matchingSavedFilters(structure, state, saved.savedfilters) : [];
  const selected = saved ? selectedSavedFilter(structure, state, saved.savedfilters, defaults) : null;
  const presetMatching = hasPresetFilters(structure, state, defaults);
  useEffect(() => {
    if (!saved || !pageowner) {
      return;
    }
    const url = new URL(window.location.href);
    if (selected) {
      url.searchParams.set(SAVED_FILTER_PARAM, String(selected.id));
    } else {
      url.searchParams.delete(SAVED_FILTER_PARAM);
    }
    if (url.href !== window.location.href) {
      window.history.replaceState(window.history.state, "", url.href);
    }
  }, [saved, selected, pageowner]);
  const savedFilterAction = useCallback(async (path, body) => {
    const data = await post(path, { reportid, constraints, ...body });
    setSaved(data);
    return data;
  }, [reportid, constraints]);
  const refreshRow = useCallback(async (row) => {
    try {
      const data = await post("report/refresh", {
        reportid,
        constraints,
        state: routeState(state),
        keys: [row.key]
      });
      showNotifications(data.notifications);
      if (data.missing.includes(row.key) || data.rows.length === 0) {
        setReload((value) => value + 1);
        return;
      }
      const fresh = data.rows[0];
      setAnswer((previous) => previous && {
        ...previous,
        rows: previous.rows.map((item) => item.key === fresh.key ? fresh : item)
      });
    } catch {
      setReload((value) => value + 1);
    }
  }, [reportid, constraints, state, routeState]);
  const onAction = useCallback((row, action, trigger) => {
    const submitted = /* @__PURE__ */ __name((event) => {
      const result = event.detail?.data ?? {};
      if (result.changed === "rows") {
        refreshRow(row).catch(() => void 0);
      } else if (result.changed === "reload") {
        window.location.reload();
      } else {
        setReload((value) => value + 1);
      }
    }, "submitted");
    trigger.addEventListener("muform:dialog-submitted", submitted, { once: true });
    const pending = new Pending("tool_mureport/report:dialog");
    import("@moodle/lms/tool_mulib/muform/dialog").then(({ open }) => {
      const closed = open({
        url: action.url,
        title: action.title,
        size: action.dialog ?? "lg",
        action: "nothing",
        trigger
      });
      pending.resolve();
      return closed;
    }).then(() => trigger.removeEventListener("muform:dialog-submitted", submitted)).catch(() => {
      pending.resolve();
      trigger.removeEventListener("muform:dialog-submitted", submitted);
    });
  }, [refreshRow]);
  useEffect(() => {
    const element = viewRef.current;
    if (!element) {
      return void 0;
    }
    const changed = /* @__PURE__ */ __name((event) => {
      const result = event.detail ?? {};
      const target = event.target instanceof Element ? event.target.closest("[data-key]") : null;
      const key2 = target?.dataset.key;
      const row = answer?.rows.find((item) => item.key === key2);
      if (result.changed === "rows" && row) {
        refreshRow(row).catch(() => void 0);
      } else if (result.changed === "reload") {
        window.location.reload();
      } else {
        setReload((value) => value + 1);
      }
    }, "changed");
    element.addEventListener(CHANGED_EVENT, changed);
    return () => element.removeEventListener(CHANGED_EVENT, changed);
  }, [answer, refreshRow]);
  const reloadStructure = useCallback(() => {
    post("report/structure", { reportid, constraints }).then((data) => {
      setStructure(data.structure);
      setReload((value) => value + 1);
      return data;
    }).catch(() => setError(true));
  }, [reportid, constraints]);
  const tools = reportTools(structure, configuring, strings, () => setSqlOpen(true));
  const loadSql = useCallback(
    () => post("report/debugsql", { reportid, constraints, state: JSON.parse(query) }),
    [reportid, constraints, query]
  );
  const openPicker = useMemo(() => createPickerOpener(reportid, constraints, strings), [reportid, constraints, strings]);
  const loadOptions = useCallback(async (filter, selected2) => {
    if (filter.type === "picker") {
      return loadPickerLabels(reportid, constraints, filter, selected2);
    }
    const data = await post("report/filteroptions", { reportid, constraints, filter: filter.id, selected: selected2 });
    return data.options;
  }, [reportid, constraints]);
  const sorting = answer?.sorting ?? state.sorting ?? structure.sorting;
  const page = answer?.page ?? state.page;
  const changePageSize = /* @__PURE__ */ __name((preference) => {
    const size = preference !== null && structure.pagesizes.includes(preference) ? preference : structure.defaultpagesize;
    const first = page * (answer?.pagesize ?? pagesize);
    setPagesizepreference(preference);
    setPagesize(size);
    setState((previous) => ({ ...previous, page: Math.floor(first / size) }));
    post("report/preferences", { reportid, constraints, pagesize: preference ?? 0 }).then((data) => {
      setPagesizepreference(data.pagesizepreference);
      return data;
    }).catch(() => void 0);
  }, "changePageSize");
  const countText = answer ? fillString(strings.count, answer.count) : "\xA0";
  const applySaved = /* @__PURE__ */ __name((item) => setState((previous) => applySavedFilter(previous, item)), "applySaved");
  const select = /* @__PURE__ */ __name((id) => setState((previous) => ({ ...previous, savedfilter: id })), "select");
  const saveCurrent = /* @__PURE__ */ __name(async (name) => {
    const data = await savedFilterAction("report/savedfilters/save", { name, filters: state.filters });
    select(data.id ?? null);
  }, "saveCurrent");
  const showReset = !isDefaultState(state, defaults);
  const exportRows = /* @__PURE__ */ __name(async (format) => {
    const pending = new Pending("tool_mureport/report/export");
    setExporting(true);
    setExportError(false);
    try {
      const response = await Fetch.performPost("tool_mureport", "webui/report/export", {
        body: { reportid, constraints, state: requestState(state, pagesize), format }
      });
      const blob = await response.blob();
      const link = document.createElement("a");
      link.href = URL.createObjectURL(blob);
      link.download = dispositionFilename(response.headers.get("Content-Disposition")) ?? `export.${format}`;
      document.body.append(link);
      link.click();
      link.remove();
      setTimeout(() => URL.revokeObjectURL(link.href), 6e4);
    } catch {
      setExportError(true);
    } finally {
      setExporting(false);
      pending.resolve();
    }
  }, "exportRows");
  return /* @__PURE__ */ jsxDEV(PickerContext.Provider, { value: openPicker, children: /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-view", ref: viewRef, children: [
    /* @__PURE__ */ jsxDEV(ConfigureSlot, { configuring, reportid, strings, onChanged: reloadStructure }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
      lineNumber: 524,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV(
      Filters,
      {
        filters: structure.filters,
        visible: visibleFilters(structure, state),
        values: state.filters,
        strings,
        multisearch: structure.multisearch,
        multisearchText: state.multisearch,
        showReset,
        onMultisearch: (multisearch) => setState((previous) => ({ ...previous, multisearch, page: 0 })),
        onChange: (filter, value) => setState((previous) => setFilter(previous, filter, value)),
        onShow: (filter) => setState((previous) => showFilter(previous, filter.id)),
        onHide: (filter) => setState((previous) => hideFilter(previous, filter)),
        onReset: () => setState(defaults),
        onAll: () => setPanel("filters"),
        loadOptions
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 525,
        columnNumber: 13
      }
    ),
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex align-items-center gap-2 mb-2 tool_mureport-count", "data-count": answer?.count, children: [
      /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-muted small", "aria-live": "polite", children: countText }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 535,
        columnNumber: 17
      }),
      bulk.action ? /* @__PURE__ */ jsxDEV(
        BulkBar,
        {
          action: bulk.action,
          selected: bulk.selected,
          rows: answer?.rows,
          max: structure.maxselected,
          strings,
          onCancel: bulk.cancel,
          onRun: (action, trigger) => openBulkDialog(action, bulk.selected, trigger, () => {
            bulk.clear();
            setReload((value) => value + 1);
          })
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
          lineNumber: 539,
          columnNumber: 21
        }
      ) : /* @__PURE__ */ jsxDEV(BulkMenu, { actions: structure.bulkactions, strings, onPick: bulk.start }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 546,
        columnNumber: 21
      }),
      loading && /* @__PURE__ */ jsxDEV("div", { className: "spinner-border spinner-border-sm text-secondary", role: "status", children: /* @__PURE__ */ jsxDEV("span", { className: "visually-hidden", children: strings.loading }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 549,
        columnNumber: 21
      }) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 548,
        columnNumber: 29
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "ms-auto", children: saved && /* @__PURE__ */ jsxDEV(
        SavedFilters,
        {
          selected,
          expanded: panel === "savedfilters",
          strings,
          onOpen: () => setPanel(panel === "savedfilters" ? null : "savedfilters")
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
          lineNumber: 552,
          columnNumber: 25
        }
      ) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 550,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
      lineNumber: 534,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("div", { className: "card tool_mureport-card", children: [
      /* @__PURE__ */ jsxDEV(RowsErrorAlert, { error, dberror, strings, onSql: () => setSqlOpen(true) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 558,
        columnNumber: 17
      }),
      exportError && /* @__PURE__ */ jsxDEV("div", { className: "alert alert-danger m-2", role: "alert", children: strings.exporterror }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 559,
        columnNumber: 33
      }),
      answer && /* @__PURE__ */ jsxDEV("div", { className: loading ? "tool_mureport-loading" : "", children: /* @__PURE__ */ jsxDEV(
        Table,
        {
          columns: structure.columns,
          rows: answer.rows,
          rowtemplate: structure.rowtemplate,
          sorting,
          strings,
          onSort: (column, sort, additive, direction) => setState((previous) => ({
            ...previous,
            sorting: toggleSort(
              previous.sorting ?? sorting,
              column.id,
              sort ?? column.defaultsort,
              additive,
              direction
            ),
            page: 0
          })),
          onAction,
          bulk: bulk.action ? {
            selected: bulk.selected,
            max: structure.maxselected,
            onToggle: bulk.toggle,
            onTogglePage: bulk.togglePage
          } : null
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
          lineNumber: 562,
          columnNumber: 25
        }
      ) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 561,
        columnNumber: 21
      }),
      hasFooter(answer, tools) && answer && /* @__PURE__ */ jsxDEV(
        Pager,
        {
          count: answer.count,
          page,
          pagesize: answer.pagesize,
          strings,
          onPage: (next) => setState((previous) => ({ ...previous, page: next })),
          onSettings: saved ? () => setPanel("preferences") : void 0,
          exportFormats: structure.exportformats,
          exporting,
          onExport: exportRows,
          tools,
          performance: performanceText(answer, strings.performance)
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
          lineNumber: 579,
          columnNumber: 21
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
      lineNumber: 557,
      columnNumber: 13
    }),
    sqlOpen && /* @__PURE__ */ jsxDEV(DebugSql, { load: loadSql, dberror, strings, onClose: () => setSqlOpen(false) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
      lineNumber: 586,
      columnNumber: 25
    }),
    panel && saved && /* @__PURE__ */ jsxDEV(
      Panel,
      {
        tab: panel,
        count: countText,
        strings,
        onTab: setPanel,
        onClose: () => setPanel(null),
        tabs: [{
          id: "filters",
          label: strings.filters,
          content: /* @__PURE__ */ jsxDEV(
            FiltersPanel,
            {
              filters: structure.filters,
              visible: visibleFilters(structure, state),
              values: state.filters,
              strings,
              loadOptions,
              onChange: (filter, value) => setState((previous) => setFilter(previous, filter, value)),
              onShow: (filter) => setState((previous) => showFilter(previous, filter.id)),
              onHide: (filter) => setState((previous) => hideFilter(previous, filter))
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
              lineNumber: 594,
              columnNumber: 29
            }
          )
        }, {
          id: "savedfilters",
          label: strings.savedfilters,
          content: /* @__PURE__ */ jsxDEV(
            SavedFiltersPanel,
            {
              savedfilters: saved.savedfilters,
              selected,
              matching,
              presetMatching,
              onClose: () => setPanel(null),
              onApplyPreset: () => setState((previous) => applyPresetFilters(previous, defaults)),
              cansave: saved.cansave,
              filters: structure.filters,
              strings,
              onApply: applySaved,
              onSave: saveCurrent,
              onUpdate: (item) => savedFilterAction("report/savedfilters/save", {
                id: item.id,
                name: plainText(item.name),
                filters: state.filters
              }).then(() => select(item.id)),
              onRename: async (item, name) => {
                await savedFilterAction("report/savedfilters/rename", { id: item.id, name });
              },
              onDelete: (item) => savedFilterAction("report/savedfilters/delete", { id: item.id }).then(() => select(item.id === state.savedfilter ? null : state.savedfilter))
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
              lineNumber: 604,
              columnNumber: 29
            }
          )
        }, {
          id: "preferences",
          label: strings.preferences,
          content: /* @__PURE__ */ jsxDEV(
            Preferences,
            {
              pagesizes: structure.pagesizes,
              defaultpagesize: structure.defaultpagesize,
              pagesize: pagesizepreference,
              strings,
              onPageSize: changePageSize
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
              lineNumber: 622,
              columnNumber: 29
            }
          )
        }]
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
        lineNumber: 588,
        columnNumber: 17
      }
    )
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
    lineNumber: 523,
    columnNumber: 9
  }) }, void 0, false, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/view.tsx",
    lineNumber: 522,
    columnNumber: 9
  });
}, "View");
var view_default = View;
export {
  CHANGED_EVENT,
  view_default as default
};
//# sourceMappingURL=view.dev.js.map
