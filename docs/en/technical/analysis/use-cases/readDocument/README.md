---
id: UC-001
name: readDocument
title: Read the document
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Read the document — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readDocument/README.md) | **Analysis** | [Design](../../../design/use-cases/readDocument/README.md) | [Implementation](../../../implementation/use-cases/readDocument/README.md) | [Tests](../../../implementation/use-cases/readDocument/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/readDocument/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DocumentApi | boundary | The address that answers with the document. |
| AccessMethodController | control | Tries the methods that are on and turns them on and off. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| AccessMethod | entity | A way of accepting a reader: session, address, token of the plugin or web service token. |
| Scope | entity | What a reader may see: everything, or some functions. |
| ExternalService | entity | A named list of functions, kept by Moodle. |
| Document | entity | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `DocumentApi` refuses the request before any control takes part. |
| A2 | `AccessMethodController` answers `authorize` without a scope. |
| A3 | `DocumentController` asks `Scope` with `isUnrestricted` and refuses. |
| A4 | `DocumentController` does not find the service in `ExternalService`. |
| A5 | `DocumentController` builds the `Document` with its operations before narrowing it. |
| A6 | `DocumentController` marks the API that is missing in the `Document`. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

`Token` and `IpRule` are read by their methods and are drawn in the diagram of the package Access.
