---
id: UC-007
name: createIpRule
title: Add an IP rule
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

# UC-007 Add an IP rule

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createIpRule/README.md) | [Design](../../../design/use-cases/createIpRule/README.md) | [Implementation](../../../implementation/use-cases/createIpRule/README.md) | [Tests](../../../implementation/use-cases/createIpRule/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Let a server of a known address read the document without a credential. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | IpRule, Scope |

## Context

Everyone who reaches the site from the address is let in. A rule is enabled from the start, unless the administrator says otherwise.

How it is done: [IP rules](page:guides/ip-rules).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the rule exists and is tried after the others.
- Failure: no rule is created.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Add IP rule**. | Shows the form. |
| 2 | Writes the address and the description, limits the rule if needed and selects **Save rule**. | Checks the data (RN-011, RN-012), saves the rule and shows the list. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The address is missing or not valid, or no function is chosen for a limited rule. | Shows the error next to its field and saves nothing. | Step 2 |
| A2 | 2 | The administrator selects **Cancel**. | Goes back to the list. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-003 | Only the enabled IP rules count, in the order in which they were created. The first one that contains the address gives the scope. |
| RN-011 | A token or a rule limited to some functions names at least one. Without that limit, it reads everything. |
| RN-012 | An address is a whole one, its first part, a CIDR range or a range between two last numbers, in IPv4 or IPv6. Several are separated by commas and all must be valid. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| IP address or CIDR range | `IpRule.iprange` |
| Description | `IpRule.description` |
| Restrict to specific webservices | `IpRule.allowedfunctions` (empty when off) |
| Allowed functions | `IpRule.allowedfunctions` |
| Enabled | `IpRule.enabled` |
