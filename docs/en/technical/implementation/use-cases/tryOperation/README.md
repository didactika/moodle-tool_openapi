---
id: UC-011
name: tryOperation
title: Try an operation
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Try an operation — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/tryOperation/README.md) | [Analysis](../../../analysis/use-cases/tryOperation/README.md) | [Design](../../../design/use-cases/tryOperation/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/tryOperation/README.md#tests) |

Design: [README](../../../design/use-cases/tryOperation/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `retarget` | AMD module | `amd/src/viewer.js:116` | yes |
| `encodeBody` | AMD module | `amd/src/viewer.js:65` | yes |
| `appendBracketed` | AMD module | `amd/src/viewer.js:40` | yes |
| `authenticate` | AMD module | `amd/src/viewer.js:147` | yes |
| `requestInterceptor` | AMD module | `amd/src/viewer.js:198` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The viewer receives the real address | RN-013 | `tests/output/documentation_page_test.php:77` | passing |
| No automated test | main flow, A1, A2, A3 |  | not run |
