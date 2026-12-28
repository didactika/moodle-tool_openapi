---
id: UC-010
name: browseCatalog
title: Browse the catalog
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Browse the catalog — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/browseCatalog/README.md) | [Analysis](../../../analysis/use-cases/browseCatalog/README.md) | **Design** | [Implementation](../../../implementation/use-cases/browseCatalog/README.md) | [Tests](../../../implementation/use-cases/browseCatalog/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/browseCatalog/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `viewer.php` | page | `pages/documentation/viewer.php:49` |
| `viewer_page::export_for_template` | method | `classes/output/documentation/viewer_page.php:65` |
| `viewer_page::rest_warning` | method | `classes/output/documentation/viewer_page.php:174` |
| `viewer_page::core_hint` | method | `classes/output/documentation/viewer_page.php:121` |
| `download.php` | page | `pages/documentation/download.php:61` |
| `init` | AMD module | `amd/src/viewer.js:175` |
| `followColourMode` | AMD module | `amd/src/viewer.js:159` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/documentation/viewer.php` | `protocol`, `api` | the page of the viewer | no capability; another value is read as `rest` or `classic` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| cache `document` | read |
