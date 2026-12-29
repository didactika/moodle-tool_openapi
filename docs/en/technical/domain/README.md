---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Domain model

## Purpose

A Moodle site has hundreds of web service functions, its own and those of its plugins, and whoever connects to it needs to know what each one takes and answers. OpenAPI documentation describes them in one document, in a format that other tools read, and lets the administrator decide who reads it. This model names the concepts behind that; the words are in the [glossary](./glossary.md).

## Hierarchy of entities

The vertical position of an entity expresses its importance to the project objective. It is not UML inheritance or composition.

| Level | Meaning | Entities | Why they are here |
| --- | --- | --- | --- |
| 1 | Core: the project cannot exist without them | Document | The plugin exists to give the document. |
| 2 | Structural: depend directly on the core | Operation, AccessMethod, Scope | The document is made of operations, is read through a method and is narrowed to a scope. |
| 3 | Detail: qualify or specialise level 2 | Token, IpRule, WebServiceFunction, ExternalService | They say whom two of the methods accept, and where the operations and the limits come from. |
| 4 | Support: catalogues, audit, configuration | Change | It is what is found when comparing two documents. |

## Diagrams

![Domain model](./domain-model.svg)

![Simplified domain model](./domain-model-simple.svg)

## Entity dictionary

| Entity | Level | Definition | Key attributes | Omitted attributes and why |
| --- | --- | --- | --- | --- |
| Document | 1 | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. | `openapi`, `servers`, `security`, `tags` | Its shared schemas: they are part of the format, explained in [the document](page:concepts/openapi-document). |
| Operation | 2 | One request that the document describes: a function or a route of Moodle. | `operationId`, `tags`, `deprecated`, `requestBody`, `responses` | The notes for tools, whose names start with `x-moodle-`: they are part of the format. |
| AccessMethod | 2 | A way of accepting a reader: session, address, token of the plugin or web service token. | `name`, `enabled` | None. |
| Scope | 2 | What a reader may see: everything, or some functions. | `unrestricted`, `functions` | None. |
| Token | 3 | A credential of the plugin that only reads the document. | `name`, `tokenhash`, `allowedfunctions`, `iprestriction`, `lastused` | Who created it and when: in the [data model](../design/data-model/data-model.svg). |
| IpRule | 3 | An address, or a range, that reads the document without a credential. | `iprange`, `description`, `allowedfunctions`, `enabled` | Date of creation: only for the record. |
| WebServiceFunction | 3 | A function that Moodle or a plugin offers to external systems. Moodle keeps it. | `name`, `component` | Where its code is and its capabilities: they belong to Moodle. |
| ExternalService | 3 | A named list of functions, kept by Moodle. | `shortname`, `enabled` | Its users and conditions: they belong to Moodle. |
| Change | 4 | A difference between two documents, and whether it breaks a client. | `change`, `direction`, `subject`, `breaking` | Its detail: a text for people. |

## Business rules

| ID | Rule | Entities | Source |
| --- | --- | --- | --- |
| RN-001 | The document is closed until a method is turned on. The methods that are on are tried in this order: session, IP address, token of the plugin, web service token. The first one that accepts gives the scope; if none does, there is no document. | AccessMethod, Scope | `classes/access/access_checker.php:49`, `classes/access/access_checker.php:64` |
| RN-002 | A session reads everything with `tool/openapi:viewfullcatalog`. With only `tool/openapi:view` it reads one service, which the request must name. The guest user is never accepted. | AccessMethod, Scope | `classes/access/session_gate.php:58` |
| RN-003 | Only the enabled IP rules count, in the order in which they were created. The first one that contains the address gives the scope. | IpRule, Scope | `classes/access/ip_gate.php:52` |
| RN-004 | A token travels in the header `Authorization: Bearer`, never in the address. If it is limited to some addresses, it is only accepted from them. Each time it is accepted, the time of its last use is kept. | Token, Scope | `classes/access/token_gate.php:47`, `classes/access/token_gate.php:81` |
| RN-005 | A web service token of Moodle, in `wstoken`, reads the functions of its service only while Moodle would let it call them: web services are enabled, with the REST or the RESTful protocol, and the user of the token holds the capability of that protocol in the context of the token; the token is permanent, has not expired, accepts the address of the request and, if bound to a session, that session is alive; its user is confirmed, not deleted nor suspended, has an enabled authentication method other than `nologin` and a password that has not expired; the service is enabled, and its required capability and allowed users, with their expiry and addresses, admit that user; and maintenance mode, if on, lets that user in. | AccessMethod, ExternalService, Scope | `classes/access/wstoken_gate.php:67` |
| RN-006 | What a reader receives is what is in the service asked for and in their scope at the same time. The groups and the functions left out are narrowed too. | Document, Scope, ExternalService | `classes/access/scope.php:119`, `classes/generator/document_builder.php:129` |
| RN-007 | The routes of Moodle are only for a scope without limits, and never together with a service. | Document, Scope | `classes/access/api_access.php:40` |
| RN-008 | A refused reader is not told which method failed nor why. | AccessMethod | `openapi.php:87` |
| RN-009 | Only the SHA-256 hash of a token is stored. Its text is shown once, to the administrator who created it, within five minutes. | Token | `pages/tokens/create.php:54`, `pages/tokens/index.php:38`, `db/caches.php:49` |
| RN-010 | A token has no expiry date and cannot be edited: it is deleted and another one is created. Creating and deleting one leaves an event in the log. | Token | `pages/tokens/create.php:62`, `pages/tokens/delete.php:54` |
| RN-011 | A token or a rule limited to some functions names at least one. Without that limit, it reads everything. | Token, IpRule, Scope | `classes/form/token_form.php:90`, `classes/form/ip_rule_form.php:79`, `classes/access/scope.php:69` |
| RN-012 | An address is a whole one, its first part, a CIDR range or a range between two last numbers, in IPv4 or IPv6. Several are separated by commas and all must be valid. | IpRule, Token | `classes/local/ip_range_validator.php:58` |
| RN-013 | Every function has one operation, in a path with its name. One that Moodle cannot describe is left out and listed in `x-moodle-skipped-functions`. | Document, Operation, WebServiceFunction | `classes/generator/document_builder.php:81`, `classes/generator/document_builder.php:252` |
| RN-014 | An operation is grouped under the plugin that offers it, or under the subsystem of Moodle that its name starts with. | Operation | `classes/generator/tag_mapper.php:57` |
| RN-015 | The routes of Moodle keep their own server and security. If a name is already taken, theirs gets the suffix `_moodleapi`. If Moodle cannot describe them, the document is served without them and lists `core` in `x-moodle-skipped-apis`. | Document, Operation | `classes/generator/api_composer.php:117`, `classes/generator/core_document.php:44` |
| RN-016 | The whole document is kept in a cache, the same for everyone, and narrowed in each reading. A task rebuilds it every hour. A description of the routes that failed is not kept. | Document | `classes/local/document_cache.php:45`, `classes/local/document_cache.php:62`, `db/tasks.php:32` |
| RN-017 | The administration pages, the viewer and the downloads only ask for `tool/openapi:manage`. They show the whole document whatever methods are on. | Document, AccessMethod | `settings.php:51`, `pages/documentation/download.php:36` |
| RN-018 | The command does not use the cache and writes the addresses relative to the site, so that the file is the same whatever the address of the site. | Document | `classes/local/cli_generator.php:57`, `classes/local/cli_generator.php:91` |
| RN-019 | A change breaks a client when a request that was valid may be refused, or when the answer may lack something it promised. Breaking: an operation or a parameter that is gone, a parameter or a request body that becomes required, a value that a request no longer accepts, a key of the answer that is gone or no longer certain, a new value in an answer limited to a list of values, an answer that stops being limited to one, a type that accepts less in the request or gives more in the answer. | Change, Operation | `classes/local/document_comparator.php:163`, `classes/local/document_comparator.php:340` |
| RN-020 | When the data of an administrator are deleted, their tokens keep working and no longer say who created them. | Token | `classes/privacy/provider.php:208` |
| RN-021 | The document is of OpenAPI 3.1. Version 3.0 is a conversion of it that says the same with the words of that version. | Document | `classes/generator/openapi_downgrader.php:52` |

## Life cycles

![Life cycle of a token and of an IP rule](./entity-states/entity-states.svg)
