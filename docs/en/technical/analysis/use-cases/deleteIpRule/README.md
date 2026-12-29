---
id: UC-009
name: deleteIpRule
title: Delete an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Delete an IP rule — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteIpRule/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteIpRule/README.md) | [Implementation](../../../implementation/use-cases/deleteIpRule/README.md) | [Tests](../../../implementation/use-cases/deleteIpRule/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteIpRule/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteIpRuleView | boundary | The question before deleting. |
| IpRuleController | control | Creates, lists, changes and deletes the rules, after checking their data. |
| IpRule | entity | An address, or a range, that reads the document without a credential. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view closes without calling `IpRuleController`. |
| A2 | `IpRuleController` does not find the `IpRule`. |

## Collaboration

![Collaboration](./collaboration.svg)
