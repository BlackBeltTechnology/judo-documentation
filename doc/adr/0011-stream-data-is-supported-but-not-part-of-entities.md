# 11. Stream data is supported but not part of entities

Date: 2018-08-07

## Status

Accepted (Joe, Rob)

## Context

Entities are referencing to large, binary data in some cases. How they are supported by JUDO platform?

## Decision

Large binary data is managed in a separate way. They should support stream access and stored in binary format.
Standards should be used if available (i.e. BLOB/binary store, MTOM, etc.)

## Consequences

Large data is stored as large objects in database (required native RDBMS calls). BLOB native data type can be used for small binary data only.

