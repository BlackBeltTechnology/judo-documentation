# 10. Inheritance of facades is supported

Date: 2018-08-07

## Status

Accepted (Joe, Privi)

## Context

Inheritance and abstract entity types are supported by OData standard. Are they supported in JUDO PSM or not?

## Decision

Inheritance of facade and abstract facades should be supported.

## Consequences

Fields of a view could be extended by in inherited facade and operations of abstract classes are not allowed.
