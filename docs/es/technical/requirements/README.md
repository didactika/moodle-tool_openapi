---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requisitos

## Índice

- [Visión](./vision.md)
- [Actores](./actors.md)
- [Catálogo de requisitos](./requirements.md)

## Casos de uso

<!-- use-cases:start -->

16 casos de uso, 4 actores.

| ID | Caso de uso | Actor | Paquete | Requisito | Análisis | Diseño | Implementación | Estado |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Leer el documento](./use-cases/readDocument/README.md) | [Lector](./context-reader.svg) | Documento | RF-001, RF-002, RF-005, RF-006, RF-007 | [ficha](../analysis/use-cases/readDocument/README.md) | [ficha](../design/use-cases/readDocument/README.md) | [ficha](../implementation/use-cases/readDocument/README.md) | borrador |
| UC-002 | [Activar o desactivar un método de acceso](./use-cases/changeAccessMethod/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-002 | [ficha](../analysis/use-cases/changeAccessMethod/README.md) | [ficha](../design/use-cases/changeAccessMethod/README.md) | [ficha](../implementation/use-cases/changeAccessMethod/README.md) | borrador |
| UC-003 | [Ver los tokens](./use-cases/openTokens/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-003 | [ficha](../analysis/use-cases/openTokens/README.md) | [ficha](../design/use-cases/openTokens/README.md) | [ficha](../implementation/use-cases/openTokens/README.md) | borrador |
| UC-004 | [Crear un token](./use-cases/createToken/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-003, RF-013 | [ficha](../analysis/use-cases/createToken/README.md) | [ficha](../design/use-cases/createToken/README.md) | [ficha](../implementation/use-cases/createToken/README.md) | borrador |
| UC-005 | [Eliminar un token](./use-cases/deleteToken/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-003, RF-013 | [ficha](../analysis/use-cases/deleteToken/README.md) | [ficha](../design/use-cases/deleteToken/README.md) | [ficha](../implementation/use-cases/deleteToken/README.md) | borrador |
| UC-006 | [Ver las reglas de IP](./use-cases/openIpRules/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-004 | [ficha](../analysis/use-cases/openIpRules/README.md) | [ficha](../design/use-cases/openIpRules/README.md) | [ficha](../implementation/use-cases/openIpRules/README.md) | borrador |
| UC-007 | [Añadir una regla de IP](./use-cases/createIpRule/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-004 | [ficha](../analysis/use-cases/createIpRule/README.md) | [ficha](../design/use-cases/createIpRule/README.md) | [ficha](../implementation/use-cases/createIpRule/README.md) | borrador |
| UC-008 | [Editar una regla de IP](./use-cases/editIpRule/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-004 | [ficha](../analysis/use-cases/editIpRule/README.md) | [ficha](../design/use-cases/editIpRule/README.md) | [ficha](../implementation/use-cases/editIpRule/README.md) | borrador |
| UC-009 | [Eliminar una regla de IP](./use-cases/deleteIpRule/README.md) | [Administrador](./context-administrator.svg) | Acceso | RF-004 | [ficha](../analysis/use-cases/deleteIpRule/README.md) | [ficha](../design/use-cases/deleteIpRule/README.md) | [ficha](../implementation/use-cases/deleteIpRule/README.md) | borrador |
| UC-010 | [Explorar el catálogo](./use-cases/browseCatalog/README.md) | [Administrador](./context-administrator.svg) | Documento | RF-008, RF-006, RF-007 | [ficha](../analysis/use-cases/browseCatalog/README.md) | [ficha](../design/use-cases/browseCatalog/README.md) | [ficha](../implementation/use-cases/browseCatalog/README.md) | borrador |
| UC-011 | [Probar una operación](./use-cases/tryOperation/README.md) | [Administrador](./context-administrator.svg) | Documento | RF-008, RF-007 | [ficha](../analysis/use-cases/tryOperation/README.md) | [ficha](../design/use-cases/tryOperation/README.md) | [ficha](../implementation/use-cases/tryOperation/README.md) | borrador |
| UC-012 | [Descargar el documento](./use-cases/downloadDocument/README.md) | [Administrador](./context-administrator.svg) | Documento | RF-009, RF-006, RF-007 | [ficha](../analysis/use-cases/downloadDocument/README.md) | [ficha](../design/use-cases/downloadDocument/README.md) | [ficha](../implementation/use-cases/downloadDocument/README.md) | borrador |
| UC-013 | [Purgar el documento conservado](./use-cases/purgeDocumentCache/README.md) | [Administrador](./context-administrator.svg) | Documento | RF-010 | [ficha](../analysis/use-cases/purgeDocumentCache/README.md) | [ficha](../design/use-cases/purgeDocumentCache/README.md) | [ficha](../implementation/use-cases/purgeDocumentCache/README.md) | borrador |
| UC-014 | [Generar el documento desde la línea de órdenes](./use-cases/generateDocument/README.md) | [Operador](./context-operator.svg) | Automatización | RF-011, RF-006, RF-007 | [ficha](../analysis/use-cases/generateDocument/README.md) | [ficha](../design/use-cases/generateDocument/README.md) | [ficha](../implementation/use-cases/generateDocument/README.md) | borrador |
| UC-015 | [Comparar dos documentos](./use-cases/compareDocuments/README.md) | [Operador](./context-operator.svg) | Automatización | RF-012 | [ficha](../analysis/use-cases/compareDocuments/README.md) | [ficha](../design/use-cases/compareDocuments/README.md) | [ficha](../implementation/use-cases/compareDocuments/README.md) | borrador |
| UC-016 | [Reconstruir el documento conservado](./use-cases/rebuildDocument/README.md) | [Sistema](./context-system.svg) | Documento | RF-010 | [ficha](../analysis/use-cases/rebuildDocument/README.md) | [ficha](../design/use-cases/rebuildDocument/README.md) | [ficha](../implementation/use-cases/rebuildDocument/README.md) | borrador |

### Diagrama de casos de uso

![Casos de uso](./use-case-overview.svg)

### Por actor

#### Administrador

![Administrador](./use-cases-administrator.svg)

#### Operador

![Operador](./use-cases-operator.svg)

#### Lector

![Lector](./use-cases-reader.svg)

#### Sistema

![Sistema](./use-cases-system.svg)

### Por paquete

#### Documento

![Documento](./use-cases-package_document.svg)

#### Acceso

![Acceso](./use-cases-package_access.svg)

#### Automatización

![Automatización](./use-cases-package_automation.svg)

<!-- use-cases:end -->

## Convenciones

- El diagrama de contexto de un actor muestra las situaciones en que puede encontrarse; cada flecha es un caso de uso.
- La especificación de un caso de uso es una conversación entre el actor y el sistema: una línea gruesa es el flujo principal, una discontinua una alternativa y una de puntos un abandono. Los códigos `A1`, `A2`... son los de sus flujos alternativos.
