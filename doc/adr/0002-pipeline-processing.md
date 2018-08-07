# 2. Pipeline processing

Date: 2018-06-20

## Status

Proposed

## Context

We need to support overriding default request processing and adding new steps to it.

## Decision

We will use pipeline processing instead of static layers of the application. A few pipelines will be defined for default 
operations (ie. CRUD operations) by JUDO framework. Developers should be able to change either a few steps or the while 
pipeline definition for a given operation.

## Consequences

Data should be stored in generic format similar to ESBs (maps). Processing steps need service metadata defining data 
structures. Input and output data mapping also need to be defined (by service metadata).
