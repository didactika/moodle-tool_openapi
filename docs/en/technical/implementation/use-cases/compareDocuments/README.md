---
id: UC-015
name: compareDocuments
title: Compare two documents
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Compare two documents — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/compareDocuments/README.md) | [Analysis](../../../analysis/use-cases/compareDocuments/README.md) | [Design](../../../design/use-cases/compareDocuments/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/compareDocuments/README.md#tests) |

Design: [README](../../../design/use-cases/compareDocuments/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `compare.php` | command | `cli/compare.php:76` | yes |
| `document_comparator::load` | method | `classes/local/document_comparator.php:70` | yes |
| `document_comparator::compare` | method | `classes/local/document_comparator.php:94` | yes |
| `comparison_report::render` | method | `classes/local/comparison_report.php:40` | yes |
| `comparison_report::exit_code` | method | `classes/local/comparison_report.php:55` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Two equal documents | main flow | `tests/local/document_comparator_test.php:77` | passing |
| Operations added and removed | main flow, RN-019 | `tests/local/document_comparator_test.php:86` | passing |
| What breaks a request | RN-019 | `tests/local/document_comparator_test.php:100` | passing |
| What breaks a response | RN-019 | `tests/local/document_comparator_test.php:134` | passing |
| The three formats | main flow | `tests/local/comparison_report_test.php:45` | passing |
| Documents that cannot be compared | A1 | `tests/local/document_comparator_test.php:235` | passing |
| Files that are not documents | A1 | `tests/local/document_comparator_test.php:252` | passing |
| How the command ends | A2 | `tests/local/comparison_report_test.php:31` | passing |
| No automated test | the command `cli/compare.php` itself |  | not run |
