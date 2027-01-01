# AGENTS.md — `ui/src/layouts`

Two Handlebars page layouts. Each is a full HTML document that includes the `head`, `header`, `body` and `footer` partials from `../partials`.

| File | Purpose |
| --- | --- |
| `404.hbs` | 404 document: `<body class="status-404">`, `head` with `defaultPageTitle='Page Not Found'`, then `header`, `body` and `footer`. The 404 article is chosen by the main partial when `page.layout` is `404`. |
| `default.hbs` | Default document: `<body class="article">` plus the role from `page.attributes.role` or `page.role`, then `head`, `header`, `body` and `footer`. `head` gets `defaultPageTitle='Untitled'`. |
