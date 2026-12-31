# jakarta-migration-guide Specification

## Purpose
TBD - created by archiving change karaf45-jakarta-runtime. Update Purpose after archive.

## Requirements

### Requirement: Migration guide for Karaf 4.5 and Jakarta
The Developer Guide SHALL contain a page that describes how to move an application from Karaf 4.4 and `javax` to Karaf 4.5 and `jakarta`. The page SHALL list the packages that change, the packages that stay, and the steps to regenerate, convert and rebuild a project.

#### Scenario: Custom code that uses JAX-RS
- **WHEN** a developer upgrades an application with custom code that imports `javax.ws.rs`
- **THEN** the guide names the new package and the command that converts it
- **AND** the conversion script can be downloaded from the page

#### Scenario: Custom code that uses only packages that stay
- **WHEN** a custom operation uses `javax.inject`, `javax.annotation` or `javax.transaction`
- **THEN** the guide says that these packages do not change

#### Scenario: Standalone application with docx4j
- **WHEN** an application without Karaf uses docx4j
- **THEN** the guide names the dependency `com.sun.xml.bind:jaxb-impl` and its version

### Requirement: The end of the Karaf 4.4 line is documented
The migration guide SHALL name the last releases for Karaf 4.4 and SHALL state that they get no fixes.

#### Scenario: Application that is not upgraded yet
- **WHEN** a reader wants to stay on Karaf 4.4
- **THEN** the guide lists the last version of the platform, the runtime and the project templates
- **AND** it says that there are no fixes for them

### Requirement: Examples use the Jakarta packages
Code and class names in the documentation SHALL use `jakarta.ws.rs`, `jakarta.servlet` and `jakarta.xml.bind`, except where the migration guide describes the old packages.

#### Scenario: Custom JAX-RS provider
- **WHEN** a reader opens the page about customizing REST services
- **THEN** the provider annotation is `jakarta.ws.rs.ext.Provider`
