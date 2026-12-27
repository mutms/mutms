var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Quarter panel: report settings in a non-modal native dialog on the right, below the navbar.
 *
 * The page stays usable, changes apply live, closing only hides the panel. Header with live count
 * stays fixed, only the tab content scrolls. The header shows the current tab, other tabs are in the menu
 * next to the close button, like navigation of small screens.
 *
 * @module     tool_mureport/report/panel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useCallback, useEffect, useRef, useState } from "react";
import { createPortal } from "react-dom";
import Menu from "./menu";
const Panel = /* @__PURE__ */ __name(({ tabs, tab, count, strings, onTab, onClose }) => {
  const dialog = useRef(null);
  const heading = useRef(null);
  const menuButton = useRef(null);
  const opener = useRef(null);
  const [menu, setMenu] = useState(false);
  const closeMenu = useCallback(() => setMenu(false), []);
  const current = tabs.find((item) => item.id === tab) ?? tabs[0];
  useEffect(() => {
    opener.current = document.activeElement;
    const element = dialog.current;
    if (element && !element.open) {
      element.show();
    }
    heading.current?.focus();
    return () => {
      const previous = opener.current;
      if (previous instanceof HTMLElement && previous.isConnected) {
        previous.focus();
      }
    };
  }, []);
  useEffect(() => {
    heading.current?.focus();
  }, [current.id]);
  const keydown = /* @__PURE__ */ __name((event) => {
    if (event.key === "Escape" && dialog.current?.contains(event.target)) {
      event.preventDefault();
      if (menu) {
        closeMenu();
      } else {
        onClose();
      }
    }
  }, "keydown");
  return createPortal(
    /* @__PURE__ */ jsxDEV("dialog", { ref: dialog, className: "tool_mureport-panel", "aria-label": strings.panel, onKeyDown: keydown, children: [
      /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-panel-header", children: [
        /* @__PURE__ */ jsxDEV("div", { className: "flex-grow-1 min-width-0", children: [
          /* @__PURE__ */ jsxDEV("h2", { ref: heading, className: "h5 mb-0", tabIndex: -1, children: current.label }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
            lineNumber: 104,
            columnNumber: 21
          }),
          /* @__PURE__ */ jsxDEV("div", { className: "small", "aria-live": "polite", children: count }, void 0, false, {
            fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
            lineNumber: 105,
            columnNumber: 21
          })
        ] }, void 0, true, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
          lineNumber: 103,
          columnNumber: 17
        }),
        /* @__PURE__ */ jsxDEV(
          "button",
          {
            ref: menuButton,
            type: "button",
            className: "btn btn-sm btn-link tool_mureport-panel-menubutton",
            "aria-label": strings.panel,
            title: strings.panel,
            "aria-haspopup": "true",
            "aria-expanded": menu,
            onClick: () => setMenu(!menu),
            children: /* @__PURE__ */ jsxDEV("i", { className: "icon fa fa-bars m-0", "aria-hidden": "true" }, void 0, false, {
              fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
              lineNumber: 110,
              columnNumber: 21
            })
          },
          void 0,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
            lineNumber: 107,
            columnNumber: 17
          }
        ),
        /* @__PURE__ */ jsxDEV("button", { type: "button", className: "btn-close", "aria-label": strings.close, onClick: onClose }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
          lineNumber: 112,
          columnNumber: 17
        }),
        menu && /* @__PURE__ */ jsxDEV(Menu, { anchor: menuButton, alignEnd: true, onClose: closeMenu, children: tabs.map((item) => /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            className: `dropdown-item${item.id === current.id ? " dropdown-item-active" : ""}`,
            "aria-current": item.id === current.id ? "true" : void 0,
            onClick: () => {
              closeMenu();
              onTab(item.id);
            },
            children: item.label
          },
          item.id,
          false,
          {
            fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
            lineNumber: 116,
            columnNumber: 29
          }
        )) }, void 0, false, {
          fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
          lineNumber: 114,
          columnNumber: 21
        })
      ] }, void 0, true, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
        lineNumber: 102,
        columnNumber: 13
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "tool_mureport-panel-content", children: current.content }, void 0, false, {
        fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
        lineNumber: 128,
        columnNumber: 13
      })
    ] }, void 0, true, {
      fileName: "public/admin/tool/mureport/js/esm/src/report/panel.tsx",
      lineNumber: 101,
      columnNumber: 9
    }),
    document.body
  );
}, "Panel");
var panel_default = Panel;
export {
  panel_default as default
};
//# sourceMappingURL=panel.dev.js.map
