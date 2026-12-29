---
id: UC-015
name: compareDocuments
title: Compare two documents
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Compare two documents — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/compareDocuments/README.md) | **Analysis** | [Design](../../../design/use-cases/compareDocuments/README.md) | [Implementation](../../../implementation/use-cases/compareDocuments/README.md) | [Tests](../../../implementation/use-cases/compareDocuments/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/compareDocuments/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CompareDocumentsCommand | boundary | The command and its options. |
| CompareDocumentsController | control | Compares two documents and says which changes break a client. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |
| Operation | entity | One request that the document describes: a function or a route of Moodle. |
| Change | entity | A difference between two documents, and whether it breaks a client. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `CompareDocumentsController` refuses the documents before comparing them. |
| A2 | `CompareDocumentsController` answers `mustStop` with a yes. |

## Collaboration

![Collaboration](./collaboration.svg)
