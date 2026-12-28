---
id: UC-010
name: browseCatalog
title: Browse the catalog
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008, RF-006, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-010 Browse the catalog

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/browseCatalog/README.md) | [Design](../../../design/use-cases/browseCatalog/README.md) | [Implementation](../../../implementation/use-cases/browseCatalog/README.md) | [Tests](../../../implementation/use-cases/browseCatalog/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Document |
| Goal | Find an operation of the site and see what it takes and answers. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-008, RF-006, RF-007 |
| Domain entities | Document, Operation |

## Context

**Open the interactive viewer** shows the document with Swagger UI, which comes with the plugin. It works with every access method off. It follows the light or dark mode of the site.

How it is done: [The viewer](page:guides/viewer).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the administrator sees the operations, in groups.
- Failure: the viewer says that it could not read the document.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Open the interactive viewer**. | Shows the web service functions in groups, all of them closed (RN-014, RN-017). |
| 2 | Chooses **Classic**, **Moodle API** or **Both** and, if offered, the protocol. | Shows the document of that API and protocol. |
| 3 | Opens a group and an operation. | Shows its parameters, its answer and whether it is deprecated. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The chosen protocol is off on the site. | Warns that trying operations will fail and shows the catalog all the same. | Step 2 |
| A2 | 2 | Moodle cannot describe its routes. | Warns that the document lacks them (RN-015). | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-014 | An operation is grouped under the plugin that offers it, or under the subsystem of Moodle that its name starts with. |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. |
| RN-017 | The administration pages, the viewer and the downloads only ask for `tool/openapi:manage`. They show the whole document whatever methods are on. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
