---
id: UC-012
name: downloadDocument
title: Descargar el documento
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Descargar el documento — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/downloadDocument/README.md) | **Análisis** | [Diseño](../../../design/use-cases/downloadDocument/README.md) | [Implementación](../../../implementation/use-cases/downloadDocument/README.md) | [Pruebas](../../../implementation/use-cases/downloadDocument/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/downloadDocument/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DownloadDocumentView | frontera | La página con las descargas. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `DownloadDocumentView` rechaza la petición antes de llamar al control. |
| A2 | `DocumentController` marca en el `Document` la API que falta. |

## Colaboración

![Colaboración](./collaboration.svg)
