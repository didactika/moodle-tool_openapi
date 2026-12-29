---
id: UC-009
name: deleteIpRule
title: Eliminar una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Eliminar una regla de IP — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteIpRule/README.md) | [Análisis](../../../analysis/use-cases/deleteIpRule/README.md) | [Diseño](../../../design/use-cases/deleteIpRule/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteIpRule/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteIpRule/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/ip_rules/delete.php` | página | `pages/ip_rules/delete.php:50` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin reglas no se deja entrar a nadie | RN-003 | `tests/access/ip_gate_test.php:55` | pasa |
| Sin prueba automática | flujo principal, A1, A2 |  | sin ejecutar |
