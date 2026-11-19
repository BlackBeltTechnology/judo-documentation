# Spec Delta

## Purpose

Defines what the JUDO Designer CRM tutorial (Tutorials 1–8) guarantees its readers: every chapter is complete, navigable, and accurate for the current JUDO Designer, so a beginner can build the CRM application end to end.

## ADDED Requirements

### Requirement: Tutorial 1 explains how to start and open the application
Tutorial 1 SHALL contain a "Start the Application" section with concrete, numbered steps that take a reader from a saved CRM model to the running application open in a browser, using the project's `judo.sh` command-line script. The section SHALL NOT contain placeholder steps.

#### Scenario: Prerequisites
- **WHEN** a reader reaches "Start the Application"
- **THEN** the section states that Docker must be installed and running, that Linux and macOS are supported, and that `~/.m2/settings.xml` must hold credentials for the `crm-distribution` repository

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
