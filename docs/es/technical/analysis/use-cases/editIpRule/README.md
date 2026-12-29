---
id: UC-008
name: editIpRule
title: Editar una regla de IP
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Editar una regla de IP — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editIpRule/README.md) | **Análisis** | [Diseño](../../../design/use-cases/editIpRule/README.md) | [Implementación](../../../implementation/use-cases/editIpRule/README.md) | [Pruebas](../../../implementation/use-cases/editIpRule/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/editIpRule/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| EditIpRuleView | frontera | El formulario con los datos de la regla. |
| IpRuleController | control | Crea, enumera, cambia y elimina las reglas, tras comprobar sus datos. |
| Regla de IP (IpRule) | entidad | Una dirección, o un rango, que lee el documento sin credencial. |
| Función de servicio web (WebServiceFunction) | entidad | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `IpRuleController` comprueba los datos con `validateRule` antes de guardar. |
| A2 | La vista se cierra sin llamar a `IpRuleController`. |
| A3 | `IpRuleController` no encuentra la `IpRule`. |

## Colaboración

![Colaboración](./collaboration.svg)
