---
id: UC-016
name: rebuildDocument
title: Rebuild the kept document
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Rebuild the kept document — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/rebuildDocument/README.md) | **Analysis** | [Design](../../../design/use-cases/rebuildDocument/README.md) | [Implementation](../../../implementation/use-cases/rebuildDocument/README.md) | [Tests](../../../implementation/use-cases/rebuildDocument/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/rebuildDocument/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| MoodleScheduler | boundary | The scheduled tasks of Moodle. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| WebServiceFunction | entity | A function that Moodle or a plugin offers to external systems. Moodle keeps it. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `DocumentController` does not keep the description that is missing. |

## Collaboration

![Collaboration](./collaboration.svg)
