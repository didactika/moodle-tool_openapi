---
id: UC-013
name: purgeDocumentCache
title: Purge the kept document
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Purge the kept document — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/purgeDocumentCache/README.md) | [Analysis](../../../analysis/use-cases/purgeDocumentCache/README.md) | [Design](../../../design/use-cases/purgeDocumentCache/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/purgeDocumentCache/README.md#tests) |

Design: [README](../../../design/use-cases/purgeDocumentCache/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `purge_cache.php` | page | `pages/documentation/purge_cache.php:35` | yes |
| `document_cache::purge` | method | `classes/local/document_cache.php:79` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Purging empties the cache | main flow | `tests/local/document_cache_test.php:69` | passing |
| The next reading builds it again | main flow | `tests/local/document_cache_test.php:81` | passing |
| The button carries the key of the session | main flow | `tests/output/documentation_page_test.php:50` | passing |
| No automated test | A1 |  | not run |
