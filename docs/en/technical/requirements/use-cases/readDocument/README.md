---
id: UC-001
name: readDocument
title: Read the document
actor: Reader
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001, RF-002, RF-005, RF-006, RF-007
includes:
extends:
entryPoints:
interface: api
---

# UC-001 Read the document

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/readDocument/README.md) | [Design](../../../design/use-cases/readDocument/README.md) | [Implementation](../../../implementation/use-cases/readDocument/README.md) | [Tests](../../../implementation/use-cases/readDocument/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Reader |
| Package | Document |
| Goal | Receive the OpenAPI document of the site, with what the reader may see. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-001, RF-002, RF-005, RF-006, RF-007 |
| Domain entities | Document, Operation, AccessMethod, Scope, Token, IpRule, ExternalService |

## Context

A person, a server or an integration asks one address for the document. It never shows a page nor sends anyone to log in: it answers with the document or with an error in JSON.

How it is done: [Address and parameters](page:reference/endpoint), [Access control](page:concepts/access-control).

## Preconditions

- An access method that accepts the reader is on.

## Postconditions

- Success: the reader has the document, narrowed to their scope. A token of the plugin keeps the time of this use.
- Failure: the reader receives an error code in JSON and nothing of the catalog.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Requests the document, with the service, API, protocol, version and format wanted. | Checks the parameters. |
| 2 |  | Tries the methods that are on, in order, and takes the scope of the first one that accepts (RN-001 to RN-005). |
| 3 |  | Takes the kept document, narrows it to the service and the scope (RN-006) and converts it to the protocol, API and version asked for. |
| 4 |  | Answers with the document in JSON or YAML. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | A parameter has a value that is not in its list. | Answers `400` with the parameter that is wrong, such as `invalid_format`. | End |
| A2 | 2 | No method that is on accepts the request. | Answers `403` `access_denied`, without the reason (RN-008). | End |
| A3 | 2 | The routes of Moodle are asked for with a limited scope, or together with a service (RN-007). | Answers `403` `api_not_allowed` or `400` `service_not_allowed_with_api`. | End |
| A4 | 3 | No external service has that short name. | Answers `400` `invalid_service`. | End |
| A5 | 3 | The document is not kept. | Builds it and keeps it (RN-016). | Step 4 |
| A6 | 3 | Moodle cannot describe its routes. | Serves the rest and lists `core` in `x-moodle-skipped-apis` (RN-015). | Step 4 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The document is closed until a method is turned on. The methods that are on are tried in this order: session, IP address, token of the plugin, web service token. The first one that accepts gives the scope; if none does, there is no document. |
| RN-002 | A session reads everything with `tool/openapi:viewfullcatalog`. With only `tool/openapi:view` it reads one service, which the request must name. The guest user is never accepted. |
| RN-003 | Only the enabled IP rules count, in the order in which they were created. The first one that contains the address gives the scope. |
| RN-004 | A token travels in the header `Authorization: Bearer`, never in the address. If it is limited to some addresses, it is only accepted from them. Each time it is accepted, the time of its last use is kept. |
| RN-005 | A web service token of Moodle, in `wstoken`, reads the functions of its service, while the token has not expired, accepts the address of the request and, if bound to a session, that session is alive; its user is confirmed, not deleted nor suspended, may log in and has a password that has not expired; the service is enabled and admits that user; and maintenance mode, if on, lets that user in. |
| RN-006 | What a reader receives is what is in the service asked for and in their scope at the same time. The groups and the functions left out are narrowed too. |
| RN-007 | The routes of Moodle are only for a scope without limits, and never together with a service. |
| RN-008 | A refused reader is not told which method failed nor why. |
| RN-013 | Every function has one operation, in a path with its name. One that Moodle cannot describe is left out and listed in `x-moodle-skipped-functions`. |
| RN-014 | An operation is grouped under the plugin that offers it, or under the subsystem of Moodle that its name starts with. |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. |
| RN-016 | The whole document is kept in a cache, the same for everyone, and narrowed in each reading. A task rebuilds it every hour. A description of the routes that failed is not kept. |
| RN-021 | The document is of OpenAPI 3.1. Version 3.0 is a conversion of it that says the same with the words of that version. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
