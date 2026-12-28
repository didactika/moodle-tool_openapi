---
id: UC-009
name: deleteIpRule
title: Eliminar una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Eliminar una regla de IP — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteIpRule/README.md) | [Análisis](../../../analysis/use-cases/deleteIpRule/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteIpRule/README.md) | [Pruebas](../../../implementation/use-cases/deleteIpRule/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteIpRule/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/ip_rules/delete.php` | página | `pages/ip_rules/delete.php:50` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/ip_rules/delete.php` | `id`, `confirm`, `sesskey` | va a la lista | falta la capacidad; clave de sesión no válida |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_ip_rules` | eliminación |
