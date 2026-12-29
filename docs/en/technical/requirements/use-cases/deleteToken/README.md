---
id: UC-005
name: deleteToken
title: Delete a token
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003, RF-013
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Delete a token

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteToken/README.md) | [Design](../../../design/use-cases/deleteToken/README.md) | [Implementation](../../../implementation/use-cases/deleteToken/README.md) | [Tests](../../../implementation/use-cases/deleteToken/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Stop an integration from reading the document. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003, RF-013 |
| Domain entities | Token |

## Context

Deletion is final: whoever uses the token stops reading at once. What is left is the entry in the log.

How it is done: [Tokens](page:guides/tokens).

## Preconditions

- The administrator has `tool/openapi:manage`.
- The token exists.

## Postconditions

- Success: the token no longer exists and the log records who deleted it.
- Failure: the token stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Delete token** in its row. | Asks for confirmation with the name of the token. |
| 2 | Confirms. | Deletes the token, records it in the log and shows the list (RN-010). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The administrator cancels. | Goes back to the list without deleting. | End |
| A2 | 1 | The token no longer exists. | Shows the list. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-010 | A token has no expiry date and cannot be edited: it is deleted and another one is created. Creating and deleting one leaves an event in the log. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
