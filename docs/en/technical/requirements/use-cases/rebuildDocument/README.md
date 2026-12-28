---
id: UC-016
name: rebuildDocument
title: Rebuild the kept document
actor: System
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: api
---

# UC-016 Rebuild the kept document

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/rebuildDocument/README.md) | [Design](../../../design/use-cases/rebuildDocument/README.md) | [Implementation](../../../implementation/use-cases/rebuildDocument/README.md) | [Tests](../../../implementation/use-cases/rebuildDocument/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Document |
| Goal | Have the document ready, so that no reader waits for it to be built. |
| Type | Secondary, essential |
| Level | Subfunction |
| Requirement | RF-010 |
| Domain entities | Document |

## Context

Building the document reads every function of the site. Moodle runs a scheduled task every hour, at minute 5, and the readings in between use the kept document.

How it is done: [Address and parameters](page:reference/endpoint).

## Preconditions

- The scheduled tasks of the site run.

## Postconditions

- Success: both descriptions, of the functions and of the routes, are kept.
- Failure: the cache is empty and the next reading builds the document.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Reaches minute 5 of the hour. | Empties the cache, builds the document and the description of the routes, and keeps them (RN-016). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | Moodle cannot describe its routes. | Keeps only the document of the functions; the next reading of the routes tries again. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. |
| RN-016 | The whole document is kept in a cache, the same for everyone, and narrowed in each reading. A task rebuilds it every hour. A description of the routes that failed is not kept. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
