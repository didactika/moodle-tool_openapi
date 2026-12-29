---
id: UC-013
name: purgeDocumentCache
title: Purge the kept document
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Purge the kept document — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/purgeDocumentCache/README.md) | **Analysis** | [Design](../../../design/use-cases/purgeDocumentCache/README.md) | [Implementation](../../../implementation/use-cases/purgeDocumentCache/README.md) | [Tests](../../../implementation/use-cases/purgeDocumentCache/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/purgeDocumentCache/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| PurgeDocumentCacheView | boundary | The button of the page Documentation. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `PurgeDocumentCacheView` refuses the request before calling the control. |

## Collaboration

![Collaboration](./collaboration.svg)
