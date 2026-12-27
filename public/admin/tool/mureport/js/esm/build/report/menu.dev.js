var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Dropdown menu or popover floating over the page, rendered into the body so scrolling containers never grow or clip it.
 *
 * Closed by Escape, a click outside, scrolling of the page or resizing, the same as native menus.
 *
 * Keyboard: the first item gets focus unless something inside was focused already, arrows, Home and End move
 * between items, Tab leaving the menu closes it and continues from the button.
 *
 * @module     tool_mureport/report/menu
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useLayoutEffect, useRef, useState } from "react";
import { createPortal } from "react-dom";
import { PANEL_CLASS } from "@moodle/lms/tool_mulib/picker/panel";
const MARGIN = 4;
const ITEM = ".dropdown-item:not(:disabled):not(.disabled)";
const TABBABLE = 'a[href], button:not(:disabled), input:not(:disabled):not([type="hidden"]), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])';
const Menu = /* @__PURE__ */ __name(({ anchor, alignEnd = false, className = "dropdown-menu show", onClose, children }) => {
  const ref = useRef(null);
  const [position, setPosition] = useState(null);
  useLayoutEffect(() => {
    const button = anchor.current;
    const menu = ref.current;
    if (!button || !menu) {
      return;
    }
    const rect = button.getBoundingClientRect();
    const width = menu.offsetWidth;
    const height = menu.offsetHeight;
    let left = alignEnd ? rect.right - width : rect.left;
    left = Math.max(MARGIN, Math.min(left, window.innerWidth - width - MARGIN));
    const below = window.innerHeight - rect.bottom - 2 - MARGIN;
    const above = rect.top - 2 - MARGIN;
    if (height <= below) {
      setPosition({ top: rect.bottom + 2, left });
    } else if (height <= above) {
      setPosition({ top: rect.top - height - 2, left });
    } else if (below >= above) {
      setPosition({ top: rect.bottom + 2, left, maxHeight: below });
    } else {
      setPosition({ top: MARGIN, left, maxHeight: above });
    }
  }, [anchor, alignEnd]);
  useEffect(() => {
    const menu = ref.current;
    if (!menu || menu.contains(document.activeElement)) {
      return;
    }
    menu.querySelector(ITEM)?.focus({ preventScroll: true });
  }, []);
  useEffect(() => {
    const menu = ref.current;
    if (!menu) {
      return void 0;
    }
    const keydown = /* @__PURE__ */ __name((event) => {
      const target = event.target;
      if (!menu.contains(target) || event.altKey || event.ctrlKey || event.metaKey) {
        return;
      }
      const items = Array.from(menu.querySelectorAll(ITEM));
      const index = items.indexOf(target);
      const search = target instanceof HTMLInputElement && target.type === "search";
      if (event.key === "Tab") {
        const tabbable = Array.from(menu.querySelectorAll(TABBABLE));
        const edge = event.shiftKey ? tabbable[0] : tabbable[tabbable.length - 1];
        const leaving = index !== -1 || edge === target;
        if (leaving) {
          if (event.shiftKey) {
            event.preventDefault();
          }
          anchor.current?.focus();
          onClose();
        }
        return;
      }
      if (index === -1 && !(search && event.key === "ArrowDown")) {
        return;
      }
      let next;
      if (event.key === "ArrowDown") {
        next = index === -1 ? 0 : (index + 1) % items.length;
      } else if (event.key === "ArrowUp") {
        next = (index - 1 + items.length) % items.length;
      } else if (event.key === "Home") {
        next = 0;
      } else if (event.key === "End") {
        next = items.length - 1;
      } else {
        return;
      }
      event.preventDefault();
      event.stopPropagation();
      items[next]?.focus();
    }, "keydown");
    window.addEventListener("keydown", keydown, true);
    return () => window.removeEventListener("keydown", keydown, true);
  }, [anchor, onClose]);
  useEffect(() => {
    const inPicker = /* @__PURE__ */ __name((target) => target instanceof Element && !!target.closest(`.${PANEL_CLASS}`), "inPicker");
    const click = /* @__PURE__ */ __name((event) => {
      const target = event.target;
      if (!ref.current?.contains(target) && !anchor.current?.contains(target) && !inPicker(event.target)) {
        onClose();
      }
    }, "click");
    const key = /* @__PURE__ */ __name((event) => {
      const nested = event.target?.closest?.('[role="dialog"], [role="combobox"][aria-expanded="true"]');
      if (event.key === "Escape" && !(nested && ref.current?.contains(nested)) && !inPicker(event.target)) {
        event.stopPropagation();
        onClose();
        anchor.current?.focus();
      }
    }, "key");
    const close = /* @__PURE__ */ __name((event) => {
      if (!ref.current?.contains(event.target) && !inPicker(event.target)) {
        onClose();
      }
    }, "close");
    document.addEventListener("mousedown", click);
    document.addEventListener("keydown", key, true);
    const frame = window.requestAnimationFrame(() => window.addEventListener("scroll", close, true));
    window.addEventListener("resize", close);
    return () => {
      window.cancelAnimationFrame(frame);
      document.removeEventListener("mousedown", click);
      document.removeEventListener("keydown", key, true);
      window.removeEventListener("scroll", close, true);
      window.removeEventListener("resize", close);
    };
  }, [anchor, onClose]);
  return createPortal(
    /* @__PURE__ */ jsxDEV(
      "div",
      {
        ref,
        className: `${className} tool_mureport-menu`,
        style: {
          position: "fixed",
          top: position?.top ?? 0,
          left: position?.left ?? 0,
          maxHeight: position?.maxHeight,
          overflowY: position?.maxHeight ? "auto" : void 0,
          opacity: position ? 1 : 0,
          pointerEvents: position ? void 0 : "none"
        },
        children
      },
      void 0,
      false,
      {
        fileName: "public/admin/tool/mureport/js/esm/src/report/menu.tsx",
        lineNumber: 180,
        columnNumber: 9
      }
    ),
    document.body
  );
}, "Menu");
var menu_default = Menu;
export {
  menu_default as default
};
//# sourceMappingURL=menu.dev.js.map
