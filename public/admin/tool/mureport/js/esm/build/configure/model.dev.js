var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * Data of the system report configuration editor and its pure helpers.
 *
 * @module     tool_mureport/configure/model
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
const groupItems = /* @__PURE__ */ __name((items) => {
  const groups = /* @__PURE__ */ new Map();
  for (const item of items) {
    const group = item.group ?? "";
    groups.set(group, [...groups.get(group) ?? [], item]);
  }
  return [...groups.entries()];
}, "groupItems");
const searchItems = /* @__PURE__ */ __name((items, query, plain) => {
  const words = query.toLocaleLowerCase().split(/\s+/).filter((word) => word !== "");
  if (words.length === 0) {
    return items;
  }
  return items.filter((item) => {
    const text = `${plain(item.title)} ${plain(item.group ?? "")} ${item.selector}`.toLocaleLowerCase();
    return words.every((word) => text.includes(word));
  });
}, "searchItems");
const dropPosition = /* @__PURE__ */ __name((selectors, dragged, target, after) => {
  const from = selectors.indexOf(dragged);
  const to = selectors.indexOf(target);
  if (from === -1 || to === -1) {
    return null;
  }
  let position = after ? to + 1 : to;
  if (from < position) {
    position--;
  }
  return position === from ? null : position;
}, "dropPosition");
export {
  dropPosition,
  groupItems,
  searchItems
};
//# sourceMappingURL=model.dev.js.map
