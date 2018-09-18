# 20. Empty directories and modules are not stored

Date: 2018-09-06

## Status

Accepted (Joe, Rob)

## Context

There are many empty directories (containing only a zero length .gitignore file) and Maven modules without sources/resources in JUDO 1.

## Decision

Empty directories and modules are not supported so creating all directories and adding a .gitignore into them is not recommended.

## Consequences

All directories and modules have some content and no modules with unclear reason will be created.
