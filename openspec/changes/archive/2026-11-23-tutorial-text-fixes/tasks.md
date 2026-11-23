# Tasks

## 1. Tutorial 1 start section

- [x] 1.1 Keep the `[#start-the-application]` anchor and write the section with `judo.sh`: prerequisites (Docker running, `judo-ng` server credentials and `judo-ng` mirror in `~/.m2/settings.xml`) → terminal in the `CRM` project directory → `./judo.sh generate` (whenever a new actor was added, e.g. `Manager`) → `./judo.sh build` (`./judo.sh build -i` when the build stops with checksum errors, e.g. after changing the model) → `./judo.sh start` → open `http://localhost:8181` → `./judo.sh stop`; verify no `menu:Run[` / Run-menu wording and no `. ...` steps remain in the section
- [x] 1.2 Replace the Run-menu NOTE with a TIP on rebuilding after a model change (`./judo.sh build start`) and `./judo.sh` (no arguments) for all options; remove the Run-menu/console `// SCREENSHOT:` markers without replacement (user: no screenshots needed) and regenerate `tutorial-designer-refresh/shot-list.md`; verify `grep -c '// SCREENSHOT:' 01_create_a_project.adoc` is 0

## 2. Cross-references

- [x] 2.1 In `01_create_a_project.adoc` retarget the UI-design link to `xref:tutorial/07_ui_design.adoc[Tutorial 7]`, remove the menu-item link (Tutorial 7 has no Menu Items section; NOTE keeps "When you add a new access to the model, a menu item is generated for the GUI.") and relabel the attribute-properties link `xref:tutorial/08_advanced_topics.adoc[Tutorial 8]`; verify `grep -rn '08_advanced_topics.adoc\[Tutorial 7\]' docs/` and `grep -n '07_ui_design' 01_create_a_project.adoc` return only line 140
- [x] 2.2 Turn "start the application as described in Tutorial 1" in `03_create_relations.adoc`, `04_create_derived_features.adoc`, `06_authentication.adoc` into `xref:tutorial/01_create_a_project.adoc#start-the-application[Tutorial 1]`; verify the links land on the section in the built site

## 3. Image cleanup

- [x] 3.1 Confirm `crm_more_crud.png` and `crm_relations_added.png` have no references under `docs/`, then `git rm` them; verify `grep -rn 'crm_more_crud\|crm_relations_added' docs/` returns nothing

## 4. Integration check

- [x] 4.1 Run `npm run generate`; verify no unresolved xref / missing image warnings for `tutorial/*` pages and spot-check Tutorial 1 start section in `build/`
- [x] 4.2 Update the nearest directory `AGENTS.md` rows for touched tutorial files (DOX closeout); verify rows exist for `01_create_a_project.adoc`

## Workflow follow-up
- Archive this change before archiving `tutorial-fill-empty-chapters` and `tutorial-designer-refresh` (it introduces the `tutorial` capability).
