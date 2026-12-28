---
id: UC-014
name: generateDocument
title: Generate the document from the command line
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Generate the document from the command line — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/generateDocument/README.md) | **Analysis** | [Design](../../../design/use-cases/generateDocument/README.md) | [Implementation](../../../implementation/use-cases/generateDocument/README.md) | [Tests](../../../implementation/use-cases/generateDocument/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/generateDocument/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| GenerateDocumentCommand | boundary | The command and its options. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| ExternalService | entity | A named list of functions, kept by Moodle. |
| WebServiceFunction | entity | A function that Moodle or a plugin offers to external systems. Moodle keeps it. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `DocumentController` refuses the options before writing anything. |
| A2 | `DocumentController` marks the API that is missing in the `Document`. |
| A3 | `GenerateDocumentCommand` does not manage to write the file. |

## Collaboration

![Collaboration](./collaboration.svg)
