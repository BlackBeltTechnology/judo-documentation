# DOX — ui/src/js

Files in this area. Purposes left for the agent to author.

| File | Purpose |
|---|---|
| `01-nav.js` | Side nav: toggles `.nav-toggle`/`.nav-container`, expands `.nav-item-toggle`, syncs `.is-current-page`/`.is-current-path` on `hashchange`, centers active item in `[data-panel=menu]`. |
| `02-on-this-page.js` | Builds TOC from `article.doc` headings into `aside.toc.sidebar`; clones `aside.toc.embedded` before content. Scroll-spy toggles `.is-active`; reads `data-levels`, `data-title`. |
| `03-fragment-jumper.js` | Scrolls to `#fragment` on load and `a[href^="#"]` click, offset by `.toolbar` bottom. Alt/ctrl-click passthrough. Decodes `%`-encoded hash. |
| `04-page-versions.js` | Toggles `.is-active` on `.page-versions` via `.version-menu-toggle` click; outside click on `html` closes it. No-op when toggle absent. |
| `05-mobile-navbar.js` | Toggles `.navbar-burger` and its `data-target` menu `.is-active`; sets `is-clipped--navbar` on `html`; caps menu `maxHeight` to viewport. |
| `06-copy-to-clipboard.js` | Adds `.copy-button` to `.doc pre.highlight` and `.literalblock pre`. Console `$ ` blocks copy commands only. Uses `navigator.clipboard.writeText`; `#site-script` `data-svg-as` picks icon. |
