# 16. Data type of facade path expressions must be filled in JUDO PSM

Date: 2018-08-08

## Status

Accepted (Joe, Rob)

## Context

Path expression of Facade.properties has a data type that is a derived attribute.

## Decision

Data type of path exression must be filled in JUDO PSM. Validation and fixing models will be easier if setting that derived attribute is required.

## Consequences

EVL must check data type consistency of navigation expressions.

