---
id: UC-003
name: openTokens
title: See the tokens
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 See the tokens — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openTokens/README.md) | [Analysis](../../../analysis/use-cases/openTokens/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openTokens/README.md) | [Tests](../../../implementation/use-cases/openTokens/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openTokens/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/tokens/index.php` | page | `pages/tokens/index.php:36` |
| `tokens\index_page::export_for_template` | method | `classes/output/tokens/index_page.php:46` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/tokens/index.php` | `newtoken` (only after creating one) | the page of the list | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_tokens` | read |
