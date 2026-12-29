---
id: UC-014
name: generateDocument
title: Generar el documento desde la línea de órdenes
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Generar el documento desde la línea de órdenes — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/generateDocument/README.md) | **Análisis** | [Diseño](../../../design/use-cases/generateDocument/README.md) | [Implementación](../../../implementation/use-cases/generateDocument/README.md) | [Pruebas](../../../implementation/use-cases/generateDocument/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/generateDocument/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| GenerateDocumentCommand | frontera | La orden y sus opciones. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Servicio externo (ExternalService) | entidad | Una lista de funciones con nombre, que guarda Moodle. |
| Función de servicio web (WebServiceFunction) | entidad | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `DocumentController` rechaza las opciones antes de escribir nada. |
| A2 | `DocumentController` marca en el `Document` la API que falta. |
| A3 | `GenerateDocumentCommand` no consigue escribir el fichero. |

## Colaboración

![Colaboración](./collaboration.svg)
