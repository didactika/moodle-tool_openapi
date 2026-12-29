---
id: UC-009
name: deleteIpRule
title: Eliminar una regla de IP
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-009 Eliminar una regla de IP

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteIpRule/README.md) | [Diseño](../../../design/use-cases/deleteIpRule/README.md) | [Implementación](../../../implementation/use-cases/deleteIpRule/README.md) | [Pruebas](../../../implementation/use-cases/deleteIpRule/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Dejar de admitir una dirección. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Regla de IP (IpRule) |

## Contexto

La eliminación es definitiva y no deja entrada en el registro. Para detener una regla un tiempo, se desactiva al editarla.

Cómo se hace: [Reglas de IP](page:guides/ip-rules).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.
- La regla existe.

## Postcondiciones

- Éxito: la regla ya no existe.
- Fallo: la regla se queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Eliminar** en su fila. | Pide confirmación con la dirección de la regla. |
| 2 | Confirma. | Elimina la regla y muestra la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El administrador cancela. | Vuelve a la lista sin eliminar. | Fin |
| A2 | 1 | La regla ya no existe. | Muestra la lista. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-003 | Solo cuentan las reglas de IP activadas, en el orden en que se crearon. La primera que contiene la dirección da el alcance. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
