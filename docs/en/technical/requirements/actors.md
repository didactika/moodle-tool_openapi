---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actors

| Actor | Type | Goal | Related use cases |
| --- | --- | --- | --- |
| Reader | Primary | The person, server or integration that asks for the document and is accepted by a method that is on. No account of the site is needed with an IP rule or a token. | [UC-001](./use-cases/readDocument/README.md) |
| Administrator | Primary | Decides who reads the document, and browses and downloads it. Has `tool/openapi:manage`, which managers have from the start. | [UC-002](./use-cases/changeAccessMethod/README.md), [UC-003](./use-cases/openTokens/README.md), [UC-004](./use-cases/createToken/README.md), [UC-005](./use-cases/deleteToken/README.md), [UC-006](./use-cases/openIpRules/README.md), [UC-007](./use-cases/createIpRule/README.md), [UC-008](./use-cases/editIpRule/README.md), [UC-009](./use-cases/deleteIpRule/README.md), [UC-010](./use-cases/browseCatalog/README.md), [UC-011](./use-cases/tryOperation/README.md), [UC-012](./use-cases/downloadDocument/README.md), [UC-013](./use-cases/purgeDocumentCache/README.md) |
| Operator | Primary | Whoever, person or pipeline, can run PHP on the server of the site. No capability is asked for. | [UC-014](./use-cases/generateDocument/README.md), [UC-015](./use-cases/compareDocuments/README.md) |
| System | System | The scheduled tasks of Moodle, which renew the kept document. | [UC-016](./use-cases/rebuildDocument/README.md) |

What each capability allows is in [Access control](page:concepts/access-control).
