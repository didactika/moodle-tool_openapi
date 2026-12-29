---
id: UC-008
name: editIpRule
title: Edit an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Edit an IP rule — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editIpRule/README.md) | [Analysis](../../../analysis/use-cases/editIpRule/README.md) | **Design** | [Implementation](../../../implementation/use-cases/editIpRule/README.md) | [Tests](../../../implementation/use-cases/editIpRule/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/editIpRule/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `ip_rule_form::validation` | method | `classes/form/ip_rule_form.php:79` |
| `ip_range_validator::is_valid` | method | `classes/local/ip_range_validator.php:58` |
| `pages/ip_rules/edit.php` | page | `pages/ip_rules/edit.php:61` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/ip_rules/edit.php` | `id`, `iprange`, `description`, `restrictfunctions`, `allowedfunctions`, `enabled` | goes to the list | `invalidiprange`, `emptyallowedfunctions` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_ip_rules` | read and update |
| `external_functions` | read |
