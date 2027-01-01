# AGENTS.md — `ui/src/helpers`

Node modules that each export one Handlebars helper function (`module.exports`) for the UI templates. The file name is the helper name.

| File | Purpose |
| --- | --- |
| `and.js` | Handlebars `and` helper. With 3 arguments returns `args[0] && args[1]`; with more, drops the options object and returns `every` value truthy. The counts include the Handlebars options object, so it throws with fewer than 2 template values ("at least 2 arguments"). |
| `detag.js` | Strips tags from `html` with `TAG_ALL_RX` (`/<[^>]+>/g`). Falsy input is returned unchanged. The regex does not decode entities or handle nested or malformed markup. |
| `eq.js` | Handlebars `eq` helper: strict `a === b`, no type coercion. |
| `increment.js` | Handlebars `increment` helper: `(value || 0) + 1`. A numeric string is concatenated, not added: `'3'` gives `'31'`. |
| `ne.js` | Handlebars `ne` helper: strict `a !== b`. |
| `not.js` | Handlebars `not` helper: returns the negation of `val`. Falsy values such as `0` and `''` give a true result. |
| `or.js` | Handlebars `or` helper. Same shape as `and.js`: 3 arguments (options object included) use `args[0] \|\| args[1]`; fewer than 3, i.e. under 2 template values, throws "at least 2 arguments". |
| `relativize.js` | Handlebars `relativize` helper: turns a site-absolute `to` into a path relative to `from`, keeping `#hash`. Empty `to` gives `'#'`. Without `ctx`, `from` is read from `data.root.page.url`. A non-absolute `to` is returned as is; with no `from` it returns `site.path` + `to`. |
| `year.js` | Handlebars `year` helper: current year as a string from `new Date()`. Ignores its arguments. |
