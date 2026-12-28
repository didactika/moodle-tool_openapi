---
id: UC-008
name: editIpRule
title: Editar una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Editar una regla de IP — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editIpRule/README.md) | [Análisis](../../../analysis/use-cases/editIpRule/README.md) | [Diseño](../../../design/use-cases/editIpRule/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/editIpRule/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/editIpRule/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `ip_rule_form::validation` | método | `classes/form/ip_rule_form.php:79` | sí |
| `ip_range_validator::is_valid` | método | `classes/local/ip_range_validator.php:58` | sí |
| `pages/ip_rules/edit.php` | página | `pages/ip_rules/edit.php:61` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Las direcciones válidas | RN-012 | `tests/local/ip_range_validator_test.php:37` | pasa |
| Los rangos válidos | RN-012 | `tests/local/ip_range_validator_test.php:96` | pasa |
| Cuentan todas las direcciones de una lista | RN-012 | `tests/local/ip_range_validator_test.php:61` | pasa |
| Una regla desactivada no deja entrar a nadie | RN-003 | `tests/access/ip_gate_test.php:103` | pasa |
| Sin prueba automática | flujo principal, A1, A2, A3 |  | sin ejecutar |
