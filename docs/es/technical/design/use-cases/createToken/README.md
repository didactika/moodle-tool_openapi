---
id: UC-004
name: createToken
title: Crear un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Crear un token — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createToken/README.md) | [Análisis](../../../analysis/use-cases/createToken/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createToken/README.md) | [Pruebas](../../../implementation/use-cases/createToken/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createToken/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `token_form::validation` | método | `classes/form/token_form.php:90` |
| `pages/tokens/create.php` | página | `pages/tokens/create.php:48` |
| `token_created` | evento | `classes/event/token_created.php:32` |
| `pages/tokens/index.php` | página | `pages/tokens/index.php:38` |
| `newtoken` | caché | `db/caches.php:49` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/tokens/create.php` | `name`, `restrictfunctions`, `allowedfunctions`, `restrictip`, `iprestriction` | va a la lista con `newtoken` | `emptyallowedfunctions`, `invalidiprange` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_tokens` | creación |
| caché `newtoken` | creación, lectura y eliminación |
| registro de Moodle | `token_created` |
