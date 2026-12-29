---
id: UC-013
name: purgeDocumentCache
title: Purgar el documento conservado
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Purgar el documento conservado — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/purgeDocumentCache/README.md) | [Análisis](../../../analysis/use-cases/purgeDocumentCache/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/purgeDocumentCache/README.md) | [Pruebas](../../../implementation/use-cases/purgeDocumentCache/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/purgeDocumentCache/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `purge_cache.php` | página | `pages/documentation/purge_cache.php:35` |
| `document_cache::purge` | método | `classes/local/document_cache.php:79` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `document_cache::purge()` | ninguna | `void` | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| caché `document` | eliminación |
