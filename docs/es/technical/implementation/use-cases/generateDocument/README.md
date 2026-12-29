---
id: UC-014
name: generateDocument
title: Generar el documento desde la línea de órdenes
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Generar el documento desde la línea de órdenes — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/generateDocument/README.md) | [Análisis](../../../analysis/use-cases/generateDocument/README.md) | [Diseño](../../../design/use-cases/generateDocument/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/generateDocument/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/generateDocument/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `generate.php` | orden | `cli/generate.php:71` | sí |
| `cli_generator::generate` | método | `classes/local/cli_generator.php:57` | sí |
| `cli_generator::relative_to_site` | método | `classes/local/cli_generator.php:91` | sí |
| `cli_generator::encode` | método | `classes/local/cli_generator.php:147` | sí |
| `document_builder::build` | método | `classes/generator/document_builder.php:81` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El catálogo completo | flujo principal | `tests/local/cli_generator_test.php:58` | pasa |
| Solo un servicio | flujo principal | `tests/local/cli_generator_test.php:72` | pasa |
| El otro protocolo | flujo principal | `tests/local/cli_generator_test.php:85` | pasa |
| Las dos API | RN-018 | `tests/local/cli_generator_test.php:137` | pasa |
| Un protocolo que no existe | A1 | `tests/local/cli_generator_test.php:102` | pasa |
| Un servicio que no existe | A1 | `tests/local/cli_generator_test.php:113` | pasa |
| Una API que no existe, o con un servicio | A1 | `tests/local/cli_generator_test.php:151` | pasa |
| Faltan las rutas y lo indica | A2, RN-015 | `tests/generator/api_composer_test.php:144` | pasa |
| Sin prueba automática | la propia orden `cli/generate.php`, A3 |  | sin ejecutar |
