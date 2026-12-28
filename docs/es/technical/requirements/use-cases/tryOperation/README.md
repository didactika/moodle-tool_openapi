---
id: UC-011
name: tryOperation
title: Probar una operación
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Probar una operación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/tryOperation/README.md) | [Diseño](../../../design/use-cases/tryOperation/README.md) | [Implementación](../../../implementation/use-cases/tryOperation/README.md) | [Pruebas](../../../implementation/use-cases/tryOperation/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Documento |
| Objetivo | Enviar una petición real a Moodle y ver su respuesta. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-008, RF-007 |
| Entidades del dominio | Operación (Operation), Función de servicio web (WebServiceFunction) |

## Contexto

La petición es real: lee o cambia el sitio como cualquier otra. La ruta de una función en el documento no es una dirección de Moodle, así que el visor envía la petición a la verdadera.

Cómo se hace: [El visor](page:guides/viewer).

## Precondiciones

- El visor está abierto.
- Para una función de servicio web, el protocolo está activado y hay un token de servicio web de Moodle cuyo servicio la incluye.

## Postcondiciones

- Éxito: se muestra la respuesta de Moodle.
- Fallo: el error se muestra tal como lo envió Moodle.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Escribe el token en **Authorize**, una vez. | Lo conserva para las operaciones siguientes. |
| 2 | Abre una función, rellena sus valores y selecciona **Execute**. | Cambia la dirección por la verdadera, escribe el cuerpo como lo lee Moodle y envía la petición. |
| 3 |  | Muestra la respuesta. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El protocolo es RESTful. | Envía la petición tal como la describe el documento. | Paso 3 |
| A2 | 2 | La operación es una ruta de Moodle. | Envía la sesión del administrador y, si escribe, su clave. | Paso 3 |
| A3 | 2 | Moodle rechaza la petición. | Muestra el error con el que responde. | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-013 | Cada función tiene una operación, en una ruta con su nombre. La que Moodle no puede describir se deja fuera y aparece en `x-moodle-skipped-functions`. |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| field, values | `Operation.requestBody` (se envía, no se guarda) |
| moodlewsrestformat | `Operation.requestBody` (en la dirección) |
