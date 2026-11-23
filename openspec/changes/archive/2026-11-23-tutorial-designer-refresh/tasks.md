# Tasks

## 1. Infrastructure

- [x] 1.1 Create `docs/modules/ROOT/attachments/tutorial/` and `docs/modules/ROOT/partials/tutorial/`; verify both exist and are picked up by the local Antora build (no "unknown family" errors)
- [x] 1.2 Move the import procedure from `02_create_transfer_objects.adoc` into `partials/tutorial/import-previous-chapter.adoc` parameterised by `{prev-chapter}` / `{prev-zip}` with the `xref:attachment$tutorial/{prev-zip}[…]` link; full steps only when `:import-steps:` is set (Tutorial 2, anchor `#import-a-project`), otherwise one sentence linking to Tutorial 2; verify Tutorial 2 renders identically apart from the new link and Tutorials 3–8 show only the link sentence
- [x] 1.3 Add `asciidoc.attributes.tutorial-designer-version: '1.0.0.20260511'` to `docs/antora.yml` and the version sentence to `00_overview.adoc` Prerequisites; verify the built Overview shows the version
- [x] 1.4 Generate `shot-list.md` in this change dir from all `image::tutorial/` refs and `// SCREENSHOT:` markers (chapter, step, file name, capture note, `Status` keep/replace/new) plus capture conventions; verify the user has reviewed the Status column

## 2. Tutorial 1

- [x] 2.1 User walkthrough of Tutorial 1; `crm-tutorial-01.zip` delivered in `screenshots-inbox/t01/`. No `new`/`replace` shots (all Tutorial 1 rows `keep`), no wording drift reported
- [x] 2.2 No page change needed for Tutorial 1 in this change (no markers left; `keep` files byte-identical)

## 3. Tutorials 2–4

- [x] 3.1 Tutorial 2: partial included with `prev-chapter 1` and `:import-steps:`; `crm-tutorial-02.zip` delivered; no `new`/`replace` shots
- [x] 3.2 Tutorial 3: "download the model here" replaced by the partial (`prev-chapter 2`); `crm-tutorial-03.zip` delivered; no `new`/`replace` shots
- [x] 3.3 Tutorial 4: partial (`prev-chapter 3`); `crm-tutorial-04.zip` delivered; no `new`/`replace` shots

## 4. Tutorials 5–6

- [x] 4.1 Tutorial 5: partial (`prev-chapter 4`), 5 markers fulfilled with `t05-*.png` (inbox `t05-lead-summery-result.png` stored as `t05-lead-summary-result.png`), alt text = marker description; `crm-tutorial-05.zip` delivered
- [x] 4.2 Tutorial 6: partial (`prev-chapter 5`); 6 diagram images overwritten in place and markers turned back into `image::tutorial/<same name>` (inbox `crm_derived_acces_1.png` stored as `crm_derived_access_1.png`; `crm_user_customers.png` not captured — derived from the new `crm_user_leads.png` by adding the `customers` access edge and the `Customer` entry under the `User` actor); `crm-tutorial-6.zip` stored as `crm-tutorial-06.zip`

## 5. Tutorials 7–8

- [x] 5.1 Tutorial 7: partial (`prev-chapter 6`), 6 markers fulfilled with `t07-*.png`; `crm-tutorial-7.zip` stored as `crm-tutorial-07.zip`
- [x] 5.2 Tutorial 8: partial (`prev-chapter 7`), 5 markers fulfilled with `t08-*.png`; `crm-tutorial-8.zip` stored as `crm-tutorial-08.zip`; finished-project link (`crm-tutorial-08.zip`) added to the Conclusion

## 6. Integration check

- [x] 6.1 Scan tutorial sources: zero `// SCREENSHOT:` and zero `// VERIFY:` comments, all 69 `image::tutorial/` targets exist, no unreferenced file in `images/tutorial/`, every newly added image matches `t[0-9][0-9]-*.png` (the 6 Tutorial 6 `replace` files keep their names), `git diff --diff-filter=DR` empty for `images/tutorial/`
- [x] 6.2 Local Antora build (skill `judo-docs-local-antora-build`): no tutorial warnings; all 8 zip links and the `#import-a-project` links resolve; preview reviewed and accepted by the user as final
- [x] 6.3 Added size reported: `attachments/tutorial/` 74 MB (zips 01–05 ≈ 5 MB each, 06–08 ≈ 16.6 MB each, exported with build output); accepted by the user as delivered
- [x] 6.4 DOX closeout: `partials/tutorial/AGENTS.md` added; `pages/tutorial/AGENTS.md` rows updated and its header records the `attachments/tutorial/` zips (no `AGENTS.md` inside `attachments/` — Antora would publish it)

## Descoped (user decision: the reviewed preview is final)

- Descriptive alt text for existing (`keep`) images — their alt text stays as is (including duplicates such as "swagger demo app"); only images added or replaced by this change got descriptive alt text.
- Re-exporting the Tutorial 6–8 zips without build output.

## Workflow follow-up
- Archive last, after `tutorial-text-fixes` and `tutorial-fill-empty-chapters`.
