# 4. OData navigation URIs as filters

Date: 2018-06-20

## Status

Proposed

## Context

OData navigation properties need to be supported but similar expressions can be defined using OData filters too.

## Decision

Navigation URIs will be transformed to filter expressions (similar to filter URI parameter) so the same implementation
can be used.

## Consequences

Fetching a given entity (identified by a key) should support additional filter expression because of navigation property 
constrains.
