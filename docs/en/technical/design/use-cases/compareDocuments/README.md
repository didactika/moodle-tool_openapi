---
id: UC-015
name: compareDocuments
title: Compare two documents
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Compare two documents — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/compareDocuments/README.md) | [Analysis](../../../analysis/use-cases/compareDocuments/README.md) | **Design** | [Implementation](../../../implementation/use-cases/compareDocuments/README.md) | [Tests](../../../implementation/use-cases/compareDocuments/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/compareDocuments/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `compare.php` | command | `cli/compare.php:76` |
| `document_comparator::load` | method | `classes/local/document_comparator.php:70` |
| `document_comparator::compare` | method | `classes/local/document_comparator.php:94` |
| `comparison_report::render` | method | `classes/local/comparison_report.php:40` |
| `comparison_report::exit_code` | method | `classes/local/comparison_report.php:55` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `cli/compare.php` | `--from`, `--to`, `--format`, `--fail-on` | the changes as text, JSON or Markdown; ends with 0 or 1 | ends with 2: `comparisondocument`, `comparisonversions`, `comparisonreference`, `comparisonoption` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| the two files | read |
