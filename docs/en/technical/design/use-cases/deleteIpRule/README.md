---
id: UC-009
name: deleteIpRule
title: Delete an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Delete an IP rule — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteIpRule/README.md) | [Analysis](../../../analysis/use-cases/deleteIpRule/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteIpRule/README.md) | [Tests](../../../implementation/use-cases/deleteIpRule/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteIpRule/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/ip_rules/delete.php` | page | `pages/ip_rules/delete.php:50` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/ip_rules/delete.php` | `id`, `confirm`, `sesskey` | goes to the list | no capability; invalid session key |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_ip_rules` | deletion |
