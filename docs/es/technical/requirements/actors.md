---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actores

| Actor | Tipo | Objetivo | Casos de uso relacionados |
| --- | --- | --- | --- |
| Lector | Primario | La persona, el servidor o la integración que pide el documento y a quien acepta un método activado. Con una regla de IP o un token no hace falta una cuenta del sitio. | [UC-001](./use-cases/readDocument/README.md) |
| Administrador | Primario | Decide quién lee el documento, y lo explora y lo descarga. Tiene `tool/openapi:manage`, que los gestores tienen desde el principio. | [UC-002](./use-cases/changeAccessMethod/README.md), [UC-003](./use-cases/openTokens/README.md), [UC-004](./use-cases/createToken/README.md), [UC-005](./use-cases/deleteToken/README.md), [UC-006](./use-cases/openIpRules/README.md), [UC-007](./use-cases/createIpRule/README.md), [UC-008](./use-cases/editIpRule/README.md), [UC-009](./use-cases/deleteIpRule/README.md), [UC-010](./use-cases/browseCatalog/README.md), [UC-011](./use-cases/tryOperation/README.md), [UC-012](./use-cases/downloadDocument/README.md), [UC-013](./use-cases/purgeDocumentCache/README.md) |
| Operador | Primario | Quien, persona o proceso automático, puede ejecutar PHP en el servidor del sitio. No se exige ninguna capacidad. | [UC-014](./use-cases/generateDocument/README.md), [UC-015](./use-cases/compareDocuments/README.md) |
| Sistema | Sistema | Las tareas programadas de Moodle, que renuevan el documento conservado. | [UC-016](./use-cases/rebuildDocument/README.md) |

Lo que permite cada capacidad está en [Control de acceso](page:concepts/access-control).
