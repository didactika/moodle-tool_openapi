---
id: UC-004
name: createToken
title: Crear un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Crear un token — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createToken/README.md) | [Análisis](../../../analysis/use-cases/createToken/README.md) | [Diseño](../../../design/use-cases/createToken/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createToken/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createToken/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `token_form::validation` | método | `classes/form/token_form.php:90` | sí |
| `pages/tokens/create.php` | página | `pages/tokens/create.php:48` | sí |
| `token_created` | evento | `classes/event/token_created.php:32` | sí |
| `pages/tokens/index.php` | página | `pages/tokens/index.php:38` | sí |
| `newtoken` | caché | `db/caches.php:49` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Crear un token se registra sin el token | RN-010 | `tests/event/token_events_test.php:36` | pasa |
| Las direcciones válidas | RN-012 | `tests/local/ip_range_validator_test.php:45` | pasa |
| Las que no lo son | RN-012 | `tests/local/ip_range_validator_test.php:69` | pasa |
| Sin prueba automática | flujo principal, A1, A2, A3 |  | sin ejecutar |
