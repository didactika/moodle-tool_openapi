---
id: UC-015
name: compareDocuments
title: Comparar dos documentos
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Comparar dos documentos — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/compareDocuments/README.md) | [Análisis](../../../analysis/use-cases/compareDocuments/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/compareDocuments/README.md) | [Pruebas](../../../implementation/use-cases/compareDocuments/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/compareDocuments/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `compare.php` | orden | `cli/compare.php:76` |
| `document_comparator::load` | método | `classes/local/document_comparator.php:70` |
| `document_comparator::compare` | método | `classes/local/document_comparator.php:94` |
| `comparison_report::render` | método | `classes/local/comparison_report.php:40` |
| `comparison_report::exit_code` | método | `classes/local/comparison_report.php:55` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `cli/compare.php` | `--from`, `--to`, `--format`, `--fail-on` | los cambios como texto, JSON o Markdown; termina con 0 o 1 | termina con 2: `comparisondocument`, `comparisonversions`, `comparisonreference`, `comparisonoption` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| los dos ficheros | lectura |
