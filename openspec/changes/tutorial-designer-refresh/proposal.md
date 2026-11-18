# Proposal

## Why

New and rewritten tutorial steps (`tutorial-text-fixes`, `tutorial-fill-empty-chapters`) have no screenshots yet — only `// SCREENSHOT:` markers. Chapters 2–6 promise "download the model here" without a link or file, so a reader who skips a chapter cannot continue. Both fixes come from the same activity — one walkthrough of the tutorial in the current designer — so they ship together.

## What Changes

- **Starter zips**: at the beginning of Tutorials 2–8, a download of the previous chapter's final CRM project (`crm-tutorial-NN.zip`, NN = previous chapter). No zip for Tutorial 1. Tutorial 8 additionally offers the finished project (`crm-tutorial-08.zip`) at its end.
- **Shared import steps**: the import procedure, today written only in Tutorial 2, moves to one AsciiDoc partial included by every chapter 2–8 with the chapter's zip name.
- **Missing screenshots**: every `// SCREENSHOT:` marker left by the two earlier changes is replaced with a new image captured by the user in the current designer, named `tNN-<slug>.png`. Existing screenshots stay as they are; only images the user flags `replace` in the shot list are overwritten in place under their existing file name.
- **Alt text**: every tutorial image gets descriptive alt text (replacing copy-pasted text such as "swagger demo app").
- **Designer version pin**: the Overview states which JUDO Designer version the tutorial steps were verified against.
- **Wording re-verification**: step wording (palette names, dialog titles, menus) is corrected wherever the user reports drift.

## Capabilities

### New Capabilities
<!-- none -->

### Modified Capabilities
- `tutorial`: adds requirements for per-chapter starter downloads, single-source import instructions, no missing screenshots, stable existing screenshots, a stated verified designer version, and descriptive alt text. (Capability introduced by `tutorial-text-fixes`.)

## Impact

- New: `docs/modules/ROOT/attachments/tutorial/crm-tutorial-01..08.zip`, `docs/modules/ROOT/partials/tutorial/import-previous-chapter.adoc`
- Modified: all `docs/modules/ROOT/pages/tutorial/*.adoc`; `docs/antora.yml` (component attribute for designer version)
- Added: new `docs/modules/ROOT/images/tutorial/tNN-*.png` for marked steps; overwritten in place (same name): only images flagged `replace`. No image is renamed or deleted.
- Manual inputs from the user (via `screenshots-inbox/tNN/`): the missing screenshots, optional replacements, and one exported project zip per chapter, produced in the current JUDO Designer.
- Ordering: last of the three; requires `tutorial-fill-empty-chapters` so chapters 5, 7, 8 have final states to export.
