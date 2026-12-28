---
id: UC-016
name: rebuildDocument
title: Reconstruir el documento conservado
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Reconstruir el documento conservado — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/rebuildDocument/README.md) | **Análisis** | [Diseño](../../../design/use-cases/rebuildDocument/README.md) | [Implementación](../../../implementation/use-cases/rebuildDocument/README.md) | [Pruebas](../../../implementation/use-cases/rebuildDocument/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/rebuildDocument/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| MoodleScheduler | frontera | Las tareas programadas de Moodle. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Función de servicio web (WebServiceFunction) | entidad | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `DocumentController` no conserva la descripción que falta. |

## Colaboración

![Colaboración](./collaboration.svg)
