---
id: UC-011
name: tryOperation
title: Probar una operación
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Probar una operación — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/tryOperation/README.md) | [Análisis](../../../analysis/use-cases/tryOperation/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/tryOperation/README.md) | [Pruebas](../../../implementation/use-cases/tryOperation/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/tryOperation/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `retarget` | módulo AMD | `amd/src/viewer.js:116` |
| `encodeBody` | módulo AMD | `amd/src/viewer.js:65` |
| `appendBracketed` | módulo AMD | `amd/src/viewer.js:40` |
| `authenticate` | módulo AMD | `amd/src/viewer.js:147` |
| `requestInterceptor` | módulo AMD | `amd/src/viewer.js:198` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `retarget(endpoint, request, getSystem)` | la petición de Swagger UI | la misma petición, a `webservice/rest/server.php` con `wsfunction` | ninguno: un valor que no es JSON se envía como se escribió |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| la función que se ejecuta | lo que lea o cambie esa función |
