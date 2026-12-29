---
id: UC-008
name: editIpRule
title: Editar una regla de IP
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

# UC-008 Editar una regla de IP

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/editIpRule/README.md) | [Diseño](../../../design/use-cases/editIpRule/README.md) | [Implementación](../../../implementation/use-cases/editIpRule/README.md) | [Pruebas](../../../implementation/use-cases/editIpRule/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Cambiar la dirección o las funciones de una regla, o desactivarla sin perderla. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Regla de IP (IpRule), Alcance (Scope) |

## Contexto

El formulario es el de añadir una regla, con sus datos. La regla conserva su puesto en el orden.

Cómo se hace: [Reglas de IP](page:guides/ip-rules).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.
- La regla existe.

## Postcondiciones

- Éxito: la regla tiene sus nuevos datos desde la siguiente petición.
- Fallo: la regla se queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Editar regla de IP** en su fila. | Muestra el formulario con los datos de la regla. |
| 2 | Cambia los datos y selecciona **Guardar regla**. | Comprueba los datos (RN-011, RN-012), guarda la regla y muestra la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | Falta la dirección o no es válida, o no se elige ninguna función para una regla limitada. | Muestra el error junto a su campo y no guarda nada. | Paso 2 |
| A2 | 2 | El administrador selecciona **Cancelar**. | Vuelve a la lista. | Fin |
| A3 | 1 | La regla ya no existe. | Muestra la lista. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-003 | Solo cuentan las reglas de IP activadas, en el orden en que se crearon. La primera que contiene la dirección da el alcance. |
| RN-011 | Un token o una regla que se limita a unas funciones nombra al menos una. Sin ese límite, lo lee todo. |
| RN-012 | Una dirección es una completa, su primera parte, un rango CIDR o un rango entre dos últimos números, en IPv4 o IPv6. Varias se separan con comas y todas deben ser válidas. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Dirección IP o rango CIDR | `IpRule.iprange` |
| Descripción | `IpRule.description` |
| Restringir a servicios web concretos | `IpRule.allowedfunctions` (vacío si está desactivado) |
| Funciones permitidas | `IpRule.allowedfunctions` |
| Activada | `IpRule.enabled` |
