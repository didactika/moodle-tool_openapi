---
id: UC-007
name: createIpRule
title: Add an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Add an IP rule — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createIpRule/README.md) | **Analysis** | [Design](../../../design/use-cases/createIpRule/README.md) | [Implementation](../../../implementation/use-cases/createIpRule/README.md) | [Tests](../../../implementation/use-cases/createIpRule/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createIpRule/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateIpRuleView | boundary | The form of a new rule. |
| IpRuleController | control | Creates, lists, changes and deletes the rules, after checking their data. |
| IpRule | entity | An address, or a range, that reads the document without a credential. |
| WebServiceFunction | entity | A function that Moodle or a plugin offers to external systems. Moodle keeps it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `IpRuleController` checks the data with `validateRule` before saving. |
| A2 | The view closes without calling `IpRuleController`. |

## Collaboration

![Collaboration](./collaboration.svg)
