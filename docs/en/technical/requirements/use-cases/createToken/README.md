---
id: UC-004
name: createToken
title: Create a token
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

# UC-004 Create a token

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createToken/README.md) | [Design](../../../design/use-cases/createToken/README.md) | [Implementation](../../../implementation/use-cases/createToken/README.md) | [Tests](../../../implementation/use-cases/createToken/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Obtain a credential that only reads the document, for an integration. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003, RF-013 |
| Domain entities | Token, Scope |

## Context

A token may be limited to some functions and to some addresses, each on its own. It has no expiry date and cannot be edited.

How it is done: [Tokens](page:guides/tokens).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the token exists, the log records it and its text has been shown once.
- Failure: no token is created.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Create token**. | Shows the form. |
| 2 | Writes the name, limits the token if needed and selects **Create token**. | Checks the data (RN-011, RN-012), keeps only the hash of the token and records it in the log (RN-009, RN-010). |
| 3 | Copies the token. | Shows its text, only this time, above the list. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The name is missing, no function is chosen for a limited token, or the address is not valid. | Shows the error next to its field and creates nothing. | Step 2 |
| A2 | 2 | The administrator selects **Cancel**. | Goes back to the list. | End |
| A3 | 3 | The administrator reloads the page, or opens it more than five minutes later. | Shows the list without the text, which cannot be recovered. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | Only the SHA-256 hash of a token is stored. Its text is shown once, to the administrator who created it, within five minutes. |
| RN-010 | A token has no expiry date and cannot be edited: it is deleted and another one is created. Creating and deleting one leaves an event in the log. |
| RN-011 | A token or a rule limited to some functions names at least one. Without that limit, it reads everything. |
| RN-012 | An address is a whole one, its first part, a CIDR range or a range between two last numbers, in IPv4 or IPv6. Several are separated by commas and all must be valid. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Name | `Token.name` |
| Restrict to specific webservices | `Token.allowedfunctions` (empty when off) |
| Allowed functions | `Token.allowedfunctions` |
| Allow only requests from certain IP addresses | `Token.iprestriction` (empty when off) |
| IP address or CIDR range | `Token.iprestriction` |
