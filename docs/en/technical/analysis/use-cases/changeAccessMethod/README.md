---
id: UC-002
name: changeAccessMethod
title: Turn an access method on or off
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Turn an access method on or off — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeAccessMethod/README.md) | **Analysis** | [Design](../../../design/use-cases/changeAccessMethod/README.md) | [Implementation](../../../implementation/use-cases/changeAccessMethod/README.md) | [Tests](../../../implementation/use-cases/changeAccessMethod/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/changeAccessMethod/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChangeAccessMethodView | boundary | The page of the methods, with a switch for each one. |
| AccessMethodController | control | Tries the methods that are on and turns them on and off. |
| AccessMethod | entity | A way of accepting a reader: session, address, token of the plugin or web service token. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ChangeAccessMethodView` undoes the move of the switch. |

## Collaboration

![Collaboration](./collaboration.svg)
