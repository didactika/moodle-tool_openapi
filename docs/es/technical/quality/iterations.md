---
id: ITP
status: draft
origin: code
sourceOfTruth: code
---

# Plan de iteraciones

Las dos iteraciones son las versiones del registro de cambios. No hay ninguna posterior por escrito.

| Iteración | Casos de uso | Riesgos | Terminada cuando |
| --- | --- | --- | --- |
| 1.0.0 | readDocument, changeAccessMethod, openTokens, createToken, deleteToken, openIpRules, createIpRule, editIpRule, deleteIpRule, browseCatalog, downloadDocument, purgeDocumentCache, rebuildDocument | R-001, R-003 | El registro de cambios tiene la versión, con el documento, los métodos de acceso y el visor. |
| 2.0.0 | tryOperation, generateDocument, compareDocuments | R-002, R-004, R-005 | El registro de cambios tiene la versión, con fecha 2026-12-28, y las comprobaciones automáticas pasan. |
