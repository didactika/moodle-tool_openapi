---
id: UC-004
name: createToken
title: Create a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Create a token — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createToken/README.md) | [Analysis](../../../analysis/use-cases/createToken/README.md) | [Design](../../../design/use-cases/createToken/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createToken/README.md#tests) |

Design: [README](../../../design/use-cases/createToken/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `token_form::validation` | method | `classes/form/token_form.php:90` | yes |
| `pages/tokens/create.php` | page | `pages/tokens/create.php:48` | yes |
| `token_created` | event | `classes/event/token_created.php:32` | yes |
| `pages/tokens/index.php` | page | `pages/tokens/index.php:38` | yes |
| `newtoken` | cache | `db/caches.php:49` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Creating a token is recorded without the token | RN-010 | `tests/event/token_events_test.php:36` | passing |
| The addresses that are valid | RN-012 | `tests/local/ip_range_validator_test.php:45` | passing |
| The addresses that are not | RN-012 | `tests/local/ip_range_validator_test.php:69` | passing |
| No automated test | main flow, A1, A2, A3 |  | not run |
