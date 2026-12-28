---
id: UC-006
name: openIpRules
title: See the IP rules
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 See the IP rules — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openIpRules/README.md) | [Analysis](../../../analysis/use-cases/openIpRules/README.md) | [Design](../../../design/use-cases/openIpRules/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openIpRules/README.md#tests) |

Design: [README](../../../design/use-cases/openIpRules/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/ip_rules/index.php` | page | `pages/ip_rules/index.php:31` | yes |
| `ip_rules\index_page::export_for_template` | method | `classes/output/ip_rules/index_page.php:46` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The row of a rule | main flow | `tests/output/ip_rules_index_page_test.php:50` | passing |
| A rule without limits | main flow | `tests/output/ip_rules_index_page_test.php:78` | passing |
| There are no rules | A1 | `tests/output/ip_rules_index_page_test.php:34` | passing |
