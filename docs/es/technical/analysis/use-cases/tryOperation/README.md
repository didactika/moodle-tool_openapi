---
id: UC-011
name: tryOperation
title: Probar una operación
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Probar una operación — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/tryOperation/README.md) | **Análisis** | [Diseño](../../../design/use-cases/tryOperation/README.md) | [Implementación](../../../implementation/use-cases/tryOperation/README.md) | [Pruebas](../../../implementation/use-cases/tryOperation/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/tryOperation/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| TryOperationView | frontera | El formulario de una operación y su respuesta. |
| MoodleWebServices | frontera | La dirección de Moodle que ejecuta la función. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Operación (Operation) | entidad | Una petición que describe el documento: una función o una ruta de Moodle. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `TryOperationView` envía `execute` a `MoodleWebServices` sin cambiar la dirección. |
| A2 | `TryOperationView` añade la clave de la sesión a `execute`. |
| A3 | `MoodleWebServices` responde con el error y la vista lo muestra. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

Todo ocurre en el navegador. El plugin solo da el documento y la dirección verdadera.
