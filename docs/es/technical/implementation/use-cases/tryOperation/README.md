---
id: UC-011
name: tryOperation
title: Probar una operación
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Probar una operación — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/tryOperation/README.md) | [Análisis](../../../analysis/use-cases/tryOperation/README.md) | [Diseño](../../../design/use-cases/tryOperation/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/tryOperation/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/tryOperation/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `retarget` | módulo AMD | `amd/src/viewer.js:116` | sí |
| `encodeBody` | módulo AMD | `amd/src/viewer.js:65` | sí |
| `appendBracketed` | módulo AMD | `amd/src/viewer.js:40` | sí |
| `authenticate` | módulo AMD | `amd/src/viewer.js:147` | sí |
| `requestInterceptor` | módulo AMD | `amd/src/viewer.js:185` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El visor recibe la dirección verdadera | RN-013 | `tests/output/documentation_page_test.php:77` | pasa |
| Sin prueba automática | flujo principal, A1, A2, A3 |  | sin ejecutar |
