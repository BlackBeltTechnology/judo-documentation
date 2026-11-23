# Design

## Context

- `images/tutorial/` holds 53 files; 47 distinct ones are referenced via `image::` from `pages/tutorial/*.adoc` (29 in Tutorial 1), and the remaining 6 (Tutorial 6 diagrams) are named in `// SCREENSHOT:` markers until they are re-captured, under `images/tutorial/` with mixed naming (`crm_dashboard.png`, `t3-2-3.png`, …). Alt text is often derived from file names or copy-pasted ("swagger demo app").
- After `tutorial-text-fixes` and `tutorial-fill-empty-chapters`, the pages also contain `// SCREENSHOT: tNN-<slug>.png — <description>` markers for new content. Tutorial 6 additionally has 6 markers with existing file names (`crm_new_diagram.png`, `email_attribute.png`, `crm_principal.png`, `crm_derived_access_1.png`, `crm_user_leads.png`, `crm_user_customers.png`) for images to be replaced in place.
- Import steps (Delete old project → File › Import › Existing Projects into Workspace › Select archive file) exist only in `02_create_transfer_objects.adoc` (~lines 18–45). Chapters 3–6 say "download the model here" with no link; 7–8 say nothing.
- Antora 3.1.2 supports the `attachments` family (`xref:attachment$…`) and `partials` (`include::partial$…`). No `attachments/` or `partials/` dir exists in `docs/modules/ROOT/` yet. `docs/antora.yml` has no `asciidoc.attributes`.
- Screenshots and project exports are produced manually by the user in the current JUDO Designer.

## Goals / Non-Goals

**Goals:**
- One walkthrough per chapter yields: the missing screenshots (markers) for that chapter, any replacements the user flags, the chapter's final project zip, and optional wording-drift notes.
- Leave existing screenshots and their file names untouched unless flagged.

**Non-Goals:**
- New tutorial content (owned by `tutorial-fill-empty-chapters`).
- Automating screenshot capture.
- Re-capturing existing screenshots that are still fine (user decision).

## Decisions

1. **Zip naming = state at end of chapter.** `attachments/tutorial/crm-tutorial-NN.zip` holds the project after Tutorial NN. Chapter N links `crm-tutorial-(N−1).zip`; Tutorial 8 also links `crm-tutorial-08.zip` at the end. Naming by *end state* (not "starter for N") keeps one file per state and makes the T8 finished-project link fall out naturally.
2. **Zip format** = JUDO Designer/Eclipse `File › Export › General › Archive File` of the `CRM` project, so it imports with the existing "Select archive file" steps. Zips are stored as the user exported them; the 06–08 exports include build output (≈ 16.6 MB each), accepted by the user rather than re-exported.
3. **Single-source import steps** in `partials/tutorial/import-previous-chapter.adoc`. Each chapter sets `:prev-chapter: N` and `:prev-zip: crm-tutorial-0N.zip` then `include::partial$tutorial/import-previous-chapter.adoc[]`. The partial renders the download link `xref:attachment$tutorial/{prev-zip}[Download the result of Tutorial {prev-chapter}]` followed by the import procedure moved from Tutorial 2. The procedure renders only when the chapter also sets `:import-steps:` (Tutorial 2 only), under anchor `#import-a-project`; without it the partial renders one sentence: download link + "import it as described in xref:tutorial/02_create_transfer_objects.adoc#import-a-project[Tutorial 2]". Alternatives rejected: copy steps into each chapter (7 copies drift); full procedure on every page (user: repetitive).
4. **Image naming.** New images (fulfilling markers) are `images/tutorial/tNN-<kebab-slug>.png` (two-digit chapter, slug describes content, e.g. `t05-unmapped-tos.png`) — the name already proposed in each marker. Existing images are never renamed or deleted; a flagged replacement overwrites the file in place, so references and published URLs stay valid. Alternative "rename everything" rejected by the user: it touches fine images and breaks URLs.
5. **Shot list first, with a status column.** Before the user captures anything, generate `openspec/changes/tutorial-designer-refresh/shot-list.md`: per chapter, every current `image::` reference and every `// SCREENSHOT:` marker, with file name, the step it illustrates, a capture note, and `Status` ∈ {`keep`, `replace`, `new`}. Defaults: existing images `keep`, `tNN-*` markers `new`; markers that carry an existing file name (Tutorial 6) are `replace`. The user flips rows to `replace` as needed; only `new` and `replace` rows are captured. Inputs arrive in `screenshots-inbox/tNN/` (git-excluded staging); the agent identifies each image by viewing it and maps it to its row.
6. **Capture conventions** (recorded in the shot list): same designer window size and theme for all shots, PNG, cropped to the relevant area (full window only for overview shots), no personal data in paths/titles.
7. **Designer version attribute.** Add to `docs/antora.yml`:
   ```yaml
   asciidoc:
     attributes:
       tutorial-designer-version: '1.0.0.20260511'
   ```
   and in `00_overview.adoc` → Prerequisites: "The steps of this tutorial were verified with JUDO Designer {tutorial-designer-version}. Some screenshots may show an earlier version of the designer." Single place to bump next time.
8. **Wording drift** reported by the user (`screenshots-inbox/tNN/notes.txt`) is fixed in the same chapter task, not batched at the end, so each chapter is internally consistent when ticked.

9. **Missing capture filled by derivation.** `crm_user_customers.png` was not delivered; it is `crm_user_leads.png` plus the `customers` access edge (line, arrow, `«access»`, `[0..*]` copied from the `leads` access) and the `Customer` entry under the `User` actor (Ubuntu font, matched size/colour).
10. **Alt text scope.** Only images added or replaced by this change get descriptive alt text (the marker description). Existing `keep` images keep their alt text — changing it is out of scope once the user accepted the preview as final.
11. **Freeze.** The locally built preview reviewed by the user is the final result; no further page changes are planned under this change.

## Risks / Trade-offs

- [Large binary zips/images bloat the repo] → size reported in the integration task (74 MB of zips); accepted by the user as delivered.
- [A later content fix to an earlier chapter invalidates later zips] → walk chapters strictly in order 1→8 and re-export downstream zips if an upstream model changes.
- [Tutorial mixes old and new designer looks] → accepted by the user; Overview note explains it; any image can later be flagged `replace` without touching references.
- [Designer version changes again soon] → shot list with status column + version attribute make the next refresh a repeatable run.
