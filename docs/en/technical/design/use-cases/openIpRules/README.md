---
id: UC-006
name: openIpRules
title: See the IP rules
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 See the IP rules — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openIpRules/README.md) | [Analysis](../../../analysis/use-cases/openIpRules/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openIpRules/README.md) | [Tests](../../../implementation/use-cases/openIpRules/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openIpRules/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/ip_rules/index.php` | page | `pages/ip_rules/index.php:31` |
| `ip_rules\index_page::export_for_template` | method | `classes/output/ip_rules/index_page.php:46` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/ip_rules/index.php` | none | the page of the list | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_ip_rules` | read |
