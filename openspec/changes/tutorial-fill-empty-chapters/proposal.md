# Proposal

## Why

Three tutorial chapters ship with empty headings: Tutorial 5 ends in three blank sections, Tutorial 7 (UI Design) is five blank headings, and Tutorial 8 (Advanced) holds a single note. Tutorial 6 links "For more information on authentication check ....". Readers hit dead ends exactly where the learning path should go deeper, and the per-chapter project zips (`tutorial-designer-refresh`) cannot be produced until each chapter has a defined final state.

## What Changes

- **Tutorial 5 – Operations**: write "Unmapped Transfer Objects", "Operation Inputs", "Operation Outputs" as a continuation of the CRM storyline (reassigning a leaving `SalesPerson`'s open `Leads`; returning a lead summary).
- **Tutorial 6 – Authentication**: replace the `check ....` placeholder with a link to the Designer Guide.
- **Tutorial 7 – UI Design**: write Widgets, Containers, View, Form, Table, and add "Menu Items" (Tutorial 1 already promises menu customization here), applied to the CRM transfer objects.
- **Tutorial 8 – Advanced**: expand "More on CRUD Settings" into a hands-on section; add "Attribute Properties" (Tutorial 1 promises it) and "Custom Data Types" (an `Email` string type for `SalesPerson.email`).
- Every new chapter ends with "Test the Application" and "Conclusion" sections matching chapters 1–6.
- Screenshot positions are marked with `// SCREENSHOT:` comments; images are captured in `tutorial-designer-refresh`.

## Capabilities

### New Capabilities
<!-- none -->

### Modified Capabilities
- `tutorial`: adds requirements that no chapter has empty sections or placeholder text, and that new content continues the CRM model. (Capability introduced by `tutorial-text-fixes`.)

## Impact

- `docs/modules/ROOT/pages/tutorial/05_operations.adoc`, `06_authentication.adoc`, `07_ui_design.adoc`, `08_advanced_topics.adoc`
- Content sources: `user-guide/application_modeling/01_domain_model.adoc`, `02_service_model.adoc`, `04_jcl.adoc`, `06_user_interface.adoc`, `user-guide/07_access_token.adoc`.
- Needs a subject-matter check in the current JUDO Designer (the user) for every new procedure.
- Ordering: after `tutorial-text-fixes`, before `tutorial-designer-refresh` (whose zips for chapters 5–8 depend on these final states).
