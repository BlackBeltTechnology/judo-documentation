# 15. Facade supports group by root entity only

Date: 2018-08-08

## Status

Accepted (Joe, Privi)

## Context

Facade in JUDO PSM supports aggregated functions. OData supports generic queries but aggregating on different path expressions could be difficult/slow.

## Decision

Grouping is supported only on entity type of root facade.

## Consequences

Group by functions on path expressions (not on root entity) will be covered by reporting features.

