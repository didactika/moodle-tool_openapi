---
id: UC-002
name: changeAccessMethod
title: Activar o desactivar un método de acceso
actor: Administrator
package: Access
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Activar o desactivar un método de acceso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/changeAccessMethod/README.md) | [Diseño](../../../design/use-cases/changeAccessMethod/README.md) | [Implementación](../../../implementation/use-cases/changeAccessMethod/README.md) | [Pruebas](../../../implementation/use-cases/changeAccessMethod/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Acceso |
| Objetivo | Decidir de qué maneras se puede leer el documento. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-002 |
| Entidades del dominio | Método de acceso (AccessMethod) |

## Contexto

**Control de acceso** muestra la dirección que gobiernan los métodos y una fila por cada uno: sesión de Moodle, dirección IP, token del plugin y token de servicio web existente.

Cómo se hace: [Control de acceso](page:concepts/access-control).

## Precondiciones

- El administrador tiene `tool/openapi:manage`.

## Postcondiciones

- Éxito: el método queda activado o desactivado desde la siguiente petición.
- Fallo: el método se queda como estaba y el conmutador lo muestra.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre **Control de acceso**. | Muestra los cuatro métodos con sus conmutadores. |
| 2 | Mueve el conmutador de un método. | Guarda el nuevo estado (RN-001). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El servidor rechaza el cambio o no responde. | Devuelve el conmutador a su posición e indica que no se ha podido cambiar el ajuste. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | El documento está cerrado hasta que se activa un método. Los métodos activados se prueban en este orden: sesión, dirección IP, token del plugin, token de servicio web. El primero que acepta da el alcance; si no lo hace ninguno, no hay documento. |
| RN-017 | Las páginas de administración, el visor y las descargas solo exigen `tool/openapi:manage`. Muestran el documento completo, estén activados los métodos que estén. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Conmutador de un método | `AccessMethod.enabled` |
