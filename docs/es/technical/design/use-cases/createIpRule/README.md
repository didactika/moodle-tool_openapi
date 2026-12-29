---
id: UC-007
name: createIpRule
title: Añadir una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Añadir una regla de IP — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createIpRule/README.md) | [Análisis](../../../analysis/use-cases/createIpRule/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createIpRule/README.md) | [Pruebas](../../../implementation/use-cases/createIpRule/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createIpRule/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `ip_rule_form::validation` | método | `classes/form/ip_rule_form.php:79` |
| `ip_range_validator::is_valid` | método | `classes/local/ip_range_validator.php:58` |
| `pages/ip_rules/create.php` | página | `pages/ip_rules/create.php:48` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/ip_rules/create.php` | `iprange`, `description`, `restrictfunctions`, `allowedfunctions`, `enabled` | va a la lista | `invalidiprange`, `emptyallowedfunctions` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_ip_rules` | creación |
| `external_functions` | lectura |
