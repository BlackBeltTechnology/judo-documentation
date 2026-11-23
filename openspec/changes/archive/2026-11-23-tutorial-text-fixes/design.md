# Design

## Context

- Tutorial sources are AsciiDoc under `docs/modules/ROOT/pages/tutorial/`, rendered to HTML by Antora 3.1.2 (`npm run generate`, output `./build`). HTML is never edited directly.
- `01_create_a_project.adoc` "Start the Application" (≈ line 198) has a save block followed by three `. ...` steps.
- The current way to build and run an application is the `judo.sh` script generated into every project (e.g. `~/judo-designer-workspace/CRM/judo.sh`). Source of truth: the project's `README.adoc` and `./judo.sh help` — commands `generate` (regenerate the application from the model; needed after adding an actor), `build` (`-i`/`--ignore-checksum`: ignore checksum errors and update checksums from new sources), `start` (app + database + Keycloak), `stop`, `status`; commands chain (`./judo.sh build start`). Prerequisites: Docker; `judo-ng` server credentials plus `judo-ng` mirror (`https://nexus.judo.technology/repository/maven-judong/`, `mirrorOf *`) in `~/.m2/settings.xml` (per judo-onboarding README); `judo.sh` installs its tools via sdkman itself. Default `karaf_port=8181`, web root context `/` → `http://localhost:8181`.
- The Designer Guide page `user-guide/03_managing_applications.adoc` still documents the designer Run menu; it is not the source for this section (out of scope, follow-up).
- Mislinks in `01_create_a_project.adoc`: line ~117 (attribute properties), ~140 (UI design), ~195 (menu items) all use `xref:tutorial/08_advanced_topics.adoc[Tutorial 7]` (the ~195 menu-item link is removed instead of retargeted; Tutorial 7 has no Menu Items section).
- "start the application as described in Tutorial 1" appears as plain text in `03_create_relations.adoc:148`, `04_create_derived_features.adoc:99`, `06_authentication.adoc:180`. The same xref is also used by the new sections in `05_operations.adoc:219`, `07_ui_design.adoc:130` and `08_advanced_topics.adoc:131` (added by `tutorial-fill-empty-chapters`).

## Goals / Non-Goals

**Goals:**
- Fill the Tutorial 1 start section with tutorial-voice steps for the `CRM` project.
- Make every chapter-to-chapter reference land on the right chapter and section.
- Drop the two unreferenced images.

**Non-Goals:**
- Capturing screenshots (done in `tutorial-designer-refresh`).
- Changing chapter content beyond the start section and link fixes.

## Decisions

1. **CLI, inline.** The start steps are written inline in Tutorial 1 for the `CRM` project using `judo.sh`: prerequisites → terminal in project dir → `./judo.sh generate` (required whenever a new actor is added to the model, e.g. `Manager` in Tutorial 1; user-specified) → `./judo.sh build` (fallback `./judo.sh build -i` on checksum errors, e.g. after model changes) → `./judo.sh start` → `http://localhost:8181` → `./judo.sh stop`; a TIP shows chaining (`./judo.sh build start`) for rebuilding after a model change and points to `./judo.sh` without arguments for all options (`help`/`--help` print an "Unrecognized option" error first). Rationale: this is how applications are run with the current designer; the Run-menu flow is obsolete. No link to `03_managing_applications.adoc` (outdated).
2. **Stable anchor for the start section.** Add an explicit block ID `[#start-the-application]` above the heading so later chapters link with `xref:tutorial/01_create_a_project.adoc#start-the-application[Tutorial 1]`; the ID survives future heading edits (the page uses `:idprefix:` empty + `:idseparator: -`, so the auto ID would match anyway, but explicit is safer).
3. **Retarget by topic.** UI design → `07_ui_design.adoc[Tutorial 7]`. The menu-item NOTE keeps only its first sentence (no link): Tutorial 7 has no Menu Items section (removed by the user in `tutorial-fill-empty-chapters`). Attribute properties → `08_advanced_topics.adoc[Tutorial 8]` (Tutorial 8 gains an Attribute Properties section in the same follow-up change). Alternative "point everything at 08" rejected: it contradicts the chapter titles in `nav.adoc`.
4. **No screenshots for the start section.** The section is command-line only; its code blocks show everything the reader types. The user reviewed the rendered page and decided no screenshots are needed, so no `// SCREENSHOT:` markers are left in it.
5. **Image removal** uses `git rm` on `crm_more_crud.png` and `crm_relations_added.png` after confirming zero references across `docs/` (not just the tutorial).

## Risks / Trade-offs

- [Exact landing URL/path after `start` not confirmed in docs] → user confirmed `http://localhost:8181`; re-checked during the screenshot walkthrough.
- [`judo-ng` repository credentials are internal] → stated as prerequisite; readers without access need them from their JUDO contact (wording kept neutral).
- [Tutorial 7/8 targets were empty when this change was written] → resolved: `tutorial-fill-empty-chapters` filled both chapters.
