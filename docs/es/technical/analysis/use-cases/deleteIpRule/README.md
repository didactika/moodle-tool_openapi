---
id: UC-009
name: deleteIpRule
title: Eliminar una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Eliminar una regla de IP — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteIpRule/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteIpRule/README.md) | [Implementación](../../../implementation/use-cases/deleteIpRule/README.md) | [Pruebas](../../../implementation/use-cases/deleteIpRule/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteIpRule/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteIpRuleView | frontera | La pregunta antes de eliminar. |
| IpRuleController | control | Crea, enumera, cambia y elimina las reglas, tras comprobar sus datos. |
| Regla de IP (IpRule) | entidad | Una dirección, o un rango, que lee el documento sin credencial. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista se cierra sin llamar a `IpRuleController`. |
| A2 | `IpRuleController` no encuentra la `IpRule`. |

## Colaboración

![Colaboración](./collaboration.svg)
