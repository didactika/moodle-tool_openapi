---
id: UC-010
name: browseCatalog
title: Browse the catalog
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Browse the catalog — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/browseCatalog/README.md) | **Analysis** | [Design](../../../design/use-cases/browseCatalog/README.md) | [Implementation](../../../implementation/use-cases/browseCatalog/README.md) | [Tests](../../../implementation/use-cases/browseCatalog/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/browseCatalog/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| BrowseCatalogView | boundary | The page of the viewer, with the switches of API and protocol. |
| MoodleWebServices | boundary | The web service protocols of the site. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |
| Operation | entity | One request that the document describes: a function or a route of Moodle. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `BrowseCatalogView` asks `MoodleWebServices` whether the protocol is on. |
| A2 | `DocumentController` answers without the routes and the view warns. |

## Collaboration

![Collaboration](./collaboration.svg)
