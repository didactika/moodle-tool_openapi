---
id: UC-010
name: browseCatalog
title: Browse the catalog
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Browse the catalog — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/browseCatalog/README.md) | [Analysis](../../../analysis/use-cases/browseCatalog/README.md) | [Design](../../../design/use-cases/browseCatalog/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/browseCatalog/README.md#tests) |

Design: [README](../../../design/use-cases/browseCatalog/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `viewer.php` | page | `pages/documentation/viewer.php:49` | yes |
| `viewer_page::export_for_template` | method | `classes/output/documentation/viewer_page.php:65` | yes |
| `viewer_page::rest_warning` | method | `classes/output/documentation/viewer_page.php:174` | yes |
| `viewer_page::core_hint` | method | `classes/output/documentation/viewer_page.php:121` | yes |
| `download.php` | page | `pages/documentation/download.php:61` | yes |
| `init` | AMD module | `amd/src/viewer.js:175` | yes |
| `followColourMode` | AMD module | `amd/src/viewer.js:159` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The viewer reads the document of the plugin | step 1 | `tests/output/documentation_page_test.php:77` | passing |
| The viewer loads the library of the plugin | step 1 | `tests/output/documentation_page_test.php:97` | passing |
| The viewer follows the protocol | step 2 | `tests/output/documentation_page_test.php:147` | passing |
| The three APIs are offered | step 2 | `tests/output/documentation_page_test.php:166` | passing |
| It warns when REST is off | A1 | `tests/output/documentation_page_test.php:112` | passing |
| No automated test | step 3, in the browser, colour mode, in the browser, A2 |  | not run |
