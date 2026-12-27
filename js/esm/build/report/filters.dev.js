var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * Filter row of reports: multi-search box, chips of active filters and "+ Filter" menu.
 *
 * A chip opens a small editor of its value under the chip. Short option lists are radios or checkboxes,
 * long lists get a search field. Labels and titles from the server are HTML, typed values are plain text.
 *
 * @module     tool_mureport/report/filters
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { createContext, createRef, useCallback, useContext, useEffect, useId, useRef, useState } from "react";
import { flushSync } from "react-dom";
import Pending from "@moodle/lms/core/pending";
import { formatComponents, formatDate, normaliseText, todayIn } from "@moodle/lms/tool_mulib/date/api";
import DateTimeInput from "@moodle/lms/tool_mulib/date/input";
import {
  actionStart,
  fillString,
  hasOptions,
  isFilterActive
} from "../state";
import Menu from "./menu";
const MultisearchIcon = /* @__PURE__ */ __name(({ title }) => /* @__PURE__ */ jsxDEV(
  "i",
  {
    className: "icon fa fa-magnifying-glass fa-fw ms-1 tool_mureport-muted tool_mureport-multisearchicon",
    role: "img",
    title,
    "aria-label": title
  },
  void 0,
  false,
  {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 95,
    columnNumber: 5
  }
), "MultisearchIcon");
const SHORT_LIST = 10;
const INLINE_OPTIONS = 3;
const INLINE_LABEL = 12;
const TYPING_DELAY = 300;
const useTypingTimer = /* @__PURE__ */ __name(() => {
  const current = useRef(null);
  const [timer] = useState(() => {
    const cancel = /* @__PURE__ */ __name(() => {
      if (current.current) {
        clearTimeout(current.current.timeout);
        current.current.pending.resolve();
        current.current = null;
      }
    }, "cancel");
    return {
      start: /* @__PURE__ */ __name((callback) => {
        cancel();
        const pending = new Pending("tool_mureport/typing");
        const timeout = setTimeout(() => {
          current.current = null;
          flushSync(callback);
          pending.resolve();
        }, TYPING_DELAY);
        current.current = { timeout, pending };
      }, "start"),
      cancel,
      active: /* @__PURE__ */ __name(() => current.current !== null, "active")
    };
  });
  useEffect(() => timer.cancel, [timer]);
  return timer;
}, "useTypingTimer");
const Html = /* @__PURE__ */ __name(({ html }) => /* @__PURE__ */ jsxDEV("span", { dangerouslySetInnerHTML: { __html: html } }, void 0, false, {
  fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
  lineNumber: 160,
  columnNumber: 60
}), "Html");
const plainText = /* @__PURE__ */ __name((html) => {
  const div = document.createElement("div");
  div.innerHTML = html ?? "";
  return div.textContent ?? "";
}, "plainText");
const selectedValues = /* @__PURE__ */ __name((value) => {
  if (!value) {
    return [];
  }
  if (Array.isArray(value.values)) {
    return value.values;
  }
  return value.value !== void 0 ? [String(value.value)] : [];
}, "selectedValues");
const dateSummary = /* @__PURE__ */ __name((filter, value, strings) => {
  const settings = filter.datetime;
  const date = /* @__PURE__ */ __name((timestamp) => timestamp === void 0 || !settings ? "" : formatDate(timestamp, settings.timezone, settings.lang, settings.dateformat), "date");
  if (value.to === void 0) {
    return fillString(strings.dateafter, date(value.from));
  }
  if (value.from === void 0) {
    return fillString(strings.datebefore, date(value.to));
  }
  return `${date(value.from)} \u2013 ${date(value.to)}`;
}, "dateSummary");
const summary = /* @__PURE__ */ __name((filter, value, options, strings) => {
  const label = /* @__PURE__ */ __name((option) => {
    const found = options?.find((item) => item.value === option);
    return found ? /* @__PURE__ */ jsxDEV(Html, { html: found.label }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 223,
      columnNumber: 24
    }) : option;
  }, "label");
  const number = /* @__PURE__ */ __name((item) => item === void 0 ? "" : item.toLocaleString(document.documentElement.lang || void 0), "number");
  switch (filter.type) {
    case "text":
    case "email":
      return `"${String(value.value ?? "")}"`;
    case "number":
      if (value.from !== void 0 && value.from === value.to) {
        return `= ${number(value.from)}`;
      }
      if (value.to === void 0) {
        return `\u2265 ${number(value.from)}`;
      }
      if (value.from === void 0) {
        return `\u2264 ${number(value.to)}`;
      }
      return `${number(value.from)} \u2013 ${number(value.to)}`;
    case "boolean":
      return value.value === 1 ? strings.yes : strings.no;
    case "date":
      return dateSummary(filter, value, strings);
    case "select":
      return label(String(value.value ?? ""));
    case "checkboxes":
    case "picker": {
      const values = value.values ?? [];
      return /* @__PURE__ */ jsxDEV(Fragment, { children: [
        label(values[0] ?? ""),
        values.length > 1 ? `, +${values.length - 1}` : ""
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 252,
        columnNumber: 20
      });
    }
  }
  return null;
}, "summary");
const ICONS = {
  text: "fa-font",
  email: "fa-at",
  number: "fa-hashtag",
  select: "fa-list",
  checkboxes: "fa-list-check",
  picker: "fa-tags",
  "boolean": "fa-toggle-on",
  date: "fa-calendar"
};
const PickerContext = createContext(null);
const mergeOptions = /* @__PURE__ */ __name((previous, added) => {
  const result = [...previous ?? []];
  for (const option of added) {
    if (!result.some((item) => item.value === option.value)) {
      result.push(option);
    }
  }
  return result;
}, "mergeOptions");
const usePickerLabels = /* @__PURE__ */ __name((filters, values, options, setOptions, loadOptions) => {
  const requested = useRef(/* @__PURE__ */ new Set());
  const missing = [];
  for (const filter of filters) {
    if (filter.type !== "picker") {
      continue;
    }
    const unknown = selectedValues(values[filter.id]).filter((value) => !requested.current.has(`${filter.id} ${value}`) && !options[filter.id]?.some((option) => option.value === value));
    if (unknown.length) {
      missing.push([filter, unknown]);
    }
  }
  const key = missing.map(([filter, unknown]) => `${filter.id}=${unknown.join(",")}`).join(";");
  useEffect(() => {
    for (const [filter, unknown] of missing) {
      unknown.forEach((value) => requested.current.add(`${filter.id} ${value}`));
      loadOptions(filter, unknown).then((loaded) => setOptions((previous) => ({ ...previous, [filter.id]: mergeOptions(previous[filter.id], loaded) }))).catch(() => void 0);
    }
  }, [key]);
}, "usePickerLabels");
const NumberInput = /* @__PURE__ */ __name((props) => {
  const [text, setText] = useState(props.value === void 0 ? "" : String(props.value));
  const parse = /* @__PURE__ */ __name((input) => {
    const trimmed = input.trim().replace(",", ".");
    if (trimmed === "") {
      return void 0;
    }
    if (!(props.decimal ? /^-?\d+(\.\d+)?$/ : /^-?\d+$/).test(trimmed)) {
      return null;
    }
    return Number(trimmed);
  }, "parse");
  useEffect(() => {
    if (parse(text) !== props.value) {
      setText(props.value === void 0 ? "" : String(props.value));
    }
  }, [props.value]);
  const invalid = parse(text) === null;
  return /* @__PURE__ */ jsxDEV(
    "input",
    {
      type: "text",
      inputMode: props.decimal ? "decimal" : "numeric",
      id: props.id,
      autoFocus: props.autoFocus,
      className: `form-control form-control-sm${invalid ? " is-invalid" : ""}`,
      "aria-invalid": invalid || void 0,
      value: text,
      onChange: (event) => {
        setText(event.target.value);
        const parsed = parse(event.target.value);
        if (parsed !== null) {
          props.onChange(parsed);
        }
      }
    },
    void 0,
    false,
    {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 369,
      columnNumber: 9
    }
  );
}, "NumberInput");
const PickerInput = /* @__PURE__ */ __name((props) => {
  const { filter, options, selected, strings } = props;
  const opener = useContext(PickerContext);
  const label = /* @__PURE__ */ __name((value) => {
    const found = options?.find((option) => option.value === value);
    return found ? /* @__PURE__ */ jsxDEV(Html, { html: found.label }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 401,
      columnNumber: 24
    }) : value;
  }, "label");
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-picker", children: [
    selected.length > 0 && /* @__PURE__ */ jsxDEV("ul", { className: "list-unstyled mb-2", children: selected.map((value) => /* @__PURE__ */ jsxDEV("li", { className: "d-flex align-items-center gap-2", "data-picker-value": value, children: [
      /* @__PURE__ */ jsxDEV("span", { className: "flex-grow-1", children: label(value) }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 409,
        columnNumber: 29
      }),
      /* @__PURE__ */ jsxDEV(
        "button",
        {
          type: "button",
          className: "btn-close btn-sm",
          "aria-label": `${strings.filterremove}: ${value}`,
          title: strings.filterremove,
          onClick: () => props.onChange(selected.filter((item) => item !== value))
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 410,
          columnNumber: 29
        }
      )
    ] }, value, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 408,
      columnNumber: 25
    })) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 406,
      columnNumber: 17
    }),
    opener && /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-secondary", onClick: () => {
      opener(filter, selected).then((picked) => {
        if (picked.length) {
          props.onOptions?.(picked);
          props.onChange([...selected, ...picked.map((item) => item.value)]);
        }
        return picked;
      }).catch(() => void 0);
    }, children: strings.pickerselect }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 418,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 404,
    columnNumber: 9
  });
}, "PickerInput");
const RangeEditor = /* @__PURE__ */ __name(({ filter, draft, name, strings, autoFocus, update }) => {
  if (filter.type === "number") {
    return /* @__PURE__ */ jsxDEV("div", { className: "d-flex gap-2", children: [
      /* @__PURE__ */ jsxDEV("div", { children: [
        /* @__PURE__ */ jsxDEV("label", { className: "small d-block", htmlFor: `${name}-from`, children: strings.filterfrom }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 452,
          columnNumber: 21
        }),
        /* @__PURE__ */ jsxDEV(
          NumberInput,
          {
            id: `${name}-from`,
            value: draft.from,
            decimal: !!filter.decimal,
            autoFocus,
            onChange: (from) => update({ ...draft, from }, true)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 453,
            columnNumber: 21
          }
        )
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 451,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("div", { children: [
        /* @__PURE__ */ jsxDEV("label", { className: "small d-block", htmlFor: `${name}-to`, children: strings.filterto }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 457,
          columnNumber: 21
        }),
        /* @__PURE__ */ jsxDEV(
          NumberInput,
          {
            id: `${name}-to`,
            value: draft.to,
            decimal: !!filter.decimal,
            onChange: (to) => update({ ...draft, to }, true)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 458,
            columnNumber: 21
          }
        )
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 456,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 450,
      columnNumber: 13
    });
  }
  if (!filter.datetime) {
    return null;
  }
  const settings = filter.datetime;
  return /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-column gap-2", children: [
    /* @__PURE__ */ jsxDEV("div", { children: [
      /* @__PURE__ */ jsxDEV("label", { className: "small d-block", htmlFor: `${name}-from`, children: strings.filterafter }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 471,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV(
        DateTimeInput,
        {
          id: `${name}-from`,
          value: draft.from ?? null,
          settings,
          small: true,
          label: `${plainText(filter.title)}: ${strings.filterafter}`,
          autoFocus,
          onChange: (from) => update({ ...draft, from: from ?? void 0 })
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 472,
          columnNumber: 17
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 470,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("div", { children: [
      /* @__PURE__ */ jsxDEV("label", { className: "small d-block", htmlFor: `${name}-to`, children: strings.filterbefore }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 477,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV(
        DateTimeInput,
        {
          id: `${name}-to`,
          value: draft.to ?? null,
          settings,
          small: true,
          label: `${plainText(filter.title)}: ${strings.filterbefore}`,
          defaultHour: 23,
          defaultMinute: 59,
          onChange: (to) => update({ ...draft, to: to ?? void 0 })
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 478,
          columnNumber: 17
        }
      )
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 476,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV(DateActions, { settings, strings, onChange: (from, to) => update({ ...draft, from, to }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 482,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 469,
    columnNumber: 9
  });
}, "RangeEditor");
const DateActions = /* @__PURE__ */ __name(({ settings, strings, onChange }) => {
  const timestamp = /* @__PURE__ */ __name(async (parts) => {
    const answer = await normaliseText(formatComponents(parts), {
      timezone: settings.timezone,
      lang: settings.lang,
      defaultHour: 0,
      defaultMinute: 0
    });
    return answer.valid && answer.timestamp !== null ? answer.timestamp : void 0;
  }, "timestamp");
  const apply = /* @__PURE__ */ __name(async (action) => {
    const first = actionStart(action, todayIn(settings.timezone), settings.firstday);
    onChange(await timestamp({ ...first, hour: 0, minute: 0, second: 0 }), void 0);
  }, "apply");
  const actions = [
    ["today", strings.datetoday],
    ["thisweek", strings.datethisweek],
    ["thismonth", strings.datethismonth],
    ["thisyear", strings.datethisyear]
  ];
  return /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap gap-1", children: actions.map(([action, label]) => /* @__PURE__ */ jsxDEV(
    "button",
    {
      type: "button",
      className: "btn btn-sm btn-outline-secondary",
      "data-tool-mureport-date": action,
      onClick: () => {
        void apply(action);
      },
      children: label
    },
    action,
    false,
    {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 513,
      columnNumber: 17
    }
  )) }, void 0, false, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 511,
    columnNumber: 9
  });
}, "DateActions");
const OptionList = /* @__PURE__ */ __name(({ options, multiple, selected, any, name, strings, onToggle }) => {
  const [query, setQuery] = useState("");
  const long = options.length > SHORT_LIST;
  const inline = !multiple && options.length <= INLINE_OPTIONS && options.every((option) => plainText(option.label).length <= INLINE_LABEL);
  const check = `form-check tool_mureport-option${inline ? " form-check-inline" : ""}`;
  const lower = query.toLowerCase();
  const visible = query === "" ? options : options.filter((option) => selected.includes(option.value) || plainText(option.label).toLowerCase().includes(lower));
  return /* @__PURE__ */ jsxDEV("div", { children: [
    long && /* @__PURE__ */ jsxDEV(
      "input",
      {
        type: "search",
        className: "form-control form-control-sm mb-2",
        value: query,
        "aria-label": strings.optionsearch,
        placeholder: strings.optionsearch,
        onChange: (event) => setQuery(event.target.value)
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 569,
        columnNumber: 17
      }
    ),
    /* @__PURE__ */ jsxDEV("div", { className: long ? "tool_mureport-filter-options" : "", children: [
      any !== null && !multiple && /* @__PURE__ */ jsxDEV("label", { className: check, children: [
        /* @__PURE__ */ jsxDEV(
          "input",
          {
            className: "form-check-input",
            type: "radio",
            name,
            checked: selected.length === 0,
            onChange: () => onToggle(null)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 575,
            columnNumber: 25
          }
        ),
        /* @__PURE__ */ jsxDEV("span", { className: "form-check-label", children: any }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 577,
          columnNumber: 25
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 574,
        columnNumber: 21
      }),
      visible.map((option) => /* @__PURE__ */ jsxDEV("label", { className: check, children: [
        /* @__PURE__ */ jsxDEV(
          "input",
          {
            className: "form-check-input",
            type: multiple ? "checkbox" : "radio",
            name,
            checked: selected.includes(option.value),
            onChange: () => onToggle(option.value)
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 582,
            columnNumber: 25
          }
        ),
        /* @__PURE__ */ jsxDEV("span", { className: "form-check-label", children: /* @__PURE__ */ jsxDEV(Html, { html: option.label }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 584,
          columnNumber: 60
        }) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 584,
          columnNumber: 25
        })
      ] }, option.value, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 581,
        columnNumber: 21
      }))
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 572,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 567,
    columnNumber: 9
  });
}, "OptionList");
const matchingFilters = /* @__PURE__ */ __name((filters, query) => {
  const words = query.toLowerCase().split(/\s+/).filter((word) => word !== "");
  return filters.filter((filter) => {
    const text = `${plainText(filter.title)} ${plainText(filter.group)} ${plainText(filter.description)}`.toLowerCase();
    return words.every((word) => text.includes(word));
  });
}, "matchingFilters");
const groupFilters = /* @__PURE__ */ __name((filters) => {
  const groups = [];
  for (const filter of filters) {
    const group = filter.group ?? "";
    const found = groups.find(([name]) => name === group);
    if (found) {
      found[1].push(filter);
    } else {
      groups.push([group, [filter]]);
    }
  }
  return groups;
}, "groupFilters");
const FilterMenu = /* @__PURE__ */ __name(({ filters, strings, onPick }) => {
  const [query, setQuery] = useState("");
  const matching = matchingFilters(filters, query);
  const groups = groupFilters(matching);
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV("div", { className: "px-2 pb-2", children: /* @__PURE__ */ jsxDEV(
      "input",
      {
        type: "search",
        className: "form-control form-control-sm",
        autoFocus: true,
        value: query,
        placeholder: strings.filtersearch,
        "aria-label": strings.filtersearch,
        onChange: (event) => setQuery(event.target.value),
        onKeyDown: (event) => {
          if (event.key === "Enter" && matching.length > 0) {
            event.preventDefault();
            onPick(matching[0]);
          }
        }
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 649,
        columnNumber: 17
      }
    ) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 648,
      columnNumber: 13
    }),
    /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-filter-options", children: [
      matching.length === 0 && /* @__PURE__ */ jsxDEV("div", { className: "dropdown-item-text text-muted", children: strings.noresults }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 660,
        columnNumber: 43
      }),
      groups.map(([group, items]) => /* @__PURE__ */ jsxDEV("div", { role: "group", "aria-label": plainText(group), children: [
        groups.length > 1 && group !== "" && /* @__PURE__ */ jsxDEV("h6", { className: "dropdown-header", children: /* @__PURE__ */ jsxDEV(Html, { html: group }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 663,
          columnNumber: 95
        }) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 663,
          columnNumber: 63
        }),
        items.map((filter) => /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: `dropdown-item${groups.length > 1 ? " tool_mureport-grouped" : ""}`,
            onClick: () => onPick(filter),
            children: [
              /* @__PURE__ */ jsxDEV(Html, { html: filter.title }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 668,
                columnNumber: 33
              }),
              filter.description && /* @__PURE__ */ jsxDEV("div", { className: "small text-muted text-wrap", children: /* @__PURE__ */ jsxDEV(Html, { html: filter.description }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 670,
                columnNumber: 81
              }) }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 670,
                columnNumber: 37
              })
            ]
          },
          filter.id,
          true,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 665,
            columnNumber: 29
          }
        ))
      ] }, group, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 662,
        columnNumber: 21
      }))
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 659,
      columnNumber: 13
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 647,
    columnNumber: 9
  });
}, "FilterMenu");
const Editor = /* @__PURE__ */ __name(({ filter, value, options, strings, onChange, onClose, autoFocus = true, onOptions }) => {
  const [draft, setDraft] = useState(value ?? {});
  const name = `${useId()}filter`;
  const change = useRef(onChange);
  change.current = onChange;
  const timer = useTypingTimer();
  const pending = useRef(null);
  const flush = useCallback(() => {
    timer.cancel();
    if (pending.current !== null) {
      const next = pending.current;
      pending.current = null;
      change.current(isFilterActive(filter, next) ? next : null);
    }
  }, [filter, timer]);
  useEffect(() => flush, [flush]);
  useEffect(() => {
    if (!timer.active() && pending.current === null) {
      setDraft(value ?? {});
    }
  }, [value]);
  const update = /* @__PURE__ */ __name((next, typed = false) => {
    setDraft(next);
    pending.current = next;
    if (typed) {
      timer.start(flush);
    } else {
      flush();
    }
  }, "update");
  let content = null;
  switch (filter.type) {
    case "text":
    case "email":
      content = /* @__PURE__ */ jsxDEV(
        "input",
        {
          type: "text",
          className: "form-control form-control-sm",
          autoFocus,
          id: name,
          inputMode: filter.type === "email" ? "email" : void 0,
          value: String(draft.value ?? ""),
          onChange: (event) => update({ value: event.target.value }, true)
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 732,
          columnNumber: 17
        }
      );
      break;
    case "picker":
      content = /* @__PURE__ */ jsxDEV(
        PickerInput,
        {
          filter,
          options,
          selected: selectedValues(draft),
          strings,
          onOptions,
          onChange: (values) => update({ values })
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 739,
          columnNumber: 17
        }
      );
      break;
    case "boolean":
      content = /* @__PURE__ */ jsxDEV(
        OptionList,
        {
          options: [{ value: "1", label: strings.yes }, { value: "0", label: strings.no }],
          multiple: false,
          selected: draft.value === void 0 ? [] : [String(draft.value)],
          any: strings.filterany,
          name,
          strings,
          onToggle: (option) => update(option === null ? {} : { value: Number(option) })
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 745,
          columnNumber: 17
        }
      );
      break;
    case "number":
    case "date":
      content = /* @__PURE__ */ jsxDEV(
        RangeEditor,
        {
          filter,
          draft,
          name,
          strings,
          autoFocus,
          update
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 753,
          columnNumber: 17
        }
      );
      break;
    case "select":
    case "checkboxes": {
      if (options === null) {
        content = /* @__PURE__ */ jsxDEV("div", { className: "text-muted small", children: strings.loading }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 760,
          columnNumber: 27
        });
        break;
      }
      const multiple = filter.type === "checkboxes";
      const selected = selectedValues(draft);
      content = /* @__PURE__ */ jsxDEV(
        OptionList,
        {
          options,
          multiple,
          selected,
          any: multiple ? null : strings.filterany,
          name,
          strings,
          onToggle: (option) => {
            if (option === null) {
              update({});
            } else if (multiple) {
              const values = selected.includes(option) ? selected.filter((item) => item !== option) : [...selected, option];
              update({ values });
            } else {
              update({ value: option });
            }
          }
        },
        void 0,
        false,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 766,
          columnNumber: 17
        }
      );
      break;
    }
  }
  return /* @__PURE__ */ jsxDEV("form", { className: "tool_mureport-editor", "data-type": filter.type, onSubmit: (event) => {
    event.preventDefault();
    flush();
    onClose();
  }, children: filter.type === "text" || filter.type === "email" ? /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV("label", { className: "fw-bold mb-2 d-block", htmlFor: name, children: /* @__PURE__ */ jsxDEV(Html, { html: filter.title }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 792,
      columnNumber: 76
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 792,
      columnNumber: 21
    }),
    content
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 791,
    columnNumber: 17
  }) : /* @__PURE__ */ jsxDEV("fieldset", { children: [
    /* @__PURE__ */ jsxDEV("legend", { className: "fw-bold mb-2 fs-6", children: /* @__PURE__ */ jsxDEV(Html, { html: filter.title }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 797,
      columnNumber: 59
    }) }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 797,
      columnNumber: 21
    }),
    content
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 796,
    columnNumber: 17
  }) }, void 0, false, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 785,
    columnNumber: 9
  });
}, "Editor");
const Filters = /* @__PURE__ */ __name((props) => {
  const { filters, visible, values, strings } = props;
  const [open, setOpen] = useState(null);
  const [adding, setAdding] = useState(false);
  const [options, setOptions] = useState({});
  const [text, setText] = useState(props.multisearchText);
  const timer = useTypingTimer();
  const addButton = useRef(null);
  const searchInput = useRef(null);
  const pills = useRef({});
  const pill = /* @__PURE__ */ __name((id) => {
    pills.current[id] ??= createRef();
    return pills.current[id];
  }, "pill");
  useEffect(() => setText(props.multisearchText), [props.multisearchText]);
  const knownOptions = /* @__PURE__ */ __name((filter) => options[filter.id] ?? filter.options ?? null, "knownOptions");
  usePickerLabels(visible, values, options, setOptions, props.loadOptions);
  const addOptions = /* @__PURE__ */ __name((filter, added) => {
    setOptions((previous) => ({ ...previous, [filter.id]: mergeOptions(previous[filter.id], added) }));
  }, "addOptions");
  const openEditor = /* @__PURE__ */ __name((filter) => {
    setAdding(false);
    setOpen(filter.id);
    props.onShow(filter);
    if (filter.options === null && !options[filter.id] && hasOptions(filter) && filter.type !== "picker") {
      props.loadOptions(filter, selectedValues(values[filter.id])).then((loaded) => setOptions((previous) => ({ ...previous, [filter.id]: loaded }))).catch(() => setOptions((previous) => ({ ...previous, [filter.id]: [] })));
    }
  }, "openEditor");
  const close = useCallback(() => setOpen(null), []);
  const closeAdding = useCallback(() => setAdding(false), []);
  const visibleids = visible.map((filter) => filter.id);
  const available = filters.filter((filter) => !visibleids.includes(filter.id));
  const multisearchTitles = filters.filter((filter) => filter.multisearch).map((filter) => plainText(filter.title)).join(", ");
  return /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-filters d-flex flex-wrap align-items-center gap-2 mb-3", children: [
    props.multisearch !== null && /* @__PURE__ */ jsxDEV(
      "div",
      {
        className: "form-control form-control-sm tool_mureport-adorn tool_mureport-search",
        onMouseDown: (event) => {
          if (event.target === event.currentTarget) {
            event.preventDefault();
            searchInput.current?.focus();
          }
        },
        children: [
          /* @__PURE__ */ jsxDEV("span", { className: "tool_mureport-adorn-icon", "aria-hidden": "true", children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-magnifying-glass fa-fw m-0" }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 865,
            columnNumber: 25
          }) }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
            lineNumber: 864,
            columnNumber: 21
          }),
          /* @__PURE__ */ jsxDEV(
            "input",
            {
              ref: searchInput,
              type: "search",
              className: "tool_mureport-ghost",
              value: text,
              placeholder: plainText(props.multisearch),
              "aria-label": plainText(props.multisearch),
              title: multisearchTitles,
              onChange: (event) => {
                const value = event.target.value;
                setText(value);
                timer.start(() => props.onMultisearch(value));
              }
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
              lineNumber: 867,
              columnNumber: 21
            }
          ),
          /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              className: `tool_mureport-adorn-clear${text === "" ? " invisible" : ""}`,
              "aria-label": strings.searchclear,
              title: strings.searchclear,
              "aria-hidden": text === "" || void 0,
              tabIndex: text === "" ? -1 : void 0,
              onClick: () => {
                timer.cancel();
                setText("");
                props.onMultisearch("");
                searchInput.current?.focus();
              },
              children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-xmark fa-fw m-0", "aria-hidden": "true" }, void 0, false, {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 882,
                columnNumber: 25
              })
            },
            void 0,
            false,
            {
              fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
              lineNumber: 874,
              columnNumber: 21
            }
          )
        ]
      },
      void 0,
      true,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 857,
        columnNumber: 17
      }
    ),
    visible.map((filter) => {
      const active = isFilterActive(filter, values[filter.id]);
      return /* @__PURE__ */ jsxDEV(
        "div",
        {
          className: `tool_mureport-chip${active ? " tool_mureport-chip-active" : ""}`,
          "data-filter": filter.id,
          children: [
            /* @__PURE__ */ jsxDEV(
              "button",
              {
                ref: pill(filter.id),
                type: "button",
                className: "tool_mureport-chip-main",
                "aria-haspopup": "true",
                "aria-expanded": open === filter.id,
                onMouseEnter: (event) => {
                  event.currentTarget.title = event.currentTarget.textContent ?? "";
                },
                onClick: () => open === filter.id ? close() : openEditor(filter),
                children: [
                  /* @__PURE__ */ jsxDEV("i", { className: `icon fa ${ICONS[filter.type] ?? "fa-filter"} fa-fw m-0`, "aria-hidden": "true" }, void 0, false, {
                    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                    lineNumber: 897,
                    columnNumber: 29
                  }),
                  /* @__PURE__ */ jsxDEV("span", { className: "tool_mureport-chip-label", children: [
                    /* @__PURE__ */ jsxDEV(Html, { html: filter.title }, void 0, false, {
                      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                      lineNumber: 898,
                      columnNumber: 72
                    }),
                    ": ",
                    /* @__PURE__ */ jsxDEV(
                      "span",
                      {
                        className: "tool_mureport-chip-value",
                        children: active ? summary(filter, values[filter.id], knownOptions(filter), strings) : strings.filterany
                      },
                      void 0,
                      false,
                      {
                        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                        lineNumber: 898,
                        columnNumber: 102
                      }
                    )
                  ] }, void 0, true, {
                    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                    lineNumber: 898,
                    columnNumber: 29
                  })
                ]
              },
              void 0,
              true,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 891,
                columnNumber: 25
              }
            ),
            /* @__PURE__ */ jsxDEV(
              "button",
              {
                type: "button",
                className: "tool_mureport-chip-remove",
                "aria-label": strings.filterremove,
                title: strings.filterremove,
                onClick: () => props.onHide(filter),
                children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-xmark fa-fw m-0", "aria-hidden": "true" }, void 0, false, {
                  fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                  lineNumber: 905,
                  columnNumber: 29
                })
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 903,
                columnNumber: 25
              }
            ),
            open === filter.id && /* @__PURE__ */ jsxDEV(Menu, { anchor: pill(filter.id), className: "dropdown-menu show p-2 tool_mureport-popover", onClose: close, children: /* @__PURE__ */ jsxDEV(
              Editor,
              {
                filter,
                value: values[filter.id],
                options: knownOptions(filter),
                strings,
                onChange: (value) => props.onChange(filter, value),
                onClose: close,
                onOptions: (added) => addOptions(filter, added)
              },
              void 0,
              false,
              {
                fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
                lineNumber: 909,
                columnNumber: 33
              }
            ) }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
              lineNumber: 908,
              columnNumber: 29
            })
          ]
        },
        filter.id,
        true,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 889,
          columnNumber: 21
        }
      );
    }),
    available.length > 0 && /* @__PURE__ */ jsxDEV("div", { children: [
      /* @__PURE__ */ jsxDEV(
        "button",
        {
          ref: addButton,
          type: "button",
          className: "tool_mureport-chip-add",
          "aria-haspopup": "true",
          "aria-expanded": adding,
          onClick: () => {
            setOpen(null);
            setAdding(!adding);
          },
          children: [
            "+ ",
            strings.filteradd
          ]
        },
        void 0,
        true,
        {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 919,
          columnNumber: 21
        }
      ),
      adding && /* @__PURE__ */ jsxDEV(Menu, { anchor: addButton, className: "dropdown-menu show tool_mureport-filter-menu", onClose: closeAdding, children: [
        /* @__PURE__ */ jsxDEV("button", { type: "button", className: "dropdown-item", onClick: () => {
          setAdding(false);
          props.onAll();
        }, children: strings.filtersall }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 926,
          columnNumber: 29
        }),
        /* @__PURE__ */ jsxDEV("div", { className: "dropdown-divider" }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 930,
          columnNumber: 29
        }),
        /* @__PURE__ */ jsxDEV(FilterMenu, { filters: available, strings, onPick: openEditor }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
          lineNumber: 931,
          columnNumber: 29
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
        lineNumber: 925,
        columnNumber: 25
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 918,
      columnNumber: 17
    }),
    props.showReset && /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn btn-sm btn-link tool_mureport-reset", onClick: () => {
      timer.cancel();
      setText("");
      props.onReset();
    }, children: strings.reset }, void 0, false, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
      lineNumber: 937,
      columnNumber: 17
    })
  ] }, void 0, true, {
    fileName: "public/admin/tool/mureport/js/esm/src/report/filters.tsx",
    lineNumber: 855,
    columnNumber: 9
  });
}, "Filters");
var filters_default = Filters;
export {
  Editor,
  Html,
  MultisearchIcon,
  PickerContext,
  filters_default as default,
  groupFilters,
  matchingFilters,
  mergeOptions,
  plainText,
  selectedValues,
  summary,
  usePickerLabels
};
//# sourceMappingURL=filters.dev.js.map
