---
id: UC-006
name: openIpRules
title: Ver las reglas de IP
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

# UC-006 Ver las reglas de IP

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openIpRules/README.md) | [Diseño](../../../design/use-cases/openIpRules/README.md) | [Implementación](../../../implementation/use-cases/openIpRules/README.md) | [Pruebas](../../../implementation/use-cases/openIpRules/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Saber qué direcciones leen el documento sin credencial. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Regla de IP (IpRule) |

## Contexto

La lista se abre desde la fila de **Dirección IP** en **Control de acceso**. Su orden es el orden en que se prueban las reglas.

Cómo se hace: [Reglas de IP](page:guides/ip-rules).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: el administrador ve las reglas, en el orden en que se prueban.
- Fallo: nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Configurar Dirección IP**. | Muestra la dirección, la descripción, las funciones y el estado de cada regla (RN-003). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No hay reglas. | Lo indica y ofrece **Añadir regla de IP**. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-003 | Solo cuentan las reglas de IP activadas, en el orden en que se crearon. La primera que contiene la dirección da el alcance. |
| RN-017 | Las páginas de administración, el visor y las descargas solo exigen `tool/openapi:manage`. Muestran el documento completo, estén activados los métodos que estén. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Dirección IP o rango CIDR | `IpRule.iprange` |
| Descripción | `IpRule.description` |
| Estado | `IpRule.enabled` |
