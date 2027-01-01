# AGENTS.md — `ui/src/js`

Browser scripts of the documentation UI. Each file is a standalone IIFE with a numeric prefix, and each one queries the DOM for its own elements.

| File | Purpose |
| --- | --- |
| `01-nav.js` | Side navigation: `showNav` and `hideNav` toggle `.nav-toggle` and `.nav-container`; `onHashChange` marks `.nav-item` as `is-current-page`; `toggleActive` expands items. `.nav-toggle` is used with no null check, so the script throws when it is missing. `hash.indexOf('%')` is truthy for -1, so every hash goes through `decodeURIComponent`; a malformed `%` escape throws. |
| `02-on-this-page.js` | Builds the `aside.toc.sidebar` list from `article.doc` headings up to `data-levels` (default 2). Without `#toc`, copies it into an `aside.toc.embedded` before the first `h1.page ~ :not(.is-before-toc)` element. On scroll sets `is-active` on the current section link (several at page bottom). Removes the sidebar when `body.-toc` is present. |
| `03-fragment-jumper.js` | Scrolls below `.toolbar` to `#fragment` targets on load and on in-page link clicks (`jumpToAnchor`, `computePosition`). Alt and Ctrl clicks are left to the browser. On load the jump is repeated once in `setTimeout` 0. |
| `04-page-versions.js` | Toggles `.page-versions.is-active` from `.version-menu-toggle`. A click on `html` closes the menu. Does nothing when the toggle is absent. |
| `05-mobile-navbar.js` | Mobile navbar: `toggleNavbarMenu` toggles `is-clipped--navbar` on `html`, `.is-active` on `.navbar-burger` and on the element whose id is `data-target`. Sets the menu's `maxHeight` to fit the window. Throws when the `data-target` id does not exist. |
| `06-copy-to-clipboard.js` | Adds `.source-toolbox` to `.doc pre.highlight` and to `.literalblock pre` starting with `$ ` (turned into console listings); `.copy-button` and `.copy-toast` only when `navigator.clipboard` exists. `extractCommands` joins commands with ` && `. The empty rejection handler ignores write failures. |
