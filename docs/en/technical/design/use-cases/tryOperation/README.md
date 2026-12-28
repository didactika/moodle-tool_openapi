---
id: UC-011
name: tryOperation
title: Try an operation
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Try an operation — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/tryOperation/README.md) | [Analysis](../../../analysis/use-cases/tryOperation/README.md) | **Design** | [Implementation](../../../implementation/use-cases/tryOperation/README.md) | [Tests](../../../implementation/use-cases/tryOperation/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/tryOperation/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `retarget` | AMD module | `amd/src/viewer.js:116` |
| `encodeBody` | AMD module | `amd/src/viewer.js:65` |
| `appendBracketed` | AMD module | `amd/src/viewer.js:40` |
| `authenticate` | AMD module | `amd/src/viewer.js:147` |
| `requestInterceptor` | AMD module | `amd/src/viewer.js:198` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `retarget(endpoint, request, getSystem)` | the request of Swagger UI | the same request, to `webservice/rest/server.php` with `wsfunction` | none: a value that is not JSON is sent as typed |

## Data touched

| Table or entity | Operation |
| --- | --- |
| the function that is run | whatever that function reads or changes |
