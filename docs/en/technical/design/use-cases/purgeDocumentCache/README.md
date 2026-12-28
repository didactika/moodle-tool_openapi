---
id: UC-013
name: purgeDocumentCache
title: Purge the kept document
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Purge the kept document — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/purgeDocumentCache/README.md) | [Analysis](../../../analysis/use-cases/purgeDocumentCache/README.md) | **Design** | [Implementation](../../../implementation/use-cases/purgeDocumentCache/README.md) | [Tests](../../../implementation/use-cases/purgeDocumentCache/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/purgeDocumentCache/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `purge_cache.php` | page | `pages/documentation/purge_cache.php:35` |
| `document_cache::purge` | method | `classes/local/document_cache.php:79` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `document_cache::purge()` | none | `void` | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| cache `document` | deletion |
