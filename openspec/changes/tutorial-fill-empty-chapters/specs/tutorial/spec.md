# Spec Delta

## ADDED Requirements

### Requirement: No tutorial section is empty
Every heading in Tutorials 1–8 SHALL be followed by explanatory prose and, where the section teaches a modeling task, a numbered procedure the reader can follow in JUDO Designer.

#### Scenario: Tutorial 5 operation sections
- **WHEN** a reader opens Tutorial 5
- **THEN** "Unmapped Transfer Objects", "Operation Inputs" and "Operation Outputs" each explain the concept and walk through adding it to the CRM model

#### Scenario: Tutorial 7 UI design
- **WHEN** a reader opens Tutorial 7
- **THEN** Widgets, Containers, View, Form, Table and Menu Items sections each contain prose and a procedure applied to a CRM transfer object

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

#### Scenario: Chapter closure
- **WHEN** a reader finishes Tutorial 5, 7 or 8
- **THEN** the chapter ends with "Test the Application" and "Conclusion" sections listing what was learned
