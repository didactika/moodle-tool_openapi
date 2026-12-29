---
id: UC-012
name: downloadDocument
title: Descargar el documento
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009, RF-006, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-012 Descargar el documento

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/downloadDocument/README.md) | [Diseño](../../../design/use-cases/downloadDocument/README.md) | [Implementación](../../../implementation/use-cases/downloadDocument/README.md) | [Pruebas](../../../implementation/use-cases/downloadDocument/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Documento |
| Objetivo | Tener el documento completo en un fichero, sin abrirlo a nadie. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-009, RF-006, RF-007 |
| Entidades del dominio | Documento (Document) |

## Contexto

**Documentación** ofrece el fichero en JSON y en YAML para cada API. No depende de los métodos de acceso y siempre es completo.

Cómo se hace: [El visor](page:guides/viewer).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: el administrador tiene el fichero, con el nombre del sitio.
- Fallo: no se envía ningún fichero.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Descargar JSON** o **Descargar YAML** de una API. | Toma el documento conservado, añade las rutas de Moodle si se piden y envía el fichero (RN-016, RN-017). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La dirección pide un formato, un protocolo o una API que no existe. | Muestra un error de Moodle. | Fin |
| A2 | 1 | Moodle no puede describir sus rutas. | Envía el fichero sin ellas, y lo indica en `x-moodle-skipped-apis` (RN-015). | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. |
| RN-016 | El documento completo se conserva en una caché, la misma para todos, y se reduce en cada lectura. Una tarea lo reconstruye cada hora. No se conserva una descripción de las rutas que falló. |
| RN-017 | Las páginas de administración, el visor y las descargas solo exigen `tool/openapi:manage`. Muestran el documento completo, estén activados los métodos que estén. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
