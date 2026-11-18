# Design

## Context

- Current state (observed): `05_operations.adoc` ends with three bare headings and no Test/Conclusion; `07_ui_design.adoc` is 11 lines of headings; `08_advanced_topics.adoc` is one NOTE about CRUD flags; `06_authentication.adoc:127` reads `For more information on authentication check ....`.
- Forward references that this change must honour: Tutorial 1 → Tutorial 7 for UI design and menu items, → Tutorial 8 for attribute properties (fixed by `tutorial-text-fixes`); Tutorial 3 → "Find out more about the CRUD tabs in the Tutorial 8".
- Model state entering each chapter: T5 starts with `SalesPerson` (incl. `active`), `Customer`, `Lead`, mapped TOs, `init`, `setInactive`; T7 starts after T6 (actors `Manager` and `User`, principal `SalesPerson`, `email` identifier); T8 starts after T7.
- Reference material: Designer Guide pages listed in proposal Impact. The current designer differs visually from those guide screenshots; procedures need a check in the current designer.

## Goals / Non-Goals

**Goals:**
- Fill every empty section with tutorial-voice prose + numbered procedure in the existing style (`****` sidebar blocks, `btn:[]`, `menu:[]`, `kbd:[]`, `NOTE`/`TIP` admonitions, inline JCL in `----` blocks).
- Keep the CRM storyline continuous so each chapter has an exportable end state.

**Non-Goals:**
- Screenshots (markers only; captured in `tutorial-designer-refresh`).
- Rewriting existing chapters 1–6 beyond the T5 tail and the T6 note.
- New chapters beyond 8.

## Decisions

1. **Tutorial 5 outline** — continue the "SalesPerson leaves the company" story:
   - *Unmapped Transfer Objects*: concept (service-layer-only, not backed by an entity); create `LeadReassignment` in the `Service` package with a single-valued relation `newSalesPerson` → `SalesPerson` TO.
   - *Operation Inputs*: add instance operation `reassignLeads` on the `SalesPerson` TO with input parameter of type `LeadReassignment`; body moves every open `Lead` to `input.newSalesPerson`, then calls `setInactive`. JCL input syntax from `04_jcl.adoc` "Working with input and output parameters".
   - *Operation Outputs*: add `LeadSummary` unmapped TO (`openLeads`, `openValue`) and a query-style operation `leadSummary` on `SalesPerson` TO returning it.
   - Append *Test the Application* (reassign Jordan's leads to Willy, check the summary) and *Conclusion*.
   Rationale: reuses entities the reader already has and motivates both inputs and outputs with one story.
2. **Tutorial 6 note** links `xref:user-guide/07_access_token.adoc[Access Token]` — the only Designer Guide page covering authentication/realm.
3. **Tutorial 7 outline** (UI Design), applied to the `Lead` and `SalesPerson` TOs, based on `06_user_interface.adoc` (page types View/Edit, Create, Table; "Widget" properties tab):
   - *Widgets*: what a widget is; change label/visibility of a `Lead` field.
   - *Containers*: group `Lead` fields (e.g. "Deal" vs "Parties") into containers.
   - *View*: open the View/Edit page editor from the TO properties pane and arrange the `Lead` view.
   - *Form*: the Create page — reorder/restrict fields shown when creating a `Lead`.
   - *Table*: choose and order columns of the `SalesPerson` table.
   - *Menu Items* (new heading): rename/reorder menu items generated from accesses.
   - *Test the Application*, *Conclusion*.
   Existing heading names are kept so external links remain valid; "Menu Items" is added because Tutorial 1 promises it.
4. **Tutorial 8 outline** (Advanced):
   - *More on CRUD Settings*: keep the existing NOTE text, add a procedure: switch `delete` off on the `User` actor's `customers` access and observe the missing Delete action.
   - *Attribute Properties* (new): Required, Identifier, stored vs property/getter — using `Lead.value` and `SalesPerson.email`; source `01_domain_model.adoc` "Attribute properties".
   - *Custom Data Types* (new): create an `Email` string type with a RegExp and assign it to `SalesPerson.email`; test the form validation. Source `01_domain_model.adoc` "Adding a specialized String type".
   - *Test the Application*, *Conclusion*.
5. **Screenshot markers**: `// SCREENSHOT: tNN-<slug>.png — <what to capture>` at each place an image is wanted, same convention as `tutorial-text-fixes`.
6. **Designer dry-run is a task, not an assumption**: each new procedure is executed by the user in the current JUDO Designer before the chapter's task is ticked; discrepancies are fixed in the text in this change.

## Risks / Trade-offs

- [Designer UI editor terminology (widgets/containers) may differ from the guide] → dry-run task per chapter; headings may be renamed only if the designer uses different terms, in which case add an explicit `[#widgets]`-style anchor to keep old IDs.
- [JCL snippets for inputs/outputs may not validate] → dry-run must start the application, not just save the model.
- [Outline choices are editorial] → the user reviews these outlines before apply; adjusting an outline means updating this design first.
