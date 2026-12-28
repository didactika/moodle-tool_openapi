---
id: UC-012
name: downloadDocument
title: Download the document
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Download the document — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/downloadDocument/README.md) | **Analysis** | [Design](../../../design/use-cases/downloadDocument/README.md) | [Implementation](../../../implementation/use-cases/downloadDocument/README.md) | [Tests](../../../implementation/use-cases/downloadDocument/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/downloadDocument/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DownloadDocumentView | boundary | The page with the downloads. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `DownloadDocumentView` refuses the request before calling the control. |
| A2 | `DocumentController` marks the API that is missing in the `Document`. |

## Collaboration

![Collaboration](./collaboration.svg)
