---
id: UC-008
name: editIpRule
title: Editar una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Editar una regla de IP — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editIpRule/README.md) | [Análisis](../../../analysis/use-cases/editIpRule/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/editIpRule/README.md) | [Pruebas](../../../implementation/use-cases/editIpRule/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/editIpRule/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `ip_rule_form::validation` | método | `classes/form/ip_rule_form.php:79` |
| `ip_range_validator::is_valid` | método | `classes/local/ip_range_validator.php:58` |
| `pages/ip_rules/edit.php` | página | `pages/ip_rules/edit.php:61` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/ip_rules/edit.php` | `id`, `iprange`, `description`, `restrictfunctions`, `allowedfunctions`, `enabled` | va a la lista | `invalidiprange`, `emptyallowedfunctions` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_ip_rules` | lectura y actualización |
| `external_functions` | lectura |
