---
id: UC-007
name: createIpRule
title: Añadir una regla de IP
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

# UC-007 Añadir una regla de IP

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createIpRule/README.md) | [Diseño](../../../design/use-cases/createIpRule/README.md) | [Implementación](../../../implementation/use-cases/createIpRule/README.md) | [Pruebas](../../../implementation/use-cases/createIpRule/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Permitir que un servidor de una dirección conocida lea el documento sin credencial. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Regla de IP (IpRule), Alcance (Scope) |

## Contexto

Se deja entrar a todo el que llega al sitio desde esa dirección. Una regla está activada desde el principio, salvo que el administrador indique lo contrario.

Cómo se hace: [Reglas de IP](page:guides/ip-rules).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: la regla existe y se prueba después de las demás.
- Fallo: no se crea ninguna regla.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Añadir regla de IP**. | Muestra el formulario. |
| 2 | Escribe la dirección y la descripción, limita la regla si hace falta y selecciona **Guardar regla**. | Comprueba los datos (RN-011, RN-012), guarda la regla y muestra la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | Falta la dirección o no es válida, o no se elige ninguna función para una regla limitada. | Muestra el error junto a su campo y no guarda nada. | Paso 2 |
| A2 | 2 | El administrador selecciona **Cancelar**. | Vuelve a la lista. | Fin |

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
