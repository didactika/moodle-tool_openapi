---
id: UC-013
name: purgeDocumentCache
title: Purge the kept document
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Purge the kept document

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/purgeDocumentCache/README.md) | [Design](../../../design/use-cases/purgeDocumentCache/README.md) | [Implementation](../../../implementation/use-cases/purgeDocumentCache/README.md) | [Tests](../../../implementation/use-cases/purgeDocumentCache/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Document |
| Goal | See at once a change in the functions of the site. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-010 |
| Domain entities | Document |

## Context

It is rarely needed: Moodle purges its caches when a plugin is installed, updated or removed, and the document is rebuilt every hour.

How it is done: [The viewer](page:guides/viewer).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the next reading builds the document again.
- Failure: the kept document stays.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Purge OpenAPI catalog cache**. | Empties the cache and says so (RN-016). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The key of the session is not valid. | Purges nothing and shows the error of Moodle. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-016 | The whole document is kept in a cache, the same for everyone, and narrowed in each reading. A task rebuilds it every hour. A description of the routes that failed is not kept. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
