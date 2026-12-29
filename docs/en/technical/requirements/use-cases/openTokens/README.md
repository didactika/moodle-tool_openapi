---
id: UC-003
name: openTokens
title: See the tokens
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 See the tokens

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openTokens/README.md) | [Design](../../../design/use-cases/openTokens/README.md) | [Implementation](../../../implementation/use-cases/openTokens/README.md) | [Tests](../../../implementation/use-cases/openTokens/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Access |
| Goal | Know which tokens exist, what each one may read and when it was last used. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003 |
| Domain entities | Token |

## Context

The list opens from the row of **Plugin token** in **Access control**. It never shows the text of a token, except once after creating it.

How it is done: [Tokens](page:guides/tokens).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the administrator sees the tokens, the newest first.
- Failure: nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Configure Plugin token**. | Shows the name, functions, address, creation and last use of each token. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | There are no tokens. | Says so and offers **Create token**. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | Only the SHA-256 hash of a token is stored. Its text is shown once, to the administrator who created it, within five minutes. |
| RN-017 | The administration pages, the viewer and the downloads only ask for `tool/openapi:manage`. They show the whole document whatever methods are on. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Name | `Token.name` |
| Allowed functions | `Token.allowedfunctions` |
| Last used | `Token.lastused` |
