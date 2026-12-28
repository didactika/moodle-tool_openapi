---
id: UC-005
name: deleteToken
title: Eliminar un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Eliminar un token — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteToken/README.md) | [Análisis](../../../analysis/use-cases/deleteToken/README.md) | [Diseño](../../../design/use-cases/deleteToken/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteToken/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteToken/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/tokens/delete.php` | página | `pages/tokens/delete.php:52` | sí |
| `token_deleted` | evento | `classes/event/token_deleted.php:35` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Eliminar un token se registra | RN-010 | `tests/event/token_events_test.php:62` | pasa |
| Un token eliminado no lee | RN-010 | `tests/access/token_gate_test.php:156` | pasa |
| Sin prueba automática | flujo principal, A1, A2 |  | sin ejecutar |
