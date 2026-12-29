---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements

## Index

- [Vision](./vision.md)
- [Actors](./actors.md)
- [Requirements catalogue](./requirements.md)

## Use cases

<!-- use-cases:start -->

16 use cases, 4 actors.

| ID | Use case | Actor | Package | Requirement | Analysis | Design | Implementation | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Read the document](./use-cases/readDocument/README.md) | [Reader](./context-reader.svg) | Document | RF-001, RF-002, RF-005, RF-006, RF-007 | [card](../analysis/use-cases/readDocument/README.md) | [card](../design/use-cases/readDocument/README.md) | [card](../implementation/use-cases/readDocument/README.md) | draft |
| UC-002 | [Turn an access method on or off](./use-cases/changeAccessMethod/README.md) | [Administrator](./context-administrator.svg) | Access | RF-002 | [card](../analysis/use-cases/changeAccessMethod/README.md) | [card](../design/use-cases/changeAccessMethod/README.md) | [card](../implementation/use-cases/changeAccessMethod/README.md) | draft |
| UC-003 | [See the tokens](./use-cases/openTokens/README.md) | [Administrator](./context-administrator.svg) | Access | RF-003 | [card](../analysis/use-cases/openTokens/README.md) | [card](../design/use-cases/openTokens/README.md) | [card](../implementation/use-cases/openTokens/README.md) | draft |
| UC-004 | [Create a token](./use-cases/createToken/README.md) | [Administrator](./context-administrator.svg) | Access | RF-003, RF-013 | [card](../analysis/use-cases/createToken/README.md) | [card](../design/use-cases/createToken/README.md) | [card](../implementation/use-cases/createToken/README.md) | draft |
| UC-005 | [Delete a token](./use-cases/deleteToken/README.md) | [Administrator](./context-administrator.svg) | Access | RF-003, RF-013 | [card](../analysis/use-cases/deleteToken/README.md) | [card](../design/use-cases/deleteToken/README.md) | [card](../implementation/use-cases/deleteToken/README.md) | draft |
| UC-006 | [See the IP rules](./use-cases/openIpRules/README.md) | [Administrator](./context-administrator.svg) | Access | RF-004 | [card](../analysis/use-cases/openIpRules/README.md) | [card](../design/use-cases/openIpRules/README.md) | [card](../implementation/use-cases/openIpRules/README.md) | draft |
| UC-007 | [Add an IP rule](./use-cases/createIpRule/README.md) | [Administrator](./context-administrator.svg) | Access | RF-004 | [card](../analysis/use-cases/createIpRule/README.md) | [card](../design/use-cases/createIpRule/README.md) | [card](../implementation/use-cases/createIpRule/README.md) | draft |
| UC-008 | [Edit an IP rule](./use-cases/editIpRule/README.md) | [Administrator](./context-administrator.svg) | Access | RF-004 | [card](../analysis/use-cases/editIpRule/README.md) | [card](../design/use-cases/editIpRule/README.md) | [card](../implementation/use-cases/editIpRule/README.md) | draft |
| UC-009 | [Delete an IP rule](./use-cases/deleteIpRule/README.md) | [Administrator](./context-administrator.svg) | Access | RF-004 | [card](../analysis/use-cases/deleteIpRule/README.md) | [card](../design/use-cases/deleteIpRule/README.md) | [card](../implementation/use-cases/deleteIpRule/README.md) | draft |
| UC-010 | [Browse the catalog](./use-cases/browseCatalog/README.md) | [Administrator](./context-administrator.svg) | Document | RF-008, RF-006, RF-007 | [card](../analysis/use-cases/browseCatalog/README.md) | [card](../design/use-cases/browseCatalog/README.md) | [card](../implementation/use-cases/browseCatalog/README.md) | draft |
| UC-011 | [Try an operation](./use-cases/tryOperation/README.md) | [Administrator](./context-administrator.svg) | Document | RF-008, RF-007 | [card](../analysis/use-cases/tryOperation/README.md) | [card](../design/use-cases/tryOperation/README.md) | [card](../implementation/use-cases/tryOperation/README.md) | draft |
| UC-012 | [Download the document](./use-cases/downloadDocument/README.md) | [Administrator](./context-administrator.svg) | Document | RF-009, RF-006, RF-007 | [card](../analysis/use-cases/downloadDocument/README.md) | [card](../design/use-cases/downloadDocument/README.md) | [card](../implementation/use-cases/downloadDocument/README.md) | draft |
| UC-013 | [Purge the kept document](./use-cases/purgeDocumentCache/README.md) | [Administrator](./context-administrator.svg) | Document | RF-010 | [card](../analysis/use-cases/purgeDocumentCache/README.md) | [card](../design/use-cases/purgeDocumentCache/README.md) | [card](../implementation/use-cases/purgeDocumentCache/README.md) | draft |
| UC-014 | [Generate the document from the command line](./use-cases/generateDocument/README.md) | [Operator](./context-operator.svg) | Automation | RF-011, RF-006, RF-007 | [card](../analysis/use-cases/generateDocument/README.md) | [card](../design/use-cases/generateDocument/README.md) | [card](../implementation/use-cases/generateDocument/README.md) | draft |
| UC-015 | [Compare two documents](./use-cases/compareDocuments/README.md) | [Operator](./context-operator.svg) | Automation | RF-012 | [card](../analysis/use-cases/compareDocuments/README.md) | [card](../design/use-cases/compareDocuments/README.md) | [card](../implementation/use-cases/compareDocuments/README.md) | draft |
| UC-016 | [Rebuild the kept document](./use-cases/rebuildDocument/README.md) | [System](./context-system.svg) | Document | RF-010 | [card](../analysis/use-cases/rebuildDocument/README.md) | [card](../design/use-cases/rebuildDocument/README.md) | [card](../implementation/use-cases/rebuildDocument/README.md) | draft |

### Use-case diagram

![Use cases](./use-case-overview.svg)

### By actor

#### Administrator

![Administrator](./use-cases-administrator.svg)

#### Operator

![Operator](./use-cases-operator.svg)

#### Reader

![Reader](./use-cases-reader.svg)

#### System

![System](./use-cases-system.svg)

### By package

#### Document

![Document](./use-cases-package_document.svg)

#### Access

![Access](./use-cases-package_access.svg)

#### Automation

![Automation](./use-cases-package_automation.svg)

<!-- use-cases:end -->

## Conventions

- The context diagram of an actor shows the situations they can be in; each arrow is a use case.
- The specification of a use case is a conversation between the actor and the system: a thick line is the main flow, a dashed one an alternative and a dotted one a cancellation. The codes `A1`, `A2`... are those of its alternative flows.
