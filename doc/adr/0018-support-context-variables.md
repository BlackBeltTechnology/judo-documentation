# 18. Support context variables

Date: 2018-08-08

## Status

Pending (Joe, Privi, Rob)

## Context

Expressions should reference context variables (aka global map entries) that must be scalar values. Expression should be contant value or navigation expression of an entity attribute.

## Decision

Context variables are managed as key-expression pairs. Navigation expression could be changed runtime. Keys must be items of special enumerations (annotated by 'context-variable=true').

## Consequences

Recursive references are not supported.
Splitting context variables to several enumerations is supported by the platform. 2 context variables are provided by default: CURRENT_TIMESTAMP, CURRENT_USER.

