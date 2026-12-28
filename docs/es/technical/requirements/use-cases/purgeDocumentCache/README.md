---
id: UC-013
name: purgeDocumentCache
title: Purgar el documento conservado
actor: Administrator
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Purgar el documento conservado

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/purgeDocumentCache/README.md) | [Diseño](../../../design/use-cases/purgeDocumentCache/README.md) | [Implementación](../../../implementation/use-cases/purgeDocumentCache/README.md) | [Pruebas](../../../implementation/use-cases/purgeDocumentCache/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Documento |
| Objetivo | Ver de inmediato un cambio en las funciones del sitio. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-010 |
| Entidades del dominio | Documento (Document) |

## Contexto

Rara vez hace falta: Moodle purga sus cachés al instalar, actualizar o quitar un plugin, y el documento se reconstruye cada hora.

Cómo se hace: [El visor](page:guides/viewer).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: la siguiente lectura vuelve a construir el documento.
- Fallo: el documento conservado se queda.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Purgar la caché del catálogo OpenAPI**. | Vacía la caché y lo indica (RN-016). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La clave de la sesión no es válida. | No purga nada y muestra el error de Moodle. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-016 | El documento completo se conserva en una caché, la misma para todos, y se reduce en cada lectura. Una tarea lo reconstruye cada hora. No se conserva una descripción de las rutas que falló. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
