---
id: UC-010
name: browseCatalog
title: Explorar el catálogo
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Explorar el catálogo — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/browseCatalog/README.md) | [Análisis](../../../analysis/use-cases/browseCatalog/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/browseCatalog/README.md) | [Pruebas](../../../implementation/use-cases/browseCatalog/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/browseCatalog/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `viewer.php` | página | `pages/documentation/viewer.php:49` |
| `viewer_page::export_for_template` | método | `classes/output/documentation/viewer_page.php:65` |
| `viewer_page::rest_warning` | método | `classes/output/documentation/viewer_page.php:174` |
| `viewer_page::core_hint` | método | `classes/output/documentation/viewer_page.php:121` |
| `download.php` | página | `pages/documentation/download.php:61` |
| `init` | módulo AMD | `amd/src/viewer.js:175` |
| `followColourMode` | módulo AMD | `amd/src/viewer.js:159` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/documentation/viewer.php` | `protocol`, `api` | la página del visor | falta la capacidad; otro valor se lee como `rest` o `classic` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| caché `document` | lectura |
