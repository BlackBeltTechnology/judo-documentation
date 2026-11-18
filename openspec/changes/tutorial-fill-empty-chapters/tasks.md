# Tasks

## 1. Tutorial 5 – Operations

- [ ] 1.1 Write "Unmapped Transfer Objects" (`LeadReassignment` with `newSalesPerson` relation) in `05_operations.adoc`; verify by user dry-run in JUDO Designer that the TO is created as described
- [ ] 1.2 Write "Operation Inputs" (`reassignLeads` with `LeadReassignment` input + JCL body); verify by user dry-run that the model validates and the operation runs on a started app
- [ ] 1.3 Write "Operation Outputs" (`LeadSummary` TO + `leadSummary` operation); verify by user dry-run that the summary is returned
- [x] 1.4 Add "Test the Application" and "Conclusion" sections and `// SCREENSHOT:` markers; verify the chapter has no empty heading (`awk` scan: heading followed directly by heading)

## 2. Tutorial 6 – placeholder

- [x] 2.1 Replace `check ....` in `06_authentication.adoc` with `xref:user-guide/07_access_token.adoc[Access Token]`; verify the link resolves in the built site

## 3. Tutorial 7 – UI Design

- [x] 3.1 Add the standard page header (attributes include, `:idprefix:`, `:experimental:`, `:idseparator:`) and intro paragraph to `07_ui_design.adoc`; verify it matches the header of `06_authentication.adoc`
- [ ] 3.2 Write Widgets and Containers sections on the `Lead` TO; verify by user dry-run in the current designer
- [ ] 3.3 Write View, Form and Table sections (View/Edit page, Create page, `SalesPerson` table); verify by user dry-run
- [ ] 3.4 Add Menu Items section, "Test the Application", "Conclusion" and `// SCREENSHOT:` markers; verify by user dry-run that the started app shows the customised menu

## 4. Tutorial 8 – Advanced

- [ ] 4.1 Add standard page header + intro; expand "More on CRUD Settings" with the `customers` access delete-off procedure; verify by user dry-run that Delete disappears for the `User` actor
- [ ] 4.2 Write "Attribute Properties" (Required, Identifier, property/getter); verify by user dry-run
- [ ] 4.3 Write "Custom Data Types" (`Email` string type with RegExp on `SalesPerson.email`); verify by user dry-run that an invalid email is rejected on the form
- [x] 4.4 Add "Test the Application", "Conclusion" and `// SCREENSHOT:` markers; verify no empty heading remains

## 5. Integration check

- [x] 5.1 Scan `docs/modules/ROOT/pages/tutorial/*.adoc` for placeholders (`^\. \.\.\.$`, `\.\.\.\.$`, `TODO` outside `//` comments); verify zero matches
- [x] 5.2 Run `npm run generate`; verify no unresolved xref warnings for tutorial pages and that nav order Tutorials 5→8 renders
- [x] 5.3 Update directory `AGENTS.md` rows for touched tutorial files (DOX closeout); verify rows exist

## Workflow follow-up
- Archive after `tutorial-text-fixes` and before `tutorial-designer-refresh`.
