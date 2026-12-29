---
id: UC-014
name: generateDocument
title: Generate the document from the command line
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Generate the document from the command line — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/generateDocument/README.md) | [Analysis](../../../analysis/use-cases/generateDocument/README.md) | [Design](../../../design/use-cases/generateDocument/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/generateDocument/README.md#tests) |

Design: [README](../../../design/use-cases/generateDocument/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `generate.php` | command | `cli/generate.php:71` | yes |
| `cli_generator::generate` | method | `classes/local/cli_generator.php:57` | yes |
| `cli_generator::relative_to_site` | method | `classes/local/cli_generator.php:91` | yes |
| `cli_generator::encode` | method | `classes/local/cli_generator.php:147` | yes |
| `document_builder::build` | method | `classes/generator/document_builder.php:81` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The whole catalog | main flow | `tests/local/cli_generator_test.php:58` | passing |
| Only a service | main flow | `tests/local/cli_generator_test.php:72` | passing |
| The other protocol | main flow | `tests/local/cli_generator_test.php:85` | passing |
| Both APIs | RN-018 | `tests/local/cli_generator_test.php:137` | passing |
| A protocol that does not exist | A1 | `tests/local/cli_generator_test.php:102` | passing |
| A service that does not exist | A1 | `tests/local/cli_generator_test.php:113` | passing |
| An API that does not exist, or with a service | A1 | `tests/local/cli_generator_test.php:151` | passing |
| The routes are missing and it says so | A2, RN-015 | `tests/generator/api_composer_test.php:144` | passing |
| No automated test | the command `cli/generate.php` itself, A3 |  | not run |
