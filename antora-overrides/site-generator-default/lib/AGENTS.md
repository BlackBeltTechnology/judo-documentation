# DOX — antora-overrides/site-generator-default/lib

Files in this area. Purposes left for the agent to author.

| File | Purpose |
|---|---|
| `generate-site.js` | Exports `generateSite(args, env)`. Pipeline: playbook → content+UI load → convert → nav → compose pages → map site → lunr index (manual) → 404 if `site.url` → publish. |
