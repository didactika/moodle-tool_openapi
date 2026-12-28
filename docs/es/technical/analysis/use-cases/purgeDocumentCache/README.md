---
id: UC-013
name: purgeDocumentCache
title: Purgar el documento conservado
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Purgar el documento conservado — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/purgeDocumentCache/README.md) | **Análisis** | [Diseño](../../../design/use-cases/purgeDocumentCache/README.md) | [Implementación](../../../implementation/use-cases/purgeDocumentCache/README.md) | [Pruebas](../../../implementation/use-cases/purgeDocumentCache/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/purgeDocumentCache/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| PurgeDocumentCacheView | frontera | El botón de la página Documentación. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `PurgeDocumentCacheView` rechaza la petición antes de llamar al control. |

## Colaboración

![Colaboración](./collaboration.svg)
