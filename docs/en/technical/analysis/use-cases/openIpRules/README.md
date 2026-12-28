---
id: UC-006
name: openIpRules
title: See the IP rules
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 See the IP rules — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openIpRules/README.md) | **Analysis** | [Design](../../../design/use-cases/openIpRules/README.md) | [Implementation](../../../implementation/use-cases/openIpRules/README.md) | [Tests](../../../implementation/use-cases/openIpRules/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openIpRules/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenIpRulesView | boundary | The page with the list of rules. |
| IpRuleController | control | Creates, lists, changes and deletes the rules, after checking their data. |
| IpRule | entity | An address, or a range, that reads the document without a credential. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `IpRuleController` answers with an empty list and the view shows its message. |

## Collaboration

![Collaboration](./collaboration.svg)
