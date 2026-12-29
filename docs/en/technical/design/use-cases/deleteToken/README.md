---
id: UC-005
name: deleteToken
title: Delete a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Delete a token — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteToken/README.md) | [Analysis](../../../analysis/use-cases/deleteToken/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteToken/README.md) | [Tests](../../../implementation/use-cases/deleteToken/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteToken/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/tokens/delete.php` | page | `pages/tokens/delete.php:52` |
| `token_deleted` | event | `classes/event/token_deleted.php:35` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/tokens/delete.php` | `id`, `confirm`, `sesskey` | goes to the list | no capability; invalid session key |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_tokens` | deletion |
| Moodle log | `token_deleted` |
