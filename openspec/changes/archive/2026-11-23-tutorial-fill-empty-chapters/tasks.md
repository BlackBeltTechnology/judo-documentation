# Tasks

## 1. Tutorial 5 – Operations

- [x] 1.1 Write "Unmapped Transfer Objects" (`LeadReassignment` with transient `1..1` `newSalesPerson` relation; `LeadSummary` with transient `openLeads`/`openValue`) in `05_operations.adoc`; verify by user dry-run in JUDO Designer that both TOs and the transient members are created as described
- [x] 1.2 Write "Operation Inputs" (INSTANCE action `reassignLeads` on the `SalesPerson` entity, `1..1` `LeadReassignment` input, body `for (openLead in this.leads!filter(lead | not lead.closed)) { openLead.salesPerson = mutable input.newSalesPerson }` + `this.setInactive()`, mapped to the `SalesPerson` TO); verify by user dry-run: (a) the Input tab controls New input / Target `...` / Cardinality (05:166), (b) the mapped operation inherits the `LeadReassignment` input (05:180), (c) the model validates and the action runs on a started app; then delete both `// VERIFY:` lines
- [x] 1.3 Write "Operation Outputs" (INSTANCE function `leadSummary` on the `SalesPerson` entity returning `LeadSummary`, mapped to the `SalesPerson` TO); verify by user dry-run that Jordan shows 2 / 732 and, after reassigning, Willy shows 3 / 1232
- [x] 1.4 Add "Test the Application" and "Conclusion" sections and `// SCREENSHOT:` markers; verify the chapter has no empty heading (`awk` scan: heading followed directly by heading)

## 2. Tutorial 6 – placeholder

- [x] 2.1 Replace `check ....` in `06_authentication.adoc` with `xref:user-guide/07_access_token.adoc[How to get attributes from access token]`; verify the link resolves in the built site

- [x] 2.2 Update `06_authentication.adoc` for the Tutorial 5 end state, keeping the authentication logic and steps (no diagram cleanup): "SalesPerson Diagram" wording, `init` rationale; verify the page builds without warnings
- [x] 2.3 User dry-run of Tutorial 6 in JUDO Designer on the Tutorial 5 end state; verify the model validates and login as `loman@crm.com` works

## 3. Tutorial 7 – UI Design

- [x] 3.1 Add the standard page header (attributes include, `:idprefix:`, `:experimental:`, `:idseparator:`) and intro paragraph to `07_ui_design.adoc`; verify it matches the header of `06_authentication.adoc`
- [x] 3.2 Write Widgets and Containers sections on the `Lead` TO; verify by user dry-run in the current designer: (a) Open submenu item names View / Edit Page, Form Page, Table Page (07:37), (b) menu path for adding a group to a page (07:58), (c) where a group's horizontal/vertical direction is set (07:65); fix the text and delete the `// VERIFY:` lines
- [x] 3.3 Write View (SalesPerson title from `lastName`), Form (`Lead` Form Page: delete `closed`, label `New Lead`) and Table (`SalesPerson` Table Page: label `Sales Team`, column `Success rate`) sections, each opened via right-click TO › Open › …; verify by user dry-run, including how a widget is removed from the Form page (07:103); delete the `// VERIFY:` line
- [x] 3.4 Add "Test the Application", "Conclusion" and `// SCREENSHOT:` markers; verify by user dry-run that the started app shows the changed labels, groups, titles and the Form page without `closed`; Tutorial 1 no longer points to menu customization in Tutorial 7

## 4. Tutorial 8 – Advanced

- [x] 4.1 Add standard page header + intro; expand "More on CRUD Settings" with the `Manager` `customers` access delete-off procedure; verify by user dry-run that Delete disappears for the `Manager` actor while Create/Edit remain, and how the `Manager` application is opened once the `User` actor exists (08:66); delete the `// VERIFY:` line
- [x] 4.2 Write "Attribute Properties" (Name, Datatype, Required, Identifier, Attribute type stored/derived, Getter expression) with the identifier test; verify by user dry-run that creating `Willy Clone` with `loman@crm.com` as `Manager` is rejected
- [x] 4.3 Write "Custom Data Types" (create the Datatype Table if missing: `CRM : Model` › New Representation › DataTypeTable, "New DataTypeTable" dialog, default name `Datatype Table`, OK; `CompanyEmail` string type accepting only `@crm.com`, set on the `SalesPerson.email` entity attribute; old mapped TO `email` deleted and re-created by dragging; `User` EMAIL claim re-added; `email` widget re-added to the Form, View / Edit and Table pages via Create widget...); verify with judo-model-cli that the model passes, and by user dry-run that `willy@example.com` is rejected and `clone@crm.com` accepted on the Form page; user dry-run also confirms: (a) exact label of `CRM : Model` › New Representation › DataTypeTable (08:88), (b) whether the Datatype Table opens automatically after OK (08:91), (c) menu path for deleting the mapped `email` from the model, not only from the diagram (08:110), (d) the selection dialog of Create widget... › Feature from transfer object (08:117); delete the `// VERIFY:` lines
- [x] 4.4 Add "Test the Application", "Conclusion" and `// SCREENSHOT:` markers; verify no empty heading remains

## 5. Integration check

- [x] 5.1 Scan `docs/modules/ROOT/pages/tutorial/*.adoc` for placeholders (`^\. \.\.\.$`, `\.\.\.\.$`, `TODO` outside `//` comments); verify zero matches
- [x] 5.2 Run `npm run generate`; verify no unresolved xref warnings for tutorial pages and that nav order Tutorials 5→8 renders
- [x] 5.3 Update directory `AGENTS.md` rows for touched tutorial files (DOX closeout); verify rows exist
- [x] 5.4 After all dry-runs, verify `grep -n '// VERIFY:' docs/modules/ROOT/pages/tutorial/*.adoc` returns nothing

## Closure
- All dry-runs were done in the designer walkthrough (commit `bec6d38`, screenshots and per-chapter zips delivered via `screenshots-inbox/`); the text it produced is final. The remaining `// VERIFY:` comment lines (05: 2, 07: 4, 08: 5) were deleted without any change to the rendered pages (built HTML byte-identical). No further page changes are planned under this change.

## Workflow follow-up
- Archive after `tutorial-text-fixes` and before `tutorial-designer-refresh`.
