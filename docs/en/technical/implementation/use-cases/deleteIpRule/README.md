---
id: UC-009
name: deleteIpRule
title: Delete an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Delete an IP rule — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteIpRule/README.md) | [Analysis](../../../analysis/use-cases/deleteIpRule/README.md) | [Design](../../../design/use-cases/deleteIpRule/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteIpRule/README.md#tests) |

Design: [README](../../../design/use-cases/deleteIpRule/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/ip_rules/delete.php` | page | `pages/ip_rules/delete.php:50` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Without rules nobody is let in | RN-003 | `tests/access/ip_gate_test.php:55` | passing |
| No automated test | main flow, A1, A2 |  | not run |
