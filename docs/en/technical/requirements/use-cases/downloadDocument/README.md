---
id: UC-012
name: downloadDocument
title: Download the document
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009, RF-006, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-012 Download the document

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/downloadDocument/README.md) | [Design](../../../design/use-cases/downloadDocument/README.md) | [Implementation](../../../implementation/use-cases/downloadDocument/README.md) | [Tests](../../../implementation/use-cases/downloadDocument/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Document |
| Goal | Have the whole document in a file, without opening it to anyone. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-009, RF-006, RF-007 |
| Domain entities | Document |

## Context

**Documentation** offers the file in JSON and in YAML for each API. It does not depend on the access methods and is always whole.

How it is done: [The viewer](page:guides/viewer).

## Preconditions

- The administrator has `tool/openapi:manage`.

## Postconditions

- Success: the administrator has the file, named after the site.
- Failure: no file is sent.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Download JSON** or **Download YAML** of an API. | Takes the kept document, adds the routes of Moodle if asked for and sends the file (RN-016, RN-017). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The address asks for a format, protocol or API that does not exist. | Shows an error of Moodle. | End |
| A2 | 1 | Moodle cannot describe its routes. | Sends the file without them, and says so in `x-moodle-skipped-apis` (RN-015). | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. |
| RN-016 | The whole document is kept in a cache, the same for everyone, and narrowed in each reading. A task rebuilds it every hour. A description of the routes that failed is not kept. |
| RN-017 | The administration pages, the viewer and the downloads only ask for `tool/openapi:manage`. They show the whole document whatever methods are on. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
