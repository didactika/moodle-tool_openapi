---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Análisis

## Clases de análisis

Cada caso de uso tiene una frontera: una vista, una orden, una dirección o el reloj. Cada concepto principal tiene un control, que es el único que lo cambia. Una frontera habla con controles, nunca con los conceptos.

![Clases de análisis](./class-diagram.svg)

### Documento

![Clases de análisis de Documento](./class-diagram-document.svg)

### Acceso

![Clases de análisis de Acceso](./class-diagram-access.svg)

### Automatización

![Clases de análisis de Automatización](./class-diagram-automation.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Colaboración |
| --- | --- | --- |
| UC-001 | [Leer el documento](./use-cases/readDocument/README.md) | [colaboración](./use-cases/readDocument/collaboration.svg) |
| UC-002 | [Activar o desactivar un método de acceso](./use-cases/changeAccessMethod/README.md) | [colaboración](./use-cases/changeAccessMethod/collaboration.svg) |
| UC-003 | [Ver los tokens](./use-cases/openTokens/README.md) | [colaboración](./use-cases/openTokens/collaboration.svg) |
| UC-004 | [Crear un token](./use-cases/createToken/README.md) | [colaboración](./use-cases/createToken/collaboration.svg) |
| UC-005 | [Eliminar un token](./use-cases/deleteToken/README.md) | [colaboración](./use-cases/deleteToken/collaboration.svg) |
| UC-006 | [Ver las reglas de IP](./use-cases/openIpRules/README.md) | [colaboración](./use-cases/openIpRules/collaboration.svg) |
| UC-007 | [Añadir una regla de IP](./use-cases/createIpRule/README.md) | [colaboración](./use-cases/createIpRule/collaboration.svg) |
| UC-008 | [Editar una regla de IP](./use-cases/editIpRule/README.md) | [colaboración](./use-cases/editIpRule/collaboration.svg) |
| UC-009 | [Eliminar una regla de IP](./use-cases/deleteIpRule/README.md) | [colaboración](./use-cases/deleteIpRule/collaboration.svg) |
| UC-010 | [Explorar el catálogo](./use-cases/browseCatalog/README.md) | [colaboración](./use-cases/browseCatalog/collaboration.svg) |
| UC-011 | [Probar una operación](./use-cases/tryOperation/README.md) | [colaboración](./use-cases/tryOperation/collaboration.svg) |
| UC-012 | [Descargar el documento](./use-cases/downloadDocument/README.md) | [colaboración](./use-cases/downloadDocument/collaboration.svg) |
| UC-013 | [Purgar el documento conservado](./use-cases/purgeDocumentCache/README.md) | [colaboración](./use-cases/purgeDocumentCache/collaboration.svg) |
| UC-014 | [Generar el documento desde la línea de órdenes](./use-cases/generateDocument/README.md) | [colaboración](./use-cases/generateDocument/collaboration.svg) |
| UC-015 | [Comparar dos documentos](./use-cases/compareDocuments/README.md) | [colaboración](./use-cases/compareDocuments/collaboration.svg) |
| UC-016 | [Reconstruir el documento conservado](./use-cases/rebuildDocument/README.md) | [colaboración](./use-cases/rebuildDocument/collaboration.svg) |
