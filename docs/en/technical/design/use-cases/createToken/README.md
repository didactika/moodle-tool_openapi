---
id: UC-004
name: createToken
title: Create a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Create a token — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createToken/README.md) | [Analysis](../../../analysis/use-cases/createToken/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createToken/README.md) | [Tests](../../../implementation/use-cases/createToken/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createToken/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `token_form::validation` | method | `classes/form/token_form.php:90` |
| `pages/tokens/create.php` | page | `pages/tokens/create.php:48` |
| `token_created` | event | `classes/event/token_created.php:32` |
| `pages/tokens/index.php` | page | `pages/tokens/index.php:38` |
| `newtoken` | cache | `db/caches.php:49` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/tokens/create.php` | `name`, `restrictfunctions`, `allowedfunctions`, `restrictip`, `iprestriction` | goes to the list with `newtoken` | `emptyallowedfunctions`, `invalidiprange` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_tokens` | creation |
| cache `newtoken` | creation, reading and deletion |
| Moodle log | `token_created` |
