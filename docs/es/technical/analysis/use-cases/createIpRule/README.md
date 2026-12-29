---
id: UC-007
name: createIpRule
title: Añadir una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Añadir una regla de IP — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createIpRule/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createIpRule/README.md) | [Implementación](../../../implementation/use-cases/createIpRule/README.md) | [Pruebas](../../../implementation/use-cases/createIpRule/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createIpRule/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateIpRuleView | frontera | El formulario de una regla nueva. |
| IpRuleController | control | Crea, enumera, cambia y elimina las reglas, tras comprobar sus datos. |
| Regla de IP (IpRule) | entidad | Una dirección, o un rango, que lee el documento sin credencial. |
| Función de servicio web (WebServiceFunction) | entidad | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `IpRuleController` comprueba los datos con `validateRule` antes de guardar. |
| A2 | La vista se cierra sin llamar a `IpRuleController`. |

## Colaboración

![Colaboración](./collaboration.svg)
