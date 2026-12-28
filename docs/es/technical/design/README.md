---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Diseño

## Arquitectura

Documentación OpenAPI es una herramienta de administración de Moodle con tres capas:

- **Puntos de entrada**: `openapi.php`, que da el documento; las páginas de control de acceso, tokens, reglas de IP y documentación; las órdenes `cli/generate.php` y `cli/compare.php`; una tarea programada; y dos módulos AMD.
- **Servicios**: `access` decide quién lee y cuánto; `generator` construye el documento y lo convierte; `local` lo conserva, lo escribe para la línea de órdenes y lo compara.
- **Persistencia**: dos tablas, `tool_openapi_tokens` y `tool_openapi_ip_rules`, cuatro ajustes, dos cachés, y las tablas de servicios web de Moodle, que solo se leen.

Tres decisiones dan forma al diseño: los cuatro métodos son independientes y basta con uno (DEC-001), el documento se construye entero y se reduce en cada lectura (DEC-002), y el otro protocolo y la otra versión son conversiones del mismo documento (DEC-006). Sus razones están en el [registro de decisiones](../quality/decision-log.md).

## Clases de diseño

![Paquetes](./class-diagram.svg)

### Acceso

![Clases del acceso](./class-diagram-access.svg)

### Documento

![Clases del documento](./class-diagram-generator.svg)

### Automatización

![Clases de la automatización](./class-diagram-local.svg)

## Componentes

![Componentes](./components/components.svg)

## Modelo de datos

![Modelo de datos](./data-model/data-model.svg)

Las funciones que puede leer un token o una regla son un texto con un nombre en cada línea, sin clave ajena: un nombre que ya no existe simplemente no se encuentra.

## Despliegue

![Despliegue](./deployment/deployment.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Secuencia |
| --- | --- | --- |
| UC-001 | [Leer el documento](./use-cases/readDocument/README.md) | [secuencia](./use-cases/readDocument/sequence.svg) |
| UC-002 | [Activar o desactivar un método de acceso](./use-cases/changeAccessMethod/README.md) | [secuencia](./use-cases/changeAccessMethod/sequence.svg) |
| UC-003 | [Ver los tokens](./use-cases/openTokens/README.md) | [secuencia](./use-cases/openTokens/sequence.svg) |
| UC-004 | [Crear un token](./use-cases/createToken/README.md) | [secuencia](./use-cases/createToken/sequence.svg) |
| UC-005 | [Eliminar un token](./use-cases/deleteToken/README.md) | [secuencia](./use-cases/deleteToken/sequence.svg) |
| UC-006 | [Ver las reglas de IP](./use-cases/openIpRules/README.md) | [secuencia](./use-cases/openIpRules/sequence.svg) |
| UC-007 | [Añadir una regla de IP](./use-cases/createIpRule/README.md) | [secuencia](./use-cases/createIpRule/sequence.svg) |
| UC-008 | [Editar una regla de IP](./use-cases/editIpRule/README.md) | [secuencia](./use-cases/editIpRule/sequence.svg) |
| UC-009 | [Eliminar una regla de IP](./use-cases/deleteIpRule/README.md) | [secuencia](./use-cases/deleteIpRule/sequence.svg) |
| UC-010 | [Explorar el catálogo](./use-cases/browseCatalog/README.md) | [secuencia](./use-cases/browseCatalog/sequence.svg) |
| UC-011 | [Probar una operación](./use-cases/tryOperation/README.md) | [secuencia](./use-cases/tryOperation/sequence.svg) |
| UC-012 | [Descargar el documento](./use-cases/downloadDocument/README.md) | [secuencia](./use-cases/downloadDocument/sequence.svg) |
| UC-013 | [Purgar el documento conservado](./use-cases/purgeDocumentCache/README.md) | [secuencia](./use-cases/purgeDocumentCache/sequence.svg) |
| UC-014 | [Generar el documento desde la línea de órdenes](./use-cases/generateDocument/README.md) | [secuencia](./use-cases/generateDocument/sequence.svg) |
| UC-015 | [Comparar dos documentos](./use-cases/compareDocuments/README.md) | [secuencia](./use-cases/compareDocuments/sequence.svg) |
| UC-016 | [Reconstruir el documento conservado](./use-cases/rebuildDocument/README.md) | [secuencia](./use-cases/rebuildDocument/sequence.svg) |

## Configuración del proyecto

Véase [project-configuration.md](./project-configuration.md).
