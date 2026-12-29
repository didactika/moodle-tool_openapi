---
id: UC-013
name: purgeDocumentCache
title: Purgar el documento conservado
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Purgar el documento conservado — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/purgeDocumentCache/README.md) | [Análisis](../../../analysis/use-cases/purgeDocumentCache/README.md) | [Diseño](../../../design/use-cases/purgeDocumentCache/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/purgeDocumentCache/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/purgeDocumentCache/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `purge_cache.php` | página | `pages/documentation/purge_cache.php:35` | sí |
| `document_cache::purge` | método | `classes/local/document_cache.php:79` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Purgar vacía la caché | flujo principal | `tests/local/document_cache_test.php:69` | pasa |
| La siguiente lectura lo reconstruye | flujo principal | `tests/local/document_cache_test.php:81` | pasa |
| El botón lleva la clave de la sesión | flujo principal | `tests/output/documentation_page_test.php:50` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
