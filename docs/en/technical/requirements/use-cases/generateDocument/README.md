---
id: UC-014
name: generateDocument
title: Generate the document from the command line
actor: Operator
package: Automation
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011, RF-006, RF-007
includes:
extends:
entryPoints:
interface: commands
---

# UC-014 Generate the document from the command line

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/generateDocument/README.md) | [Design](../../../design/use-cases/generateDocument/README.md) | [Implementation](../../../implementation/use-cases/generateDocument/README.md) | [Tests](../../../implementation/use-cases/generateDocument/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Operator |
| Package | Automation |
| Goal | Have the document in a file, without a request or a credential. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-011, RF-006, RF-007 |
| Domain entities | Document, ExternalService |

## Context

`cli/generate.php` runs on the server of the site, or on a site installed only for this. It builds the document at that moment, always in version 3.1 and JSON.

How it is done: [Automation](page:guides/automation).

## Preconditions

- The operator can run PHP on the server of the site.

## Postconditions

- Success: the document is in the file, or in the output, and the command ends with 0.
- Failure: the reason is in the error output and the command ends with 1.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Runs `cli/generate.php` with the service, protocol, API and file wanted. | Checks the options. |
| 2 |  | Builds the document, makes its addresses relative to the site and writes it (RN-018). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | An option, a protocol, an API or a service does not exist, or a service is asked for with the routes of Moodle. | Writes the reason and ends with 1. | End |
| A2 | 2 | Moodle cannot describe its routes. | Writes the document without them, and says so in `x-moodle-skipped-apis` (RN-015). | End |
| A3 | 2 | The file cannot be written. | Says so and ends with 1. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-013 | Every function has one operation, in a path with its name. One that Moodle cannot describe is left out and listed in `x-moodle-skipped-functions`. |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. |
| RN-018 | The command does not use the cache and writes the addresses relative to the site, so that the file is the same whatever the address of the site. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
