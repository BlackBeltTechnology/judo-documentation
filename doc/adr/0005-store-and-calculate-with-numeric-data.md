# 5. Store and calculate with numeric data

Date: 2018-07-12

## Status

Accepted (Joe, Privi, Rob)

## Context

Numeric data types of application layers work differently. Defining how numbers are modeled, stored and used by 
calculation logic is necessary.

## Decision

A single data type (Numeric) is defined in JUDO PSM that can be used for all numeric values. Scale and precision 
attributes are necessary and *standard type name* is a derived attribute based on the following rules:

* integer: scale <= 9, precision = 0
* long: 9 < scale <= 18, precision = 0
* BigInteger: scale > 18, precision = 0
* float: scale <= 7, precision > 0
* double: 7 < scale <= 15, precision > 0
* BigDecimal: scale > 15, precision > 0  

All numeric values are stored as BigInteger or BigDecimal in pipeline map. Derived types are used to defined 
layer-specific data types (SQL, Swagger, etc.).

## Consequences

Scale and precision attributes are mandatory on all Numeric data types.

Java developers can get numeric values as BigInteger/BigDecimal and they have to convert it to other data types if 
necessary. They have to guarantee that result is compatible with data type defined in model. Result type of  
arithmetical operations can be different from data types of operations (integer - double, long -> BigDecimal)

JUDO scripting language will get all numeric input data as BigDecimal and precision must be set based on model 
definition.

References: https://www.h-schmidt.net/FloatConverter/IEEE754.html, http://www.binaryconvert.com/result_float.html?decimal=049048
