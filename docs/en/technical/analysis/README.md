---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Analysis

## Analysis classes

Each use case has a boundary: a view, a command, an address or the clock. Each main concept has a control that is the only one to change it. A boundary talks to controls, never to the concepts.

![Analysis classes](./class-diagram.svg)

### Document

![Analysis classes of Document](./class-diagram-document.svg)

### Access

![Analysis classes of Access](./class-diagram-access.svg)

### Automation

![Analysis classes of Automation](./class-diagram-automation.svg)

## Use-case realizations

| ID | Use case | Collaboration |
| --- | --- | --- |
| UC-001 | [Read the document](./use-cases/readDocument/README.md) | [collaboration](./use-cases/readDocument/collaboration.svg) |
| UC-002 | [Turn an access method on or off](./use-cases/changeAccessMethod/README.md) | [collaboration](./use-cases/changeAccessMethod/collaboration.svg) |
| UC-003 | [See the tokens](./use-cases/openTokens/README.md) | [collaboration](./use-cases/openTokens/collaboration.svg) |
| UC-004 | [Create a token](./use-cases/createToken/README.md) | [collaboration](./use-cases/createToken/collaboration.svg) |
| UC-005 | [Delete a token](./use-cases/deleteToken/README.md) | [collaboration](./use-cases/deleteToken/collaboration.svg) |
| UC-006 | [See the IP rules](./use-cases/openIpRules/README.md) | [collaboration](./use-cases/openIpRules/collaboration.svg) |
| UC-007 | [Add an IP rule](./use-cases/createIpRule/README.md) | [collaboration](./use-cases/createIpRule/collaboration.svg) |
| UC-008 | [Edit an IP rule](./use-cases/editIpRule/README.md) | [collaboration](./use-cases/editIpRule/collaboration.svg) |
| UC-009 | [Delete an IP rule](./use-cases/deleteIpRule/README.md) | [collaboration](./use-cases/deleteIpRule/collaboration.svg) |
| UC-010 | [Browse the catalog](./use-cases/browseCatalog/README.md) | [collaboration](./use-cases/browseCatalog/collaboration.svg) |
| UC-011 | [Try an operation](./use-cases/tryOperation/README.md) | [collaboration](./use-cases/tryOperation/collaboration.svg) |
| UC-012 | [Download the document](./use-cases/downloadDocument/README.md) | [collaboration](./use-cases/downloadDocument/collaboration.svg) |
| UC-013 | [Purge the kept document](./use-cases/purgeDocumentCache/README.md) | [collaboration](./use-cases/purgeDocumentCache/collaboration.svg) |
| UC-014 | [Generate the document from the command line](./use-cases/generateDocument/README.md) | [collaboration](./use-cases/generateDocument/collaboration.svg) |
| UC-015 | [Compare two documents](./use-cases/compareDocuments/README.md) | [collaboration](./use-cases/compareDocuments/collaboration.svg) |
| UC-016 | [Rebuild the kept document](./use-cases/rebuildDocument/README.md) | [collaboration](./use-cases/rebuildDocument/collaboration.svg) |
