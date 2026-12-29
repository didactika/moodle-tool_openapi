---
id: UC-006
name: openIpRules
title: Ver las reglas de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ver las reglas de IP — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openIpRules/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openIpRules/README.md) | [Implementación](../../../implementation/use-cases/openIpRules/README.md) | [Pruebas](../../../implementation/use-cases/openIpRules/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openIpRules/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenIpRulesView | frontera | La página con la lista de reglas. |
| IpRuleController | control | Crea, enumera, cambia y elimina las reglas, tras comprobar sus datos. |
| Regla de IP (IpRule) | entidad | Una dirección, o un rango, que lee el documento sin credencial. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `IpRuleController` responde con una lista vacía y la vista muestra su mensaje. |

## Colaboración

![Colaboración](./collaboration.svg)
