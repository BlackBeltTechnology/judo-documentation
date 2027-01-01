# DOX — docs/modules/ROOT/pages/developer-guide

Developer Guide pages (Antora, AsciiDoc). Nav order in `../../nav.adoc`.

| File | Purpose |
|---|---|
| `04_access_control.adoc` | Accesses, derived access semantics, `self` in filters. Anchor `self-in-filter-version` names platform release that `self` in lambdas needs. Note on `!contains()` with record from `!any()`/`!head()`/`!tail()`: fixed in first platform release with judo-runtime-core `a1da6ec4` (#304), then name that release. See change: JNG-6551 |
| `06_karaf45_jakarta_migration.adoc` | Migration guide Karaf 4.4 → 4.5, `javax` → `jakarta`. Header attrs `last-javax-*-version` name last releases for Karaf 4.4; check them at merge. Links `../../attachments/migration/convert-jakarta.py`, copy of superproject script, only docstring differs. See change: karaf45-jakarta-runtime |
