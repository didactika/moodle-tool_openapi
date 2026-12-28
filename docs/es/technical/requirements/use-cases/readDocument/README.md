---
id: UC-001
name: readDocument
title: Leer el documento
actor: Reader
package: Document
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001, RF-002, RF-005, RF-006, RF-007
includes:
extends:
entryPoints:
interface: api
---

# UC-001 Leer el documento

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/readDocument/README.md) | [Diseño](../../../design/use-cases/readDocument/README.md) | [Implementación](../../../implementation/use-cases/readDocument/README.md) | [Pruebas](../../../implementation/use-cases/readDocument/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector |
| Paquete | Documento |
| Objetivo | Recibir el documento OpenAPI del sitio, con lo que el lector puede ver. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-001, RF-002, RF-005, RF-006, RF-007 |
| Entidades del dominio | Documento (Document), Operación (Operation), Método de acceso (AccessMethod), Alcance (Scope), Token, Regla de IP (IpRule), Servicio externo (ExternalService) |

## Contexto

Una persona, un servidor o una integración pide el documento a una sola dirección. Nunca muestra una página ni envía a nadie a identificarse: responde con el documento o con un error en JSON.

Cómo se hace: [Dirección y parámetros](page:reference/endpoint), [Control de acceso](page:concepts/access-control).

## Precondiciones

- Está activado un método de acceso que acepta al lector.

## Postcondiciones

- Éxito: el lector tiene el documento, reducido a su alcance. Un token del plugin conserva la hora de este uso.
- Fallo: el lector recibe un código de error en JSON y nada del catálogo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Pide el documento, con el servicio, la API, el protocolo, la versión y el formato que quiere. | Comprueba los parámetros. |
| 2 |  | Prueba en orden los métodos activados y toma el alcance del primero que acepta (RN-001 a RN-005). |
| 3 |  | Toma el documento conservado, lo reduce al servicio y al alcance (RN-006) y lo convierte al protocolo, la API y la versión pedidos. |
| 4 |  | Responde con el documento en JSON o YAML. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Un parámetro tiene un valor que no está en su lista. | Responde `400` con el parámetro incorrecto, como `invalid_format`. | Fin |
| A2 | 2 | Ningún método activado acepta la petición. | Responde `403` `access_denied`, sin el motivo (RN-008). | Fin |
| A3 | 2 | Se piden las rutas de Moodle con un alcance limitado, o junto con un servicio (RN-007). | Responde `403` `api_not_allowed` o `400` `service_not_allowed_with_api`. | Fin |
| A4 | 3 | Ningún servicio externo tiene ese nombre corto. | Responde `400` `invalid_service`. | Fin |
| A5 | 3 | El documento no está conservado. | Lo construye y lo conserva (RN-016). | Paso 4 |
| A6 | 3 | Moodle no puede describir sus rutas. | Sirve el resto e incluye `core` en `x-moodle-skipped-apis` (RN-015). | Paso 4 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | El documento está cerrado hasta que se activa un método. Los métodos activados se prueban en este orden: sesión, dirección IP, token del plugin, token de servicio web. El primero que acepta da el alcance; si no lo hace ninguno, no hay documento. |
| RN-002 | Una sesión lo lee todo con `tool/openapi:viewfullcatalog`. Solo con `tool/openapi:view` lee un servicio, que la petición debe nombrar. El usuario invitado nunca se acepta. |
| RN-003 | Solo cuentan las reglas de IP activadas, en el orden en que se crearon. La primera que contiene la dirección da el alcance. |
| RN-004 | Un token viaja en la cabecera `Authorization: Bearer`, nunca en la dirección. Si está limitado a unas direcciones, solo se acepta desde ellas. Cada vez que se acepta, se guarda la hora de su último uso. |
| RN-005 | Un token de servicio web de Moodle, en `wstoken`, lee las funciones de su servicio, mientras el token no haya caducado, admita la dirección de la petición y, si está ligado a una sesión, esta siga abierta; su usuario esté confirmado, no esté eliminado ni suspendido, pueda entrar y su contraseña no haya caducado; el servicio esté habilitado y admita a ese usuario; y el modo de mantenimiento, si está activado, le deje entrar. |
| RN-006 | Un lector recibe lo que está a la vez en el servicio pedido y en su alcance. También se reducen los grupos y las funciones que quedan fuera. |
| RN-007 | Las rutas de Moodle son solo para un alcance sin límites, y nunca junto con un servicio. |
| RN-008 | A un lector rechazado no se le dice qué método falló ni por qué. |
| RN-013 | Cada función tiene una operación, en una ruta con su nombre. La que Moodle no puede describir se deja fuera y aparece en `x-moodle-skipped-functions`. |
| RN-014 | Una operación se agrupa bajo el plugin que la ofrece, o bajo el subsistema de Moodle con el que empieza su nombre. |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. |
| RN-016 | El documento completo se conserva en una caché, la misma para todos, y se reduce en cada lectura. Una tarea lo reconstruye cada hora. No se conserva una descripción de las rutas que falló. |
| RN-021 | El documento es de OpenAPI 3.1. La versión 3.0 es una conversión que dice lo mismo con las palabras de esa versión. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
