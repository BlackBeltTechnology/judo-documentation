# Design

## Context

- Current state (observed): `05_operations.adoc` ends with three bare headings and no Test/Conclusion; `07_ui_design.adoc` is 11 lines of headings; `08_advanced_topics.adoc` is one NOTE about CRUD flags; `06_authentication.adoc:127` reads `For more information on authentication check ....`.
- Forward references that this change must honour: Tutorial 1 → Tutorial 7 for UI design (the menu-item reference is dropped, see decision 3), → Tutorial 8 for attribute properties (fixed by `tutorial-text-fixes`); Tutorial 3 → "Find out more about the CRUD tabs in the Tutorial 8".
- Model state entering each chapter: T5 starts from the T4 end state; its existing first half adds `SalesPerson.active` (+ derived TO attribute), `setInactive` (+ mapped operation) and the `active` values in `init`, and the new sections continue from there; T7 starts after T6 (actors `Manager` and `User`, principal `SalesPerson`, `email` identifier); T8 starts after T7.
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
   - *Unmapped Transfer Objects*: concept (service-layer-only, not backed by an entity); create `LeadReassignment` in the `Service` package (Palette › Transfer object) with a unidirectional `1..1` **Transient** relation `newSalesPerson` → `SalesPerson` TO; explain stored / mapped / derived / transient member types; also create `LeadSummary` here with transient attributes `openLeads` (`CRM::types::Integer`) and `openValue` (`CRM::types::Double`).
   - *Operation Inputs*: add an INSTANCE action `reassignLeads` on the `SalesPerson` **entity** with a `1..1` input of type `CRM::Service::LeadReassignment` (Properties › Input tab › New input), body `for (openLead in this.leads!filter(lead | not lead.closed)) { openLead.salesPerson = mutable input.newSalesPerson }` then `this.setInactive()`; map it to the `SalesPerson` TO by dragging (the mapped operation takes over the input). A NOTE explains that `input` is immutable and `mutable` loads an assignable record. No Stateful setting is involved. JCL input syntax from `04_jcl.adoc` "Working with input and output parameters".
   - *Operation Outputs*: explain action vs. function and `return`; add an INSTANCE function `leadSummary` on the `SalesPerson` **entity** with output `LeadSummary` (Palette › Function, entity → `LeadSummary`), body `return new CRM::Service::LeadSummary(openLeads = …!count(), openValue = …!sum(lead | lead.value))`; map it to the `SalesPerson` TO by dragging.
   - Append *Test the Application* (reassign Jordan's leads to Willy, check the summary) and *Conclusion*.
   Rationale: reuses entities the reader already has and motivates both inputs and outputs with one story.
2. **Tutorial 6 note** links `xref:user-guide/07_access_token.adoc[How to get attributes from access token]` — the only Designer Guide page covering authentication/realm.
2a. **Tutorial 6 after the Tutorial 5 rewrite** (decided with the user):
   - Problem: Tutorial 6 copies the Manager diagram; after Tutorial 5 the copy also shows `LeadReassignment`, `LeadSummary` and the operations `reassignLeads`/`leadSummary`, so the Tutorial 6 diagram screenshots no longer match.
   - Decision: keep the Tutorial 6 authentication logic and steps as they were, applied to the Tutorial 5 end state. No Delete From Diagram cleanup (on the copied diagram it would also affect the `Manager Diagram`). The diagram screenshots of Tutorial 6 are re-taken by the user from the new state (`tutorial-designer-refresh` shot list: `replace`, same file names).
   - Accepted trade-off: an actor reaches every operation of the TOs its accesses and relations target. judo-model-cli UI query on the Tutorial 6 model: the `User` app has `reassignLeads` (6 actions + 1 button), `leadSummary` (4) and `setInactive` (3). The text does not claim otherwise.
   - `init`: the old reason "authenticated objects are transfer objects" was wrong (both the TO and the entity form build); the real reason is the required `email` (`Required parameters not defined: email`). Script unchanged.
   - Rejected: operation-free per-actor TOs `MySalesPerson`/`MyLead`/`MyCustomer` (KB `actor-based-transfer-projection`; validated, but changes the Tutorial 6 logic); hiding elements on the copied diagram (affects the `Manager Diagram`); deleting the operations from the model (the `Manager` loses them); reordering chapters.
   - Follow-ups found for Tutorial 8 (resolved in decision 4): a `CRM::types::Email` type already exists in every new model (name clash with "Custom Data Types"); an entity datatype change does not reach the mapped `email` member of the `SalesPerson` TO.
3. **Tutorial 7 outline** (UI Design), applied to the `Lead` and `SalesPerson` TOs, based on `06_user_interface.adoc` (page types View / Edit, Form, Table; "Widget" properties tab); page editors are opened via right-click TO › Open › View / Edit Page / Form Page / Table Page:
   - *Widgets*: what a widget is (tree under the page root, Widget tab: Label, Icon name, Enabled by / Hidden by); relabel `Lead.probability` to `Probability (%)` and `Lead.date` to `Expected closing date`.
   - *Containers*: (H)/(V) containers; group `Lead` fields into `Deal` (`value`, `probability`, `date`, `closed`; set vertical) and `Parties` (`salesPerson`, `customer`).
   - *View*: right-click the `SalesPerson` TO › Open › View / Edit Page; on the "View / Edit Page" tab set "Title from" = Attribute `lastName`; WARNING that without label or attribute the page has no title.
   - *Form*: right-click the `Lead` TO › Open › Form Page; delete the `closed` widget; on the "Form Page" tab set Label `New Lead`.
   - *Table*: right-click the `SalesPerson` TO › Open › Table Page; on the "Table Page" tab set Label `Sales Team`; relabel the `successRate` column to `Success rate`.
   - *Test the Application*, *Conclusion*.
   Existing heading names are kept so external links remain valid. A "Menu Items" section (renaming the `salesPersons` access label) was written and then removed at the user's request; the sentence in Tutorial 1 that pointed to menu customization in Tutorial 7 is removed with it.
4. **Tutorial 8 outline** (Advanced):
   - *More on CRUD Settings*: keep the existing NOTE text, add a procedure: on the `Manager Diagram` select the `customers` access, CRUD tab › "Delete is allowed" = No, and observe that the `Manager` no longer gets Delete on `Customers` (Create/Edit remain).
   - *Attribute Properties* (new): Name, Datatype, Required, Identifier, Attribute type (stored vs derived), Getter expression — referencing `SalesPerson.firstName` (required, T1) and `SalesPerson.email` (identifier, T6); hands-on: as `Manager` create a `SalesPerson` `Willy Clone` with `loman@crm.com` and see it rejected; source `01_domain_model.adoc` "Attribute properties".
   - *Custom Data Types* (new): a new model already contains `CRM::types::Email` and the current Designer project may have no "Datatype Table" representation (it is defined in the Designer as `DataTypeTable` on `namespace::Model`, auto-created only when the representation file is first set up). Steps: if `CRM : Model` has no Datatype Table, right-click it › New Representation › DataTypeTable, keep the default name `Datatype Table` in the "New DataTypeTable" dialog and click OK (dialog confirmed by the user in the Designer); otherwise open the existing table → "New string type" `CompanyEmail` (package `types`, max length 255, RegExp `^[^@\s]+@crm\.com$`) → set it on `SalesPerson.email` (entity) → delete the old mapped `email` of the `SalesPerson` TO from the model and drag the entity `email` onto the TO again (user's choice instead of editing the mapped attribute's datatype; the type must match, otherwise `BindingDataTypeIsValid` fails) → re-add the `User` EMAIL claim on `CRM::Service::SalesPerson.email` (deleting the old attribute removes the claim; without it `ManagedActorsUsernameOrEmailClaimIsSpecified` and `AtLeastOneClaimAttributeIsIdentifier` fail — seen in the user's model and fixed on a copy) → add the `email` widget back to the `SalesPerson` TO pages in the page editors: Form Page and View / Edit Page › right-click root container › Create widget... › Feature from transfer object; Table Page › Create widget... › Column from transfer object ("Add features to all representations" does not add it — the user's Form page had no Email field; menu labels from the Designer's `esm.odesign`: popup `Create widget...`, tools `Feature from transfer object` / `Column from transfer object`). Test: `willy@example.com` is rejected, `clone@crm.com` is accepted. Verified with judo-model-cli on a copy of the current tutorial model (esm/ui/transform pass). Source `01_domain_model.adoc` "Adding custom Data Types" › "Adding a specialized String type"; the page links `#adding-custom-data-types`.
   - *Test the Application*, *Conclusion*.
5. **Screenshot markers**: `// SCREENSHOT: tNN-<slug>.png — <what to capture>` at each place an image is wanted, same convention as `tutorial-text-fixes`.
6. **Designer dry-run is a task, not an assumption**: each new procedure is executed by the user in the current JUDO Designer before the chapter's task is ticked; discrepancies are fixed in the text in this change.

## Risks / Trade-offs

- [Designer UI editor terminology (widgets/containers) may differ from the guide] → dry-run task per chapter; headings may be renamed only if the designer uses different terms, in which case add an explicit `[#widgets]`-style anchor to keep old IDs.
- [JCL snippets for inputs/outputs may not validate] → dry-run must start the application, not just save the model.
- [Outline choices are editorial] → the user reviews these outlines before apply; adjusting an outline means updating this design first.
