---
id: UC-003
name: openTokens
title: Ver los tokens
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Ver los tokens

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openTokens/README.md) | [Diseño](../../../design/use-cases/openTokens/README.md) | [Implementación](../../../implementation/use-cases/openTokens/README.md) | [Pruebas](../../../implementation/use-cases/openTokens/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Saber qué tokens existen, qué puede leer cada uno y cuándo se usó por última vez. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003 |
| Entidades del dominio | Token |

## Contexto

La lista se abre desde la fila de **Token del plugin** en **Control de acceso**. Nunca muestra el texto de un token, salvo una vez tras crearlo.

Cómo se hace: [Tokens](page:guides/tokens).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: el administrador ve los tokens, el más reciente primero.
- Fallo: nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Configurar Token del plugin**. | Muestra el nombre, las funciones, la dirección, la creación y el último uso de cada token. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No hay tokens. | Lo indica y ofrece **Crear token**. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Solo se guarda el resumen SHA-256 de un token. Su texto se muestra una vez, al administrador que lo creó, antes de cinco minutos. |
| RN-017 | Las páginas de administración, el visor y las descargas solo exigen `tool/openapi:manage`. Muestran el documento completo, estén activados los métodos que estén. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Nombre | `Token.name` |
| Funciones permitidas | `Token.allowedfunctions` |
| Último uso | `Token.lastused` |
