# AGENTS.md — `ui/src/css`

Stylesheets of the documentation UI. `site.css` is the build entry (`gulp.d/tasks/build.js` bundles `css/site.css` and `css/vendor/*.css`) and imports all but one of the other files (`typeface-source-sans-pro.css` is left out) in one fixed order.

| File | Purpose |
| --- | --- |
| `base.css` | Resets `box-sizing`, `html` and `body` font vars, `button`, `table`, `summary`. Sets font size from `--body-font-size` and `--body-font-size--desktop` at 1024px. `a:active { background-color: none }` is not a valid value, so it has no effect. |
| `body.css` | Makes `.body` a flex row from 1024px. Only rule in the file. |
| `breadcrumbs.css` | Styles `.breadcrumbs`: hidden below 1024px, `display: block` from 1024px. `/` separators come from `li::after`; `li:last-of-type::after` removes the last one. |
| `doc.css` | Asciidoctor document styles under `.doc`: headings, tables, admonitions, lists, `details`, `#footnotes`, and the `.source-toolbox` copy button with `.copy-toast`. `.doc hr` (lines 202, 901) and `.doc .admonitionblock td.content` (328, 347) are declared twice. |
| `footer.css` | Styles `footer.footer`: gradient, an inline SVG data-URI background, padding, and `.footer a` colour. Text and link colours come from `--footer-font-color` and `--footer-link-font-color`; the background gradient colours are literals. A commented-out `background-color` line is kept. |
| `header.css` | Navbar styles: `.navbar`, `.navbar-brand`, `.navbar-burger`, `.navbar-menu`, `.navbar-dropdown`, `.site-title`. Below 1024px `.navbar-menu` is hidden unless `.is-active`. Also holds the `JUDO SPECIFIC` rules `img.github-link` and `div.navbar-item.search`. |
| `highlight.css` | Syntax colours for highlight.js: GitHub-style `.hljs-*` rules, then a JSL block between `JUDO JSL HIGHLIGHT START` and `END` that overrides colours under `pre code.language-jsl`. |
| `main.css` | Responsive layout of `main` and `main > .content`. `aside.toc.sidebar` is hidden below 1024px and sized by `--toc-width`, then `--toc-width--widescreen` from 1216px. `aside.toc.embedded` is hidden from 1024px. |
| `nav.css` | Side navigation: `.nav-container`, `.nav`, `.nav-panel-menu`, `.nav-panel-explore`, `.nav-item`, `.nav-item-toggle`. On small screens `.nav-container` stays `visibility: hidden` until `.is-active`. A `.nav-item` without `.is-active` hides its `.nav-list`, except a `.nav-list` that is the first child of a `data-depth="0"` item (a list without a title). |
| `page-versions.css` | Version switcher `.page-versions`: `.version-menu` hidden unless `.page-versions.is-active`. `.version.is-current` is hidden; `.version.is-missing` is italic. |
| `pagination.css` | Prev/next footer `nav.pagination`. `.prev` and `.next` get their labels from `::before` ("Prev", "Next"); arrows are `\2039` and `\203a` on `a::before` and `a::after`. |
| `print.css` | `@page` margin 0.5in and `@media print` rules. Hides `.navbar` children other than `.navbar-brand`, `.nav-container`, `.toolbar`, `aside.toc`, `nav.pagination` and `.hide-for-print`. Sets `html` font size from `--body-font-size--print`. |
| `site.css` | Build entry: `@import`s every other file in this directory except `typeface-source-sans-pro.css`, in fixed order, from `typeface-roboto.css` to `print.css`. Order is the cascade order. It does not import `typeface-source-sans-pro.css`, which nothing else imports either. |
| `toc.css` | Table of contents `.toc-menu` in sidebar and embedded form. Sidebar sticks at `--toc-top`, list is capped at `--toc-height` with a hidden scrollbar. `.is-active` link gets the link colour as left border and doc font colour as text; `.is-hidden-toc` is `display: none !important`. |
| `toolbar.css` | Sticky `.toolbar` below the navbar, with `.nav-toggle` (hidden from 1024px), `.home-link` and `.edit-this-page` (shown from 1024px). Icons are `../img/*.svg` files. |
| `typeface-roboto-mono.css` | `@font-face` for family `Roboto Mono`, weights 400 and 500, from `~typeface-roboto-mono/files/*`. `--monospace-font-family` in `vars.css` does not use this family; it uses `SourceSansPro-Regular`, so this font is never selected. |
| `typeface-roboto.css` | `@font-face` for family `Roboto`, weights 400 and 500, normal and italic, from `~typeface-roboto/files/*`. `local()` names are tried before the URLs. No variable in `vars.css` selects `Roboto`. |
| `typeface-source-sans-pro.css` | `@font-face` for `SourceSansPro-Regular` (400) and `SourceSansPro-Bold` (900). `vars.css` uses these names for body, heading and code. `site.css` does not import this file, so these `@font-face` rules are not in the bundled stylesheet and the fonts are never downloaded. |
| `vars.css` | All `:root` custom properties: `--color-*`, fonts, navbar, nav, toolbar, admonition, doc, toc, footer, dimensions, `--z-index-*`. Sizes use `calc(px / var(--rem-base) * 1rem)`; `--rem-base` is 18. |
