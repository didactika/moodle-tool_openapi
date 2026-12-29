---
id: UC-002
name: changeAccessMethod
title: Turn an access method on or off
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Turn an access method on or off — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeAccessMethod/README.md) | [Analysis](../../../analysis/use-cases/changeAccessMethod/README.md) | **Design** | [Implementation](../../../implementation/use-cases/changeAccessMethod/README.md) | [Tests](../../../implementation/use-cases/changeAccessMethod/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/changeAccessMethod/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `access_control\page::export_for_template` | method | `classes/output/access_control/page.php:77` |
| `toggleGate` | AMD module | `amd/src/gate_toggle.js:36` |
| `toggle.php` | page | `pages/access_control/toggle.php:45` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/access_control/toggle.php` | `gate`, `value`, `sesskey` | `{"enabled": true}` | no capability; invalid session key; unknown method |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `config_plugins` | update (`enablesessiongate`, `enableipgate`, `enabletokengate`, `enablewstokengate`) |
