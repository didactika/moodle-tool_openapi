---
id: UC-005
name: deleteToken
title: Eliminar un token
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003, RF-013
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Eliminar un token

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteToken/README.md) | [Diseño](../../../design/use-cases/deleteToken/README.md) | [Implementación](../../../implementation/use-cases/deleteToken/README.md) | [Pruebas](../../../implementation/use-cases/deleteToken/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Impedir que una integración siga leyendo el documento. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003, RF-013 |
| Entidades del dominio | Token |

## Contexto

La eliminación es definitiva: quien usa el token deja de leer de inmediato. Lo que queda es la entrada del registro.

Cómo se hace: [Tokens](page:guides/tokens).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.
- El token existe.

## Postcondiciones

- Éxito: el token ya no existe y el registro recoge quién lo eliminó.
- Fallo: el token se queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Eliminar token** en su fila. | Pide confirmación con el nombre del token. |
| 2 | Confirma. | Elimina el token, lo recoge en el registro y muestra la lista (RN-010). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El administrador cancela. | Vuelve a la lista sin eliminar. | Fin |
| A2 | 1 | El token ya no existe. | Muestra la lista. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-010 | Un token no tiene fecha de caducidad y no se puede editar: se elimina y se crea otro. Crearlo y eliminarlo deja un evento en el registro. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
