# 17. ID value is inherited

Date: 2018-08-08

## Status

Accepted (Joe, Rob)

## Context

ID attribute is added to runtime (Ecore) model automatically. What ID valud is used by super type?

## Decision

ID is inherited, all super types will use (and store) the same ID value.

## Consequences

Database tables could be JOINed easily using the same key even on multiple inheritance too. Global identifier (UUID or global sequence) is required (A <|--- C ---|> B <|--- E ---|> D).
