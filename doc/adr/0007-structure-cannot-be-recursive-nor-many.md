# 7. Structure cannot be recursive nor many

Date: 2018-08-07

## Status

Accepted (Joe, Privi, Rob)

## Context

Structure is a special container (of fields) that cannot be used standalone (no lifecycle).

## Decision

Recursive structures are not supported. Multiplicity of a structure role must be at most 1.

## Consequences

Recursive or many relations must be modeled as an entity.

