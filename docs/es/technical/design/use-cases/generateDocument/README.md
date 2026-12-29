---
id: UC-014
name: generateDocument
title: Generar el documento desde la línea de órdenes
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Generar el documento desde la línea de órdenes — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/generateDocument/README.md) | [Análisis](../../../analysis/use-cases/generateDocument/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/generateDocument/README.md) | [Pruebas](../../../implementation/use-cases/generateDocument/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/generateDocument/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `generate.php` | orden | `cli/generate.php:71` |
| `cli_generator::generate` | método | `classes/local/cli_generator.php:57` |
| `cli_generator::relative_to_site` | método | `classes/local/cli_generator.php:91` |
| `cli_generator::encode` | método | `classes/local/cli_generator.php:147` |
| `document_builder::build` | método | `classes/generator/document_builder.php:81` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `cli/generate.php` | `--service`, `--protocol`, `--api`, `--output` | el documento en JSON; termina con 0 | termina con 1: `invalidprotocol`, `invalidapi`, `servicewithapi`, `invalidservice` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `external_functions`, `external_services`, `external_services_functions` | lectura |
| el fichero de `--output` | creación |
