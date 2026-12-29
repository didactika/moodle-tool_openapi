---
id: UC-003
name: openTokens
title: Ver los tokens
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Ver los tokens — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openTokens/README.md) | [Análisis](../../../analysis/use-cases/openTokens/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openTokens/README.md) | [Pruebas](../../../implementation/use-cases/openTokens/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openTokens/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/tokens/index.php` | página | `pages/tokens/index.php:36` |
| `tokens\index_page::export_for_template` | método | `classes/output/tokens/index_page.php:46` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/tokens/index.php` | `newtoken` (solo tras crear uno) | la página de la lista | falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_tokens` | lectura |
