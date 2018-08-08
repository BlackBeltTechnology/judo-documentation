# 14. Composite primary keys are not supported

Date: 2018-08-07

## Status

Accepted (Joe, Privi, Rob)

## Context

Composite primary keys are supported by both databases and OData standard.

## Decision

JUDO platform does not support composite primary keys.

## Consequences

ID attribute should be used instead in those cases.

