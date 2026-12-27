var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * Report state kept in the browser: types of the report structure and routes, session storage and sorting.
 *
 * State is kept in sessionStorage only, per report, constraint values, user and login session,
 * so it disappears with the browser tab and after logout. The server is stateless, every request carries
 * the full state.
 *
 * @module     tool_mureport/state
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
const MAX_SORTING = 5;
const emptyState = /* @__PURE__ */ __name(() => ({ filters: {}, shown: [], sorting: null, page: 0, multisearch: "", savedfilter: null }), "emptyState");
const defaultState = /* @__PURE__ */ __name((structure) => {
  const state = emptyState();
  for (const item of structure.presetfilters) {
    state.shown.push(item.id);
    if (item.value !== null) {
      state.filters[item.id] = item.value;
    }
  }
  return state;
}, "defaultState");
const hash = /* @__PURE__ */ __name((text) => {
  let result = 5381;
  for (let i = 0; i < text.length; i++) {
    result = (result * 33 + text.charCodeAt(i)) % 4294967296;
  }
  return result.toString(36);
}, "hash");
const storageKey = /* @__PURE__ */ __name((reportid, constraints, userid, sesskey) => {
  const sorted = Object.keys(constraints).sort().map((name) => [name, constraints[name]]);
  return `tool_mureport:${reportid}:${userid}:${hash(sesskey)}:${JSON.stringify(sorted)}`;
}, "storageKey");
const isObject = /* @__PURE__ */ __name((value) => typeof value === "object" && value !== null && !Array.isArray(value), "isObject");
const parseState = /* @__PURE__ */ __name((json, fallback = emptyState()) => {
  const state = emptyState();
  if (!json) {
    return fallback;
  }
  let data;
  try {
    data = JSON.parse(json);
  } catch {
    return fallback;
  }
  if (!isObject(data)) {
    return fallback;
  }
  if (isObject(data.filters)) {
    for (const [id, value] of Object.entries(data.filters)) {
      if (isObject(value)) {
        state.filters[id] = value;
      }
    }
  }
  if (Array.isArray(data.shown)) {
    state.shown = data.shown.filter((id) => typeof id === "string");
  }
  if (Array.isArray(data.sorting)) {
    state.sorting = data.sorting.filter((sort) => isObject(sort) && typeof sort.column === "string").map((sort) => ({ column: sort.column, sort: sort.sort ?? null, direction: sort.direction === "desc" ? "desc" : "asc" }));
  }
  if (typeof data.page === "number" && data.page >= 0) {
    state.page = Math.floor(data.page);
  }
  if (typeof data.multisearch === "string") {
    state.multisearch = data.multisearch;
  }
  if (typeof data.savedfilter === "number" && data.savedfilter > 0) {
    state.savedfilter = Math.floor(data.savedfilter);
  }
  return state;
}, "parseState");
const loadState = /* @__PURE__ */ __name((storage, key, fallback = emptyState()) => {
  try {
    return parseState(storage.getItem(key), fallback);
  } catch {
    return fallback;
  }
}, "loadState");
const saveState = /* @__PURE__ */ __name((storage, key, state, defaults = emptyState()) => {
  try {
    if (isDefaultState(state, defaults)) {
      storage.removeItem(key);
    } else {
      storage.setItem(key, JSON.stringify(state));
    }
  } catch {
  }
}, "saveState");
const isFilterActive = /* @__PURE__ */ __name((filter, value) => {
  if (!value) {
    return false;
  }
  switch (filter.type) {
    case "text":
    case "email":
      return typeof value.value === "string" && value.value.trim() !== "";
    case "select":
      return value.value !== void 0 && value.value !== "";
    case "checkboxes":
    case "picker":
      return Array.isArray(value.values) && value.values.length > 0;
    case "boolean":
      return value.value === 0 || value.value === 1;
    case "number":
    case "date":
      return typeof value.from === "number" || typeof value.to === "number";
  }
  return false;
}, "isFilterActive");
const hasOptions = /* @__PURE__ */ __name((filter) => filter.type === "select" || filter.type === "checkboxes" || filter.type === "picker", "hasOptions");
const canonical = /* @__PURE__ */ __name((value) => JSON.stringify(value, (_key, item) => isObject(item) ? Object.fromEntries(Object.entries(item).sort(([a], [b]) => a.localeCompare(b))) : item), "canonical");
const isDefaultState = /* @__PURE__ */ __name((state, defaults = emptyState()) => canonical(state.filters) === canonical(defaults.filters) && canonical([...state.shown].sort()) === canonical([...defaults.shown].sort()) && state.sorting === null && state.page === 0 && state.multisearch.trim() === "", "isDefaultState");
const setFilter = /* @__PURE__ */ __name((state, filter, value) => {
  const filters = { ...state.filters };
  if (value && isFilterActive(filter, value)) {
    filters[filter.id] = value;
  } else {
    delete filters[filter.id];
  }
  return { ...state, filters, page: 0 };
}, "setFilter");
const visibleFilters = /* @__PURE__ */ __name((structure, state) => {
  const byid = new Map(structure.filters.map((filter) => [filter.id, filter]));
  const ids = [...state.shown];
  for (const filter of structure.filters) {
    if (isFilterActive(filter, state.filters[filter.id])) {
      ids.push(filter.id);
    }
  }
  return [...new Set(ids)].map((id) => byid.get(id)).filter((filter) => filter !== void 0);
}, "visibleFilters");
const showFilter = /* @__PURE__ */ __name((state, id) => state.shown.includes(id) ? state : { ...state, shown: [...state.shown, id] }, "showFilter");
const hideFilter = /* @__PURE__ */ __name((state, filter) => ({
  ...setFilter(state, filter, null),
  shown: state.shown.filter((id) => id !== filter.id)
}), "hideFilter");
const toggleSort = /* @__PURE__ */ __name((current, column, sort, additive, direction) => {
  const index = current.findIndex((item) => item.column === column);
  const existing = index >= 0 ? current[index] : null;
  const same = existing !== null && (sort === null || (existing.sort ?? null) === sort);
  if (!additive) {
    if (direction) {
      return [{ column, sort, direction }];
    }
    if (current.length === 1 && same) {
      return [{ ...existing, direction: existing.direction === "asc" ? "desc" : "asc" }];
    }
    return [{ column, sort, direction: "asc" }];
  }
  if (!existing) {
    return [...current, { column, sort, direction: direction ?? "asc" }].slice(0, MAX_SORTING);
  }
  const result = [...current];
  if (direction) {
    result[index] = { column, sort: sort ?? existing.sort ?? null, direction };
  } else if (!same) {
    result[index] = { column, sort, direction: "asc" };
  } else if (existing.direction === "asc") {
    result[index] = { ...existing, direction: "desc" };
  } else {
    result.splice(index, 1);
  }
  return result;
}, "toggleSort");
const fillString = /* @__PURE__ */ __name((text, value) => text.replace("{$a}", String(value)), "fillString");
const PAGE_SLOTS = 9;
const compactPages = /* @__PURE__ */ __name((current, last) => {
  const range = /* @__PURE__ */ __name((from, to) => Array.from({ length: to - from + 1 }, (_, i) => from + i), "range");
  if (last <= PAGE_SLOTS) {
    return range(1, last);
  }
  const side = PAGE_SLOTS - 2;
  if (current <= side - 2) {
    return [...range(1, side), null, last];
  }
  if (current >= last - side + 3) {
    return [1, null, ...range(last - side + 1, last)];
  }
  const around = (PAGE_SLOTS - 5) / 2;
  return [1, null, ...range(current - around, current + around), null, last];
}, "compactPages");
const rangeText = /* @__PURE__ */ __name((template, from, to, total) => template.replace("{$a->from}", () => String(from)).replace("{$a->to}", () => String(to)).replace("{$a->total}", () => String(total)), "rangeText");
const decodeText = /* @__PURE__ */ __name((text) => {
  try {
    return decodeURIComponent(text);
  } catch {
    return null;
  }
}, "decodeText");
const dispositionFilename = /* @__PURE__ */ __name((header) => {
  if (!header) {
    return null;
  }
  const encoded = /filename\*=UTF-8''([^;]+)/i.exec(header);
  const decoded = encoded ? decodeText(encoded[1].trim()) : null;
  if (decoded !== null) {
    return decoded;
  }
  const plain = /filename="([^"]*)"/i.exec(header);
  return plain ? plain[1] : null;
}, "dispositionFilename");
const filtersKey = /* @__PURE__ */ __name((structure, filters) => {
  const result = [];
  for (const filter of [...structure.filters].sort((a, b) => a.id.localeCompare(b.id))) {
    const value = filters[filter.id];
    if (!isFilterActive(filter, value)) {
      continue;
    }
    switch (filter.type) {
      case "text":
      case "email":
        result.push([filter.id, value.mode ?? "", String(value.value).trim()]);
        break;
      case "select":
        result.push([filter.id, value.mode ?? "", String(value.value)]);
        break;
      case "checkboxes":
      case "picker":
        result.push([filter.id, value.mode ?? "", [...new Set((value.values ?? []).map(String))].sort()]);
        break;
      case "boolean":
        result.push([filter.id, value.mode ?? "", Number(value.value)]);
        break;
      case "number":
      case "date":
        result.push([filter.id, value.mode ?? "", [value.from ?? "", value.to ?? ""]]);
        break;
    }
  }
  return JSON.stringify(result);
}, "filtersKey");
const matchingSavedFilters = /* @__PURE__ */ __name((structure, state, savedfilters) => {
  const current = filtersKey(structure, state.filters);
  return savedfilters.filter((saved) => filtersKey(structure, saved.filters) === current);
}, "matchingSavedFilters");
const hasPresetFilters = /* @__PURE__ */ __name((structure, state, defaults) => filtersKey(structure, state.filters) === filtersKey(structure, defaults.filters), "hasPresetFilters");
const selectedSavedFilter = /* @__PURE__ */ __name((structure, state, savedfilters, defaults = emptyState()) => {
  const matching = matchingSavedFilters(structure, state, savedfilters);
  const applied = matching.find((saved) => saved.id === state.savedfilter);
  if (applied) {
    return applied;
  }
  return hasPresetFilters(structure, state, defaults) ? null : matching[0] ?? null;
}, "selectedSavedFilter");
const applyPresetFilters = /* @__PURE__ */ __name((state, defaults) => ({
  ...state,
  filters: { ...defaults.filters },
  shown: [...defaults.shown],
  page: 0,
  savedfilter: null
}), "applyPresetFilters");
const applySavedFilter = /* @__PURE__ */ __name((state, saved) => ({
  ...state,
  filters: { ...saved.filters },
  shown: Object.keys(saved.filters),
  page: 0,
  savedfilter: saved.id
}), "applySavedFilter");
const toggleSelected = /* @__PURE__ */ __name((selected, id, max) => {
  if (selected.includes(id)) {
    return selected.filter((item) => item !== id);
  }
  return selected.length >= max ? selected : [...selected, id];
}, "toggleSelected");
const togglePageSelected = /* @__PURE__ */ __name((selected, ids, max) => {
  if (ids.length > 0 && ids.every((id) => selected.includes(id))) {
    return selected.filter((id) => !ids.includes(id));
  }
  const result = [...selected];
  for (const id of ids) {
    if (result.length >= max) {
      break;
    }
    if (!result.includes(id)) {
      result.push(id);
    }
  }
  return result;
}, "togglePageSelected");
const actionStart = /* @__PURE__ */ __name((action, today, firstday) => {
  const date = new Date(today.year, today.month - 1, today.day);
  if (action === "thisweek") {
    date.setDate(date.getDate() - (date.getDay() - (firstday ?? 1) + 7) % 7);
  } else if (action === "thismonth") {
    date.setDate(1);
  } else if (action === "thisyear") {
    date.setMonth(0, 1);
  }
  return { year: date.getFullYear(), month: date.getMonth() + 1, day: date.getDate() };
}, "actionStart");
export {
  MAX_SORTING,
  PAGE_SLOTS,
  actionStart,
  applyPresetFilters,
  applySavedFilter,
  compactPages,
  defaultState,
  dispositionFilename,
  emptyState,
  fillString,
  filtersKey,
  hasOptions,
  hasPresetFilters,
  hash,
  hideFilter,
  isDefaultState,
  isFilterActive,
  loadState,
  matchingSavedFilters,
  parseState,
  rangeText,
  saveState,
  selectedSavedFilter,
  setFilter,
  showFilter,
  storageKey,
  togglePageSelected,
  toggleSelected,
  toggleSort,
  visibleFilters
};
//# sourceMappingURL=state.dev.js.map
