# AGENTS.md — `ui/src/partials`

Handlebars fragments of the UI. `{{> name}}` includes `name.hbs`. `head.hbs`, `header.hbs`, `body.hbs` and `footer.hbs` compose the layouts in `../layouts`; `body.hbs` is `nav` plus `main`.

| File | Purpose |
| --- | --- |
| `article-404.hbs` | 404 article: `article.doc`, `h1.page` from `page.title` or "Page Not Found", and a home link when `site.homeUrl` is set. Included by `main.hbs` when `page.layout` is `'404'`. |
| `article.hbs` | Page article: `article.doc`, `h1.page` from `page.title` when set, then `page.contents` unescaped and the `pagination` partial. |
| `body.hbs` | Page body: `div.body` containing the `nav` and `main` partials. Nothing else. |
| `breadcrumbs.hbs` | `nav.breadcrumbs` from `page.breadcrumbs`. The component root is added only when its title differs from the first breadcrumb. Internal links go through `relativize`; other items are plain text. |
| `footer-content.hbs` | `footer.footer` with "© {{{year}}} BlackBelt Holding Zrt.". The year comes from the `year` helper. |
| `footer-scripts.hbs` | Script tags for `js/site.js` and async `js/vendor/highlight.js`. Includes `search-scripts` only when `env.SITE_SEARCH_PROVIDER` is set; that partial is not in this directory. |
| `footer.hbs` | Footer composition: includes `footer-content` and then `footer-scripts`. No markup of its own. |
| `head-icons.hbs` | Favicon link `img/judo-ico-s.png` relative to `uiRootPath`. |
| `head-info.hbs` | Head metadata: canonical link, `prev` and `next` links when `page.attributes.pagination` is defined, description, keywords and `generator` with the Antora version. |
| `head-meta.hbs` | Handlebars comment only, no markup. The place to add extra meta tags. |
| `head-prelude.hbs` | Two meta tags: `charset` utf-8 and `viewport` with width=device-width and initial-scale=1. Included first by `head.hbs`. |
| `head-scripts.hbs` | Google Analytics loader and `dataLayer` setup, only when `site.keys.googleAnalytics` is set. Always defines `var uiRootPath`, read by the copy-to-clipboard script as a global. |
| `head-styles.hbs` | Links `css/font-awesome/font-awesome.min.css` and `css/site.css`, both relative to `uiRootPath`. |
| `head-title.hbs` | `<title>` from `page.title` or `defaultPageTitle`, through `detag`, then " :: " and `site.title` when set. |
| `head.hbs` | Head composition: `head-prelude`, `head-title`, `head-info`, `head-styles`, `head-meta`, `head-scripts`, `head-icons`, in this order. |
| `header-content.hbs` | Navbar: `.site-title` SVG logo, optional `#search-input` when `env.SITE_SEARCH_PROVIDER` is set, `.navbar-burger` targeting `#topbar-nav`, and hard-coded links to judo.codes and GitHub. A commented-out dropdown is kept. |
| `header-scripts.hbs` | Handlebars comment only, no markup. The place to add header scripts. |
| `header.hbs` | Header composition: `header-scripts`, then `header-content`. |
| `main.hbs` | `main.article` with `toolbar`, then `div.content`. That holds `article-404` when `page.layout` is `'404'`, otherwise `toc` and `article`. |
| `nav-explore.hbs` | `.nav-panel-explore` drawer: current component title and version in `.context` when `page.component` is set, and a list of `site.components` with their versions. Starts `is-active` when `page.navigation` is empty. |
| `nav-menu.hbs` | `.nav-panel-menu` with `data-panel="menu"`, rendered only when `page.navigation` is set. Its title block is commented out. Passes `page.navigation` to `nav-tree`. |
| `nav-toggle.hbs` | Single `button.nav-toggle` with no text and no `aria` attribute. |
| `nav-tree.hbs` | Recursive `ul.nav-list` of `navigation` items with `data-depth`. Items with `content` get `a.nav-link` when they have a `url`, else `span.nav-text`. Children of items without `content` still render. |
| `nav.hbs` | `div.nav-container` with `data-component` and `data-version` from `page.component` and `page.version`, wrapping `aside.nav` with `nav-menu` and `nav-explore`. |
| `page-versions.hbs` | Version switcher from `page.versions`: a `button.version-menu-toggle` with the current `displayVersion`, and `a.version` links marked `is-current` or `is-missing`. |
| `pagination.hbs` | `nav.pagination` with `prev` and `next` links from `page.previous` and `page.next`. Rendered only when `page.attributes.pagination` is defined and one neighbour exists. |
| `toc.hbs` | Empty `aside.toc.sidebar`, filled by `js/02-on-this-page.js`. `data-title` and `data-levels` come from `toctitle` and `toclevels`; only `data-levels` is written unescaped (triple braces). |
| `toolbar.hbs` | Sticky `.toolbar`: `nav-toggle`, home link from `site.homeUrl`, `breadcrumbs`, `page-versions`, and "Edit this Page". The link is `page.fileUri` unless `env.CI`, otherwise `page.editUrl` when forced or the page is not private. |
