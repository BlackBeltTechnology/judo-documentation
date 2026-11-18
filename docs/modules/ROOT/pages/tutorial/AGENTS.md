# DOX — docs/modules/ROOT/pages/tutorial

CRM tutorial pages (Antora, AsciiDoc). Nav order in `../../nav.adoc`. Images in `../../images/tutorial/`. Spec: `openspec` capability `tutorial`.

| File | Purpose |
|---|---|
| `00_overview.adoc` | Tutorial landing. Vision, audience, prerequisites, CRM project requirements. |
| `01_create_a_project.adoc` | Tutorial 1. Project, entity, attributes, GUI, actor `Manager`, access. Anchor `#start-the-application` = CLI run steps via project `judo.sh` (prereqs Docker/Linux-macOS/`crm-distribution` creds in `~/.m2/settings.xml`; `generate` after adding an actor, `build`, `build -i` on checksum errors, `start`, `http://localhost:8181`, `stop`; no designer Run menu; text-only, no screenshots); later chapters xref it. Links UI design → T7, attribute properties → T8. See change: tutorial-text-fixes |
| `02_create_transfer_objects.adoc` | Tutorial 2. Packages, mapped transfer objects, `init` initializer. Holds the only full project-import procedure. |
| `03_create_relations.adoc` | Tutorial 3. Associations, mapped relations, CRUD flags on `Lead` TO. Start-app sentence xrefs T1 anchor. See change: tutorial-text-fixes |
| `04_create_derived_features.adoc` | Tutorial 4. Derived attributes/relations (`successRate`, `closed`). Start-app sentence xrefs T1 anchor. See change: tutorial-text-fixes |
| `05_operations.adoc` | Tutorial 5. `active` flag, `setInactive` op + mapping; unmapped TOs (Transfer object tool, no mapping) + member types stored/mapped/derived/transient explained; `LeadReassignment` (transient `newSalesPerson` 1..1) + `LeadSummary` (transient `openLeads`, `openValue`); `reassignLeads` action (input), `leadSummary` function (output); Test + Conclusion. Expected test values: Jordan 2 open/732, Willy after reassign 3/1232. See change: tutorial-fill-empty-chapters |
| `06_authentication.adoc` | Tutorial 6. Actor `User`, principal `SalesPerson`, realm `CRMSALESPERSON`, derived accesses. Start-app sentence xrefs T1 anchor. Auth note links `user-guide/07_access_token.adoc`. See change: tutorial-text-fixes, tutorial-fill-empty-chapters |
| `07_ui_design.adoc` | Tutorial 7 (UI Design). Page editors (View/Edit, Create, Table) on `Lead`/`SalesPerson` TOs: widget labels, `Deal`/`Parties` groups, title from `lastName`, `New Lead` create form w/o `closed`, `Sales Team` table + menu label. `// VERIFY:` comments mark designer steps pending dry-run. See change: tutorial-fill-empty-chapters |
| `08_advanced_topics.adoc` | Tutorial 8 (Advanced). CRUD flags on `Manager.customers` access (delete off), attribute properties + identifier test (`loman@crm.com`), custom `CRM::types::Email` string type w/ regex. Ends whole tutorial. `// VERIFY:` comments pending dry-run. See change: tutorial-fill-empty-chapters |
