---
id: UC-002
name: changeAccessMethod
title: Turn an access method on or off
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Turn an access method on or off

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/changeAccessMethod/README.md) | [Design](../../../design/use-cases/changeAccessMethod/README.md) | [Implementation](../../../implementation/use-cases/changeAccessMethod/README.md) | [Tests](../../../implementation/use-cases/changeAccessMethod/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Decide in which ways the document may be read. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-002 |
| Domain entities | AccessMethod |

## Context

**Access control** shows the address that the methods govern and one row for each method: Moodle session, IP address, plugin token and existing webservice token.

How it is done: [Access control](page:concepts/access-control).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the method is on or off from the next request.
- Failure: the method stays as it was and the switch shows it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Access control**. | Shows the four methods with their switches. |
| 2 | Moves the switch of a method. | Saves the new state (RN-001). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The server refuses the change or does not answer. | Puts the switch back and says that the setting could not be changed. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The document is closed until a method is turned on. The methods that are on are tried in this order: session, IP address, token of the plugin, web service token. The first one that accepts gives the scope; if none does, there is no document. |
| RN-017 | The administration pages, the viewer and the downloads only ask for `tool/openapi:manage`. They show the whole document whatever methods are on. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Switch of a method | `AccessMethod.enabled` |
