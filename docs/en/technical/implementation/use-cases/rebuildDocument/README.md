---
id: UC-016
name: rebuildDocument
title: Rebuild the kept document
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Rebuild the kept document — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/rebuildDocument/README.md) | [Analysis](../../../analysis/use-cases/rebuildDocument/README.md) | [Design](../../../design/use-cases/rebuildDocument/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/rebuildDocument/README.md#tests) |

Design: [README](../../../design/use-cases/rebuildDocument/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `regenerate_spec_task::execute` | scheduled task | `classes/task/regenerate_spec_task.php:47` | yes |
| `document_cache::get_core` | method | `classes/local/document_cache.php:62` | yes |
| `document_builder::build` | method | `classes/generator/document_builder.php:81` | yes |
| `core_document::build` | method | `classes/generator/core_document.php:44` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The task leaves the document kept | main flow | `tests/task/regenerate_spec_task_test.php:40` | passing |
| It also does with one already kept | main flow | `tests/task/regenerate_spec_task_test.php:54` | passing |
| A failure of Moodle gives no routes | A1 | `tests/generator/core_document_test.php:46` | passing |
