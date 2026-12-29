---
id: UC-007
name: createIpRule
title: Añadir una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Añadir una regla de IP — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createIpRule/README.md) | [Análisis](../../../analysis/use-cases/createIpRule/README.md) | [Diseño](../../../design/use-cases/createIpRule/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createIpRule/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createIpRule/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `ip_rule_form::validation` | método | `classes/form/ip_rule_form.php:79` | sí |
| `ip_range_validator::is_valid` | método | `classes/local/ip_range_validator.php:58` | sí |
| `pages/ip_rules/create.php` | página | `pages/ip_rules/create.php:48` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Las direcciones válidas | RN-012 | `tests/local/ip_range_validator_test.php:37` | pasa |
| Los rangos válidos | RN-012 | `tests/local/ip_range_validator_test.php:96` | pasa |
| Cuentan todas las direcciones de una lista | RN-012 | `tests/local/ip_range_validator_test.php:61` | pasa |
| Sin prueba automática | flujo principal, A1, A2 |  | sin ejecutar |
