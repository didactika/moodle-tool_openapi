---
id: UC-015
name: compareDocuments
title: Compare two documents
actor: Operator
package: Automation
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: commands
---

# UC-015 Compare two documents

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/compareDocuments/README.md) | [Design](../../../design/use-cases/compareDocuments/README.md) | [Implementation](../../../implementation/use-cases/compareDocuments/README.md) | [Tests](../../../implementation/use-cases/compareDocuments/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Operator |
| Package | Automation |
| Goal | Know what a client built against the first document would notice with the second one. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-012 |
| Domain entities | Document, Operation, Change |

## Context

`cli/compare.php` reads two files that the plugin generated, for example before and after an update, and does not touch the site.

How it is done: [Automation](page:guides/automation).

## Preconditions

- The operator can run PHP on the server of the site.
- Both files are documents in JSON of the same version of OpenAPI.

## Postconditions

- Success: the changes are written, and the way the command ends says whether there is one to stop at.
- Failure: the reason is in the error output and the command ends with 2.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Runs `cli/compare.php` with the two files. | Reads the documents and compares their operations (RN-019). |
| 2 |  | Writes each change and whether it breaks a client, and ends with 0. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | An option is not valid, a file is not a document, or the versions differ. | Writes the reason and ends with 2. | End |
| A2 | 2 | There is a change of those named by `--fail-on`: `breaking`, `any` or `none`. | Writes the changes and ends with 1. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-019 | A change breaks a client when a request that was valid may be refused, or when the answer may lack something it promised. Breaking: an operation or a parameter that is gone, a parameter or a request body that becomes required, a value that a request no longer accepts, a key of the answer that is gone or no longer certain, a new value in an answer limited to a list of values, an answer that stops being limited to one, a type that accepts less in the request or gives more in the answer. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
