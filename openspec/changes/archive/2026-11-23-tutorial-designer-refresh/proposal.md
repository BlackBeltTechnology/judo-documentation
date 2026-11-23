# Proposal

## Why

New and rewritten tutorial steps (`tutorial-text-fixes`, `tutorial-fill-empty-chapters`) have no screenshots yet — only `// SCREENSHOT:` markers. Chapters 2–6 promise "download the model here" without a link or file, so a reader who skips a chapter cannot continue. Both fixes come from the same activity — one walkthrough of the tutorial in the current designer — so they ship together.

## What Changes

- **Starter zips**: at the beginning of Tutorials 2–8, a download of the previous chapter's final CRM project (`crm-tutorial-NN.zip`, NN = previous chapter). No zip for Tutorial 1. Tutorial 8 additionally offers the finished project (`crm-tutorial-08.zip`) at its end.
- **Shared import steps**: the import procedure, today written only in Tutorial 2, moves to one AsciiDoc partial included by every chapter 2–8 with the chapter's zip name. Only Tutorial 2 (the first download) shows the full procedure; Tutorials 3–8 show the download link plus one sentence linking to the steps in Tutorial 2.
- **Missing screenshots**: every `// SCREENSHOT:` marker left by the two earlier changes is fulfilled with an image captured by the user in the current designer. Markers for new content get new files named `tNN-<slug>.png`. The 6 Tutorial 6 diagram markers keep their existing file names: those files are overwritten in place (`replace`) and the markers turn back into `image::` references. Other existing screenshots stay as they are unless the user flags them `replace`. `crm_user_customers.png` was not captured: it is derived from the new `crm_user_leads.png` by adding the `customers` access.
- **Alt text**: every image added or replaced by this change gets descriptive alt text (the marker description). Alt text of untouched (`keep`) images is not changed.
- **Designer version pin**: the Overview states which JUDO Designer version the tutorial steps were verified against (`1.0.0.20260511`).
- **Wording re-verification**: step wording was re-checked in the designer walkthrough (applied under `tutorial-fill-empty-chapters`); no further wording changes.
- **Final state**: the locally built preview reviewed by the user is the final result; this change plans no further page changes.

## Capabilities

### New Capabilities
<!-- none -->

### Modified Capabilities
- `tutorial`: adds requirements for per-chapter starter downloads, import instructions shown once (Tutorial 2) and linked from later chapters, no missing screenshots, stable existing screenshots, a stated verified designer version, and descriptive alt text for added/replaced images. (Capability introduced by `tutorial-text-fixes`.)

## Impact

- New: `docs/modules/ROOT/attachments/tutorial/crm-tutorial-01..08.zip`, `docs/modules/ROOT/partials/tutorial/import-previous-chapter.adoc`
- Modified: `docs/modules/ROOT/pages/tutorial/00_overview.adoc` and `02`–`08_*.adoc` (Tutorial 1 unchanged); `docs/antora.yml` (component attribute for designer version)
- Added: new `docs/modules/ROOT/images/tutorial/tNN-*.png` for `new` markers; overwritten in place (same name): images flagged `replace`, including the 6 Tutorial 6 diagram images now marked with `// SCREENSHOT:`. No image is renamed or deleted.
- Manual inputs from the user (via `screenshots-inbox/tNN/`): the missing screenshots, optional replacements, and one exported project zip per chapter, produced in the current JUDO Designer. Zips are stored as delivered (01–05 ≈ 5 MB, 06–08 ≈ 16.6 MB incl. build output; 74 MB total), accepted by the user.
- Ordering: last of the three; requires `tutorial-fill-empty-chapters` so chapters 5, 7, 8 have final states to export.
