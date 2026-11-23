# tutorial Specification

## Purpose
Defines what the JUDO Designer CRM tutorial (Tutorials 1–8) guarantees its readers: every chapter is complete, navigable, and accurate for the current JUDO Designer, so a beginner can build the CRM application end to end.

## Requirements

### Requirement: Tutorial 1 explains how to start and open the application
Tutorial 1 SHALL contain a "Start the Application" section with concrete, numbered steps that take a reader from a saved CRM model to the running application open in a browser, using the project's `judo.sh` command-line script. The section SHALL NOT contain placeholder steps.

#### Scenario: Prerequisites
- **WHEN** a reader reaches "Start the Application"
- **THEN** the section states that Docker must be installed and running and that `~/.m2/settings.xml` must hold credentials for the `judo-ng` repository and use it as a mirror

#### Scenario: Reader starts the CRM application
- **WHEN** a reader who completed the earlier Tutorial 1 sections follows the "Start the Application" steps
- **THEN** the steps cover saving the model, opening a terminal in the `CRM` project directory, running `./judo.sh generate`, running `./judo.sh build`, running `./judo.sh start`, and opening `http://localhost:8181` in the browser

#### Scenario: Model has a new actor
- **WHEN** the reader has added a new actor to the model since the last build (in Tutorial 1: the `Manager` actor)
- **THEN** the section tells the reader to run `./judo.sh generate` before `./judo.sh build`

#### Scenario: Build stops with checksum errors
- **WHEN** `./judo.sh build` stops with checksum errors, for example after the model changed
- **THEN** the section tells the reader to run `./judo.sh build -i` instead

#### Scenario: Reader stops the application
- **WHEN** a reader wants to stop the application or rebuild it after a model change
- **THEN** the section shows `./judo.sh stop` and how to rebuild and restart

### Requirement: Later chapters link to the start instructions
Every later-chapter sentence that tells the reader to start the application "as described in Tutorial 1" SHALL be a cross-reference to Tutorial 1's "Start the Application" section.

#### Scenario: Reader follows the start reference
- **WHEN** a reader clicks "Tutorial 1" in a "start the application as described in Tutorial 1" sentence in Tutorials 3, 4, 5, 6, 7 or 8
- **THEN** the browser lands on the "Start the Application" section of Tutorial 1

### Requirement: Cross-references target the chapter that covers the topic
A cross-reference to another tutorial chapter SHALL point to the chapter covering the referenced topic, and its link text SHALL name that chapter's number.

#### Scenario: UI design references
- **WHEN** a page references designing the user interface
- **THEN** the link targets Tutorial 7 (`07_ui_design.adoc`) and reads "Tutorial 7"

#### Scenario: Menu items note
- **WHEN** Tutorial 1 mentions the generated menu item of an access
- **THEN** it does not link to Tutorial 7 (no chapter covers menu customization)

#### Scenario: Attribute properties reference
- **WHEN** a page references learning more about attribute properties
- **THEN** the link targets Tutorial 8 (`08_advanced_topics.adoc`) and reads "Tutorial 8"

#### Scenario: Site build
- **WHEN** the documentation site is generated
- **THEN** no tutorial cross-reference is reported as unresolved

### Requirement: No tutorial section is empty
Every heading in Tutorials 1–8 SHALL be followed by explanatory prose and, where the section teaches a modeling task, a numbered procedure the reader can follow in JUDO Designer.

#### Scenario: Tutorial 5 operation sections
- **WHEN** a reader opens Tutorial 5
- **THEN** "Unmapped Transfer Objects", "Operation Inputs" and "Operation Outputs" each explain the concept and walk through adding it to the CRM model

#### Scenario: Tutorial 5 operations are mapped from the entity
- **WHEN** a reader follows "Operation Inputs" and "Operation Outputs"
- **THEN** `reassignLeads` and `leadSummary` are created as INSTANCE operations on the `SalesPerson` entity and mapped to the `SalesPerson` transfer object, and the members of `LeadReassignment` and `LeadSummary` are transient

#### Scenario: Tutorial 7 UI design
- **WHEN** a reader opens Tutorial 7
- **THEN** Widgets, Containers, View, Form and Table sections each contain prose and a procedure applied to a CRM transfer object

#### Scenario: Tutorial 8 advanced topics
- **WHEN** a reader opens Tutorial 8
- **THEN** it contains hands-on sections for CRUD settings, attribute properties and custom data types

### Requirement: No placeholder text in the tutorial
Tutorial pages SHALL NOT contain placeholder text such as `...` steps, `....` link stubs, or `TODO` markers in rendered output.

#### Scenario: Tutorial 6 authentication note
- **WHEN** a reader reaches the authentication note in Tutorial 6
- **THEN** it links to the Designer Guide page on access tokens instead of `check ....`

#### Scenario: Source scan
- **WHEN** the tutorial sources are scanned for `^\. \.\.\.$`, `\.\.\.\.$` and `TODO` outside comments
- **THEN** no match is found

### Requirement: Chapters build one continuous CRM model
Each chapter's procedures SHALL start from the final model state of the previous chapter and leave a well-defined final state that validates and starts in JUDO Designer.

#### Scenario: Chapter continuity
- **WHEN** a reader completes Tutorial N (N = 5, 7, 8) starting from the end state of Tutorial N−1
- **THEN** the model validates, the application starts, and the chapter's "Test the Application" steps succeed

#### Scenario: Tutorial 6 starts from the new Tutorial 5 end state
- **WHEN** a reader starts Tutorial 6 with the Tutorial 5 end state (including `LeadReassignment`, `LeadSummary`, `reassignLeads`, `leadSummary`)
- **THEN** the steps and the re-taken screenshots match what the reader sees (including the Tutorial 5 additions on the `SalesPerson Diagram`), the model validates, and the `User` application starts

#### Scenario: Chapter closure
- **WHEN** a reader finishes Tutorial 5, 7 or 8
- **THEN** the chapter ends with "Test the Application" and "Conclusion" sections listing what was learned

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
