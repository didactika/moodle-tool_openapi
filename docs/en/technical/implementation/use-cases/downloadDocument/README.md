---
id: UC-012
name: downloadDocument
title: Download the document
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Download the document — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/downloadDocument/README.md) | [Analysis](../../../analysis/use-cases/downloadDocument/README.md) | [Design](../../../design/use-cases/downloadDocument/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/downloadDocument/README.md#tests) |

Design: [README](../../../design/use-cases/downloadDocument/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `documentation\page::export_for_template` | method | `classes/output/documentation/page.php:42` | yes |
| `download.php` | page | `pages/documentation/download.php:61` | yes |
| `yaml_encoder::encode` | method | `classes/generator/yaml_encoder.php:60` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Both formats are offered | main flow | `tests/output/documentation_page_test.php:36` | passing |
| The routes are missing and it says so | A2, RN-015 | `tests/generator/api_composer_test.php:144` | passing |
| The text of the YAML is safe | main flow | `tests/generator/yaml_encoder_test.php:113` | passing |
| No automated test | the page `download.php` itself, A1 |  | not run |
