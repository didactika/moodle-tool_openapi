---
id: UC-007
name: createIpRule
title: Add an IP rule
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Add an IP rule — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createIpRule/README.md) | [Analysis](../../../analysis/use-cases/createIpRule/README.md) | [Design](../../../design/use-cases/createIpRule/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createIpRule/README.md#tests) |

Design: [README](../../../design/use-cases/createIpRule/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `ip_rule_form::validation` | method | `classes/form/ip_rule_form.php:79` | yes |
| `ip_range_validator::is_valid` | method | `classes/local/ip_range_validator.php:58` | yes |
| `pages/ip_rules/create.php` | page | `pages/ip_rules/create.php:48` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The addresses that are valid | RN-012 | `tests/local/ip_range_validator_test.php:37` | passing |
| The ranges that are valid | RN-012 | `tests/local/ip_range_validator_test.php:96` | passing |
| All the addresses of a list count | RN-012 | `tests/local/ip_range_validator_test.php:61` | passing |
| No automated test | main flow, A1, A2 |  | not run |
