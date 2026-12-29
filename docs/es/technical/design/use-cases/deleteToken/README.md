---
id: UC-005
name: deleteToken
title: Eliminar un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Eliminar un token — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteToken/README.md) | [Análisis](../../../analysis/use-cases/deleteToken/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteToken/README.md) | [Pruebas](../../../implementation/use-cases/deleteToken/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteToken/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/tokens/delete.php` | página | `pages/tokens/delete.php:52` |
| `token_deleted` | evento | `classes/event/token_deleted.php:35` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/tokens/delete.php` | `id`, `confirm`, `sesskey` | va a la lista | falta la capacidad; clave de sesión no válida |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_tokens` | eliminación |
| registro de Moodle | `token_deleted` |
