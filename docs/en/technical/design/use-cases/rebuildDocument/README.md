---
id: UC-016
name: rebuildDocument
title: Rebuild the kept document
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Rebuild the kept document — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/rebuildDocument/README.md) | [Analysis](../../../analysis/use-cases/rebuildDocument/README.md) | **Design** | [Implementation](../../../implementation/use-cases/rebuildDocument/README.md) | [Tests](../../../implementation/use-cases/rebuildDocument/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/rebuildDocument/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `regenerate_spec_task::execute` | scheduled task | `classes/task/regenerate_spec_task.php:47` |
| `document_cache::get_core` | method | `classes/local/document_cache.php:62` |
| `document_builder::build` | method | `classes/generator/document_builder.php:81` |
| `core_document::build` | method | `classes/generator/core_document.php:44` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `regenerate_spec_task::execute()` | none | `void` | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| cache `document` | deletion and creation |
| `external_functions` | read |
