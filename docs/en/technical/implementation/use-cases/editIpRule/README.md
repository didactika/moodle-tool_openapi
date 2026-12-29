---
id: UC-008
name: editIpRule
title: Edit an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Edit an IP rule — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editIpRule/README.md) | [Analysis](../../../analysis/use-cases/editIpRule/README.md) | [Design](../../../design/use-cases/editIpRule/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/editIpRule/README.md#tests) |

Design: [README](../../../design/use-cases/editIpRule/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `ip_rule_form::validation` | method | `classes/form/ip_rule_form.php:79` | yes |
| `ip_range_validator::is_valid` | method | `classes/local/ip_range_validator.php:58` | yes |
| `pages/ip_rules/edit.php` | page | `pages/ip_rules/edit.php:61` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The addresses that are valid | RN-012 | `tests/local/ip_range_validator_test.php:37` | passing |
| The ranges that are valid | RN-012 | `tests/local/ip_range_validator_test.php:96` | passing |
| All the addresses of a list count | RN-012 | `tests/local/ip_range_validator_test.php:61` | passing |
| A rule that is off lets nobody in | RN-003 | `tests/access/ip_gate_test.php:103` | passing |
| No automated test | main flow, A1, A2, A3 |  | not run |
