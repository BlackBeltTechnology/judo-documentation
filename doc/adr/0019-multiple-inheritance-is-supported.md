# 19. Multiple inheritance is supported

Date: 2018-08-09

## Status

Accepted (Joe, Privi, Rob)

## Context

Several problems should be solved if multiple inheritance is enabled. How it is handled by JUDO models?

## Decision

Multiple inheritance is supported in JUDO models but with the following constraints only:

* naming collision: multiple inheritance is not allowed on super types that have attributes/operations with the same name
* multiple inheritance is supported also from external models but custom implementation (belonging to source model) should be checked/fixed by developer (if it is also a dependency)

## Consequences

* name should be changed in either model by modeler if multiple inheritance is a requirement
* another soulution to fix naming collision is creating proxy class with derived attributes (ie. both Person and Company entities have name attribute but they are imported from separate external models that cannot be touched)
