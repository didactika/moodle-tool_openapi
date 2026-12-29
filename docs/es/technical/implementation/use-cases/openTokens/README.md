---
id: UC-003
name: openTokens
title: Ver los tokens
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Ver los tokens — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openTokens/README.md) | [Análisis](../../../analysis/use-cases/openTokens/README.md) | [Diseño](../../../design/use-cases/openTokens/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openTokens/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openTokens/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/tokens/index.php` | página | `pages/tokens/index.php:36` | sí |
| `tokens\index_page::export_for_template` | método | `classes/output/tokens/index_page.php:46` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un token sin límites | flujo principal | `tests/output/tokens_index_page_test.php:49` | pasa |
| Un token limitado enumera sus funciones | flujo principal | `tests/output/tokens_index_page_test.php:78` | pasa |
| No hay tokens | A1 | `tests/output/tokens_index_page_test.php:34` | pasa |
