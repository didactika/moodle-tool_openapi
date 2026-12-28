---
id: UC-014
name: generateDocument
title: Generate the document from the command line
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Generate the document from the command line — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/generateDocument/README.md) | [Analysis](../../../analysis/use-cases/generateDocument/README.md) | **Design** | [Implementation](../../../implementation/use-cases/generateDocument/README.md) | [Tests](../../../implementation/use-cases/generateDocument/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/generateDocument/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `generate.php` | command | `cli/generate.php:71` |
| `cli_generator::generate` | method | `classes/local/cli_generator.php:57` |
| `cli_generator::relative_to_site` | method | `classes/local/cli_generator.php:91` |
| `cli_generator::encode` | method | `classes/local/cli_generator.php:147` |
| `document_builder::build` | method | `classes/generator/document_builder.php:81` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `cli/generate.php` | `--service`, `--protocol`, `--api`, `--output` | the document in JSON; ends with 0 | ends with 1: `invalidprotocol`, `invalidapi`, `servicewithapi`, `invalidservice` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `external_functions`, `external_services`, `external_services_functions` | read |
| the file of `--output` | creation |
