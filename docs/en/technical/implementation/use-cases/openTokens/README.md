---
id: UC-003
name: openTokens
title: See the tokens
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 See the tokens — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openTokens/README.md) | [Analysis](../../../analysis/use-cases/openTokens/README.md) | [Design](../../../design/use-cases/openTokens/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openTokens/README.md#tests) |

Design: [README](../../../design/use-cases/openTokens/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/tokens/index.php` | page | `pages/tokens/index.php:36` | yes |
| `tokens\index_page::export_for_template` | method | `classes/output/tokens/index_page.php:46` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A token without limits | main flow | `tests/output/tokens_index_page_test.php:49` | passing |
| A limited token lists its functions | main flow | `tests/output/tokens_index_page_test.php:78` | passing |
| There are no tokens | A1 | `tests/output/tokens_index_page_test.php:34` | passing |
