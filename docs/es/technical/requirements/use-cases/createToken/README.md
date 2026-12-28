---
id: UC-004
name: createToken
title: Crear un token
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

# UC-004 Crear un token

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createToken/README.md) | [Diseño](../../../design/use-cases/createToken/README.md) | [Implementación](../../../implementation/use-cases/createToken/README.md) | [Pruebas](../../../implementation/use-cases/createToken/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Obtener una credencial que solo lee el documento, para una integración. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003, RF-013 |
| Entidades del dominio | Token, Alcance (Scope) |

## Contexto

Un token se puede limitar a unas funciones y a unas direcciones, por separado. No tiene fecha de caducidad y no se puede editar.

Cómo se hace: [Tokens](page:guides/tokens).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: el token existe, el registro lo recoge y su texto se ha mostrado una vez.
- Fallo: no se crea ningún token.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Crear token**. | Muestra el formulario. |
| 2 | Escribe el nombre, limita el token si hace falta y selecciona **Crear token**. | Comprueba los datos (RN-011, RN-012), conserva solo el resumen del token y lo recoge en el registro (RN-009, RN-010). |
| 3 | Copia el token. | Muestra su texto, solo esta vez, encima de la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | Falta el nombre, no se elige ninguna función para un token limitado, o la dirección no es válida. | Muestra el error junto a su campo y no crea nada. | Paso 2 |
| A2 | 2 | El administrador selecciona **Cancelar**. | Vuelve a la lista. | Fin |
| A3 | 3 | El administrador recarga la página, o la abre más de cinco minutos después. | Muestra la lista sin el texto, que no se puede recuperar. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Solo se guarda el resumen SHA-256 de un token. Su texto se muestra una vez, al administrador que lo creó, antes de cinco minutos. |
| RN-010 | Un token no tiene fecha de caducidad y no se puede editar: se elimina y se crea otro. Crearlo y eliminarlo deja un evento en el registro. |
| RN-011 | Un token o una regla que se limita a unas funciones nombra al menos una. Sin ese límite, lo lee todo. |
| RN-012 | Una dirección es una completa, su primera parte, un rango CIDR o un rango entre dos últimos números, en IPv4 o IPv6. Varias se separan con comas y todas deben ser válidas. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Nombre | `Token.name` |
| Restringir a servicios web concretos | `Token.allowedfunctions` (vacío si está desactivado) |
| Funciones permitidas | `Token.allowedfunctions` |
| Permitir solo peticiones desde determinadas direcciones IP | `Token.iprestriction` (vacío si está desactivado) |
| Dirección IP o rango CIDR | `Token.iprestriction` |
