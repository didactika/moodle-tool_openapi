---
id: UC-015
name: compareDocuments
title: Comparar dos documentos
actor: Operator
package: Automation
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: commands
---

# UC-015 Comparar dos documentos

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/compareDocuments/README.md) | [Diseño](../../../design/use-cases/compareDocuments/README.md) | [Implementación](../../../implementation/use-cases/compareDocuments/README.md) | [Pruebas](../../../implementation/use-cases/compareDocuments/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Operador |
| Paquete | Automatización |
| Objetivo | Saber qué notaría con el segundo documento un cliente hecho para el primero. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-012 |
| Entidades del dominio | Documento (Document), Operación (Operation), Cambio (Change) |

## Contexto

`cli/compare.php` lee dos ficheros que generó el plugin, por ejemplo antes y después de una actualización, y no toca el sitio.

Cómo se hace: [Automatización](page:guides/automation).

## Precondiciones

- El operador puede ejecutar PHP en el servidor del sitio.
- Los dos ficheros son documentos en JSON de la misma versión de OpenAPI.

## Postcondiciones

- Éxito: los cambios quedan escritos, y la forma en que termina la orden indica si hay alguno por el que detenerse.
- Fallo: el motivo está en la salida de error y la orden termina con 2.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Ejecuta `cli/compare.php` con los dos ficheros. | Lee los documentos y compara sus operaciones (RN-019). |
| 2 |  | Escribe cada cambio y si rompe un cliente, y termina con 0. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Una opción no es válida, un fichero no es un documento, o las versiones son distintas. | Escribe el motivo y termina con 2. | Fin |
| A2 | 2 | Hay un cambio de los que nombra `--fail-on`: `breaking`, `any` o `none`. | Escribe los cambios y termina con 1. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-019 | Un cambio rompe un cliente cuando una petición que era válida puede rechazarse, o cuando a la respuesta puede faltarle algo que prometía. Rompen: una operación o un parámetro que desaparece, un parámetro o un cuerpo de petición que pasa a ser obligatorio, un valor que una petición ya no admite, una clave de la respuesta que desaparece o deja de ser segura, un valor nuevo en una respuesta limitada a una lista de valores, una respuesta que deja de estar limitada a ella, un tipo que admite menos en la petición o da más en la respuesta. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
