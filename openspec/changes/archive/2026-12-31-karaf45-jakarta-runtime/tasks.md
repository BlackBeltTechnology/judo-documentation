## Tasks for judo-documentation

Part of feature: **karaf45-jakarta-runtime**

# judo-documentation (rank 10)

Change `karaf45-jakarta-runtime`.

You may read (read-only) everything below the superproject checkout, with the shell; the user approved this. Nothing outside it, no writes outside the module. If you need a decision, write it down here and leave the task unticked instead of waiting for an answer.

- [x] Run `python openspec/changes/karaf45-jakarta-runtime/convert-jakarta.py <module>` from the superproject, in a commit of its own (design D2, D3)
  Run, it changed no file. No commit of its own is needed.
- [x] Migration guide: Java EE packages to change in custom code, the conversion command, regenerating a project, Karaf 4.5
  `docs/modules/ROOT/pages/developer-guide/06_karaf45_jakarta_migration.adoc`. The conversion script is a download on the page, because application developers may not have the superproject; only its docstring differs from the original.
  **To do at merge:** the page names the last `javax` releases (header attributes `last-javax-*-version`). They are the newest `develop` tags known locally on 2026-12-31. Update them if `develop` gets another release before the merge (design D5).
- [x] Update the `javax.ws.rs` examples in `06_rest_customization.adoc` and `00_developing_custom_operations.adoc`
  `06_rest_customization.adoc` changed. `00_developing_custom_operations.adoc` has no `javax.ws.rs`, only `javax.inject`, which stays: no change.
- [x] The migration guide also says: a standalone application with docx4j adds `com.sun.xml.bind:jaxb-impl` 2.3.9 itself; `org.osgi.service.http.HttpService` is now `org.ops4j.pax.web.service.http.HttpService`; CXF features come from `hu.blackbelt.karaf.features:apache-cxf-features`; Spring stays on 5.3; `javax.annotation`, `javax.inject` and `javax.transaction` stay; an old application jar has to be rebuilt; there are no fixes for the Karaf 4.4 line. Facts: `openspec/changes/karaf45-jakarta-runtime/design.md`, `openspec/specs/karaf45-migration-assessment`, and the merged modules
- [x] Set `<revision>` in `pom.xml` from 1.0.0 to 2.0.0, keep a `-SNAPSHOT` suffix if there is one (design D5)
- [x] The documentation builds
  Built in a standalone clone with the working copy and the Maven arguments of the build command (`clean verify`): success, no Antora message about the changed pages. The build command itself fails in the submodule at `npm run generate`: "Local content source must be a git repository". This is a known limit of Antora (`README.adoc`, antora issue 895), not caused by this change.
