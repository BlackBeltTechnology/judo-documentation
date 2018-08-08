# 13. Type of IDs are UUID

Date: 2018-08-07

## Status

Accepted (Joe, Rob)

## Context

IDs of entities are not part of JUDO PSM models. They should be added by platform and type can be numeric (64 bit) or UUID (128 bit).

## Decision

Type of IDs is UUID. Getting new IDs need no (central) sequence. ID have to be part of JUDO runtime (Ecore) model.

## Consequences

Native data type representation should be applied because of performance overhead of String representation.

