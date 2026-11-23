# Proposal

## Why

Tutorial 1 leaves its "Start the Application" section as three `. ...` placeholder steps, yet Tutorials 3, 4 and 6 tell readers to "start the application as described in Tutorial 1". Several cross-references also point to the wrong chapter. These are text-only defects that can ship immediately, ahead of the larger content and screenshot work (`tutorial-fill-empty-chapters`, `tutorial-designer-refresh`).

## What Changes

- Write the "Start the Application" section of Tutorial 1 (`01_create_a_project.adoc`) around the project's `judo.sh` command-line script, not the designer's Run menu: prerequisites (Docker running, `judo-ng` server credentials and `judo-ng` mirror in `~/.m2/settings.xml`), then `./judo.sh generate` (whenever a new actor is added to the model), `./judo.sh build` (`./judo.sh build -i` when the build stops with checksum errors, e.g. after changing the model), `./judo.sh start`, open `http://localhost:8181`, and `./judo.sh stop`.
- Fix mislabelled/mis-targeted xrefs: three links labelled "Tutorial 7" point to `08_advanced_topics.adoc`. The UI-design one retargets to `07_ui_design.adoc`; the attribute-properties one keeps target 08 and is relabelled "Tutorial 8"; the menu-item one is removed, because Tutorial 7 has no Menu Items section (see `tutorial-fill-empty-chapters`).
- Make "start the application as described in Tutorial 1" sentences in later chapters a real xref to the new section.
- The new section is text-only (commands in code blocks); no screenshots are added for it (user decision).
- Remove the two unreferenced images `crm_more_crud.png` and `crm_relations_added.png`.

Out of scope: the Designer Guide page `user-guide/03_managing_applications.adoc`, which still describes the Run menu (follow-up); empty chapters 5/7/8 and the Tutorial 6 placeholder note (`tutorial-fill-empty-chapters`); screenshots, zips, import partial, alt text, image renames, designer version (`tutorial-designer-refresh`).

## Capabilities

### New Capabilities
- `tutorial`: The JUDO Designer CRM tutorial (Tutorials 1–8) as a reader-facing learning path — completeness, navigability, and fidelity to the current designer.

### Modified Capabilities
<!-- none -->

## Impact

- `docs/modules/ROOT/pages/tutorial/01_create_a_project.adoc` (start section, 2 xrefs retargeted/relabelled, 1 menu-item xref removed)
- `docs/modules/ROOT/pages/tutorial/02..06_*.adoc` (start-app references → xref)
- `docs/modules/ROOT/images/tutorial/` (2 deletions)
- No build/tooling change. Verified with `npm run generate` (Antora 3.1.2).
- Ordering: archive this change first — it introduces the `tutorial` capability that the other two changes extend.
