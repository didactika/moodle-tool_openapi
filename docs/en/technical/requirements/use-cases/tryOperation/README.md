---
id: UC-011
name: tryOperation
title: Try an operation
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Try an operation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/tryOperation/README.md) | [Design](../../../design/use-cases/tryOperation/README.md) | [Implementation](../../../implementation/use-cases/tryOperation/README.md) | [Tests](../../../implementation/use-cases/tryOperation/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Document |
| Goal | Send a real request to Moodle and see its answer. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-008, RF-007 |
| Domain entities | Operation, WebServiceFunction |

## Context

The request is a real one: it reads or changes the site like any other. The path of a function in the document is not an address of Moodle, so the viewer sends the request to the real one.

How it is done: [The viewer](page:guides/viewer).

## Preconditions

- The viewer is open.
- For a web service function, the protocol is on and there is a web service token of Moodle whose service includes it.

## Postconditions

- Success: the answer of Moodle is shown.
- Failure: the error is shown as Moodle sent it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Writes the token in **Authorize**, once. | Keeps it for the operations that follow. |
| 2 | Opens a function, fills in its values and selects **Execute**. | Changes the address to the real one, writes the body as Moodle reads it and sends the request. |
| 3 |  | Shows the answer. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The protocol is RESTful. | Sends the request as the document describes it. | Step 3 |
| A2 | 2 | The operation is a route of Moodle. | Sends the session of the administrator and, if it writes, its key. | Step 3 |
| A3 | 2 | Moodle refuses the request. | Shows the error it answers with. | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-013 | Every function has one operation, in a path with its name. One that Moodle cannot describe is left out and listed in `x-moodle-skipped-functions`. |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| field, values | `Operation.requestBody` (it is sent, not stored) |
| moodlewsrestformat | `Operation.requestBody` (in the address) |
