# 3. Map proxy objects

Date: 2018-06-20

## Status

Proposed

## Context

Data need to be stored in generic (map) format but developers implementing/overriding operations need to use specific 
data structures.

## Decision

Map proxy objects will be used that support reading/writing properties via both set/get methods and as key/value pairs 
(Map). Data structures of operations (interfaces that need to implemented by developers) will be defined by service
metadata and pipeline processor will call implementation with map proxy object loaded by pipeline data.

## Consequences

Input and output data mapping should operate on proxy objects so developers will use proxy objects as JavaBeans and 
pipeline processor will use them as maps.
