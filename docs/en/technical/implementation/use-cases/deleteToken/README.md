---
id: UC-005
name: deleteToken
title: Delete a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Delete a token — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteToken/README.md) | [Analysis](../../../analysis/use-cases/deleteToken/README.md) | [Design](../../../design/use-cases/deleteToken/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteToken/README.md#tests) |

Design: [README](../../../design/use-cases/deleteToken/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/tokens/delete.php` | page | `pages/tokens/delete.php:52` | yes |
| `token_deleted` | event | `classes/event/token_deleted.php:35` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Deleting a token is recorded | RN-010 | `tests/event/token_events_test.php:62` | passing |
| A deleted token does not read | RN-010 | `tests/access/token_gate_test.php:156` | passing |
| No automated test | main flow, A1, A2 |  | not run |
