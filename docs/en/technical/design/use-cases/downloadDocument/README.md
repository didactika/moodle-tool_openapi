---
id: UC-012
name: downloadDocument
title: Download the document
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Download the document — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/downloadDocument/README.md) | [Analysis](../../../analysis/use-cases/downloadDocument/README.md) | **Design** | [Implementation](../../../implementation/use-cases/downloadDocument/README.md) | [Tests](../../../implementation/use-cases/downloadDocument/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/downloadDocument/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `documentation\page::export_for_template` | method | `classes/output/documentation/page.php:42` |
| `download.php` | page | `pages/documentation/download.php:61` |
| `yaml_encoder::encode` | method | `classes/generator/yaml_encoder.php:60` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/documentation/download.php` | `format`, `api`, `protocol`, `inline` | the file, or the document in the answer with `inline` | no capability; value that does not exist |

## Data touched

| Table or entity | Operation |
| --- | --- |
| cache `document` | read, or creation if it is not kept |
