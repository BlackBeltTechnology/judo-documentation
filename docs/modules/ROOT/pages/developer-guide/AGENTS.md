# DOX — docs/modules/ROOT/pages/developer-guide

Developer Guide pages (Antora, AsciiDoc). Nav order in `../../nav.adoc`.

| File | Purpose |
|---|---|
| `04_access_control.adoc` | Accesses, derived access semantics, `self` in filters. Anchor `self-in-filter-version` names platform release that `self` in lambdas needs. Note on `!contains()` with record from `!any()`/`!head()`/`!tail()`: fixed in platform release 2027-01-01-2 (judo-runtime-core `a1da6ec4`, #304). See change: JNG-6551 |
| `06_karaf45_jakarta_migration.adoc` | Migration guide Karaf 4.4 → 4.5, `javax` → `jakarta`. Header attrs `last-javax-*-version` name last releases for Karaf 4.4; check them at merge. Links `../../attachments/migration/convert-jakarta.py`, copy of superproject script, only docstring differs. Java row links `07_java_versions.adoc`. See change: karaf45-jakarta-runtime, JNG-6592 |
| `07_java_versions.adoc` | Supported Java: 21 default, 25 optional, 25 needs Platform 3.0. Switch via generator parameter `sdkmanJava` → `.sdkmanrc` + Docker base images. Accepted majors: `StoredVariableHelper.SUPPORTED_JAVA_MAJOR_VERSIONS` of project template. See change: JNG-6592 |
