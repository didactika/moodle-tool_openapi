---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Design

## Architecture

OpenAPI documentation is a Moodle admin tool with three layers:

- **Entry points**: `openapi.php`, which gives the document; the pages of access control, tokens, IP rules and documentation; the commands `cli/generate.php` and `cli/compare.php`; a scheduled task; and two AMD modules.
- **Services**: `access` decides who reads and how much; `generator` builds the document and converts it; `local` keeps it, writes it for the command line and compares it.
- **Persistence**: two tables, `tool_openapi_tokens` and `tool_openapi_ip_rules`, four settings, two caches, and the tables of web services of Moodle, which are only read.

Three decisions shape the design: the four methods are independent and one is enough (DEC-001), the document is built whole and narrowed in each reading (DEC-002), and the other protocol and version are conversions of the same document (DEC-006). Their reasons are in the [decision log](../quality/decision-log.md).

## Design classes

![Packages](./class-diagram.svg)

### Access

![Classes of the access](./class-diagram-access.svg)

### Document

![Classes of the document](./class-diagram-generator.svg)

### Automation

![Classes of the automation](./class-diagram-local.svg)

## Components

![Components](./components/components.svg)

## Data model

![Data model](./data-model/data-model.svg)

The functions that a token or a rule may read are a text with one name in each line, without a foreign key: a name that no longer exists is simply not found.

## Deployment

![Deployment](./deployment/deployment.svg)

## Use-case realizations

| ID | Use case | Sequence |
| --- | --- | --- |
| UC-001 | [Read the document](./use-cases/readDocument/README.md) | [sequence](./use-cases/readDocument/sequence.svg) |
| UC-002 | [Turn an access method on or off](./use-cases/changeAccessMethod/README.md) | [sequence](./use-cases/changeAccessMethod/sequence.svg) |
| UC-003 | [See the tokens](./use-cases/openTokens/README.md) | [sequence](./use-cases/openTokens/sequence.svg) |
| UC-004 | [Create a token](./use-cases/createToken/README.md) | [sequence](./use-cases/createToken/sequence.svg) |
| UC-005 | [Delete a token](./use-cases/deleteToken/README.md) | [sequence](./use-cases/deleteToken/sequence.svg) |
| UC-006 | [See the IP rules](./use-cases/openIpRules/README.md) | [sequence](./use-cases/openIpRules/sequence.svg) |
| UC-007 | [Add an IP rule](./use-cases/createIpRule/README.md) | [sequence](./use-cases/createIpRule/sequence.svg) |
| UC-008 | [Edit an IP rule](./use-cases/editIpRule/README.md) | [sequence](./use-cases/editIpRule/sequence.svg) |
| UC-009 | [Delete an IP rule](./use-cases/deleteIpRule/README.md) | [sequence](./use-cases/deleteIpRule/sequence.svg) |
| UC-010 | [Browse the catalog](./use-cases/browseCatalog/README.md) | [sequence](./use-cases/browseCatalog/sequence.svg) |
| UC-011 | [Try an operation](./use-cases/tryOperation/README.md) | [sequence](./use-cases/tryOperation/sequence.svg) |
| UC-012 | [Download the document](./use-cases/downloadDocument/README.md) | [sequence](./use-cases/downloadDocument/sequence.svg) |
| UC-013 | [Purge the kept document](./use-cases/purgeDocumentCache/README.md) | [sequence](./use-cases/purgeDocumentCache/sequence.svg) |
| UC-014 | [Generate the document from the command line](./use-cases/generateDocument/README.md) | [sequence](./use-cases/generateDocument/sequence.svg) |
| UC-015 | [Compare two documents](./use-cases/compareDocuments/README.md) | [sequence](./use-cases/compareDocuments/sequence.svg) |
| UC-016 | [Rebuild the kept document](./use-cases/rebuildDocument/README.md) | [sequence](./use-cases/rebuildDocument/sequence.svg) |

## Project configuration

See [project-configuration.md](./project-configuration.md).
