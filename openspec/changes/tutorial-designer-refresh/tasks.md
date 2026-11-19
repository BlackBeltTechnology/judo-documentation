# Tasks

## 1. Infrastructure

- [ ] 1.1 Create `docs/modules/ROOT/attachments/tutorial/` and `docs/modules/ROOT/partials/tutorial/`; verify both exist and are picked up by `npm run generate` (no "unknown family" errors)
- [ ] 1.2 Move the import procedure from `02_create_transfer_objects.adoc` into `partials/tutorial/import-previous-chapter.adoc` parameterised by `{prev-chapter}` / `{prev-zip}` with the `xref:attachment$tutorial/{prev-zip}[…]` link; verify Tutorial 2 renders identically apart from the new link
- [ ] 1.3 Add `asciidoc.attributes.tutorial-designer-version` to `docs/antora.yml` and the version sentence to `00_overview.adoc` Prerequisites; verify the built Overview shows the version
- [ ] 1.4 Generate `shot-list.md` in this change dir from all `image::tutorial/` refs and `// SCREENSHOT:` markers (chapter, step, file name, capture note, `Status` keep/replace/new — existing default `keep`, markers `new`) plus capture conventions; verify its row count equals refs + markers and the user has reviewed the Status column

## 2. Tutorial 1 (user captures; agent wires)

- [ ] 2.1 User drops Tutorial 1 `new`/`replace` shots and `crm-tutorial-01.zip` into `screenshots-inbox/t01/`; verify the zip imports into a clean workspace and the app starts
- [ ] 2.2 Replace Tutorial 1 markers with `image::tutorial/t01-*.png`, overwrite `replace` images in place, write descriptive alt text for all Tutorial 1 images, fix reported wording drift; verify no marker remains and `keep` files are byte-identical (`git diff --stat` shows no change for them)

## 3. Tutorials 2–4

- [ ] 3.1 Tutorial 2: include the partial (`prev-chapter 1`), add `new`/overwrite `replace` images, alt text, wording, export `crm-tutorial-02.zip`; verify import of `crm-tutorial-01.zip` + chapter steps reproduces `crm-tutorial-02.zip` state
- [ ] 3.2 Tutorial 3: replace "download the model here" with the partial (`prev-chapter 2`), add `new`/overwrite `replace` images, alt text, wording, export `crm-tutorial-03.zip`; verify same way
- [ ] 3.3 Tutorial 4: partial (`prev-chapter 3`), add `new`/overwrite `replace` images, alt text, wording, export `crm-tutorial-04.zip`; verify same way

## 4. Tutorials 5–6

- [ ] 4.1 Tutorial 5: partial (`prev-chapter 4`), fulfil the 5 markers from `tutorial-fill-empty-chapters`, overwrite `replace` images, alt text, wording (incl. the `// VERIFY:` items at 05:166/05:180 if not already resolved), export `crm-tutorial-05.zip`; verify same way
- [ ] 4.2 Tutorial 6: partial (`prev-chapter 5`), overwrite the 6 `replace` diagram images in place (re-taken from the Tutorial 5 end state, see shot list) and turn their `// SCREENSHOT:` markers back into `image::tutorial/<same name>` references, alt text, wording, export `crm-tutorial-06.zip`; verify login works with the zip's model

## 5. Tutorials 7–8

- [ ] 5.1 Tutorial 7: add partial (`prev-chapter 6`), fulfil the 6 markers, alt text, wording (incl. `// VERIFY:` 07:37/58/65/103), export `crm-tutorial-07.zip`; verify same way
- [ ] 5.2 Tutorial 8: add partial (`prev-chapter 7`), fulfil the 5 markers, alt text, wording (incl. `// VERIFY:` 08:66/88/91/110/117), export `crm-tutorial-08.zip`, add finished-project download at the end of the Conclusion; verify the end link resolves and the zip starts

## 6. Integration check

- [ ] 6.1 Scan tutorial sources: zero `// SCREENSHOT:` and zero `// VERIFY:` comments, every `image::tutorial/` target exists, every newly added image matches `t[0-9][0-9]-*.png` (the 6 Tutorial 6 `replace` files keep their names), no existing image renamed/deleted (`git diff --diff-filter=DR` empty for `images/tutorial/`), no unreferenced files, no duplicate alt text; verify via one script run
- [ ] 6.2 Run `npm run generate`; verify no missing image/attachment/xref warnings and spot-check downloads in `build/`
- [ ] 6.3 Report added repo size of `attachments/` + `images/tutorial/`; verify it is acceptable to the user
- [ ] 6.4 Update directory `AGENTS.md` rows for new/changed dirs (`attachments/tutorial`, `partials/tutorial`, tutorial pages) per DOX closeout; verify rows exist

## Workflow follow-up
- Archive last, after `tutorial-text-fixes` and `tutorial-fill-empty-chapters`.
