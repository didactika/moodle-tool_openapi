---
id: UC-006
name: openIpRules
title: See the IP rules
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

# UC-006 See the IP rules

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openIpRules/README.md) | [Design](../../../design/use-cases/openIpRules/README.md) | [Implementation](../../../implementation/use-cases/openIpRules/README.md) | [Tests](../../../implementation/use-cases/openIpRules/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Know which addresses read the document without a credential. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | IpRule |

## Context

The list opens from the row of **IP address** in **Access control**. Its order is the one in which the rules are tried.

How it is done: [IP rules](page:guides/ip-rules).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the administrator sees the rules, in the order in which they are tried.
- Failure: nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Configure IP address**. | Shows the address, description, functions and status of each rule (RN-003). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | There are no rules. | Says so and offers **Add IP rule**. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-003 | Only the enabled IP rules count, in the order in which they were created. The first one that contains the address gives the scope. |
| RN-017 | The administration pages, the viewer and the downloads only ask for `tool/openapi:manage`. They show the whole document whatever methods are on. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| IP address or CIDR range | `IpRule.iprange` |
| Description | `IpRule.description` |
| Status | `IpRule.enabled` |
