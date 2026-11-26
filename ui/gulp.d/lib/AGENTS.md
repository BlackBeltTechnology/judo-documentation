# DOX — ui/gulp.d/lib

Files in this area. Purposes left for the agent to author.

| File | Purpose |
|---|---|
| `create-task.js` | Wraps task spec `{ name, desc, opts, call, loop }` → task fn. Sets `displayName`, `description`, `flags`. `loop` → `watch(loop)` on delegate. |
| `export-tasks.js` | `module.exports(...tasks)` → exports object keyed by `displayName`/`name`. First task reused as `default` if repeated. No args → `{}`. |
| `gulp-prettier-eslint.js` | Gulp object-stream plugin. `prettier-eslint` per file, rewrites `contents` if changed. Streams → `PluginError`. Logs counts via `fancy-log`. |
