---
id: UC-016
name: rebuildDocument
title: Reconstruir el documento conservado
actor: System
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: api
---

# UC-016 Reconstruir el documento conservado

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/rebuildDocument/README.md) | [Diseño](../../../design/use-cases/rebuildDocument/README.md) | [Implementación](../../../implementation/use-cases/rebuildDocument/README.md) | [Pruebas](../../../implementation/use-cases/rebuildDocument/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Documento |
| Objetivo | Tener el documento listo, para que ningún lector espere a que se construya. |
| Tipo | Secundario, esencial |
| Nivel | Subfunción |
| Requisito | RF-010 |
| Entidades del dominio | Documento (Document) |

## Contexto

Construir el documento lee todas las funciones del sitio. Moodle ejecuta una tarea programada cada hora, en el minuto 5, y las lecturas intermedias usan el documento conservado.

Cómo se hace: [Dirección y parámetros](page:reference/endpoint).

## Precondiciones

- Las tareas programadas del sitio se ejecutan.

## Postcondiciones

- Éxito: las dos descripciones, de las funciones y de las rutas, quedan conservadas.
- Fallo: la caché está vacía y la siguiente lectura construye el documento.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Llega al minuto 5 de la hora. | Vacía la caché, construye el documento y la descripción de las rutas, y los conserva (RN-016). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Moodle no puede describir sus rutas. | Conserva solo el documento de las funciones; la siguiente lectura de las rutas lo vuelve a intentar. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. |
| RN-016 | El documento completo se conserva en una caché, la misma para todos, y se reduce en cada lectura. Una tarea lo reconstruye cada hora. No se conserva una descripción de las rutas que falló. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
