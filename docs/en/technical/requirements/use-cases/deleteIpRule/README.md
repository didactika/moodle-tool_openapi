---
id: UC-009
name: deleteIpRule
title: Delete an IP rule
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-009 Delete an IP rule

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteIpRule/README.md) | [Design](../../../design/use-cases/deleteIpRule/README.md) | [Implementation](../../../implementation/use-cases/deleteIpRule/README.md) | [Tests](../../../implementation/use-cases/deleteIpRule/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Stop letting an address in. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | IpRule |

## Context

Deletion is final and leaves no entry in the log. To stop a rule for a while, it is switched off when editing it.

How it is done: [IP rules](page:guides/ip-rules).

## Preconditions

- The administrator has `tool/openapi:manage`.
- The rule exists.

## Postconditions

- Success: the rule no longer exists.
- Failure: the rule stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Delete** in its row. | Asks for confirmation with the address of the rule. |
| 2 | Confirms. | Deletes the rule and shows the list. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The administrator cancels. | Goes back to the list without deleting. | End |
| A2 | 1 | The rule no longer exists. | Shows the list. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-003 | Only the enabled IP rules count, in the order in which they were created. The first one that contains the address gives the scope. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
