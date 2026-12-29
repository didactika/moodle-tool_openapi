---
id: UC-015
name: compareDocuments
title: Comparar dos documentos
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Comparar dos documentos — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/compareDocuments/README.md) | **Análisis** | [Diseño](../../../design/use-cases/compareDocuments/README.md) | [Implementación](../../../implementation/use-cases/compareDocuments/README.md) | [Pruebas](../../../implementation/use-cases/compareDocuments/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/compareDocuments/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CompareDocumentsCommand | frontera | La orden y sus opciones. |
| CompareDocumentsController | control | Compara dos documentos e indica qué cambios rompen un cliente. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |
| Operación (Operation) | entidad | Una petición que describe el documento: una función o una ruta de Moodle. |
| Cambio (Change) | entidad | Una diferencia entre dos documentos, y si rompe un cliente. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `CompareDocumentsController` rechaza los documentos antes de compararlos. |
| A2 | `CompareDocumentsController` responde que sí a `mustStop`. |

## Colaboración

![Colaboración](./collaboration.svg)
