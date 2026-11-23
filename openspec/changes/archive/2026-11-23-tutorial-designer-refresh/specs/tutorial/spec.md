# Spec Delta

## ADDED Requirements

### Requirement: Chapters 2–8 offer the previous chapter's final project
Each of Tutorials 2–8 SHALL begin with a download link to a zip of the CRM project in its state at the end of the previous chapter. Tutorial 1 SHALL NOT offer a starter zip.

#### Scenario: Reader skips ahead
- **WHEN** a reader opens Tutorial N (2 ≤ N ≤ 8) and downloads its starter zip
- **THEN** importing it into JUDO Designer yields the model as it stands at the end of Tutorial N−1, which validates and starts

#### Scenario: Tutorial 1
- **WHEN** a reader opens Tutorial 1
- **THEN** no starter download is offered

#### Scenario: Link resolves
- **WHEN** the documentation site is generated
- **THEN** every tutorial download link resolves to an attachment that exists

### Requirement: Tutorial 8 offers the finished project
Tutorial 8 SHALL end with a download link to the CRM project in its final state after Tutorial 8.

#### Scenario: Reader compares results
- **WHEN** a reader finishes Tutorial 8 and downloads the finished project
- **THEN** importing it yields a model that validates, starts, and matches the chapter's described end state

### Requirement: Import instructions appear once
The step-by-step procedure to import a downloaded project SHALL appear only in Tutorial 2, the first chapter that offers a download. Tutorials 3–8 SHALL offer their download link with a single sentence that links to the procedure in Tutorial 2.

#### Scenario: Reader of a later chapter imports a zip
- **WHEN** a reader opens the download sentence of Tutorials 3–8
- **THEN** it links the chapter's zip and the import procedure in Tutorial 2 (`#import-a-project`), and the procedure itself is not repeated

#### Scenario: Instructions change
- **WHEN** the import procedure is edited once in the partial
- **THEN** Tutorial 2 shows the change and Tutorials 3–8 still link to it

### Requirement: Every illustrated step has its screenshot
Every place in the tutorial marked for a screenshot SHALL show an image captured in the current JUDO Designer (or derived from such a capture), and every image a tutorial page references SHALL exist.

#### Scenario: No missing images
- **WHEN** the tutorial sources are scanned
- **THEN** no `// SCREENSHOT:` marker remains and every `image::` target exists in the tutorial image directory

#### Scenario: New image naming
- **WHEN** a screenshot is added for a previously marked step in Tutorial NN that has no existing image
- **THEN** its file is named `tNN-<slug>.png`; a marker that names an existing image is fulfilled by overwriting that file in place

### Requirement: Existing screenshots keep their place and name
Existing tutorial screenshots SHALL remain unchanged unless explicitly flagged for replacement; a replaced screenshot SHALL keep its existing file name so published image URLs stay valid.

#### Scenario: Image not flagged
- **WHEN** an existing image is marked `keep` in the shot list
- **THEN** its file and every reference to it are unchanged

#### Scenario: Image flagged for replacement
- **WHEN** an existing image is marked `replace` and a new capture is supplied
- **THEN** the file is overwritten in place under the same name and, once the capture is in, the page references it with the same `image::tutorial/<name>` target as before

### Requirement: Overview states the verified designer version
The Tutorial Overview SHALL state the JUDO Designer version against which the tutorial steps were verified.

#### Scenario: Reader checks their version
- **WHEN** a reader opens the Tutorial Overview
- **THEN** it names the JUDO Designer version the steps were verified with

### Requirement: Added and replaced tutorial images have descriptive alt text
Every tutorial image added or replaced by this change SHALL have alt text describing what it shows in the context of its step. Alt text of untouched (`keep`) images is unchanged.

#### Scenario: Screen-reader user
- **WHEN** a screen reader announces an image added or replaced by this change
- **THEN** the alt text describes that image's content (e.g. "Widget tab of the probability widget with the label Probability (%)"), not a generic or copied label
