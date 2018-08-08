# 8. Packages can be embedded

Date: 2018-08-07

## Status

Accepted (Joe, Privi, Rob)

## Context

Namespaces (models and packages) can aggregate other packages.

## Decision

Embedded packages are stored/aggregated by container namespace (package or model). They are not flatten in JUDO PSM model.

## Consequences

Dot (.) character is not allowed in package names.
