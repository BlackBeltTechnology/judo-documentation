# DOX — ui/src/helpers

Files in this area. Purposes left for the agent to author.

| File | Purpose |
|---|---|
| `and.js` | Handlebars `and` helper. 2 args → `a && b` (hbs options 3rd arg); more → `every` truthy, trailing options popped. Throws if <2 args. |
| `detag.js` | Strips HTML tags via `TAG_ALL_RX` (`/<[^>]+>/g`). `html.replace`; falsy input passes through. |
| `eq.js` | Handlebars `eq` helper. Strict equality `a === b`. |
| `increment.js` | Returns `(value || 0) + 1`. Falsy → 1. |
| `ne.js` | Handlebars `ne` helper. Strict inequality `a !== b`. |
| `not.js` | Logical negation `!val`. |
| `or.js` | Handlebars `or` helper. 2 args → logical or of `a`, `b` (hbs options 3rd arg); more → `some` truthy, trailing options popped. Throws if <2 args. |
| `relativize.js` | Rewrites `/`-rooted `to` relative to `from` via `posix.relative`; keeps `#hash`; `''`→`#`. No `from` → `ctx.data.root.site.path` prefix. Legacy 2-arg form reads `ctx.data.root.page.url`. |
| `year.js` | Returns current year string via `new Date().getFullYear()`. No args. |
