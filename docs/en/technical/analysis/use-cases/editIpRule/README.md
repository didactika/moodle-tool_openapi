---
id: UC-008
name: editIpRule
title: Edit an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Edit an IP rule — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editIpRule/README.md) | **Analysis** | [Design](../../../design/use-cases/editIpRule/README.md) | [Implementation](../../../implementation/use-cases/editIpRule/README.md) | [Tests](../../../implementation/use-cases/editIpRule/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editIpRule/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditIpRuleView | boundary | The form with the data of the rule. |
| IpRuleController | control | Creates, lists, changes and deletes the rules, after checking their data. |
| IpRule | entity | An address, or a range, that reads the document without a credential. |
| WebServiceFunction | entity | A function that Moodle or a plugin offers to external systems. Moodle keeps it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `IpRuleController` checks the data with `validateRule` before saving. |
| A2 | The view closes without calling `IpRuleController`. |
| A3 | `IpRuleController` does not find the `IpRule`. |

## Collaboration

![Collaboration](./collaboration.svg)
