# 9. Structures must be containments

Date: 2018-08-07

## Status

Accepted (Joe, Rob)

## Context

There are a few derived attributed in Ecore runtime model that must be filled.

## Decision

Structures must be containment in runtime models (because of no separate lifecycle).

## Consequences

Features of derived attribute are applied to application PSMs, ie. ON DELETE CASCADE is added because of containment flag.
Structure _relations_ also have a discriminator annotation (embedded=true) that can be checked (that annotation is not added to containment relationship of entities).

