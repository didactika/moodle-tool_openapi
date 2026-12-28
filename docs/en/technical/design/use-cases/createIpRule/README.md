---
id: UC-007
name: createIpRule
title: Add an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Add an IP rule — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createIpRule/README.md) | [Analysis](../../../analysis/use-cases/createIpRule/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createIpRule/README.md) | [Tests](../../../implementation/use-cases/createIpRule/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createIpRule/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `ip_rule_form::validation` | method | `classes/form/ip_rule_form.php:79` |
| `ip_range_validator::is_valid` | method | `classes/local/ip_range_validator.php:58` |
| `pages/ip_rules/create.php` | page | `pages/ip_rules/create.php:48` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/ip_rules/create.php` | `iprange`, `description`, `restrictfunctions`, `allowedfunctions`, `enabled` | goes to the list | `invalidiprange`, `emptyallowedfunctions` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_ip_rules` | creation |
| `external_functions` | read |
