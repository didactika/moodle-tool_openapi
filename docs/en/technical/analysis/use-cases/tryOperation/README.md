---
id: UC-011
name: tryOperation
title: Try an operation
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Try an operation — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/tryOperation/README.md) | **Analysis** | [Design](../../../design/use-cases/tryOperation/README.md) | [Implementation](../../../implementation/use-cases/tryOperation/README.md) | [Tests](../../../implementation/use-cases/tryOperation/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/tryOperation/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| TryOperationView | boundary | The form of an operation and its answer. |
| MoodleWebServices | boundary | The address of Moodle that runs the function. |
| DocumentController | control | Builds, keeps, narrows and converts the document. |
| Operation | entity | One request that the document describes: a function or a route of Moodle. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `TryOperationView` sends `execute` to `MoodleWebServices` without changing the address. |
| A2 | `TryOperationView` adds the key of the session to `execute`. |
| A3 | `MoodleWebServices` answers with the error and the view shows it. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

Everything happens in the browser. The plugin only gives the document and the real address.
