---
id: UC-006
name: openIpRules
title: Ver las reglas de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ver las reglas de IP — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openIpRules/README.md) | [Análisis](../../../analysis/use-cases/openIpRules/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openIpRules/README.md) | [Pruebas](../../../implementation/use-cases/openIpRules/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openIpRules/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/ip_rules/index.php` | página | `pages/ip_rules/index.php:31` |
| `ip_rules\index_page::export_for_template` | método | `classes/output/ip_rules/index_page.php:46` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/ip_rules/index.php` | ninguna | la página de la lista | falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_ip_rules` | lectura |
