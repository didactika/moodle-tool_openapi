---
id: UC-002
name: changeAccessMethod
title: Turn an access method on or off
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Turn an access method on or off — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeAccessMethod/README.md) | [Analysis](../../../analysis/use-cases/changeAccessMethod/README.md) | [Design](../../../design/use-cases/changeAccessMethod/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/changeAccessMethod/README.md#tests) |

Design: [README](../../../design/use-cases/changeAccessMethod/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `access_control\page::export_for_template` | method | `classes/output/access_control/page.php:80` | yes |
| `toggleGate` | AMD module | `amd/src/gate_toggle.js:36` | yes |
| `toggle.php` | page | `pages/access_control/toggle.php:45` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The page lists the four methods | step 1 | `tests/output/access_control_page_test.php:33` | passing |
| The switch shows what is stored | step 1 | `tests/output/access_control_page_test.php:102` | passing |
| The switch carries what it needs to save | step 1 | `tests/output/access_control_page_test.php:86` | passing |
| A manager opens the pages | RN-017 | `tests/settings_test.php:49` | passing |
| No automated test | step 2, A1 |  | not run |
