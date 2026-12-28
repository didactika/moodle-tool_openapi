---
id: UC-014
name: generateDocument
title: Generar el documento desde la línea de órdenes
actor: Operator
package: Automation
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011, RF-006, RF-007
includes:
extends:
entryPoints:
interface: commands
---

# UC-014 Generar el documento desde la línea de órdenes

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/generateDocument/README.md) | [Diseño](../../../design/use-cases/generateDocument/README.md) | [Implementación](../../../implementation/use-cases/generateDocument/README.md) | [Pruebas](../../../implementation/use-cases/generateDocument/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Operador |
| Paquete | Automatización |
| Objetivo | Tener el documento en un fichero, sin petición ni credencial. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-011, RF-006, RF-007 |
| Entidades del dominio | Documento (Document), Servicio externo (ExternalService) |

## Contexto

`cli/generate.php` se ejecuta en el servidor del sitio, o en un sitio instalado solo para esto. Construye el documento en ese momento, siempre en la versión 3.1 y en JSON.

Cómo se hace: [Automatización](page:guides/automation).

## Precondiciones

- El operador puede ejecutar PHP en el servidor del sitio.

## Postcondiciones

- Éxito: el documento está en el fichero, o en la salida, y la orden termina con 0.
- Fallo: el motivo está en la salida de error y la orden termina con 1.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Ejecuta `cli/generate.php` con el servicio, el protocolo, la API y el fichero que quiere. | Comprueba las opciones. |
| 2 |  | Construye el documento, hace sus direcciones relativas al sitio y lo escribe (RN-018). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Una opción, un protocolo, una API o un servicio no existe, o se pide un servicio con las rutas de Moodle. | Escribe el motivo y termina con 1. | Fin |
| A2 | 2 | Moodle no puede describir sus rutas. | Escribe el documento sin ellas, y lo indica en `x-moodle-skipped-apis` (RN-015). | Fin |
| A3 | 2 | No se puede escribir el fichero. | Lo indica y termina con 1. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-013 | Cada función tiene una operación, en una ruta con su nombre. La que Moodle no puede describir se deja fuera y aparece en `x-moodle-skipped-functions`. |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. |
| RN-018 | La orden no usa la caché y escribe las direcciones relativas al sitio, para que el fichero sea el mismo sea cual sea la dirección del sitio. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
