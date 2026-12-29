---
id: UC-010
name: browseCatalog
title: Explorar el catálogo
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Explorar el catálogo — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/browseCatalog/README.md) | **Análisis** | [Diseño](../../../design/use-cases/browseCatalog/README.md) | [Implementación](../../../implementation/use-cases/browseCatalog/README.md) | [Pruebas](../../../implementation/use-cases/browseCatalog/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/browseCatalog/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| BrowseCatalogView | frontera | La página del visor, con los conmutadores de API y protocolo. |
| MoodleWebServices | frontera | Los protocolos de servicios web del sitio. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |
| Operación (Operation) | entidad | Una petición que describe el documento: una función o una ruta de Moodle. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `BrowseCatalogView` pregunta a `MoodleWebServices` si el protocolo está activado. |
| A2 | `DocumentController` responde sin las rutas y la vista avisa. |

## Colaboración

![Colaboración](./collaboration.svg)
