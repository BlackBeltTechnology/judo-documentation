# DOX — ui/gulp.d/tasks

Files in this area. Purposes left for the agent to author.

| File | Purpose |
|---|---|
| `build-preview-pages.js` | Preview `(src, previewSrc, previewDest, sink)`: handlebars layouts/partials/helpers from `src`, renders `**/*.adoc` to HTML via asciidoctor, model from `ui-model.yml`, copies png/svg. |
| `build.js` | Build `(src, dest, preview)`: postcss css (no cssnano in preview), browserify+uglify js, imagemin img (no in preview), copy fonts/helpers/layouts/partials. `SOURCEMAPS` env enables maps. |
| `copy.js` | Copies `src` glob to `dest` via `vinyl-fs`. Args `(src, dest)`, returns gulp task. |
| `format.js` | Formats `files` glob in place via `../lib/gulp-prettier-eslint`, writes to `file.base`. Args `(files)`. |
| `index.js` | Barrel: `require-directory` loads sibling task modules (non-recursive), keys camelCased (`lint-css` → `lintCss`). |
| `lint-css.js` | Stylelint `files` glob via `gulp-stylelint`, string formatter to console, `failAfterError` fails task. Args `(files)`. |
| `lint-js.js` | ESLint `files` glob via `gulp-eslint`, formats output, `failAfterError` fails task. Args `(files)`. |
| `pack.js` | Zips `src` `**/*` to `dest/<bundleName>-bundle.zip` via `gulp-vinyl-zip`; calls `onFinish(zipPath)`. Args `(src, dest, bundleName, onFinish)`. |
| `remove.js` | Deletes `files` glob matches via `fs-extra` `remove`, per file. `allowEmpty` avoids error on no match. Args `(files)`. |
| `serve.js` | Starts `gulp-connect` server `(root, opts, watch)`; host `0.0.0.0` logs localhost + LAN IPv4 URLs; calls `watch()` if given. |
