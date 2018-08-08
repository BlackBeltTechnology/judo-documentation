# 12. Timestamp value are stored in both native and text format

Date: 2018-08-07

## Status

Accepted (Joe, Rob)

## Context

There are several problems on how timestamp data is managed/stored and which functions are provided by storage (RDBMS) and how data can be mapped between application layers.

## Decision

1. Timestamp values are stored in UTC that is converted by previuos (Java) layer.
2. A text field is also added for each timestamp fields storing value in standard text format containing both IANA and offset parts.
3. Current timestamp functions are not allowed in database layer because migrating database is difficult in that case (ie. moving servers to different time zone, changing locale of an environment). Caller (Java layer) should pass current timestamp value similar to other data if needed by persistence layer.
4. TIMESTAMP WITHOUT TIME STAMP database type should be used (so values will not have time zone / offset info if returned by database)

## Consequences

Ordering and filtering timestamp values can use fields having native database types and response of views could be based on textual representation.

