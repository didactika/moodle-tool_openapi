---
id: UC-010
name: browseCatalog
title: Explorar el catálogo
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Explorar el catálogo — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/browseCatalog/README.md) | [Análisis](../../../analysis/use-cases/browseCatalog/README.md) | [Diseño](../../../design/use-cases/browseCatalog/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/browseCatalog/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/browseCatalog/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `viewer.php` | página | `pages/documentation/viewer.php:49` | sí |
| `viewer_page::export_for_template` | método | `classes/output/documentation/viewer_page.php:65` | sí |
| `viewer_page::rest_warning` | método | `classes/output/documentation/viewer_page.php:174` | sí |
| `viewer_page::core_hint` | método | `classes/output/documentation/viewer_page.php:121` | sí |
| `download.php` | página | `pages/documentation/download.php:61` | sí |
| `init` | módulo AMD | `amd/src/viewer.js:175` | sí |
| `followColourMode` | módulo AMD | `amd/src/viewer.js:159` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El visor lee el documento del plugin | paso 1 | `tests/output/documentation_page_test.php:77` | pasa |
| El visor carga la biblioteca del plugin | paso 1 | `tests/output/documentation_page_test.php:97` | pasa |
| El visor sigue el protocolo | paso 2 | `tests/output/documentation_page_test.php:147` | pasa |
| Se ofrecen las tres API | paso 2 | `tests/output/documentation_page_test.php:166` | pasa |
| Avisa cuando REST está desactivado | A1 | `tests/output/documentation_page_test.php:112` | pasa |
| Sin prueba automática | paso 3, en el navegador, modo de color, en el navegador, A2 |  | sin ejecutar |
