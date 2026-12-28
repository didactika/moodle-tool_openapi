---
id: UC-006
name: openIpRules
title: Ver las reglas de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ver las reglas de IP — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openIpRules/README.md) | [Análisis](../../../analysis/use-cases/openIpRules/README.md) | [Diseño](../../../design/use-cases/openIpRules/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openIpRules/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openIpRules/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/ip_rules/index.php` | página | `pages/ip_rules/index.php:31` | sí |
| `ip_rules\index_page::export_for_template` | método | `classes/output/ip_rules/index_page.php:46` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La fila de una regla | flujo principal | `tests/output/ip_rules_index_page_test.php:50` | pasa |
| Una regla sin límites | flujo principal | `tests/output/ip_rules_index_page_test.php:78` | pasa |
| No hay reglas | A1 | `tests/output/ip_rules_index_page_test.php:34` | pasa |
