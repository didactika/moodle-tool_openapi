---
id: UC-010
name: browseCatalog
title: Explorar el catálogo
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008, RF-006, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-010 Explorar el catálogo

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/browseCatalog/README.md) | [Diseño](../../../design/use-cases/browseCatalog/README.md) | [Implementación](../../../implementation/use-cases/browseCatalog/README.md) | [Pruebas](../../../implementation/use-cases/browseCatalog/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Documento |
| Objetivo | Encontrar una operación del sitio y ver qué recibe y qué responde. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-008, RF-006, RF-007 |
| Entidades del dominio | Documento (Document), Operación (Operation) |

## Contexto

**Abrir el visor interactivo** muestra el documento con Swagger UI, que viene con el plugin. Funciona con todos los métodos de acceso desactivados. Sigue el modo claro u oscuro del sitio.

Cómo se hace: [El visor](page:guides/viewer).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: el administrador ve las operaciones, en grupos.
- Fallo: el visor indica que no ha podido leer el documento.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Abrir el visor interactivo**. | Muestra las funciones de servicios web en grupos, todos plegados (RN-014, RN-017). |
| 2 | Elige **Clásica**, **API de Moodle** o **Ambas** y, si se ofrece, el protocolo. | Muestra el documento de esa API y ese protocolo. |
| 3 | Abre un grupo y una operación. | Muestra sus parámetros, su respuesta y si está obsoleta. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El protocolo elegido está desactivado en el sitio. | Avisa de que probar operaciones fallará y muestra el catálogo igualmente. | Paso 2 |
| A2 | 2 | Moodle no puede describir sus rutas. | Avisa de que faltan en el documento (RN-015). | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-014 | Una operación se agrupa bajo el plugin que la ofrece, o bajo el subsistema de Moodle con el que empieza su nombre. |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. |
| RN-017 | Las páginas de administración, el visor y las descargas solo exigen `tool/openapi:manage`. Muestran el documento completo, estén activados los métodos que estén. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
